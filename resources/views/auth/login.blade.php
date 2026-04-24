<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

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

        .login-wrapper {
            width: 900px;
            max-width: 95%;
            height: 520px;
            background: linear-gradient(135deg, #eef2ff, #f8fafc);
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
            display: flex;
            overflow: hidden;
            backdrop-filter: blur(10px);
        }

        .left {
            width: 50%;
            background: transparent;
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
            padding: 40px 30px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .right h2 {
            font-size: 26px;
            color: #333;
            text-align: center;
            margin-bottom: 8px;
        }

        .right small {
            font-size: 14px;
            color: #666;
            text-align: center;
            margin-bottom: 25px;
        }

        .input-group {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group input {
            width: 100%;
            padding: 14px 45px 14px 15px;
            border: 1px solid #ddd;
            border-radius: 30px;
            font-size: 15px;
            outline: none;
            transition: 0.3s;
            background: #f9fafb;
        }

        .input-group input:focus {
            border-color: #7c3aed;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.15);
        }

        .input-group i {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #888;
        }

        .btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 30px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 25px rgba(99, 102, 241, 0.4);
        }

        .register {
            text-align: center;
            font-size: 14px;
            margin-top: 20px;
        }

        .register a {
            color: #7c3aed;
            text-decoration: none;
            font-weight: 600;
        }

        .register a:hover {
            text-decoration: underline;
        }

        .error-message {
            background: #ffe4e6;
            border: 1px solid #fda4af;
            color: #b91c1c;
            font-size: 14px;
            padding: 10px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <div class="login-wrapper">

        <div class="left">
            <img src="{{ asset('images/simpeba.png') }}" alt="simpeba">
        </div>

        <div class="right">
            <h2>Sistem Informasi Manajemen Pengadaan Barang</h2>
            <small>Silahkan login untuk melanjutkan</small>

            @if(session('error'))
                <div class="error-message">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="error-message">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="input-group">
                    <input type="email" name="email" placeholder="Email" required value="{{ old('email') }}">
                    <i class="fa fa-envelope"></i>
                </div>

                <div class="input-group">
                    <input type="password" name="password" placeholder="Password" required>
                    <i class="fa fa-lock"></i>
                </div>

                <button type="submit" class="btn">Login</button>

                <div class="register">
                    Belum punya akun?
                    <a href="{{ route('register') }}">Daftar di sini</a>
                </div>
            </form>
        </div>

    </div>
</body>
</html>