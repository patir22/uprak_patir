<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Absensi;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->role == 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if (auth()->user()->role == 'guru') {
            return redirect()->route('guru.dashboard');
        }

        return redirect()->route('siswa.index');
    }

    public function admin()
    {
        $role = 'admin';
        $jumlahSiswa = User::where('role', 'siswa')->count();
        $absensis = Absensi::latest('tanggal')->get();

        $hadir = Absensi::where('status', 'Hadir')->count();
        $izin = Absensi::where('status', 'Izin')->count();
        $sakit = Absensi::where('status', 'Sakit')->count();
        $alpa = Absensi::where('status', 'Alpa')->count();

        return view('admin.index', compact(
            'role', 'jumlahSiswa', 'absensis',
            'hadir', 'izin', 'sakit', 'alpa'
        ));
    }

    public function guru()
    {
        $role = 'guru';
        $jumlahSiswa = User::where('role', 'siswa')->count();
        $absensis = Absensi::latest('tanggal')->get();

        $hadir = Absensi::where('status', 'Hadir')->count();
        $izin = Absensi::where('status', 'Izin')->count();
        $sakit = Absensi::where('status', 'Sakit')->count();
        $alpa = Absensi::where('status', 'Alpa')->count();

        return view('guru.dashboard', compact(
            'role', 'jumlahSiswa', 'absensis',
            'hadir', 'izin', 'sakit', 'alpa'
        ));
    }
}
