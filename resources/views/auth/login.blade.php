<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Tronix</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* ==============================
           BACKGROUND HALAMAN
           ============================== */

        body {
            min-height: 100vh;

            font-family: Arial, Helvetica, sans-serif;

            background: #eef3f5;

            display: flex;
            justify-content: center;
            align-items: center;

            position: relative;

            overflow: hidden;
        }

        /*
        Logo TRX sebagai background.
        Dibuat redup menggunakan opacity.
        */

        body::before {
            content: "";

            position: fixed;

            top: 50%;
            left: 50%;

            width: 700px;
            height: 700px;

            transform: translate(-50%, -50%);

            background-image:
                url("{{ asset('images/trx-logo.jpg') }}");

            background-repeat: no-repeat;

            background-position: center;

            background-size: contain;

            opacity: 0.07;

            filter: grayscale(100%);

            z-index: 0;

            pointer-events: none;
        }


        /* ==============================
           LOGIN CONTAINER
           ============================== */

        .login-container {
            width: 100%;

            max-width: 430px;

            background: rgba(255, 255, 255, 0.97);

            padding: 40px 45px;

            border-radius: 16px;

            border: 1px solid #d9e1e5;

            box-shadow:
                0 15px 40px rgba(0, 0, 0, 0.12);

            text-align: center;

            position: relative;

            z-index: 1;
        }


        /* ==============================
           LOGO LOGIN
           ============================== */

        .logo {
            width: 180px;

            height: auto;

            display: block;

            margin: 0 auto 25px auto;

            object-fit: contain;
        }


        /* ==============================
           JUDUL
           ============================== */

        .login-title {
            color: #111111;

            font-size: 28px;

            font-weight: 700;

            margin-bottom: 8px;
        }


        .login-subtitle {
            color: #777777;

            font-size: 14px;

            margin-bottom: 28px;
        }


        /* ==============================
           FORM
           ============================== */

        .form-group {
            text-align: left;

            margin-bottom: 18px;
        }


        .form-group label {
            display: block;

            margin-bottom: 7px;

            color: #222222;

            font-size: 14px;

            font-weight: 600;
        }


        .form-group input {
            width: 100%;

            height: 48px;

            padding: 0 15px;

            border: 1px solid #cfd8dc;

            border-radius: 8px;

            outline: none;

            font-size: 15px;

            background: #ffffff;

            transition: 0.2s;
        }


        .form-group input:focus {
            border-color: #1684a8;

            box-shadow:
                0 0 0 3px rgba(22, 132, 168, 0.12);
        }


        /* ==============================
           TOMBOL LOGIN
           ============================== */

        .login-button {
            width: 100%;

            height: 48px;

            border: none;

            border-radius: 8px;

            background: #087fa3;

            color: white;

            font-size: 16px;

            font-weight: 700;

            cursor: pointer;

            transition: 0.2s;

            margin-top: 5px;
        }


        .login-button:hover {
            background: #066b89;

            transform: translateY(-1px);
        }


        /* ==============================
           FOOTER
           ============================== */

        .footer {
            margin-top: 25px;

            font-size: 12px;

            color: #999999;

            line-height: 1.5;
        }


        /* ==============================
           ERROR LOGIN
           ============================== */

        .error-message {
            background: #ffe5e5;

            color: #c62828;

            padding: 10px;

            border-radius: 7px;

            margin-bottom: 18px;

            font-size: 13px;

            text-align: left;
        }


        /* ==============================
           RESPONSIVE
           ============================== */

        @media (max-width: 500px) {

            .login-container {
                width: calc(100% - 30px);

                padding: 30px 25px;
            }


            .logo {
                width: 150px;
            }


            .login-title {
                font-size: 24px;
            }


            body::before {
                width: 450px;
                height: 450px;
            }
        }

    </style>
</head>


<body>


<div class="login-container">

    {{-- LOGO TRX --}}
    <img
        src="{{ asset('images/trx-logo.jpg') }}"
        alt="Logo TRX"
        class="logo"
    >


    <h1 class="login-title">
        Login ke Akun
    </h1>


    <p class="login-subtitle">
        Masukkan email dan password Anda
    </p>


    {{-- ERROR LOGIN --}}
    @if($errors->any())

        <div class="error-message">

            {{ $errors->first() }}

        </div>

    @endif


    {{-- FORM LOGIN --}}
    <form
        action="{{ route('login.process') }}"
        method="POST"
    >

        @csrf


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


        <button
            type="submit"
            class="login-button"
        >
            LOGIN
        </button>

    </form>


    {{-- FOOTER --}}
    <div class="footer">

        TRX · Tronix Product Catalog<br>

        © {{ date('Y') }} Tronix

    </div>


</div>


</body>
</html>