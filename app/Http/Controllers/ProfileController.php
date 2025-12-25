<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    // 1. Melihat profil sendiri
    public function show()
    {
        return response()->json([
            'message' => 'Profil user berhasil diambil',
            'user' => Auth::guard('api')->user()
        ]);
    }

    // 2. Mengubah Nama atau Email
    public function update(Request $request)
    {
        /** @var \App\Models\User $user */ // Tambahkan baris ini tepat di atas $user
        $user = Auth::guard('api')->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return response()->json([
            'message' => 'Profil berhasil diperbarui',
            'user' => $user
        ]);
    }

    // 3. Mengubah Password
    public function updatePassword(Request $request)
    {
        /** @var \App\Models\User $user */ // Tambahkan baris ini juga di sini
        $user = Auth::guard('api')->user();

        $request->validate([
            'old_password' => 'required',
            'new_password' => ['required', 'confirmed', Password::min(8)],
        ]);

        // Cek apakah password lama benar
        if (!Hash::check($request->old_password, $user->password)) {
            return response()->json(['error' => 'Password lama salah'], 422);
        }

        // Simpan password baru
        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        return response()->json(['message' => 'Password berhasil diubah']);
    }
}
