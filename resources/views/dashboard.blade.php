<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h1>Selamat Datang, {{ Auth::user()->name }}!</h1>
    <p>Anda berhasil login ke sistem perpustakaan.</p>
    
    <p>
    <a href="{{ route('buku.index') }}">Lihat & Kelola Katalog Buku</a>
    </p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>