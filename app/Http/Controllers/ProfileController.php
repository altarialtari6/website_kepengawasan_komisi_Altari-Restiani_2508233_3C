<?php

// namespace App\Http\Controllers;

// use Illuminate\Http\Request;

// class ProfileController extends Controller
// {
//     //
// }

// ini yang diubah
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // Menampilkan halaman Edit Profil & Ubah Password
    public function edit()
    {
        // berhubungan sama routes/web.php
        $user = Auth::user();
        // berhubungan sm resources views edit.blade.php
        return view('profile.edit', compact('user'));
    }

    // Memperbarui biodata & foto profil pengguna yang sedang login
    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'jabatan'     => 'nullable|string|max:100',
            'no_hp'       => 'nullable|string|max:20',
            'foto_profil' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'name.required'     => 'Nama lengkap wajib diisi.',
            'email.required'    => 'Alamat email wajib diisi.',
            'email.email'       => 'Format alamat email tidak valid.',
            'email.unique'      => 'Alamat email sudah digunakan oleh akun lain.',
            'foto_profil.image' => 'File foto profil harus berupa gambar.',
            'foto_profil.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto_profil.max'   => 'Ukuran foto profil maksimal 2 MB.',
        ]);

        // Jika pengguna mengunggah foto profil baru
        // hasFile berhubungan dengan atribut di ../../profile/edit.blade.php 
        // Hapus foto lama dari storage jika ada
        if ($request->hasFile('foto_profil')) { 
            // code simpan file foto baru dngn nama acak di database
            if ($user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
                Storage::disk('public')->delete($user->foto_profil);
            }

            $validated['foto_profil'] = $request->file('foto_profil')->store('profil', 'public');
        }

        $user->update($validated);

        return back()->with('success', 'Data profil berhasil diperbarui.');
    }

    // Memperbarui kata sandi pengguna yang sedang login
    public function updatePassword(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'password'         => 'required|string|min:6|confirmed',
        ], [
            'current_password.required'         => 'Kata sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.required'                 => 'Kata sandi baru wajib diisi.',
            'password.min'                      => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed'                => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Kata sandi berhasil diperbarui.');
    }
}