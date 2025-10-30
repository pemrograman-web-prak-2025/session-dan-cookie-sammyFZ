<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Mahasiswa TI</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
</head>
<body>
<div class="container">
    <h1>Daftar Mahasiswa Teknik Informatika</h1>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary">Tambah Data Mahasiswa</a>

    <table>
        <thead>
            <tr>
                <th>NPM</th>
                <th>Nama</th>
                <th>Tanggal Lahir</th>
                <th>ID Line</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mahasiswa as $mhs)
                <tr>
                    <td>{{ $mhs->npm }}</td>
                    <td>{{ $mhs->name }}</td>
                    <td>{{ $mhs->tgl_lahir }}</td>
                    <td>{{ $mhs->line }}</td>
                    <td class="action-links">
                        <a href="{{ route('mahasiswa.edit', $mhs->npm) }}" class="btn btn-edit">Edit</a>
                        <form action="{{ route('mahasiswa.destroy', $mhs->npm) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Tidak ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</body>
</html>