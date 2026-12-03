<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register - Tronix</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f7f9;

            display: flex;
            justify-content: center;
            align-items: center;
        }

        .register-container {
            width: 100%;
            max-width: 430px;

            background: white;

            padding: 40px 45px;

            border-radius: 16px;

            border: 1px solid #d9e1e5;

            box-shadow:
                0 10px 30px rgba(0, 0, 0, 0.08);

            text-align: center;
        }

        .logo {
            width: 180px;

            display: block;

            margin: 0 auto 25px auto;
        }

        .register-title {
            font-size: 28px;

            font-weight: 700;

            color: #111;

            margin-bottom: 8px;
        }

        .register-subtitle {
            font-size: 14px;

            color: #777;

            margin-bottom: 28px;
        }

        .form-group {
            text-align: left;

            margin-bottom: 18px;
        }

        .form-group label {
            display: block;

            margin-bottom: 7px;

            font-size: 14px;

            font-weight: 600;

            color: #222;
        }

        .form-group input {
            width: 100%;

            height: 48px;

            padding: 0 15px;

            border: 1px solid #cfd8dc;

            border-radius: 8px;

            font-size: 15px;

            outline: none;
        }

        .form-group input:focus {
            border-color: #087fa3;

            box-shadow:
                0 0 0 3px rgba(8, 127, 163, 0.12);
        }

        .register-button {
            width: 100%;

            height: 48px;

            border: none;

            border-radius: 8px;

            background: #087fa3;

            color: white;

            font-size: 16px;

            font-weight: 700;

            cursor: pointer;

            margin-top: 5px;
        }

        .register-button:hover {
            background: #066b89;
        }

        .login-link {
            margin-top: 22px;

            font-size: 14px;

            color: #777;
        }

        .login-link a {
            color: #087fa3;

            font-weight: 700;

            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .footer {
            margin-top: 25px;

            font-size: 12px;

            color: #999;
        }

        .error-message {
            background: #ffe5e5;

            color: #c62828;

            padding: 10px;

            border-radius: 7px;

            margin-bottom: 18px;

            font-size: 13px;

            text-align: left;
        }

        @media (max-width: 500px) {

            .register-container {
                width: calc(100% - 30px);

                padding: 30px 25px;
            }

            .logo {
                width: 150px;
            }
        }
    </style>
</head>

<body>

<div class="register-container">

    {{-- LOGO TRX --}}
    <img
        src="{{ asset('images/trx-logo.jpg.') }}"
        alt="Logo TRX"
        class="logo"
    >

    <h1 class="register-title">
        Buat Akun
    </h1>

    <p class="register-subtitle">
        Daftarkan akun Tronix Anda
    </p>


    {{-- ERROR --}}
    @if($errors->any())

        <div class="error-message">

            {{ $errors->first() }}

        </div>

    @endif


    <form
        action="{{ route('register.process') }}"
        method="POST"
    >

        @csrf


        <div class="form-group">

            <label for="name">
                Nama
            </label>

            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                placeholder="Masukkan nama"
                required
            >

        </div>


        <div class="form-group">

            <label for="email">
                E-mail
            </label>

            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Masukkan email"
                required
            >

        </div>


        <div class="form-group">

            <label for="password">
                Password
            </label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Masukkan password"
                required
            >

        </div>


        <div class="form-group">

            <label for="password_confirmation">
                Konfirmasi Password
            </label>

            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="Ulangi password"
                required
            >

        </div>


        <button
            type="submit"
            class="register-button"
        >
            DAFTAR
        </button>

    </form>


    <div class="login-link">

        Sudah memiliki akun?

        <a href="{{ route('login') }}">
            Login sekarang
        </a>

    </div>


    <div class="footer">

        TRX · Tronix Product Catalog<br>

        © {{ date('Y') }} Tronix

    </div>

</div>

</body>
</html>