<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Mahasiswa</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
</head>
<body>
<div class="container">
    <h1>Edit Data Mahasiswa</h1>

    <form action="{{ route('mahasiswa.update', $mahasiswa->npm) }}" method="POST" class="form-card">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="npm">NPM:</label>
            <input type="text" name="npm" id="npm" value="{{ $mahasiswa->npm }}" disabled>
            <small>NPM tidak dapat diubah.</small>
        </div>
        <div class="form-group">
            <label for="name">Nama Lengkap:</label>
            <input type="text" name="name" id="name" value="{{ $mahasiswa->name }}">
        </div>
        <div class="form-group">
            <label for="tgl_lahir">Tanggal Lahir:</label>
            <input type="date" name="tgl_lahir" id="tgl_lahir" value="{{ $mahasiswa->tgl_lahir }}">
        </div>
        <div class="form-group">
            <label for="line">ID Line:</label>
            <input type="text" name="line" id="line" value="{{ $mahasiswa->line }}">
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('mahasiswa.index') }}" class="btn">Batal</a>
    </form>
</div>
</body>
</html>