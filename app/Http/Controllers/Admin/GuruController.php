<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->integer('per_page', 10);

        $query = Guru::query();

        // SEARCH nama / NIP / mapel
        if ($request->filled('search')) {
            $search = strtolower($request->search);

            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(nama_lengkap) LIKE ?', ["%{$search}%"])
                ->orWhereRaw('LOWER(nip) LIKE ?', ["%{$search}%"])
                ->orWhereRaw('LOWER(pengampu_mata_pelajaran) LIKE ?', ["%{$search}%"]);
            });
        }


        // FILTER JENIS KELAMIN
        if ($request->filled('jenis_kelamin')) {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }

        $guru = $query
            ->orderBy('nama_lengkap')
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.guru.index', compact('guru'));
    }


    public function search(Request $request)
    {
        $perPage = $request->integer('per_page', 10);

        $query = Guru::query();

        if ($request->filled('search')) {
            $search = strtolower($request->search);

            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(nama_lengkap) LIKE ?', ["%{$search}%"])
                ->orWhereRaw('LOWER(nip) LIKE ?', ["%{$search}%"])
                ->orWhereRaw('LOWER(pengampu_mata_pelajaran) LIKE ?', ["%{$search}%"])
                ->orWhereRaw('LOWER(kelas_yang_diampu) LIKE ?', ["%{$search}%"]);
            });
        }

        if ($request->filled('jenis_kelamin')) {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }

        $guru = $query
            ->orderBy('nama_lengkap')
            ->paginate($perPage);

        return view('admin.guru.partials.table', compact('guru'))->render();
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'nip'                       => ['required', 'string', 'max:50', 'unique:guru,nip'],
            'nama_lengkap'              => ['required', 'string', 'max:255'],
            'tanggal_lahir'             => ['required', 'date'],
            'alamat'                    => ['nullable', 'string'],
            'jenis_kelamin'             => ['required', 'in:L,P'],
            'no_hp'                     => ['nullable', 'string', 'max:30'],
            'pengampu_mata_pelajaran'   => ['required', 'array', 'min:1'],
            'pengampu_mata_pelajaran.*' => ['nullable', 'string', 'max:255'],
            'kelas_yang_diampu'         => ['nullable', 'string', 'max:500'],
        ], [
            'nip.unique' => 'NIP sudah terdaftar. Gunakan NIP lain.',
            'pengampu_mata_pelajaran.required' => 'Minimal satu mata pelajaran harus diisi.',
        ]);

        // normalisasi
        $data['nama_lengkap'] = Str::title(Str::lower($data['nama_lengkap']));
        $data['pengampu_mata_pelajaran'] = collect($data['pengampu_mata_pelajaran'])
            ->filter(fn ($v) => !empty($v))
            ->map(fn ($v) => Str::title(Str::lower($v)))
            ->values()
            ->toArray();

        $data['kelas_yang_diampu'] = collect(explode(',', (string) $data['kelas_yang_diampu']))
        ->map(fn ($v) => trim($v))
        ->filter() // buang yang kosong
        ->map(fn ($v) => Str::upper($v)) // optional: atau pakai Str::title
        ->values()
        ->toArray();
        try {
            DB::transaction(function () use ($data) {
                $passwordDefault = Carbon::parse($data['tanggal_lahir'])->format('dmy');

                // akun user
                $user = User::create([
                    'name'     => $data['nama_lengkap'],
                    'login_id' => $data['nip'],
                    'role'     => 'guru',
                    'password' => Hash::make($passwordDefault),
                ]);

                Guru::create([
                    'user_id'                 => $user->id,
                    'nip'                     => $data['nip'],
                    'nama_lengkap'            => $data['nama_lengkap'],
                    'tanggal_lahir'           => $data['tanggal_lahir'],
                    'alamat'                  => $data['alamat'] ?? null,
                    'jenis_kelamin'           => $data['jenis_kelamin'],
                    'no_hp'                   => $data['no_hp'] ?? null,
                    'pengampu_mata_pelajaran' => $data['pengampu_mata_pelajaran'],
                    'kelas_yang_diampu'       => $data['kelas_yang_diampu'],
                ]);
            });

            return redirect()
                ->route('admin.guru.index')
                ->with('success', 'Data guru berhasil ditambahkan.');
        } catch (\Throwable $e) {
            return back()
                ->with('error', 'Terjadi kesalahan saat menyimpan data.')
                ->withInput();
        }
    }

    public function update(Request $request, Guru $guru)
    {
        $messages = [
            'nip.required' => 'NIP wajib diisi.',
            'nip.unique'   => 'NIP ini sudah terdaftar. Gunakan NIP lain.',
        ];

        $data = $request->validate([
            'nip'                       => ['required', 'string', 'max:50', 'unique:guru,nip,' . $guru->id],
            'nama_lengkap'              => ['required', 'string', 'max:255'],
            'tanggal_lahir'             => ['required', 'date'],
            'alamat'                    => ['nullable', 'string'],
            'jenis_kelamin'             => ['required', 'in:L,P'],
            'no_hp'                     => ['nullable', 'string', 'max:30'],
            'pengampu_mata_pelajaran'   => ['required', 'array', 'min:1'],
            'pengampu_mata_pelajaran.*' => ['nullable', 'string', 'max:255'],
            'kelas_yang_diampu'         => ['nullable', 'string', 'max:500'],
            'reset_password'            => ['nullable', 'boolean'],
        ], $messages);

        $data['nama_lengkap'] = Str::title(Str::lower($data['nama_lengkap']));
        $data['pengampu_mata_pelajaran'] = collect($data['pengampu_mata_pelajaran'])
            ->filter(fn ($v) => !empty($v))
            ->map(fn ($v) => Str::title(Str::lower($v)))
            ->values()
            ->toArray();

        $data['kelas_yang_diampu'] = collect(explode(',', (string) $data['kelas_yang_diampu']))
        ->map(fn ($v) => trim($v))
        ->filter() // buang yang kosong
        ->map(fn ($v) => Str::upper($v)) // optional: atau pakai Str::title
        ->values()
        ->toArray();

        $resetPassword = !empty($data['reset_password']);
        unset($data['reset_password']);

        try {
            DB::transaction(function () use ($data, $guru, $resetPassword) {
                $guru->update([
                    'nip'                     => $data['nip'],
                    'nama_lengkap'            => $data['nama_lengkap'],
                    'tanggal_lahir'           => $data['tanggal_lahir'],
                    'alamat'                  => $data['alamat'] ?? null,
                    'jenis_kelamin'           => $data['jenis_kelamin'],
                    'no_hp'                   => $data['no_hp'] ?? null,
                    'pengampu_mata_pelajaran' => $data['pengampu_mata_pelajaran'],
                    'kelas_yang_diampu'       => $data['kelas_yang_diampu'],
                ]);

                if ($guru->user) {
                    $userUpdate = [
                        'name'     => $data['nama_lengkap'],
                        'login_id' => $data['nip'],
                    ];

                    if ($resetPassword) {
                        $defaultPassword = Carbon::parse($data['tanggal_lahir'])->format('dmy');
                        $userUpdate['password'] = Hash::make($defaultPassword);
                    }

                    $guru->user->update($userUpdate);
                }
            });

            return redirect()
                ->route('admin.guru.index')
                ->with('success', 'Data guru berhasil diperbarui.');
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.guru.index')
                ->with('error', 'Terjadi kesalahan saat mengupdate data.');
        }
    }

    public function destroy(Guru $guru)
    {
        try {
            DB::transaction(function () use ($guru) {
                if ($guru->user) {
                    $guru->user->delete();
                }

                $guru->delete();
            });

            return redirect()
                ->route('admin.guru.index')
                ->with('success', 'Data guru berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.guru.index')
                ->with('error', 'Terjadi kesalahan saat menghapus data.');
        }
    }
}
