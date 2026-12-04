<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;

class AbsensiController extends Controller
{
    // DASHBOARD SISWA
    public function index()
    {
        $absensis = Absensi::where('user_id', auth()->id())
            ->latest('tanggal')
            ->get();

        return view('siswa.index', compact('absensis'));
    }

    // HALAMAN TAMBAH ABSENSI
    public function create()
    {
        return view('siswa.tambah');
    }

    // SIMPAN ABSENSI
    public function simpan(Request $request)
    {
        $request->validate([
            'kelas' => 'required|string|max:100',
            'tanggal' => 'required|date|before_or_equal:today',
            'status' => 'required|in:Hadir,Izin,Sakit,Alpa',
            'foto' => 'required|string',
        ]);

        $user = auth()->user();

        if (Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', $request->tanggal)
            ->exists()) {
            return back()->withInput()
                ->with('error', 'Kamu sudah absen tanggal ini!');
        }

        if (!preg_match(
            '/^data:image\/(jpeg|png);base64,/',
            $request->foto,
            $matches
        )) {
            return back()->withInput()
                ->with('error', 'Foto tidak valid!');
        }

        $gambar = base64_decode(
            substr($request->foto, strpos($request->foto, ',') + 1),
            true
        );

        if (
            $gambar === false ||
            strlen($gambar) > 3 * 1024 * 1024 ||
            @getimagesizefromstring($gambar) === false
        ) {
            return back()->withInput()
                ->with('error', 'Foto tidak valid atau terlalu besar!');
        }

        $ekstensi = $matches[1] === 'jpeg' ? 'jpg' : 'png';

        $folder = public_path('foto_absensi');

        if (!file_exists($folder)) {
            mkdir($folder, 0755, true);
        }

        $namaFoto = uniqid('absensi_') . '.' . $ekstensi;

        if (file_put_contents($folder . '/' . $namaFoto, $gambar) === false) {
            return back()->withInput()
                ->with('error', 'Gagal menyimpan foto!');
        }

        Absensi::create([
            'user_id' => $user->id,
            'kelas' => $request->kelas,
            'tanggal' => $request->tanggal,
            'status' => $request->status,
            'foto' => $namaFoto,
        ]);

        return redirect()->route('siswa.dashboard')
            ->with('success', 'Absensi berhasil disimpan!');
    }

    // HAPUS ABSENSI
    public function hapus($id)
    {
        $absensi = Absensi::where('user_id', auth()->id())
            ->findOrFail($id);

        $path = public_path('foto_absensi/' . $absensi->foto);

        if (file_exists($path)) {
            unlink($path);
        }

        $absensi->delete();

        return redirect()->route('siswa.dashboard')
            ->with('success', 'Absensi berhasil dihapus!');
    }
}
