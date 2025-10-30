<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Mahasiswa</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
</head>
<body>
<div class="container">
    <h1>Tambah Data Mahasiswa Baru</h1>

    @if ($errors->any())
        <div class="alert-danger">
            <strong>Whoops!</strong> Ada masalah dengan input Anda.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('mahasiswa.store') }}" method="POST" class="form-card">
        @csrf
        <div class="form-group">
            <label for="npm">NPM:</label>
            <input type="text" name="npm" id="npm">
        </div>
        <div class="form-group">
            <label for="name">Nama Lengkap:</label>
            <input type="text" name="name" id="name">
        </div>
        <div class="form-group">
            <label for="tgl_lahir">Tanggal Lahir:</label>
            <input type="date" name="tgl_lahir" id="tgl_lahir">
        </div>
        <div class="form-group">
            <label for="line">ID Line:</label>
            <input type="text" name="line" id="line">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('mahasiswa.index') }}" class="btn">Batal</a>
    </form>
</div>
</body>
</html>