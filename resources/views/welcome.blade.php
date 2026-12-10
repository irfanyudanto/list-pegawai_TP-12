<!DOCTYPE html>
<html>
<head>
    <title>Daftar Pegawai</title>
</head>
<body>

    <h1>Daftar Pegawai</h1>
    <p>Selamat datang di aplikasi List Pegawai.</p>

    <a href="{{ route('pegawai.create') }}">Tambah Pegawai</a>

    <br><br>

    <table border="1" cellpadding="10">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Posisi</th>
            <th>Gaji</th>
            <th>Aksi</th>
        </tr>

        @foreach ($pegawais as $index => $pegawai)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $pegawai->nama }}</td>
            <td>{{ $pegawai->posisi }}</td>
            <td>Rp {{ number_format($pegawai->gaji, 0, ',', '.') }}</td>
            <td>
                <a href="{{ route('pegawai.edit', $pegawai->id) }}">Edit</a>

                <form action="{{ route('pegawai.destroy', $pegawai->id) }}"
                      method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            onclick="return confirm('Yakin ingin menghapus data?')">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>

</body>
</html>
