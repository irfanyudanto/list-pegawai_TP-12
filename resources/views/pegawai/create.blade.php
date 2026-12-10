<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pegawai</title>
</head>
<body>

    <h1>Tambah Pegawai</h1>

    <form action="{{ route('pegawai.store') }}" method="POST">
        @csrf

        <label>Nama Pegawai:</label><br>
        <input type="text" name="nama" required>
        <br><br>

        <label>Posisi:</label><br>
        <input type="text" name="posisi" required>
        <br><br>

        <label>Gaji:</label><br>
        <input type="number" name="gaji" required>
        <br><br>

        <button type="submit">Simpan</button>
    </form>

    <br>
    <a href="{{ route('pegawai.index') }}">Kembali</a>

</body>
</html>