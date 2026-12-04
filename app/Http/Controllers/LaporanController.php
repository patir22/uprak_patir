<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Absensi;
use App\Models\LaporanAbsensi;

class LaporanController extends Controller
{
    // HALAMAN LAPORAN ADMIN
    public function index()
    {
        $laporans = Absensi::with('user')
            ->latest('tanggal')
            ->get();

        $guru = User::where('role', 'guru')->get();

        $jumlahSiswa = User::where('role', 'siswa')->count();
        $jumlahGuru = User::where('role', 'guru')->count();
        $jumlahAbsensi = Absensi::count();

        return view('admin.laporan', compact(
            'laporans',
            'guru',
            'jumlahSiswa',
            'jumlahGuru',
            'jumlahAbsensi'
        ));
    }

    // MENGIRIM LAPORAN KE GURU
    public function kirim(Request $request)
    {
        $request->validate([
            'guru_id' => 'required|exists:users,id'
        ]);

        $guru = User::where('id', $request->guru_id)
            ->where('role', 'guru')
            ->first();

        if (!$guru) {
            return back()->with('error', 'Pengguna bukan guru!');
        }

        LaporanAbsensi::create([
            'admin_id' => auth()->id(),
            'guru_id' => $guru->id,
            'tanggal_pengiriman' => now()->toDateString()
        ]);

        return back()->with('success', 'Laporan berhasil dikirim!');
    }

    // HALAMAN GURU
    public function guru()
    {
        $laporans = LaporanAbsensi::with('admin')
            ->where('guru_id', auth()->id())
            ->latest()
            ->get();

        $absensis = Absensi::with('user')
            ->latest('tanggal')
            ->get();

        $jumlahSiswa = User::where('role', 'siswa')->count();
        $jumlahAbsensi = Absensi::count();

        return view('guru.index', compact(
            'laporans',
            'absensis',
            'jumlahSiswa',
            'jumlahAbsensi'
        ));
    }
}
