@extends('layouts.app')

@section('title', 'Profil Admin - Tronix')

@section('content')

<header class="navbar">

    <div class="brand">

        <div class="brand-logo">
            <img
                src="{{ asset('images/trx-logo.jpg') }}"
                alt="Logo TRX"
            >
        </div>

        <div class="brand-info">

            <div class="brand-name">
                Tronix
            </div>

            <div class="brand-subtitle">
                Admin
            </div>

        </div>

    </div>

    <a
        href="{{ route('admin.products.index') }}"
        class="nav-button"
    >
        Kembali
    </a>

</header>


<div class="profile-container">

    {{-- =========================================
         HEADER PROFIL
         ========================================= --}}

    <div class="page-header">

        <h1>
            Profil Admin
        </h1>

        <p class="subtitle">
            Kelola informasi akun Tronix Anda
        </p>

    </div>


    {{-- =========================================
         PESAN SUKSES PROFIL
         ========================================= --}}

    @if(session('success'))

        <div class="success-message">

            <span class="message-icon">

                <svg
                    width="18"
                    height="18"
                    viewBox="0 0 24 24"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <path
                        d="M5 12.5L9.5 17L19 7"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />
                </svg>

            </span>

            <span>
                {{ session('success') }}
            </span>

        </div>

    @endif


    {{-- =========================================
         PESAN SUKSES PASSWORD
         ========================================= --}}

    @if(session('success_password'))

        <div class="success-message">

            <span class="message-icon">

                <svg
                    width="18"
                    height="18"
                    viewBox="0 0 24 24"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <path
                        d="M5 12.5L9.5 17L19 7"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />
                </svg>

            </span>

            <span>
                {{ session('success_password') }}
            </span>

        </div>

    @endif


    {{-- =========================================
         PESAN ERROR
         ========================================= --}}

    @if($errors->any())

        <div class="error-message">

            <div class="error-title">
                Terjadi kesalahan
            </div>

            @foreach($errors->all() as $error)

                <div class="error-item">
                    {{ $error }}
                </div>

            @endforeach

        </div>

    @endif


    {{-- =========================================
         FOTO PROFIL
         ========================================= --}}

    <div class="profile-photo-section">

        <div class="profile-photo-preview">

            @if($user->profile_photo)

                <img
                    id="profilePreview"
                    src="{{ asset('storage/' . $user->profile_photo) }}"
                    alt="Foto Profil"
                >

                <div
                    id="profileDefault"
                    class="profile-photo-default"
                    style="display: none;"
                >
                    {{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}
                </div>

            @else

                <div
                    id="profileDefault"
                    class="profile-photo-default"
                >
                    {{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}
                </div>

                <img
                    id="profilePreview"
                    src=""
                    alt="Preview Foto Profil"
                    style="display: none;"
                >

            @endif

        </div>

    </div>


    {{-- =========================================
         INFORMASI AKUN
         ========================================= --}}

    <div class="section-card">

        <div class="section-header">

            <div class="section-icon">

                {{-- SVG USER PROFESIONAL --}}

                <svg
                    width="25"
                    height="25"
                    viewBox="0 0 24 24"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >

                    <circle
                        cx="12"
                        cy="8"
                        r="3.5"
                        stroke="currentColor"
                        stroke-width="1.8"
                    />

                    <path
                        d="M4.5 20C4.9 16.7 7.7 14.5 12 14.5C16.3 14.5 19.1 16.7 19.5 20"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                    />

                </svg>

            </div>

            <div>

                <h2>
                    Informasi Akun
                </h2>

                <p>
                    Perbarui informasi akun admin Anda.
                </p>

            </div>

        </div>


        <form
            action="{{ route('admin.profile.update') }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf


            {{-- NAMA USER --}}

            <div class="form-group">

                <label for="name">
                    Nama User
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    placeholder="Masukkan nama user"
                    autocomplete="name"
                    required
                >

            </div>


            {{-- EMAIL --}}

            <div class="form-group">

                <label for="email">
                    E-mail
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    placeholder="Masukkan email"
                    autocomplete="email"
                    required
                >

            </div>


            {{-- FOTO PROFIL --}}

            <div class="form-group">

                <label for="profile_photo">
                    Foto Profil
                </label>

                <input
                    type="file"
                    id="profile_photo"
                    name="profile_photo"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                <small>
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </small>

            </div>


            {{-- SIMPAN PROFIL --}}

            <button
                type="submit"
                class="save-button"
            >
                Simpan Profil
            </button>

        </form>

    </div>


    {{-- =========================================
         PEMISAH
         ========================================= --}}

    <div class="section-divider"></div>


    {{-- =========================================
         KEAMANAN AKUN
         ========================================= --}}

    <div class="section-card">

        <div class="section-header">

            <div class="section-icon security-icon">

                {{-- SVG LOCK PROFESIONAL --}}

                <svg
                    width="25"
                    height="25"
                    viewBox="0 0 24 24"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >

                    <rect
                        x="5"
                        y="10"
                        width="14"
                        height="10"
                        rx="2"
                        stroke="currentColor"
                        stroke-width="1.8"
                    />

                    <path
                        d="M8 10V7.5C8 5.29 9.79 3.5 12 3.5C14.21 3.5 16 5.29 16 7.5V10"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                    />

                    <circle
                        cx="12"
                        cy="15"
                        r="1.3"
                        fill="currentColor"
                    />

                    <path
                        d="M12 16.3V17.5"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                    />

                </svg>

            </div>

            <div>

                <h2>
                    Keamanan Akun
                </h2>

                <p>
                    Perbarui kata sandi secara berkala untuk menjaga keamanan akun.
                </p>

            </div>

        </div>


        {{-- =====================================
             FORM GANTI PASSWORD
             ===================================== --}}

        <form
            action="{{ route('admin.profile.password') }}"
            method="POST"
            autocomplete="off"
        >

            @csrf


            {{-- =================================
                 PASSWORD LAMA
                 ================================= --}}

            <div class="form-group">

                <label for="current_password">
                    Password Lama
                </label>

                <div class="password-wrapper">

                    <input
                        type="password"
                        id="current_password"
                        name="current_password"
                        placeholder="Masukkan password lama"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="show-password"
                        onclick="togglePassword('current_password', this)"
                        aria-label="Tampilkan password"
                        title="Tampilkan password"
                    >

                        {{-- MATA DICORET --}}

                        <svg
                            class="eye-icon eye-hidden"
                            width="21"
                            height="21"
                            viewBox="0 0 24 24"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >

                            <path
                                d="M3 3L21 21"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />

                            <path
                                d="M10.6 10.6C10.22 10.98 10 11.48 10 12C10 13.1 10.9 14 12 14C12.52 14 13.02 13.78 13.4 13.4"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />

                            <path
                                d="M9.9 5.1C10.57 4.9 11.27 4.8 12 4.8C17 4.8 20.27 8.27 21.5 12C20.9 13.82 19.86 15.46 18.5 16.7"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />

                            <path
                                d="M6.6 6.6C4.86 7.74 3.55 9.54 2.5 12C3.73 15.73 7 19.2 12 19.2C13.32 19.2 14.58 18.94 15.72 18.47"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />

                        </svg>


                        {{-- MATA TERBUKA --}}

                        <svg
                            class="eye-icon eye-visible"
                            width="21"
                            height="21"
                            viewBox="0 0 24 24"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                            style="display: none;"
                        >

                            <path
                                d="M2.5 12C3.73 8.27 7 4.8 12 4.8C17 4.8 20.27 8.27 21.5 12C20.27 15.73 17 19.2 12 19.2C7 19.2 3.73 15.73 2.5 12Z"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linejoin="round"
                            />

                            <circle
                                cx="12"
                                cy="12"
                                r="3"
                                stroke="currentColor"
                                stroke-width="1.8"
                            />

                        </svg>

                    </button>

                </div>

            </div>


            {{-- =================================
                 PASSWORD BARU
                 ================================= --}}

            <div class="form-group">

                <label for="password">
                    Password Baru
                </label>

                <div class="password-wrapper">

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password baru"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="show-password"
                        onclick="togglePassword('password', this)"
                        aria-label="Tampilkan password"
                        title="Tampilkan password"
                    >

                        {{-- MATA DICORET --}}

                        <svg
                            class="eye-icon eye-hidden"
                            width="21"
                            height="21"
                            viewBox="0 0 24 24"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >

                            <path
                                d="M3 3L21 21"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />

                            <path
                                d="M10.6 10.6C10.22 10.98 10 11.48 10 12C10 13.1 10.9 14 12 14C12.52 14 13.02 13.78 13.4 13.4"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />

                            <path
                                d="M9.9 5.1C10.57 4.9 11.27 4.8 12 4.8C17 4.8 20.27 8.27 21.5 12C20.9 13.82 19.86 15.46 18.5 16.7"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />

                            <path
                                d="M6.6 6.6C4.86 7.74 3.55 9.54 2.5 12C3.73 15.73 7 19.2 12 19.2C13.32 19.2 14.58 18.94 15.72 18.47"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />

                        </svg>


                        {{-- MATA TERBUKA --}}

                        <svg
                            class="eye-icon eye-visible"
                            width="21"
                            height="21"
                            viewBox="0 0 24 24"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                            style="display: none;"
                        >

                            <path
                                d="M2.5 12C3.73 8.27 7 4.8 12 4.8C17 4.8 20.27 8.27 21.5 12C20.27 15.73 17 19.2 12 19.2C7 19.2 3.73 15.73 2.5 12Z"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linejoin="round"
                            />

                            <circle
                                cx="12"
                                cy="12"
                                r="3"
                                stroke="currentColor"
                                stroke-width="1.8"
                            />

                        </svg>

                    </button>

                </div>

                <small>
                    Gunakan kombinasi huruf, angka, dan karakter khusus untuk keamanan yang lebih baik.
                </small>

            </div>


            {{-- =================================
                 KONFIRMASI PASSWORD
                 ================================= --}}

            <div class="form-group">

                <label for="password_confirmation">
                    Konfirmasi Password Baru
                </label>

                <div class="password-wrapper">

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password baru"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="show-password"
                        onclick="togglePassword('password_confirmation', this)"
                        aria-label="Tampilkan password"
                        title="Tampilkan password"
                    >

                        {{-- MATA DICORET --}}

                        <svg
                            class="eye-icon eye-hidden"
                            width="21"
                            height="21"
                            viewBox="0 0 24 24"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >

                            <path
                                d="M3 3L21 21"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />

                            <path
                                d="M10.6 10.6C10.22 10.98 10 11.48 10 12C10 13.1 10.9 14 12 14C12.52 14 13.02 13.78 13.4 13.4"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />

                            <path
                                d="M9.9 5.1C10.57 4.9 11.27 4.8 12 4.8C17 4.8 20.27 8.27 21.5 12C20.9 13.82 19.86 15.46 18.5 16.7"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />

                            <path
                                d="M6.6 6.6C4.86 7.74 3.55 9.54 2.5 12C3.73 15.73 7 19.2 12 19.2C13.32 19.2 14.58 18.94 15.72 18.47"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />

                        </svg>


                        {{-- MATA TERBUKA --}}

                        <svg
                            class="eye-icon eye-visible"
                            width="21"
                            height="21"
                            viewBox="0 0 24 24"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                            style="display: none;"
                        >

                            <path
                                d="M2.5 12C3.73 8.27 7 4.8 12 4.8C17 4.8 20.27 8.27 21.5 12C20.27 15.73 17 19.2 12 19.2C7 19.2 3.73 15.73 2.5 12Z"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linejoin="round"
                            />

                            <circle
                                cx="12"
                                cy="12"
                                r="3"
                                stroke="currentColor"
                                stroke-width="1.8"
                            />

                        </svg>

                    </button>

                </div>

            </div>


            {{-- =================================
                 TOMBOL GANTI PASSWORD
                 ================================= --}}

            <button
                type="submit"
                class="password-button"
            >
                Ganti Kata Sandi
            </button>

        </form>

    </div>


    {{-- =========================================
         LOGOUT
         ========================================= --}}

    <div class="section-divider"></div>

    <form
        action="{{ route('logout') }}"
        method="POST"
    >

        @csrf

        <button
            type="submit"
            class="logout-button"
        >

            <svg
                width="19"
                height="19"
                viewBox="0 0 24 24"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
            >

                <path
                    d="M10 17L15 12L10 7"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                />

                <path
                    d="M15 12H3"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                />

                <path
                    d="M14 4H19C20.1 4 21 4.9 21 6V18C21 19.1 20.1 20 19 20H14"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                />

            </svg>

            <span>
                Keluar dari Akun
            </span>

        </button>

    </form>

</div>


<style>

/* =========================================
   GLOBAL
   ========================================= */

* {
    box-sizing: border-box;
}


/* =========================================
   NAVBAR
   ========================================= */

.navbar {
    background: #092f3e;
    border-bottom: 2px solid #1597b5;

    display: flex;
    align-items: center;
    justify-content: space-between;

    padding: 16px 32px;

    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.12);
}

.brand {
    display: flex;
    align-items: center;
    gap: 15px;
}

.brand-logo {
    width: 65px;
    height: 65px;

    background: white;

    border-radius: 12px;

    display: flex;
    align-items: center;
    justify-content: center;

    overflow: hidden;
}

.brand-logo img {
    width: 100%;
    height: 100%;

    object-fit: contain;
}

.brand-name {
    color: white;
    font-size: 27px;
    font-weight: 700;
}

.brand-subtitle {
    color: #b8cbd1;
    font-size: 14px;
    margin-top: 3px;
}


/* =========================================
   TOMBOL KEMBALI
   ========================================= */

.nav-button {
    text-decoration: none;

    color: white;

    border: 1px solid #80a7b4;

    padding: 11px 22px;

    border-radius: 25px;

    font-weight: 700;

    transition: 0.2s;
}

.nav-button:hover {
    background: #1597b5;
    border-color: #1597b5;
}


/* =========================================
   PROFILE CONTAINER
   ========================================= */

.profile-container {
    width: 92%;
    max-width: 850px;

    margin: 40px auto 60px;

    background: #ffffff;

    padding: 40px;

    border-radius: 18px;

    border: 1px solid #dce5e9;

    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.08);
}


/* =========================================
   PAGE HEADER
   ========================================= */

.page-header {
    margin-bottom: 25px;
}

.profile-container h1 {
    margin: 0;

    font-size: 32px;

    color: #102f3d;

    font-weight: 800;
}

.subtitle {
    color: #70838c;

    margin: 8px 0 0;

    font-size: 15px;
}


/* =========================================
   FOTO PROFIL
   ========================================= */

.profile-photo-section {
    display: flex;
    justify-content: center;

    margin: 25px 0 35px;
}

.profile-photo-preview {
    width: 145px;
    height: 145px;

    border-radius: 50%;

    overflow: hidden;

    border: 5px solid #0b9bc5;

    background: #eef5f7;

    display: flex;
    align-items: center;
    justify-content: center;

    box-shadow: 0 8px 22px rgba(11, 155, 197, 0.18);
}

.profile-photo-preview img {
    width: 100%;
    height: 100%;

    object-fit: cover;
}

.profile-photo-default {
    width: 100%;
    height: 100%;

    display: flex;
    align-items: center;
    justify-content: center;

    background: #087fa3;

    color: white;

    font-size: 50px;

    font-weight: 800;
}


/* =========================================
   SECTION CARD
   ========================================= */

.section-card {
    border: 1px solid #e0e7ea;

    border-radius: 14px;

    padding: 28px;

    background: #ffffff;
}


/* =========================================
   SECTION HEADER
   ========================================= */

.section-header {
    display: flex;
    align-items: center;

    gap: 15px;

    margin-bottom: 28px;
}

.section-icon {
    width: 50px;
    height: 50px;

    border-radius: 12px;

    background: #e8f6fa;

    display: flex;
    align-items: center;
    justify-content: center;

    color: #087fa3;

    flex-shrink: 0;
}

.security-icon {
    background: #edf3f5;
    color: #123d4d;
}

.section-header h2 {
    margin: 0 0 5px;

    font-size: 21px;

    color: #102f3d;
}

.section-header p {
    margin: 0;

    color: #71848c;

    font-size: 14px;

    line-height: 1.5;
}


/* =========================================
   FORM
   ========================================= */

.form-group {
    margin-bottom: 22px;
}

.form-group label {
    display: block;

    margin-bottom: 8px;

    font-weight: 700;

    color: #173543;

    font-size: 15px;
}

.form-group input {
    width: 100%;

    height: 50px;

    padding: 0 15px;

    border: 1px solid #ccd9de;

    border-radius: 10px;

    font-size: 15px;

    outline: none;

    background: white;

    color: #172f39;

    transition: 0.2s;
}

.form-group input:focus {
    border-color: #0b9fc4;

    box-shadow:
        0 0 0 3px rgba(11, 159, 196, 0.12);
}

.form-group small {
    display: block;

    margin-top: 7px;

    color: #80929a;

    font-size: 13px;

    line-height: 1.5;
}


/* =========================================
   PASSWORD WRAPPER
   ========================================= */

.password-wrapper {
    position: relative;

    width: 100%;
}

.password-wrapper input {
    padding-right: 58px;
}


/* =========================================
   TOMBOL MATA
   ========================================= */

.show-password {
    position: absolute;

    right: 7px;
    top: 50%;

    transform: translateY(-50%);

    width: 40px;
    height: 40px;

    border: none;

    background: transparent;

    color: #52717d;

    display: flex;
    align-items: center;
    justify-content: center;

    cursor: pointer;

    border-radius: 8px;

    transition: all 0.2s ease;
}

.show-password:hover {
    background: #edf5f7;

    color: #087fa3;
}

.show-password:focus {
    outline: none;

    box-shadow:
        0 0 0 3px rgba(11, 159, 196, 0.12);
}

.eye-icon {
    pointer-events: none;
}


/* =========================================
   INPUT FILE
   ========================================= */

.form-group input[type="file"] {
    height: auto;

    padding: 12px;

    border: 1px solid #ccd9de;

    border-radius: 10px;

    background: #ffffff;

    cursor: pointer;
}


/* =========================================
   BUTTON SIMPAN
   ========================================= */

.save-button {
    width: 100%;

    height: 50px;

    border: none;

    border-radius: 10px;

    background: #0b9fc4;

    color: white;

    font-size: 16px;

    font-weight: 700;

    cursor: pointer;

    transition: 0.2s;
}

.save-button:hover {
    background: #087fa3;

    transform: translateY(-1px);
}


/* =========================================
   BUTTON PASSWORD
   ========================================= */

.password-button {
    width: 100%;

    height: 50px;

    border: none;

    border-radius: 10px;

    background: #123d4d;

    color: white;

    font-size: 16px;

    font-weight: 700;

    cursor: pointer;

    transition: 0.2s;
}

.password-button:hover {
    background: #092f3e;

    transform: translateY(-1px);
}


/* =========================================
   LOGOUT
   ========================================= */

.logout-button {
    width: 100%;

    height: 50px;

    border: none;

    border-radius: 10px;

    background: #b52b2b;

    color: white;

    font-size: 16px;

    font-weight: 700;

    cursor: pointer;

    transition: 0.2s;

    display: flex;
    align-items: center;
    justify-content: center;

    gap: 9px;
}

.logout-button:hover {
    background: #8e2020;

    transform: translateY(-1px);
}


/* =========================================
   PEMISAH
   ========================================= */

.section-divider {
    height: 1px;

    background: #e1e7e9;

    margin: 30px 0;
}


/* =========================================
   SUCCESS
   ========================================= */

.success-message {
    display: flex;

    align-items: center;

    gap: 10px;

    background: #e5f7ed;

    color: #167542;

    padding: 13px 15px;

    border-radius: 9px;

    margin-bottom: 20px;

    border: 1px solid #c5ead4;

    font-size: 14px;

    font-weight: 600;
}

.message-icon {
    width: 25px;
    height: 25px;

    border-radius: 50%;

    background: #22a35a;

    color: white;

    display: flex;
    align-items: center;
    justify-content: center;

    flex-shrink: 0;
}


/* =========================================
   ERROR
   ========================================= */

.error-message {
    background: #fff0f0;

    color: #a52b2b;

    padding: 15px;

    border-radius: 9px;

    margin-bottom: 20px;

    border: 1px solid #f1cccc;

    font-size: 14px;
}

.error-title {
    font-weight: 700;

    margin-bottom: 7px;
}

.error-item {
    margin-top: 4px;
}


/* =========================================
   RESPONSIVE
   ========================================= */

@media (max-width: 700px) {

    .navbar {
        padding: 14px 16px;
    }

    .brand {
        gap: 10px;
    }

    .brand-logo {
        width: 52px;
        height: 52px;
    }

    .brand-name {
        font-size: 21px;
    }

    .brand-subtitle {
        font-size: 12px;
    }

    .nav-button {
        padding: 9px 14px;

        font-size: 13px;
    }

    .profile-container {
        width: calc(100% - 24px);

        padding: 25px 18px;

        margin: 25px auto 40px;
    }

    .profile-container h1 {
        font-size: 27px;
    }

    .profile-photo-preview {
        width: 120px;
        height: 120px;
    }

    .section-card {
        padding: 20px 17px;
    }

    .section-header {
        align-items: flex-start;

        gap: 12px;
    }

    .section-icon {
        width: 43px;
        height: 43px;
    }

    .section-header h2 {
        font-size: 19px;
    }

    .section-header p {
        font-size: 13px;
    }

}


/* =========================================
   AUTOFILL BROWSER
   ========================================= */

.form-group input:-webkit-autofill,
.form-group input:-webkit-autofill:hover,
.form-group input:-webkit-autofill:focus {
    -webkit-text-fill-color: #172f39;

    transition:
        background-color 5000s ease-in-out 0s;
}


/* =========================================
   DISABLE RESIZE
   ========================================= */

input {
    font-family: inherit;
}


/* =========================================
   BUTTON ACTIVE
   ========================================= */

.save-button:active,
.password-button:active,
.logout-button:active {
    transform: scale(0.99);
}

</style>


<script>

/* =========================================
   TOGGLE PASSWORD
   ========================================= */

function togglePassword(inputId, button) {

    const input = document.getElementById(inputId);

    if (!input) {
        return;
    }

    const hiddenIcon =
        button.querySelector('.eye-hidden');

    const visibleIcon =
        button.querySelector('.eye-visible');


    /* =====================================
       PASSWORD AWAL = TERSEMBUNYI
       ===================================== */

    if (input.type === 'password') {

        input.type = 'text';


        /* Tampilkan mata normal */

        if (hiddenIcon) {
            hiddenIcon.style.display = 'none';
        }

        if (visibleIcon) {
            visibleIcon.style.display = 'block';
        }


        button.setAttribute(
            'aria-label',
            'Sembunyikan password'
        );

        button.setAttribute(
            'title',
            'Sembunyikan password'
        );

    }

    /* =====================================
       PASSWORD = DISEMBUNYIKAN KEMBALI
       ===================================== */

    else {

        input.type = 'password';


        /* Tampilkan mata dicoret */

        if (hiddenIcon) {
            hiddenIcon.style.display = 'block';
        }

        if (visibleIcon) {
            visibleIcon.style.display = 'none';
        }


        button.setAttribute(
            'aria-label',
            'Tampilkan password'
        );

        button.setAttribute(
            'title',
            'Tampilkan password'
        );

    }

}


/* =========================================
   PREVIEW FOTO PROFIL
   ========================================= */

document.addEventListener(
    'DOMContentLoaded',
    function () {

        const photoInput =
            document.getElementById(
                'profile_photo'
            );

        const profilePreview =
            document.getElementById(
                'profilePreview'
            );

        const profileDefault =
            document.getElementById(
                'profileDefault'
            );


        if (!photoInput) {
            return;
        }


        photoInput.addEventListener(
            'change',
            function (event) {

                const file =
                    event.target.files[0];


                if (!file) {
                    return;
                }


                /* =========================
                   CEK FORMAT
                   ========================= */

                const allowedTypes = [
                    'image/jpeg',
                    'image/png',
                    'image/webp'
                ];


                if (
                    !allowedTypes.includes(
                        file.type
                    )
                ) {

                    alert(
                        'Format foto harus JPG, JPEG, PNG, atau WEBP.'
                    );

                    photoInput.value = '';

                    return;
                }


                /* =========================
                   CEK UKURAN
                   ========================= */

                if (
                    file.size >
                    2 * 1024 * 1024
                ) {

                    alert(
                        'Ukuran foto maksimal 2 MB.'
                    );

                    photoInput.value = '';

                    return;
                }


                /* =========================
                   PREVIEW FOTO
                   ========================= */

                const reader =
                    new FileReader();


                reader.onload =
                    function (e) {

                        if (profilePreview) {

                            profilePreview.src =
                                e.target.result;

                            profilePreview.style.display =
                                'block';
                        }


                        if (profileDefault) {

                            profileDefault.style.display =
                                'none';
                        }

                    };


                reader.readAsDataURL(file);

            }
        );

    }
);

</script>

@endsection