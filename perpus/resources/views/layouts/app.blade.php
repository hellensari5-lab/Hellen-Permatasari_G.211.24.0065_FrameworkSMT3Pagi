<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Perpustakaan FTIK USM</title>
    <!-- Tambahkan link CSS atau framework di sini jika ada -->
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; }
        .container { width: 80%; margin: 20px auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); }
        .header { background-color: #007bff; color: white; padding: 15px 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .nav-menu { background-color: #343a40; padding: 10px 0; margin-bottom: 20px; border-radius: 0 0 8px 8px; text-align: center; }
        .nav-menu a { color: white; padding: 10px 15px; text-decoration: none; display: inline-block; }
        .nav-menu a:hover { background-color: #0056b3; }
        .content { padding: 20px; }
        .footer { text-align: center; padding: 10px; margin-top: 20px; border-top: 1px solid #ccc; font-size: 0.8em; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Aplikasi Perpustakaan FTIK USM</h1>
    </div>

    <div class="nav-menu">
        <a href="{{ url('/') }}">Home</a>
        <a href="{{ url('/buku') }}">Kelola Buku</a>
        <a href="{{ url('/anggota') }}">Kelola Anggota</a>
        <a href="{{ url('/pinjam') }}">Transaksi Pinjam</a>
    </div>

    <div class="container">
        <!-- Area ini akan diisi oleh konten dari list_pinjam.blade.php -->
        <div class="content">
            @yield('content')
        </div>
    </div>

    <div class="footer">
        &copy; {{ date('Y') }} FTIK USM. All Rights Reserved.
    </div>

</body>
</html>