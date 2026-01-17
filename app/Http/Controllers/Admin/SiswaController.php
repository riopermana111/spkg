<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Database\QueryException;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage = $request->integer('per_page', 10);

        $query = Siswa::query();

        // SEARCH: nama / NIS / kelas
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                ->orWhere('nis', 'like', "%{$search}%")
                ->orWhere('kelas', 'like', "%{$search}%");
            });
        }

        // FILTER TINGKAT: "VII", "VIII", "IX"
        if ($request->filled('tingkat')) {
            // kelas disimpan "VII 1", jadi pakai "VII %"
            $query->where('kelas', 'like', $request->tingkat . ' %');
        }

        // FILTER NOMOR SUB KELAS: "1", "2", "3"
        if ($request->filled('nomor')) {
            // kelas disimpan "VII 1", jadi pakai "% 1"
            $query->where('kelas', 'like', '% ' . $request->nomor);
        }

        // FILTER JENIS KELAMIN
        if ($request->filled('jenis_kelamin')) {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }

        $siswa = $query
            ->orderBy('nama_lengkap')
            ->paginate($perPage)
            ->withQueryString();

        // === Meta kelas: ambil daftar nomor per tingkat (VII/VIII/IX) ===
        $kelasMeta = [];

        Siswa::whereNotNull('kelas')
            ->where('kelas', '!=', '')
            ->pluck('kelas')
            ->each(function ($kelas) use (&$kelasMeta) {
                // "VII 1" => ["VII","1"]
                $parts = preg_split('/\s+/', trim($kelas));
                if (count($parts) < 2) {
                    return;
                }

                $tingkat = $parts[0];              // "VII" / "VIII" / "IX"
                $nomor   = (int) $parts[1];        // 1 / 2 / 3

                if (! isset($kelasMeta[$tingkat])) {
                    $kelasMeta[$tingkat] = [];
                }

                if (! in_array($nomor, $kelasMeta[$tingkat])) {
                    $kelasMeta[$tingkat][] = $nomor;
                }
            });

        // urutkan nomor per tingkat
        foreach ($kelasMeta as $t => $list) {
            sort($kelasMeta[$t]);
        }

        return view('admin.siswa.index', compact('siswa', 'kelasMeta'));
    }

    public function search(Request $request)
    {
        $perPage = $request->integer('per_page', 10); // 👈 sama, ambil dari query

        $query = Siswa::query();

        // SEARCH nama / NIS / kelas
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                ->orWhere('nis', 'like', "%{$search}%")
                ->orWhere('kelas', 'like', "%{$search}%");
            });
        }

        // FILTER TINGKAT / JURUSAN / NOMOR kelas
        if ($request->filled('tingkat') || $request->filled('jurusan') || $request->filled('nomor')) {
            $query->where(function ($q) use ($request) {

                if ($request->filled('tingkat')) {
                    // kelas diawali "X " atau "XI " atau "XII "
                    $q->where('kelas', 'like', $request->tingkat . ' %');
                }

                if ($request->filled('jurusan')) {
                    // ada " IPA " / " IPS " di tengah
                    $q->where('kelas', 'like', '% ' . $request->jurusan . ' %');
                }

                if ($request->filled('nomor')) {
                    // di ujung ada nomor kelas, misal " 3"
                    $q->where('kelas', 'like', '% ' . $request->nomor);
                }
            });
        }

        // FILTER JENIS KELAMIN
        if ($request->filled('jenis_kelamin')) {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }

        $siswa = $query
            ->orderBy('nama_lengkap')
            ->paginate($perPage);

        return view('admin.siswa.partials.table', compact('siswa'))->render();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nis'           => ['required', 'string', 'max:50', 'unique:siswa,nis'],
            'nama_lengkap'  => ['required', 'string', 'max:255'],
            'kelas'         => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date'],
            'alamat'        => ['nullable', 'string'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'no_hp'         => ['nullable', 'string', 'max:30'],
        ], [
            'nis.unique' => 'NISN sudah terdaftar. Gunakan NISN lain.',
        ]);

        // normalisasi sebelum simpan
        $data['nama_lengkap'] = Str::title(Str::lower($data['nama_lengkap']));
        $data['kelas']        = Str::upper($data['kelas'] ?? '');

        try {
            DB::transaction(function () use ($data) {
                $passwordDefault = Carbon::parse($data['tanggal_lahir'])->format('dmy');

                // akun user
                $user = User::create([
                    'name'     => $data['nama_lengkap'],
                    'login_id' => $data['nis'],
                    'role'     => 'siswa',
                    'password' => Hash::make($passwordDefault),
                ]);

                // data siswa
                Siswa::create([
                    'user_id'       => $user->id,
                    'nis'           => $data['nis'],
                    'nama_lengkap'  => $data['nama_lengkap'],
                    'kelas'         => $data['kelas'] ?? null,
                    'tanggal_lahir' => $data['tanggal_lahir'],
                    'alamat'        => $data['alamat'] ?? null,
                    'jenis_kelamin' => $data['jenis_kelamin'],
                    'no_hp'         => $data['no_hp'] ?? null,
                ]);
            });

            return redirect()
                ->route('admin.siswa.index')
                ->with('success', 'Data siswa berhasil ditambahkan.');
        } catch (\Throwable $e) {
            return back()
                ->with('error', 'Terjadi kesalahan saat menyimpan data.')
                ->withInput();
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Siswa $siswa)
    {
        $messages = [
            'nis.required' => 'NISN wajib diisi.',
            'nis.unique'   => 'NISN ini sudah terdaftar. Gunakan NISN lain.',
        ];

        $data = $request->validate([
            'nis'           => ['required', 'string', 'max:50', 'unique:siswa,nis,' . $siswa->id],
            'nama_lengkap'  => ['required', 'string', 'max:255'],
            'kelas'         => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date'],
            'alamat'        => ['nullable', 'string'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'no_hp'         => ['nullable', 'string', 'max:30'],
            'reset_password'=> ['nullable', 'boolean'],   // 👈 tambahkan ini
        ], $messages);

        // normalisasi sebelum simpan
        $data['nama_lengkap'] = Str::title(Str::lower($data['nama_lengkap']));
        $data['kelas']        = Str::upper($data['kelas'] ?? '');

        // flag reset password
        $resetPassword = !empty($data['reset_password']);
        unset($data['reset_password']); // biar ga ikut ke update siswa

        try {
            DB::transaction(function () use ($data, $siswa, $resetPassword) {

                // update siswa
                $siswa->update([
                    'nis'           => $data['nis'],
                    'nama_lengkap'  => $data['nama_lengkap'],
                    'kelas'         => $data['kelas'],
                    'tanggal_lahir' => $data['tanggal_lahir'],
                    'alamat'        => $data['alamat'] ?? null,
                    'jenis_kelamin' => $data['jenis_kelamin'],
                    'no_hp'         => $data['no_hp'] ?? null,
                ]);

                // update user terkait
                if ($siswa->user) {

                    // selalu sinkronkan nama & login_id/username
                    $userUpdate = [
                        'name' => $data['nama_lengkap'],
                        // sesuaikan dengan kolom punyamu: login_id atau username
                        'login_id' => $data['nis'],   // atau 'username' => $data['nis'],
                    ];

                    // kalau admin centang "reset password"
                    if ($resetPassword) {
                        // default: tgl lahir ddmmyy, misal 2007-10-15 -> 151007
                        $defaultPassword = Carbon::parse($data['tanggal_lahir'])->format('dmy');
                        $userUpdate['password'] = Hash::make($defaultPassword);
                    }

                    $siswa->user->update($userUpdate);
                }
            });

            return redirect()
                ->route('admin.siswa.index')
                ->with('success', 'Data siswa berhasil diperbarui.');
        } catch (\Throwable $e) {
            // optional: dd($e->getMessage());
            return redirect()
                ->route('admin.siswa.index')
                ->with('error', 'Terjadi kesalahan saat mengupdate data.');
        }
    }


    public function destroy(Siswa $siswa)
    {
        
        try {
            DB::transaction(function () use ($siswa) {
                // hapus akun user juga
                if ($siswa->user) {
                    $siswa->user->delete();
                }

                $siswa->delete();
            });

            return redirect()
                ->route('admin.siswa.index')
                ->with('success', 'Data siswa berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.siswa.index')
                ->with('error', 'Terjadi kesalahan saat menghapus data.');
        }
    }
}
