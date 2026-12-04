<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Guru</title>
    <style>
        body {
            font-family: Arial;
            background: #f1f5f9;
            margin: 0;
        }

        header {
            background: #111827;
            color: white;
            padding: 20px 30px;
        }

        main {
            padding: 30px;
        }

        .box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td, th {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        button {
            background: #111827;
            color: white;
            padding: 10px;
            border: 0;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<header>
    <h2>Dashboard Guru</h2>
    <p>Selamat datang, {{ auth()->user()->name }}</p>

    <form action="/logout" method="POST">
        @csrf
        <button>Logout</button>
    </form>
</header>

<main>

    <div class="box">
        <h3>Laporan dari Admin</h3>

        <table>
            <tr>
                <th>No</th>
                <th>Admin</th>
                <th>Tanggal Pengiriman</th>
            </tr>

            @forelse($laporans as $laporan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $laporan->admin->name ?? '-' }}</td>
                    <td>{{ $laporan->tanggal_pengiriman }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Belum ada laporan.</td>
                </tr>
            @endforelse
        </table>
    </div>

    <div class="box">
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
                        <a href="{{ asset('foto_absensi/'.$a->foto) }}"
                           target="_blank">Lihat Foto</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada data absensi.</td>
                </tr>
            @endforelse
        </table>
    </div>

</main>
</body>
</html>