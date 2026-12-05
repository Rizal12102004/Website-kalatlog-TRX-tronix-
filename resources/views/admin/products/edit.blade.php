@extends('layouts.app')

@section('title', 'Edit Produk - Tronix')

@section('content')

<style>
    /* =========================================================
       RESET
    ========================================================= */

    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        background: #f3f8fa;
        color: #123444;
        font-family: Arial, Helvetica, sans-serif;
        overflow-x: hidden;
    }


    /* =========================================================
       NAVBAR
    ========================================================= */

    .navbar {
        min-height: 86px;
        background: #092f3e;
        border-bottom: 2px solid #19a8c9;

        display: flex;
        align-items: center;
        justify-content: space-between;

        padding: 12px 32px;

        box-shadow: 0 8px 25px rgba(9, 47, 62, 0.15);

        position: relative;
        z-index: 10;
    }


    /* =========================================================
       BRAND TRONIX
       LOGO TIDAK DIUBAH
    ========================================================= */

    .brand {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .brand-logo {
        width: 64px;
        height: 64px;

        background: white;

        border-radius: 11px;

        display: flex;
        align-items: center;
        justify-content: center;

        overflow: hidden;

        flex-shrink: 0;
    }

    .brand-logo img {
        width: 100%;
        height: 100%;

        object-fit: contain;
    }

    .brand-name {
        color: white;

        font-size: 28px;
        font-weight: 800;

        letter-spacing: -0.5px;
    }


    /* =========================================================
       AREA ADMIN
    ========================================================= */

    .admin-area {
        display: flex;
        align-items: center;
        gap: 12px;
    }


    /* =========================================================
       PROFIL ADMIN
    ========================================================= */

    .admin-profile {
        min-height: 54px;

        display: flex;
        align-items: center;

        gap: 11px;

        padding: 6px 14px 6px 7px;

        border-radius: 30px;

        background: #0d536a;

        border: 1px solid rgba(99, 210, 235, 0.28);

        color: white;

        text-decoration: none;

        transition:
            background 0.2s ease,
            transform 0.2s ease,
            border-color 0.2s ease;
    }

    .admin-profile:hover {
        background: #11677f;

        border-color: rgba(99, 210, 235, 0.55);

        transform: translateY(-1px);
    }


    /* =========================================================
       FOTO PROFIL
    ========================================================= */

    .admin-profile-photo {
        width: 43px;
        height: 43px;

        border-radius: 50%;

        object-fit: cover;

        display: block;

        border: 2px solid white;

        background: #e9f5f8;

        flex-shrink: 0;
    }


    /* =========================================================
       AVATAR DEFAULT
    ========================================================= */

    .admin-profile-default {
        width: 43px;
        height: 43px;

        border-radius: 50%;

        display: flex;
        align-items: center;
        justify-content: center;

        background: #1598b8;

        border: 2px solid white;

        color: white;

        font-size: 17px;
        font-weight: 800;

        flex-shrink: 0;
    }


    /* =========================================================
       INFORMASI ADMIN
    ========================================================= */

    .admin-info {
        display: flex;
        flex-direction: column;

        line-height: 1.15;

        min-width: 130px;
    }

    .admin-name {
        color: white;

        font-size: 15px;
        font-weight: 800;

        white-space: nowrap;
    }

    .admin-role {
        color: #b8d5dd;

        font-size: 12px;

        margin-top: 4px;

        white-space: nowrap;
    }


    /* =========================================================
       ICON PANAH PROFIL
    ========================================================= */

    .profile-arrow {
        width: 19px;
        height: 19px;

        margin-left: 3px;

        color: #d5eef3;

        flex-shrink: 0;
    }


    /* =========================================================
       TOMBOL KELUAR
    ========================================================= */

    .nav-button {
        height: 44px;

        padding: 0 20px;

        border-radius: 24px;

        border: 1px solid #6c9aaa;

        background: transparent;

        color: white;

        font-size: 14px;
        font-weight: 700;

        cursor: pointer;

        transition: 0.2s ease;
    }

    .nav-button:hover {
        background: #1598b8;

        border-color: #1598b8;

        transform: translateY(-1px);
    }


    /* =========================================================
       BACKGROUND LOGO TRX
    ========================================================= */

    body::before {
        content: "";

        position: fixed;

        top: 50%;
        left: 50%;

        width: 720px;
        height: 720px;

        transform: translate(-50%, -50%);

        background-image:
            url("{{ asset('images/trx-logo.jpg') }}");

        background-repeat: no-repeat;
        background-position: center;
        background-size: contain;

        opacity: 0.035;

        filter: grayscale(100%);

        z-index: -1;

        pointer-events: none;
    }


    /* =========================================================
       HALAMAN
    ========================================================= */

    .edit-page {
        width: 92%;
        max-width: 1080px;

        margin: 42px auto 70px;

        position: relative;
        z-index: 1;
    }


    /* =========================================================
       BREADCRUMB
    ========================================================= */

    .breadcrumb {
        display: flex;
        align-items: center;

        gap: 10px;

        margin-bottom: 18px;

        font-size: 14px;
    }

    .breadcrumb a {
        color: #078aac;

        text-decoration: none;

        font-weight: 700;
    }

    .breadcrumb a:hover {
        text-decoration: underline;
    }

    .breadcrumb-current {
        color: #78909a;
    }

    .breadcrumb-arrow {
        width: 16px;
        height: 16px;

        color: #8ba8b2;
    }


    /* =========================================================
       PAGE TITLE
    ========================================================= */

    .page-heading {
        display: flex;
        align-items: center;

        gap: 16px;

        margin-bottom: 28px;
    }

    .page-heading-icon {
        width: 58px;
        height: 58px;

        border-radius: 16px;

        background: #dff5fa;

        color: #0797bb;

        display: flex;
        align-items: center;
        justify-content: center;

        flex-shrink: 0;
    }

    .page-heading-icon svg {
        width: 29px;
        height: 29px;
    }

    .page-heading h1 {
        margin: 0;

        font-size: 34px;

        color: #103747;

        font-weight: 800;

        letter-spacing: -0.8px;
    }

    .page-heading p {
        margin: 5px 0 0;

        color: #708892;

        font-size: 14px;
    }


    /* =========================================================
       ALERT
    ========================================================= */

    .alert-success {
        display: flex;
        align-items: center;

        gap: 10px;

        padding: 14px 17px;

        margin-bottom: 22px;

        border-radius: 12px;

        background: #e3f7ec;

        border: 1px solid #bde7ce;

        color: #167146;

        font-size: 14px;
        font-weight: 600;
    }

    .alert-error {
        padding: 15px 18px;

        margin-bottom: 22px;

        border-radius: 12px;

        background: #fff0f0;

        border: 1px solid #f1cccc;

        color: #9e2929;

        font-size: 14px;
    }

    .alert-error ul {
        margin: 7px 0 0;
        padding-left: 20px;
    }


    /* =========================================================
       FORM CARD
    ========================================================= */

    .edit-card {
        background: rgba(255, 255, 255, 0.97);

        border: 1px solid #d9e6ea;

        border-radius: 20px;

        box-shadow:
            0 16px 45px rgba(18, 52, 68, 0.08);

        overflow: hidden;
    }


    /* =========================================================
       CARD HEADER
    ========================================================= */

    .card-header {
        padding: 25px 32px;

        border-bottom: 1px solid #e5edef;

        background: #fbfdfe;
    }

    .card-header-title {
        display: flex;
        align-items: center;

        gap: 11px;

        font-size: 18px;

        font-weight: 800;

        color: #153c4c;
    }

    .card-header-title svg {
        width: 21px;
        height: 21px;

        color: #0798bc;
    }

    .card-header-description {
        margin: 7px 0 0 32px;

        color: #7a8e96;

        font-size: 13px;
    }


    /* =========================================================
       FORM BODY
    ========================================================= */

    .form-body {
        padding: 32px;
    }


    /* =========================================================
       GRID
    ========================================================= */

    .form-grid {
        display: grid;

        grid-template-columns: 1fr 1fr;

        gap: 24px;
    }

    .form-full {
        grid-column: 1 / -1;
    }


    /* =========================================================
       FORM GROUP
    ========================================================= */

    .form-group {
        margin-bottom: 24px;
    }

    .form-label {
        display: flex;
        align-items: center;

        gap: 8px;

        margin-bottom: 9px;

        color: #153b4b;

        font-size: 14px;

        font-weight: 800;
    }

    .form-label svg {
        width: 18px;
        height: 18px;

        color: #0798bc;
    }


    /* =========================================================
       INPUT
    ========================================================= */

    .form-input,
    .form-textarea {
        width: 100%;

        border: 1px solid #cfdee3;

        background: #fbfdfe;

        color: #183b49;

        border-radius: 11px;

        font-size: 15px;

        outline: none;

        transition:
            border-color 0.2s ease,
            box-shadow 0.2s ease,
            background 0.2s ease;
    }

    .form-input {
        height: 54px;

        padding: 0 16px;
    }

    .form-textarea {
        min-height: 155px;

        padding: 15px 16px;

        resize: vertical;

        line-height: 1.6;
    }

    .form-input:focus,
    .form-textarea:focus {
        background: white;

        border-color: #0b9fc4;

        box-shadow:
            0 0 0 4px rgba(11, 159, 196, 0.10);
    }

    .input-price {
        position: relative;
    }

    .price-prefix {
        position: absolute;

        left: 16px;
        top: 50%;

        transform: translateY(-50%);

        color: #708992;

        font-weight: 800;

        pointer-events: none;
    }

    .input-price .form-input {
        padding-left: 46px;
    }


    /* =========================================================
       FOTO PRODUK
    ========================================================= */

    .photo-section {
        margin-top: 3px;

        padding-top: 4px;
    }

    .current-photo-box {
        display: flex;
        align-items: center;

        gap: 18px;

        padding: 17px;

        border: 1px solid #dce8eb;

        border-radius: 14px;

        background: #f7fafb;

        margin-bottom: 18px;
    }

    .current-product-image {
        width: 120px;
        height: 120px;

        border-radius: 13px;

        object-fit: cover;

        border: 1px solid #d6e2e6;

        background: white;

        box-shadow: 0 5px 15px rgba(0,0,0,0.06);
    }

    .current-photo-info strong {
        display: block;

        color: #173c4b;

        font-size: 14px;

        margin-bottom: 6px;
    }

    .current-photo-info span {
        color: #80949c;

        font-size: 13px;
    }


    /* =========================================================
       UPLOAD BOX
    ========================================================= */

    .upload-box {
        position: relative;

        border: 2px dashed #cbdde2;

        border-radius: 14px;

        padding: 25px;

        text-align: center;

        background: #fbfdfe;

        transition: 0.2s ease;

        cursor: pointer;
    }

    .upload-box:hover {
        border-color: #0b9fc4;

        background: #f4fbfd;
    }

    .upload-icon {
        width: 50px;
        height: 50px;

        margin: 0 auto 10px;

        border-radius: 13px;

        background: #e5f6fa;

        color: #0798bc;

        display: flex;
        align-items: center;
        justify-content: center;
    }

    .upload-icon svg {
        width: 25px;
        height: 25px;
    }

    .upload-title {
        color: #173c4b;

        font-weight: 800;

        font-size: 14px;
    }

    .upload-description {
        color: #82959c;

        font-size: 12px;

        margin-top: 5px;
    }

    .upload-input {
        margin-top: 15px;

        width: 100%;

        border: 1px solid #d1e0e4;

        border-radius: 10px;

        background: white;

        padding: 10px;

        color: #526d77;

        cursor: pointer;
    }


    /* =========================================================
       PREVIEW FOTO BARU
    ========================================================= */

    .new-photo-preview {
        display: none;

        margin-top: 18px;

        text-align: center;
    }

    .new-photo-preview img {
        width: 150px;
        height: 150px;

        object-fit: cover;

        border-radius: 14px;

        border: 2px solid #0b9fc4;

        box-shadow: 0 7px 20px rgba(11, 159, 196, 0.15);
    }

    .preview-label {
        margin-top: 8px;

        color: #1688a4;

        font-size: 12px;

        font-weight: 700;
    }


    /* =========================================================
       BUTTON AREA
    ========================================================= */

    .form-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;

        gap: 12px;

        padding-top: 8px;
    }

    .cancel-button {
        height: 48px;

        padding: 0 22px;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        border-radius: 10px;

        border: 1px solid #cbdde2;

        background: white;

        color: #42616d;

        text-decoration: none;

        font-size: 14px;
        font-weight: 700;

        transition: 0.2s ease;
    }

    .cancel-button:hover {
        background: #f1f6f8;

        border-color: #aebfc5;
    }

    .save-button {
        height: 48px;

        padding: 0 25px;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        gap: 9px;

        border: none;

        border-radius: 10px;

        background: #0798bc;

        color: white;

        font-size: 14px;
        font-weight: 800;

        cursor: pointer;

        box-shadow:
            0 6px 16px rgba(7, 152, 188, 0.20);

        transition: 0.2s ease;
    }

    .save-button:hover {
        background: #087fa3;

        transform: translateY(-1px);

        box-shadow:
            0 8px 20px rgba(7, 152, 188, 0.25);
    }

    .save-button svg {
        width: 18px;
        height: 18px;
    }


    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 800px) {

        .navbar {
            padding: 11px 16px;
        }

        .brand-logo {
            width: 55px;
            height: 55px;
        }

        .brand-name {
            font-size: 22px;
        }

        .admin-info {
            display: none;
        }

        .admin-profile {
            padding-right: 9px;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-full {
            grid-column: auto;
        }

        .edit-page {
            width: calc(100% - 24px);

            margin-top: 25px;
        }

        .form-body {
            padding: 22px 18px;
        }

        .card-header {
            padding: 22px 18px;
        }

        .card-header-description {
            margin-left: 32px;
        }

        .page-heading h1 {
            font-size: 28px;
        }

        .form-actions {
            flex-direction: column-reverse;

            width: 100%;
        }

        .cancel-button,
        .save-button {
            width: 100%;
        }
    }

    @media (max-width: 500px) {

        .navbar {
            min-height: 74px;
        }

        .brand-logo {
            width: 48px;
            height: 48px;
        }

        .brand-name {
            font-size: 20px;
        }

        .nav-button {
            padding: 0 13px;
            height: 40px;
        }

        .admin-profile-photo,
        .admin-profile-default {
            width: 38px;
            height: 38px;
        }

        .profile-arrow {
            display: none;
        }

        .page-heading {
            align-items: flex-start;
        }

        .page-heading-icon {
            width: 50px;
            height: 50px;
        }

        .page-heading h1 {
            font-size: 25px;
        }

        .current-photo-box {
            flex-direction: column;

            align-items: flex-start;
        }
    }
</style>


{{-- =========================================================
     NAVBAR
========================================================= --}}

<header class="navbar">

    {{-- LOGO TRONIX --}}
    <div class="brand">

        <div class="brand-logo">

            <img
                src="{{ asset('images/trx-logo.jpg') }}"
                alt="Logo Tronix"
            >

        </div>

        <div class="brand-name">
            Tronix
        </div>

    </div>


    {{-- AREA ADMIN --}}
    <div class="admin-area">

        {{-- =================================================
             PROFIL ADMIN
             FOTO AKAN DITAMPILKAN DARI STORAGE
        ================================================== --}}

        <a
            href="{{ route('admin.profile') }}"
            class="admin-profile"
        >

            @php

                $profilePhoto = auth()->user()->profile_photo ?? null;

                if ($profilePhoto) {

                    /*
                     * Jika database menyimpan:
                     * profile/nama.jpg
                     * maka langsung digunakan.
                     *
                     * Jika database hanya menyimpan:
                     * nama.jpg
                     * maka otomatis ditambahkan profile/
                     */

                    if (
                        !str_contains(
                            $profilePhoto,
                            '/'
                        )
                    ) {

                        $profilePhoto =
                            'profile/' .
                            $profilePhoto;

                    }

                }

            @endphp


            {{-- FOTO PROFIL --}}

            @if($profilePhoto)

                <img
                    src="{{ asset('storage/' . $profilePhoto) }}"
                    alt="Foto {{ auth()->user()->name }}"
                    class="admin-profile-photo"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                >

                {{-- Fallback jika file foto tidak ditemukan --}}
                <div
                    class="admin-profile-default"
                    style="display:none;"
                >
                    {{ strtoupper(
                        substr(
                            auth()->user()->name ?? 'R',
                            0,
                            1
                        )
                    ) }}
                </div>

            @else

                {{-- AVATAR JIKA BELUM ADA FOTO --}}

                <div class="admin-profile-default">

                    {{ strtoupper(
                        substr(
                            auth()->user()->name ?? 'R',
                            0,
                            1
                        )
                    ) }}

                </div>

            @endif


            {{-- INFORMASI ADMIN --}}

            <div class="admin-info">

                <div class="admin-name">

                    {{ auth()->user()->name ?? 'Rizal' }}

                </div>

                <div class="admin-role">

                    Administrator Tronix

                </div>

            </div>


            {{-- ICON PANAH SVG --}}

            <svg
                class="profile-arrow"
                viewBox="0 0 24 24"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
            >

                <path
                    d="M9 18L15 12L9 6"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                />

            </svg>

        </a>


        {{-- =================================================
             LOGOUT
        ================================================== --}}

        <form
            action="{{ route('logout') }}"
            method="POST"
        >

            @csrf

            <button
                type="submit"
                class="nav-button"
            >
                Keluar
            </button>

        </form>

    </div>

</header>


{{-- =========================================================
     HALAMAN EDIT
========================================================= --}}

<main class="edit-page">


    {{-- =====================================================
         BREADCRUMB
    ====================================================== --}}

    <div class="breadcrumb">

        <a href="{{ route('admin.products.index') }}">
            Kelola Produk
        </a>

        <svg
            class="breadcrumb-arrow"
            viewBox="0 0 24 24"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
        >

            <path
                d="M9 18L15 12L9 6"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
            />

        </svg>

        <span class="breadcrumb-current">
            Edit Produk
        </span>

    </div>


    {{-- =====================================================
         JUDUL
    ====================================================== --}}

    <div class="page-heading">

        <div class="page-heading-icon">

            {{-- SVG EDIT PROFESIONAL --}}

            <svg
                viewBox="0 0 24 24"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
            >

                <path
                    d="M4 20H20"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                />

                <path
                    d="M13.5 5.5L18.5 10.5"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                />

                <path
                    d="M5 19L6.2 14.1L16.9 3.4C17.5 2.8 18.5 2.8 19.1 3.4L20.6 4.9C21.2 5.5 21.2 6.5 20.6 7.1L9.9 17.8L5 19Z"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linejoin="round"
                />

            </svg>

        </div>


        <div>

            <h1>
                Edit Produk
            </h1>

            <p>
                Perbarui informasi produk Tronix seperti nama, harga, foto, dan deskripsi.
            </p>

        </div>

    </div>


    {{-- =====================================================
         SUCCESS
    ====================================================== --}}

    @if(session('success'))

        <div class="alert-success">

            <svg
                width="20"
                height="20"
                viewBox="0 0 24 24"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
            >

                <circle
                    cx="12"
                    cy="12"
                    r="9"
                    stroke="currentColor"
                    stroke-width="2"
                />

                <path
                    d="M8 12L10.5 14.5L16 9"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                />

            </svg>

            {{ session('success') }}

        </div>

    @endif


    {{-- =====================================================
         ERROR
    ====================================================== --}}

    @if($errors->any())

        <div class="alert-error">

            <strong>
                Terjadi kesalahan:
            </strong>

            <ul>

                @foreach($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- =====================================================
         CARD EDIT
    ====================================================== --}}

    <div class="edit-card">


        {{-- CARD HEADER --}}

        <div class="card-header">

            <div class="card-header-title">

                {{-- SVG SETTINGS / FORM --}}

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >

                    <path
                        d="M4 6H20"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                    />

                    <path
                        d="M4 12H20"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                    />

                    <path
                        d="M4 18H20"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                    />

                    <circle
                        cx="9"
                        cy="6"
                        r="2"
                        fill="white"
                        stroke="currentColor"
                        stroke-width="2"
                    />

                    <circle
                        cx="15"
                        cy="12"
                        r="2"
                        fill="white"
                        stroke="currentColor"
                        stroke-width="2"
                    />

                    <circle
                        cx="10"
                        cy="18"
                        r="2"
                        fill="white"
                        stroke="currentColor"
                        stroke-width="2"
                    />

                </svg>

                Informasi Produk

            </div>

            <div class="card-header-description">

                Pastikan data produk yang Anda masukkan sudah benar.

            </div>

        </div>


        {{-- =================================================
             FORM
        ================================================== --}}

        <form
            action="{{ route('admin.products.update', $product) }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf

            @method('PUT')


            <div class="form-body">


                <div class="form-grid">


                    {{-- =================================================
                         NAMA PRODUK
                    ================================================== --}}

                    <div class="form-group">

                        <label
                            for="name"
                            class="form-label"
                        >

                            {{-- SVG BOX --}}

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                            >

                                <path
                                    d="M4 7L12 3L20 7L12 11L4 7Z"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linejoin="round"
                                />

                                <path
                                    d="M4 7V17L12 21L20 17V7"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linejoin="round"
                                />

                                <path
                                    d="M12 11V21"
                                    stroke="currentColor"
                                    stroke-width="2"
                                />

                            </svg>

                            Nama Produk

                        </label>


                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-input"
                            value="{{ old('name', $product->name) }}"
                            placeholder="Masukkan nama produk"
                            required
                        >

                    </div>


                    {{-- =================================================
                         HARGA
                    ================================================== --}}

                    <div class="form-group">

                        <label
                            for="price"
                            class="form-label"
                        >

                            {{-- SVG MONEY --}}

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                            >

                                <rect
                                    x="3"
                                    y="6"
                                    width="18"
                                    height="12"
                                    rx="2"
                                    stroke="currentColor"
                                    stroke-width="2"
                                />

                                <circle
                                    cx="12"
                                    cy="12"
                                    r="3"
                                    stroke="currentColor"
                                    stroke-width="2"
                                />

                            </svg>

                            Harga Produk

                        </label>


                        <div class="input-price">

                            <span class="price-prefix">
                                Rp
                            </span>

                            <input
                                type="number"
                                id="price"
                                name="price"
                                class="form-input"
                                value="{{ old('price', $product->price) }}"
                                placeholder="0"
                                min="0"
                                step="0.01"
                                required
                            >

                        </div>

                    </div>


                    {{-- =================================================
                         DESKRIPSI
                    ================================================== --}}

                    <div class="form-group form-full">

                        <label
                            for="description"
                            class="form-label"
                        >

                            {{-- SVG DESCRIPTION --}}

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                            >

                                <rect
                                    x="4"
                                    y="3"
                                    width="16"
                                    height="18"
                                    rx="2"
                                    stroke="currentColor"
                                    stroke-width="2"
                                />

                                <path
                                    d="M8 8H16"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                />

                                <path
                                    d="M8 12H16"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                />

                                <path
                                    d="M8 16H13"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                />

                            </svg>

                            Deskripsi Produk

                        </label>


                        <textarea
                            id="description"
                            name="description"
                            class="form-textarea"
                            placeholder="Masukkan deskripsi produk"
                            required
                        >{{ old('description', $product->description) }}</textarea>

                    </div>


                    {{-- =================================================
                         BAHAN PRODUK
                    ================================================== --}}
                    <div class="form-group">
                        <label for="bahan" class="form-label">
                            Bahan
                            <span class="required">*</span>
                        </label>

                        <select
                            id="bahan"
                            name="bahan"
                            class="form-input"
                            required
                        >
                            <option value="" disabled {{ old('bahan', $product->bahan) ? '' : 'selected' }}>
                                -- Pilih bahan --
                            </option>

                            <option value="timah" {{ old('bahan', $product->bahan) == 'timah' ? 'selected' : '' }}>
                                Timah
                            </option>

                            <option value="kuningan" {{ old('bahan', $product->bahan) == 'kuningan' ? 'selected' : '' }}>
                                Kuningan
                            </option>
                        </select>

                        <small class="helper-text">
                            Pilih bahan pembuatan produk (timah atau kuningan).
                        </small>
                    </div>


                    {{-- =================================================
                         FOTO PRODUK
                    ================================================== --}}

                    <div class="form-group form-full photo-section">

                        <label class="form-label">

                            {{-- SVG CAMERA --}}

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                            >

                                <path
                                    d="M4 7H8L10 4H14L16 7H20C21.1 7 22 7.9 22 9V18C22 19.1 21.1 20 20 20H4C2.9 20 2 19.1 2 18V9C2 7.9 2.9 7 4 7Z"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linejoin="round"
                                />

                                <circle
                                    cx="12"
                                    cy="13"
                                    r="3.5"
                                    stroke="currentColor"
                                    stroke-width="2"
                                />

                            </svg>

                            Foto Produk

                        </label>


                        {{-- FOTO SAAT INI --}}

                        @if($product->image)

                            <div class="current-photo-box">

                                <img
                                    src="{{ asset('storage/' . $product->image) }}"
                                    alt="Foto {{ $product->name }}"
                                    class="current-product-image"
                                >

                                <div class="current-photo-info">

                                    <strong>
                                        Foto Produk Saat Ini
                                    </strong>

                                    <span>
                                        Pilih foto baru di bawah jika ingin menggantinya.
                                    </span>

                                </div>

                            </div>

                        @endif


                        {{-- UPLOAD --}}

                        <label
                            for="image"
                            class="upload-box"
                        >

                            <div class="upload-icon">

                                {{-- SVG UPLOAD --}}

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    xmlns="http://www.w3.org/2000/svg"
                                >

                                    <path
                                        d="M12 16V4"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                    />

                                    <path
                                        d="M7 9L12 4L17 9"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />

                                    <path
                                        d="M5 20H19"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                    />

                                </svg>

                            </div>


                            <div class="upload-title">

                                Ganti Foto Produk

                            </div>


                            <div class="upload-description">

                                JPG, JPEG, PNG atau WEBP • Maksimal 200 MB

                            </div>


                            <input
                                type="file"
                                id="image"
                                name="image"
                                class="upload-input"
                                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            >

                        </label>


                        {{-- PREVIEW FOTO BARU --}}

                        <div
                            id="newPhotoPreview"
                            class="new-photo-preview"
                        >

                            <img
                                id="previewImage"
                                src=""
                                alt="Preview foto baru"
                            >

                            <div class="preview-label">
                                Preview Foto Baru
                            </div>

                        </div>

                    </div>


                    {{-- =================================================
                         BUTTON
                    ================================================== --}}

                    <div class="form-full">

                        <div class="form-actions">

                            <a
                                href="{{ route('admin.products.index') }}"
                                class="cancel-button"
                            >

                                Batal

                            </a>


                            <button
                                type="submit"
                                class="save-button"
                            >

                                {{-- SVG SAVE --}}

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    xmlns="http://www.w3.org/2000/svg"
                                >

                                    <path
                                        d="M5 4H17L20 7V20H5V4Z"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linejoin="round"
                                    />

                                    <path
                                        d="M8 4V10H16V4"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linejoin="round"
                                    />

                                    <path
                                        d="M8 20V14H16V20"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linejoin="round"
                                    />

                                </svg>

                                Simpan Perubahan

                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </form>

    </div>

</main>


<script>

    /* =========================================================
       PREVIEW FOTO PRODUK
    ========================================================= */

    document.addEventListener(
        'DOMContentLoaded',
        function () {

            const imageInput =
                document.getElementById('image');

            const previewContainer =
                document.getElementById('newPhotoPreview');

            const previewImage =
                document.getElementById('previewImage');


            if (!imageInput) {
                return;
            }


            imageInput.addEventListener(
                'change',
                function (event) {

                    const file =
                        event.target.files[0];


                    if (!file) {

                        previewContainer.style.display =
                            'none';

                        return;

                    }


                    /* =========================================
                       CEK FORMAT
                    ========================================= */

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

                        imageInput.value = '';

                        previewContainer.style.display =
                            'none';

                        return;

                    }


                    /* =========================================
                       CEK UKURAN
                    ========================================= */

                    if (
                        file.size >
                        2 * 1024 * 1024
                    ) {

                        alert(
                            'Ukuran foto maksimal 2 MB.'
                        );

                        imageInput.value = '';

                        previewContainer.style.display =
                            'none';

                        return;

                    }


                    /* =========================================
                       PREVIEW
                    ========================================= */

                    const reader =
                        new FileReader();


                    reader.onload =
                        function (e) {

                            previewImage.src =
                                e.target.result;

                            previewContainer.style.display =
                                'block';

                        };


                    reader.readAsDataURL(file);

                }
            );

        }
    );

</script>

@endsection