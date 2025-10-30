<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}"> 
</head>
<body>
<div class="container">
    <h1>Selamat Datang, {{ Auth::user()->name }}!</h1>
    
    <p>Anda berhasil login dengan email: {{ Auth::user()->email }}</p>
    <hr>
    
    <h3>Menu Navigasi</h3>
    <p>Silakan kelola data mahasiswa dengan mengklik tombol di bawah ini.</p>
    <a href="{{ route('mahasiswa.index') }}" class="btn btn-primary">Kelola Data Mahasiswa</a>

    <br><br>

    <form action="{{ route('logout') }}" method="post" style="margin-top: 20px;">
        @csrf
        <button type="submit" class="btn btn-delete">Logout</button>
    </form>
</div>
</body>
</html>