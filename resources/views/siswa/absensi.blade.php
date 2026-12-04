<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Siswa</title>

    <style>
        * { box-sizing: border-box; }

        body {
            font-family: Arial;
            background: #f5f5f5;
            padding: 20px;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 12px;
            max-width: 650px;
            margin: auto;
        }

        input, select, button {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            margin-bottom: 12px;
        }

        video, #preview {
            width: 100%;
            border-radius: 10px;
            margin-top: 10px;
            background: black;
        }

        #preview { display: none; }

        button, .back {
            background: #111;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            padding: 12px;
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .message {
            color: red;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Absensi Siswa</h2>

    <a href="/dashboard" class="back">Kembali</a>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p class="message">{{ session('error') }}</p>
    @endif

    @if($errors->any())
        <p class="message">{{ $errors->first() }}</p>
    @endif

    <form action="/absensi/simpan" method="POST" id="formAbsensi">
        @csrf

        <label>Nama Siswa</label>
        <input type="text"
            name="nama"
            id="nama"
            value="{{ old('nama', auth()->user()->name) }}"
            placeholder="Masukkan nama lengkap"
            required>

        <label>Kelas</label>
        <input type="text"
            name="kelas"
            id="kelas"
            value="{{ old('kelas') }}"
            placeholder="Contoh: XII RPL"
            required>

        <label>Tanggal</label>
        <input type="date"
            name="tanggal"
            id="tanggal"
            value="{{ old('tanggal', date('Y-m-d')) }}"
            required>

        <label>Status Kehadiran</label>
        <select name="status" id="status" required>
            <option value="">Pilih Status</option>
            <option value="Hadir" {{ old('status') == 'Hadir' ? 'selected' : '' }}>Hadir</option>
            <option value="Izin" {{ old('status') == 'Izin' ? 'selected' : '' }}>Izin</option>
            <option value="Sakit" {{ old('status') == 'Sakit' ? 'selected' : '' }}>Sakit</option>
            <option value="Alpa" {{ old('status') == 'Alpa' ? 'selected' : '' }}>Alpa</option>
        </select>

        <h3>Foto Bukti Absensi</h3>

        <video id="kamera" autoplay playsinline></video>

        <canvas id="canvas" style="display:none"></canvas>

        <img id="preview" alt="Preview foto absensi">

        <button type="button" id="btnFoto" onclick="ambilFoto()">
            Ambil Foto
        </button>

        <p id="statusFoto">Belum mengambil foto.</p>

        <input type="hidden" name="foto" id="foto">

        <button type="submit" id="btnSimpan">
            Simpan Absensi
        </button>

    </form>

</div>

<script>
    const kamera = document.getElementById('kamera');
    const canvas = document.getElementById('canvas');
    const foto = document.getElementById('foto');
    const preview = document.getElementById('preview');
    const form = document.getElementById('formAbsensi');

    // Simpan isian sementara agar tidak hilang saat halaman dimuat ulang
    const fields = ['nama', 'kelas', 'tanggal', 'status'];

    fields.forEach(id => {
        const el = document.getElementById(id);
        const saved = sessionStorage.getItem('absensi_' + id);

        if (saved !== null && !el.value) {
            el.value = saved;
        }

        el.addEventListener('input', simpanIsian);
        el.addEventListener('change', simpanIsian);
    });

    function simpanIsian() {
        fields.forEach(id => {
            sessionStorage.setItem(
                'absensi_' + id,
                document.getElementById(id).value
            );
        });
    }

    // Aktifkan kamera
    navigator.mediaDevices.getUserMedia({
        video: {
            facingMode: 'user',
            width: { ideal: 800 },
            height: { ideal: 600 }
        },
        audio: false
    })
    .then(stream => {
        kamera.srcObject = stream;
    })
    .catch(() => {
        document.getElementById('statusFoto').innerText =
            'Kamera tidak dapat diakses. Periksa izin kamera browser.';
    });

    // Ambil foto tanpa reload halaman
    function ambilFoto() {
        if (!kamera.srcObject || kamera.videoWidth === 0) {
            alert('Kamera belum siap!');
            return;
        }

        const maxWidth = 800;
        const scale = Math.min(1, maxWidth / kamera.videoWidth);

        canvas.width = Math.round(kamera.videoWidth * scale);
        canvas.height = Math.round(kamera.videoHeight * scale);

        const context = canvas.getContext('2d');

        context.drawImage(
            kamera,
            0,
            0,
            canvas.width,
            canvas.height
        );

        foto.value = canvas.toDataURL('image/jpeg', 0.55);

        preview.src = foto.value;
        preview.style.display = 'block';

        document.getElementById('statusFoto').innerText =
            'Foto berhasil diambil!';

        simpanIsian();
    }

    // Periksa sebelum dikirim
    form.addEventListener('submit', function(e) {
        simpanIsian();

        if (!foto.value) {
            e.preventDefault();
            alert('Silakan ambil foto terlebih dahulu!');
            return;
        }

        document.getElementById('btnSimpan').disabled = true;
        document.getElementById('btnSimpan').innerText = 'Menyimpan...';
    });
</script>

</body>
</html>
