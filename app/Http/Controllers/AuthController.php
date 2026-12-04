<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function prosesLogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $identitas = trim($request->username);

        $user = User::where('username', $identitas)
            ->orWhere('email', $identitas)
            ->first();

        if (!$user || !password_verify($request->password, $user->password)) {
            return back()->with('error', 'Username atau password salah.');
        }

        Auth::login($user);
        $request->session()->regenerate();

        if ($user->role == 'siswa') {
            return redirect()->route('siswa.index');
        }

        if ($user->role == 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role == 'guru') {
            return redirect()->route('guru.dashboard');
        }

        Auth::logout();

        return redirect('/login')->with('error', 'Role akun tidak valid.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
