<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Absensi;

class AdminController extends Controller
{
    public function index()
    {
        $jumlahSiswa = User::where('role', 'siswa')->count();
        $jumlahGuru = User::where('role', 'guru')->count();

        $hadir = Absensi::where('status', 'Hadir')->count();
        $izin = Absensi::where('status', 'Izin')->count();
        $sakit = Absensi::where('status', 'Sakit')->count();
        $alpa = Absensi::where('status', 'Alpa')->count();

        $absensis = Absensi::with('siswa')
            ->latest('tanggal')
            ->get();

        return view('admin.index', compact(
            'jumlahSiswa',
            'jumlahGuru',
            'hadir',
            'izin',
            'sakit',
            'alpa',
            'absensis'
        ));
    }
}