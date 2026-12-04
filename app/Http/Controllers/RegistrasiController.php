<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RegistrasiController extends Controller
{
    public function index()
    {
        return view('auth.register');
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'kelas' => 'required|string|max:100',
            'password' => 'required|string|min:8|confirmed',
        ]);

        do {
            $kode = 'STD-' . Str::upper(Str::random(6));
        } while (User::where('student_code', $kode)->exists());

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'kelas' => $request->kelas,
            'password' => Hash::make($request->password),
            'role' => 'siswa',
            'student_code' => $kode,
        ]);

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil! Kode siswa kamu: ' . $kode);
    }
}
