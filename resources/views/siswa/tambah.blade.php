<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Absensi</title>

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
            max-width: 650px;
            margin: 30px auto;
            padding: 20px;
        }

        .box {
            background: white;
            padding: 25px;
            border-radius: 10px;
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

        input, select {
            width: 100%;
            padding: 12px;
            margin: 8px 0 18px;
            box-sizing: border-box;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }

        video, #preview {
            width: 100%;
            border-radius: 8px;
            margin: 10px 0;
            background: #111827;
        }

        .error {
            color: red;
        }

        @media(max-width: 600px) {
            main {
                padding: 15px;
            }

            .box {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>Tambah Absensi</h2>
    <p>Form pengisian absensi siswa</p>
</header>

<main>
    <div class="box">

        <a href="{{ route('siswa.index') }}">Kembali</a>

        <h3>Form Absensi Siswa</h3>

        @if ($errors->any())
            <p class="error">{{ $errors->first() }}</p>
        @endif

        @if (session('error'))
            <p class="error">{{ session('error') }}</p>
        @endif

        <form action="{{ route('absensi.simpan') }}" method="POST">
            @csrf

            <label>Nama Siswa</label>
            <input type="text" value="Siswa" readonly>

            <label>Kelas</label>
            <input
                type="text"
                name="kelas"
                value="{{ old('kelas', auth()->user()->kelas) }}"
                required
            >

            <label>Tanggal</label>
            <input
                type="date"
                name="tanggal"
                value="{{ old('tanggal', date('Y-m-d')) }}"
                max="{{ date('Y-m-d') }}"
                required
            >

            <label>Status Kehadiran</label>
            <select name="status" required>
                <option value="">Pilih Status</option>
                <option value="Hadir">Hadir</option>
                <option value="Izin">Izin</option>
                <option value="Sakit">Sakit</option>
                <option value="Alpa">Alpa</option>
            </select>

            <h4>Foto Bukti Absensi</h4>

            <video id="kamera" autoplay playsinline></video>

            <button type="button" id="ambil">
                Ambil Foto
            </button>

            <canvas id="canvas" hidden></canvas>

            <img id="preview" hidden>

            <input type="hidden" name="foto" id="foto">

            <p id="pesan"></p>

            <button type="submit" style="width:100%; margin-top:15px">
                Kirim Absensi
            </button>
        </form>

    </div>
</main>

<script>
    const kamera = document.getElementById('kamera');
    const canvas = document.getElementById('canvas');
    const preview = document.getElementById('preview');
    const foto = document.getElementById('foto');
    const pesan = document.getElementById('pesan');

    async function mulaiKamera() {
        try {
            const stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: 'user' },
                audio: false
            });

            kamera.srcObject = stream;

        } catch (error) {
            pesan.textContent = 'Kamera tidak dapat diakses. Izinkan akses kamera pada browser.';
            pesan.style.color = 'red';
        }
    }

    mulaiKamera();

    document.getElementById('ambil').addEventListener('click', function () {
        if (!kamera.videoWidth) {
            pesan.textContent = 'Kamera belum siap!';
            pesan.style.color = 'red';
            return;
        }

        canvas.width = kamera.videoWidth;
        canvas.height = kamera.videoHeight;

        canvas.getContext('2d').drawImage(
            kamera, 0, 0, canvas.width, canvas.height
        );

        const hasil = canvas.toDataURL('image/jpeg', 0.7);

        foto.value = hasil;
        preview.src = hasil;
        preview.hidden = false;

        pesan.textContent = 'Foto berhasil diambil!';
        pesan.style.color = 'green';
    });

    document.querySelector('form').addEventListener('submit', function(e) {
        if (!foto.value) {
            e.preventDefault();
            pesan.textContent = 'Silakan ambil foto terlebih dahulu!';
            pesan.style.color = 'red';
        }
    });
</script>

</body>
</html>
