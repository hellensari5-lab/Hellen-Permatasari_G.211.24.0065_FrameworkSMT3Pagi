<!DOCTYPE html>
<html>
<head>
    <title>Aplikasi Perpustakaan - Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            display: flex;
            flex-direction: column; /* Mengubah menjadi kolom agar h1 dan form bisa di-center bersama */
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 20px;
        }

        p[style="color: red;"] {
            background-color: #fdd;
            border: 1px solid #f00;
            padding: 10px;
            text-align: center;
            margin-bottom: 15px;
            border-radius: 4px;
            color: #c00 !important;
            font-weight: bold;
            max-width: 350px; /* Batasi lebar pesan error agar sama dengan form */
            box-sizing: border-box;
        }

        form {
            background-color: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 350px;
            box-sizing: border-box;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: bold;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background-color: #007bff;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        /* Menghilangkan tag <br> asli dari kode Anda dan menggantikannya dengan margin */
        br {
            display: none;
        }
    </style>
</head>
<body>
    <h1>Silahkan Login</h1>

    @if(session()->has('loginError'))
        <p style="color: red;">{{ session('loginError') }}</p>
    @endif

    {{-- Form akan POST ke rute '/login' yang akan ditangani oleh LoginController --}}
    <form action="{{ url('login') }}" method="post" accept-charset="utf-8">
        @csrf
        
        <label for="username">Username:</label>
        <input type="text" name="username" value="" size="20" required/>
        
        <label for="password">Password:</label>
        <input type="password" name="password" value="" size="20" required/>
        
        <input type="submit" name="btn_simpan" value="Login" />
    </form>
</body>
</html>