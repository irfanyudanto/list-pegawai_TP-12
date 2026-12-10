<!DOCTYPE html>
<html>
<head>
    <title>Daftar Pegawai</title>
</head>
<body>

    <h1>Daftar Pegawai</h1>
    <p>Selamat datang di aplikasi List Pegawai.</p>

    <table border="1" cellpadding="10">
        <tr>
            <th>No</th>
            <th>Nama Pegawai</th>
            <th>Jabatan</th>
        </tr>

        @foreach ($pegawais as $pegawai)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $pegawai->nama_pegawai }}</td>
            <td>{{ $pegawai->jabatan }}</td>
        </tr>
        @endforeach

    </table>

</body>
</html>
