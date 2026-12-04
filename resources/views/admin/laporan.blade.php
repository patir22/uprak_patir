<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Laporan</title>
    <style>
        body { font-family: Arial; background: #f1f5f9; padding: 20px; }
        .container { background: white; padding: 25px; border-radius: 12px; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #111827; color: white; }
        input, select, button { padding: 10px; margin: 5px; }
        button { background: #111827; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>

<div class="container">
    <h2>Kelola Laporan Absensi</h2>

    <a href="/dashboard">Kembali ke Dashboard</a>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p style="color:red">{{ session('error') }}</p>
    @endif

    <h3>Kirim Laporan ke Guru</h3>

    <form action="/laporan/kirim" method="POST">
        @csrf

        <select name="guru_id" required>
            <option value="">Pilih Guru</option>
            @foreach($guru as $g)
                <option value="{{ $g->id }}">{{ $g->name }}</option>
            @endforeach
        </select>

        <button type="submit">Kirim Laporan</button>
    </form>

    <h3>Data Absensi Siswa</h3>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Foto</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporans as $laporan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $laporan->user->name ?? '-' }}</td>
                    <td>{{ $laporan->kelas }}</td>
                    <td>{{ $laporan->tanggal }}</td>
                    <td>{{ $laporan->status }}</td>
                    <td>
                        @if($laporan->foto)
                            <a href="{{ asset('foto_absensi/'.$laporan->foto) }}" target="_blank">Lihat Foto</a>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada data absensi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

</body>
</html>
