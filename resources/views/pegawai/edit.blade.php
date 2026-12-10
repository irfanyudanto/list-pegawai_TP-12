
<!DOCTYPE html>
<html>
<head>
    <title>Edit Pegawai</title>
</head>
<body>

    <h1>Edit Pegawai</h1>

    <form action="{{ route('pegawai.update', $pegawai->id) }}" method="POST">
        @csrf
        @method('PUT')

        <p>
            Nama Pegawai:<br>
            <input type="text" name="nama"
                value="{{ $pegawai->nama }}" required>
        </p>

        <p>
            Posisi:<br>
            <input type="text" name="posisi"
                value="{{ $pegawai->posisi }}" required>
        </p>

        <p>
            Gaji:<br>
            <input type="number" name="gaji"
                value="{{ $pegawai->gaji }}" required>
        </p>

        <button type="submit">Update</button>
    </form>

    <br>
    <a href="{{ route('pegawai.index') }}">Kembali</a>

</body>
</html>
