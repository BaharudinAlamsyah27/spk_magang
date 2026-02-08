<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User; // Pastikan Model User dipanggil

class ProfileController extends Controller
{
    // Tampilkan Form
    public function edit()
    {
        return view('profile.edit');
    }

    // Proses Ganti Password
    public function update(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed', 
        ]);

        // Ambil data user yang sedang login secara eksplisit
        // (Ini cara paling ampuh menghilangkan garis merah)
        $user = User::find(Auth::id());

        // Cek password lama
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama salah!']);
        }

        // Update Password Baru
        $user->password = Hash::make($request->password);
        $user->save(); // Simpan perubahan

        return back()->with('success', 'Password berhasil diperbarui!');
    }
}