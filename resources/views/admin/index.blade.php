<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <style>
        body { font-family:Arial; background:#f1f5f9; margin:0; color:#1e293b; }
        header { background:#111827; color:white; padding:20px 30px; }
        main { padding:30px; }
        .cards { display:grid; grid-template-columns:repeat(auto-fit,minmax(140px,1fr)); gap:15px; }
        .card { background:white; padding:20px; border-radius:10px; }
        table { width:100%; background:white; border-collapse:collapse; margin-top:15px; }
        th,td { padding:12px; border-bottom:1px solid #ddd; text-align:left; }
        button { background:#111827; color:white; padding:10px 15px; border:0; border-radius:6px; cursor:pointer; }
    </style>
</head>
<body>
<header>
    <h2>Dashboard Admin</h2>
    <p>Halo, {{ session('nama') }}</p>
    <form action="/logout" method="POST">
        @csrf
        <button>Logout</button>
    </form>
</header>

<main>
    <h3>Ringkasan Absensi</h3>

    <div class="cards">
        <div class="card"><h2>{{ $jumlahSiswa }}</h2>Jumlah Siswa</div>
        <div class="card"><h2>{{ $hadir }}</h2>Hadir</div>
        <div class="card"><h2>{{ $izin }}</h2>Izin</div>
        <div class="card"><h2>{{ $sakit }}</h2>Sakit</div>
        <div class="card"><h2>{{ $alpa }}</h2>Alpa</div>
    </div>

    <h3>Data Absensi Siswa</h3>
    <table>
        <tr>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Foto</th>
        </tr>
        @forelse($absensis as $a)
        <tr>
            <td>{{ $a->siswa->name ?? '-' }}</td>
            <td>{{ $a->kelas }}</td>
            <td>{{ $a->tanggal }}</td>
            <td>{{ $a->status }}</td>
            <td>
                <a href="{{ asset('foto_absensi/'.$a->foto) }}" target="_blank">Lihat Foto</a>
            </td>
        </tr>
        @empty
        <tr><td colspan="5">Belum ada absensi.</td></tr>
        @endforelse
    </table>

</main>
</body>
</html>
