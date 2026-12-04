
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Absensi</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            color: #1e293b;
        }
        header {
            background: #111827;
            color: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        main { padding: 30px; }
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 15px;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
        }
        .card h2 { margin-bottom: 5px; }
        a, button {
            background: #111827;
            color: white;
            padding: 10px 15px;
            border: 0;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
        }
        .actions { margin: 25px 0; display: flex; gap: 10px; }
        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        @media(max-width: 600px) {
            main { padding: 15px; }
            header { padding: 15px; }
        }
    </style>
</head>
<body>

<header>
    <div>
        <h2>Absensi Siswa</h2>
        <small>Dashboard {{ ucfirst($role) }}</small>
    </div>

    <form action="/logout" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
</header>

<main>
    <h2>Halo, {{ session('nama') }}!</h2>
    <p>Selamat datang di sistem absensi sekolah.</p>

    <div class="cards">
        <div class="card">
            <h2>{{ $jumlahSiswa }}</h2>
            <p>Jumlah Siswa</p>
        </div>
        <div class="card">
            <h2>{{ $hadir }}</h2>
            <p>Hadir</p>
        </div>
        <div class="card">
            <h2>{{ $izin }}</h2>
            <p>Izin</p>
        </div>
        <div class="card">
            <h2>{{ $sakit }}</h2>
            <p>Sakit</p>
        </div>
        <div class="card">
            <h2>{{ $alpa }}</h2>
            <p>Alpa</p>
        </div>
    </div>

    <div class="actions">
        @if($role == 'siswa')
            <a href="/absensi">+ Tambah Absensi</a>
        @endif

        @if(in_array($role, ['admin', 'guru']))
            <a href="/laporan">Lihat Laporan</a>
        @endif
    </div>

    <h3>Data Absensi</h3>

    <table>
        <thead>
            <tr>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Tanggal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($absensis as $absensi)
                <tr>
                    <td>{{ $absensi->siswa->name ?? '-' }}</td>
                    <td>{{ $absensi->kelas }}</td>
                    <td>{{ $absensi->tanggal }}</td>
                    <td>{{ $absensi->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada data absensi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</main>

</body>
</html>
