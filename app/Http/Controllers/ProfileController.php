<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Admin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman profil.
     */
    public function edit(Request $request): View|RedirectResponse
    {
        $user = $request->user()->loadMissing(['siswa', 'guru', 'admin']);

        $routeRole = $request->route('role'); // segmen pertama URL
        if ($routeRole !== $user->role) {
            // Paksa ke URL yang benar, misal /siswa/profile
            return redirect()->route('profile.edit', ['role' => $user->role]);
        }

        return view('profile.edit', [
            'user'  => $user,
            'siswa' => $user->siswa,
            'guru'  => $user->guru,
            'admin' => $user->admin,
        ]);
    }


    /**
     * Update informasi profil (nama + data role spesifik).
     * - Tidak mengubah role
     * - Tidak mengubah login_id (NIS/NIP/username admin)
     * - Tidak mengubah jabatan admin
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        // Cegah akses /role yang bukan miliknya
        $routeRole = $request->route('role');
        if ($routeRole !== $user->role) {
            abort(403, 'Tidak diizinkan mengakses profil role lain.');
        }

        // Aturan dasar untuk semua role
        $rules = [
            'name' => ['required', 'string', 'max:255'],
        ];

        // ... (bagian rules dan update data tetap sama persis seperti punyamu) ...

        // ==================
        // (kode update yang kamu punya tetap)
        // ==================

        return Redirect::route('profile.edit', ['role' => $user->role])
            ->with('status', 'profile-updated');
    }


    /**
     * Update password user.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $user = $request->user();

        $routeRole = $request->route('role');
        if ($routeRole !== $user->role) {
            abort(403, 'Tidak diizinkan mengakses profil role lain.');
        }

        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', 'min:8'],
        ]);

        $user->password = Hash::make($request->password);
        $user->save();

        return Redirect::route('profile.edit', ['role' => $user->role])
            ->with('status', 'password-updated');
    }


    /**
     * Update foto profil (hanya siswa & guru).
     * Admin tidak boleh punya avatar.
     */
    // public function updateAvatar(Request $request): RedirectResponse
    // {
    //     $user = $request->user();

    //     // Admin tidak boleh punya avatar
    //     if ($user->role === 'admin') {
    //         abort(403, 'Admin tidak menggunakan foto profil.');
    //     }

    //     $request->validate([
    //         'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:512'], // max 500 KB
    //     ]);

    //     $file = $request->file('avatar');

    //     // Simpan ke storage public/avatars
    //     $path = $file->store('avatars', 'public');

    //     // Hapus foto lama kalau ada
    //     if ($user->avatar_path && Storage::disk('public')->exists($user->avatar_path)) {
    //         Storage::disk('public')->delete($user->avatar_path);
    //     }

    //     // Simpan path baru
    //     $user->avatar_path = $path;
    //     $user->save();

    //     return Redirect::route('profile.edit')->with('status', 'avatar-updated');
    // }

    /**
     * Hapus akun user (kalau fitur ini tetap dipakai).
     */
    // public function destroy(Request $request): RedirectResponse
    // {
    //     $request->validateWithBag('userDeletion', [
    //         'password' => ['required', 'current_password'],
    //     ]);

    //     $user = $request->user();

    //     // Optional: hapus avatar juga biar storage bersih
    //     if ($user->avatar_path && Storage::disk('public')->exists($user->avatar_path)) {
    //         Storage::disk('public')->delete($user->avatar_path);
    //     }

    //     Auth::logout();

    //     $user->delete();

    //     $request->session()->invalidate();
    //     $request->session()->regenerateToken();

    //     return Redirect::to('/');
    // }
}
