<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Aplikasi Perpustakaan</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            color: #333;
            line-height: 1.6;
            margin: 0;
            padding: 0;
        }
        .dashboard-header {
            background-color: #ffffff;
            padding: 20px 50px;
            border-bottom: 3px solid #007bff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        h1 {
            color: #007bff;
            font-size: 28px;
            margin: 0;
        }
        .user-info-container {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .user-info-container p {
            margin: 0;
            font-weight: 600;
            color: #555;
            font-size: 14px;
        }
        .logout-button a {
            text-decoration: none;
            background-color: #dc3545;
            color: white;
            padding: 8px 15px;
            border-radius: 4px;
            transition: background-color 0.3s ease;
            font-weight: bold;
        }
        .logout-button a:hover {
            background-color: #c82333;
        }
        hr {
            border: 0;
            height: 1px;
            background-image: linear-gradient(to right, rgba(0, 0, 0, 0), rgba(0, 0, 0, 0.1), rgba(0, 0, 0, 0));
            margin: 20px 50px;
        }
        .main-content {
            padding: 20px 50px;
        }
        h2 {
            color: #007bff;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
            margin-top: 30px;
        }
        ul {
            list-style: none;
            padding: 0;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        li {
            background-color: #ffffff;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s, box-shadow 0.2s;
            overflow: hidden;
        }
        li:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        li a {
            text-decoration: none;
            color: #333;
            display: block;
            padding: 20px;
            font-weight: bold;
            font-size: 16px;
            text-align: center;
            transition: color 0.3s ease;
        }
        li a:hover {
            color: #007bff;
        }
        li:nth-child(1) a::before { content: '📖 '; }
        li:nth-child(2) a::before { content: '👥 '; }
        li:nth-child(3) a::before { content: '🔄 '; }
    </style>
</head>
<body>

    <div class="dashboard-header">
        <h1>Selamat Datang di Dashboard Perpustakaan</h1>

        @auth
            <div class="user-info-container">

                {{-- TOMBOL LOGOUT --}}
                <div class="logout-button">
                    <a href="{{ route('logout') }}"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Logout
                    </a>
                </div>
            </div>

            {{-- FORM LOGOUT (POST) --}}
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                @csrf
            </form>
        @endauth
    </div>

    <hr>

    <div class="main-content">
        <h2>Menu Utama</h2>

        <ul>
            <li><a href="{{ url('buku') }}">Kelola Data Buku</a></li>
            <li><a href="{{ url('anggota') }}">Kelola Data Anggota</a></li>
            <li><a href="{{ url('pinjam') }}">Kelola Transaksi Pinjam</a></li>
        </ul>
    </div>

</body>
</html>