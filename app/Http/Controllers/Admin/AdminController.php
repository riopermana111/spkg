<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        $admins = Admin::with('user')
            ->latest()
            ->paginate(10);

        return view('admin.index', compact('admins'));
    }

    private function generateAdminLoginId(): string
    {
        $prefix = 'ADM';

        // ambil login_id terakhir untuk role admin yang diawali ADM
        $lastLoginId = User::where('role', 'admin')
            ->where('login_id', 'like', $prefix.'%')
            ->orderBy('login_id', 'desc')
            ->value('login_id');

        if (! $lastLoginId) {
            $nextNumber = 1; // kalau belum ada sama sekali
        } else {
            // ambil hanya angka dari login_id, misal ADM007 -> 7
            $number = (int) preg_replace('/\D/', '', $lastLoginId);
            $nextNumber = $number + 1;
        }

        // generate sampai ketemu yang belum dipakai (jaga-jaga biar nggak duplikat)
        do {
            $loginId = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT); // ADM001, ADM002, dst
            $exists  = User::where('login_id', $loginId)->exists();
            if ($exists) {
                $nextNumber++;
            }
        } while ($exists);

        return $loginId;
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_lengkap'  => ['required', 'string', 'max:255'],
            'jabatan'       => ['nullable', 'string', 'max:255'],
            'password'      => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // buat login_id otomatis: ADM001, ADM002, ...
        $loginId = $this->generateAdminLoginId();

        // Buat user
        $user = User::create([
            'login_id' => $loginId,
            'name'     => $data['nama_lengkap'],
            'password' => Hash::make($data['password']),
            'role'     => 'admin', // sesuaikan kalau pakai enum
        ]);

        // Buat profil admin
        Admin::create([
            'user_id'      => $user->id,
            'nama_lengkap' => $data['nama_lengkap'],
            'jabatan'      => $data['jabatan'] ?? null,
        ]);

        return redirect()
            ->route('admin.index')
            ->with('success', 'Admin baru berhasil dibuat.');
    }


    public function update(Request $request, Admin $admin)
    {
        $data = $request->validate([
            'login_id'      => ['required', 'string', 'max:255', 'unique:users,login_id,' . $admin->user_id],
            'nama_lengkap'  => ['required', 'string', 'max:255'],
            'jabatan'       => ['nullable', 'string', 'max:255'],
        ]);

        // Update user login_id + name
        $admin->user->update([
            'login_id' => $data['login_id'],
            'name'     => $data['nama_lengkap'],
        ]);

        // Update tabel admin
        $admin->update([
            'nama_lengkap' => $data['nama_lengkap'],
            'jabatan'      => $data['jabatan'],
        ]);

        return redirect()->route('admin.index')->with('success', 'Data admin berhasil diperbarui.');
    }


    public function destroy(Admin $admin)
    {
        // Hapus user → otomatis hapus admin karena cascadeOnDelete
        $admin->user->delete();

        return redirect()->route('admin.index')->with('success', 'Admin berhasil dihapus.');
    }
}
