<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Profil;

class ProfilController extends Controller
{
    // Menampilkan halaman profil admin
    public function edit()
    {
        $user = Auth::user();
        // Cari profil berdasarkan user_id
        $profil = Profil::where('user_id', $user->id)->first();

        return view('admin.profil.edit', compact('user', 'profil'));
    }

    // Update profil admin
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email',
            'password' => 'nullable|string|min:6',
            'no_hp' => 'nullable|string|max:20',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Update tabel users
        $updateDataUser = [
            'name' => $request->nama,
            'email' => $request->email,
        ];

        if ($request->password) {
            $updateDataUser['password'] = bcrypt($request->password);
        }

        User::where('id', $user->id)->update($updateDataUser);

        // Update atau buat data profil berdasarkan user_id
        $profilData = [
            'user_id' => $user->id, // pastikan user_id selalu ada
            'no_hp' => $request->no_hp,
        ];

        $profil = Profil::updateOrCreate(
            ['user_id' => $user->id], // gunakan user_id sebagai kunci
            $profilData
        );

        // Jika upload foto baru
        if ($request->hasFile('foto')) {
            // Simpan di public path (lebih mudah)
            $fotoName = 'profile_' . $user->id . '_' . time() . '.' . $request->foto->getClientOriginalExtension();
            $request->foto->move(public_path('storage/app/public/foto'), $fotoName);
            $profil->update(['foto' => $fotoName]);
        }

        return redirect()->route('admin.dashboard')->with('success', 'Profil berhasil diperbarui!');
    }
}
