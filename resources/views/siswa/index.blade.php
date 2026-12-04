<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Siswa</title>

    <style>
        body {
            font-family: Arial;
            background: #f1f5f9;
            margin: 0;
            color: #1e293b;
        }

        header {
            background: #111827;
            color: white;
            padding: 20px 30px;
        }

        main {
            max-width: 900px;
            margin: 30px auto;
            padding: 20px;
        }

        .box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        a, button {
            display: inline-block;
            padding: 10px 15px;
            background: #111827;
            color: white;
            border: 0;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
        }

        a:hover, button:hover {
            background: #374151;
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

        @media(max-width: 600px) {
            main {
                padding: 15px;
            }

            .box {
                overflow-x: auto;
            }

            table {
                min-width: 450px;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>Dashboard Siswa</h2>
    <p>Halo, Siswa</p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
</header>

<main>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p style="color:red">{{ session('error') }}</p>
    @endif

    <div class="box">
        <h3>Informasi Siswa</h3>
        <p>Nama: Siswa</p>
        <p>Kelas: {{ auth()->user()->kelas }}</p>

        <a href="{{ route('siswa.absensi.tambah') }}">
            + Tambah Absensi
        </a>
    </div>

    <div class="box">
        <h3>Riwayat Absensi</h3>

        <table>
            <tr>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Foto</th>
            </tr>

            @forelse($absensis as $a)
                <tr>
                    <td>{{ $a->tanggal }}</td>
                    <td>{{ $a->status }}</td>
                    <td>
                        <a href="{{ asset('foto_absensi/'.$a->foto) }}"
                           target="_blank">Lihat Foto</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Belum ada absensi.</td>
                </tr>
            @endforelse
        </table>
    </div>

</main>

</body>
</html>
