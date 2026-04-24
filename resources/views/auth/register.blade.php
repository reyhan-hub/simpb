<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #4f46e5, #9333ea);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .wrapper {
            width: 900px;
            max-width: 95%;
            height: 520px;
            background: linear-gradient(135deg, #eef2ff, #f8fafc);
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
            display: flex;
            overflow: hidden;
        }

        .left {
            width: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px;
        }

        .left img {
            width: 100%;
            max-width: 320px;
        }

        .right {
            width: 50%;
            padding: 30px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        small {
            text-align: center;
            display: block;
            margin-bottom: 20px;
            color: #666;
        }

        .input-group {
            position: relative;
            margin-bottom: 15px;
        }

        .input-group input {
            width: 100%;
            padding: 12px 40px;
            border-radius: 25px;
            border: 1px solid #ddd;
            outline: none;
        }

        .input-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #888;
        }

        .btn {
            width: 100%;
            padding: 12px;
            border-radius: 25px;
            border: none;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }

        .error {
            background: #ffe4e6;
            color: #b91c1c;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .footer {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }

        .footer a {
            color: #7c3aed;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>

<body>

    <div class="wrapper">

        <!-- LEFT (LOGO) -->
        <div class="left">
            <img src="{{ asset('images/simpeba.png') }}" alt="simpeba">
        </div>

        <!-- RIGHT (FORM) -->
        <div class="right">

            <h2>Sistem Informasi Manajemen Pengadaan Barang</h2>
            <small>Silahkan Daftar Terlebih Dahulu</small>

            @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
                @endforeach
            </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="input-group">
                    <input type="text" name="name" placeholder="Nama Lengkap" required value="{{ old('name') }}">
                    <i class="fa fa-user"></i>
                </div>

                <div class="input-group">
                    <input type="email" name="email" placeholder="Email" required value="{{ old('email') }}">
                    <i class="fa fa-envelope"></i>
                </div>

                <div class="input-group">
                    <input type="password" name="password" placeholder="Password" required>
                    <i class="fa fa-lock"></i>
                </div>

                <div class="input-group">
                    <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required>
                    <i class="fa fa-lock"></i>
                </div>

                <button type="submit" class="btn">Daftar</button>

                <div class="footer">
                    Sudah punya akun?
                    <a href="{{ route('login') }}">Login di sini</a>
                </div>

            </form>

        </div>

    </div>

</body>
</html>