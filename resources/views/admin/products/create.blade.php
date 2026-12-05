@extends('layouts.app')

@section('title', 'Tambah Produk - Tronix')

@section('content')

<style>
    /* =========================================================
       RESET & GLOBAL
    ========================================================= */

    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        background: #f3f8fa;
        color: #163746;
        font-family: Arial, Helvetica, sans-serif;
        overflow-x: hidden;
    }

    /* =========================================================
       BACKGROUND LOGO TRX
       LOGO TETAP MENGGUNAKAN LOGO ASLI
    ========================================================= */

    body::before {
        content: "";
        position: fixed;

        top: 52%;
        left: 50%;

        width: 650px;
        height: 650px;

        transform: translate(-50%, -50%);

        background-image: url("{{ asset('images/trx-logo.jpg') }}");
        background-repeat: no-repeat;
        background-position: center;
        background-size: contain;

        opacity: 0.035;
        filter: grayscale(100%);

        z-index: -1;
        pointer-events: none;
    }

    /* =========================================================
       NAVBAR
    ========================================================= */

    .navbar {
        height: 86px;

        background: linear-gradient(
            135deg,
            #071f2a,
            #0a3545
        );

        border-bottom: 2px solid #19a9ca;

        display: flex;
        align-items: center;
        justify-content: space-between;

        padding: 0 34px;

        box-shadow:
            0 8px 25px rgba(8, 47, 61, 0.18);

        position: relative;
        z-index: 10;
    }

    /* =========================================================
       BRAND
    ========================================================= */

    .brand {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .brand-logo {
        width: 64px;
        height: 64px;

        background: #ffffff;

        border-radius: 12px;

        display: flex;
        align-items: center;
        justify-content: center;

        overflow: hidden;

        box-shadow:
            0 5px 15px rgba(0, 0, 0, 0.12);
    }

    .brand-logo img {
        width: 100%;
        height: 100%;

        object-fit: contain;
    }

    .brand-name {
        color: #ffffff;

        font-size: 27px;
        font-weight: 800;

        letter-spacing: -0.4px;
    }

    /* =========================================================
       BAGIAN ADMIN
    ========================================================= */

    .navbar-right {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .admin-profile-button {
        display: flex;
        align-items: center;
        gap: 11px;

        min-height: 52px;

        padding: 6px 15px 6px 7px;

        border-radius: 30px;

        background: rgba(19, 93, 117, 0.52);

        border: 1px solid rgba(72, 183, 211, 0.35);

        color: #ffffff;

        text-decoration: none;

        transition: all 0.2s ease;
    }

    .admin-profile-button:hover {
        background: #087fa3;
        transform: translateY(-1px);
    }

    /* =========================================================
       FOTO PROFIL ADMIN
    ========================================================= */

    .admin-avatar {
        width: 42px;
        height: 42px;

        border-radius: 50%;

        object-fit: cover;

        border: 2px solid #ffffff;

        display: block;

        background: #ffffff;
    }

    .admin-avatar-default {
        width: 42px;
        height: 42px;

        border-radius: 50%;

        background: linear-gradient(
            135deg,
            #0d9fc3,
            #08718f
        );

        border: 2px solid #ffffff;

        display: flex;
        align-items: center;
        justify-content: center;

        color: #ffffff;

        font-size: 16px;
        font-weight: 800;
    }

    .admin-info {
        display: flex;
        flex-direction: column;

        line-height: 1.2;
    }

    .admin-name {
        font-size: 15px;
        font-weight: 800;
    }

    .admin-role {
        margin-top: 3px;

        color: #b9d6df;

        font-size: 12px;
    }

    .profile-arrow {
        width: 18px;
        height: 18px;

        color: #c8e8ef;

        margin-left: 3px;
    }

    /* =========================================================
       BUTTON KELUAR
    ========================================================= */

    .logout-button {
        height: 44px;

        padding: 0 20px;

        border-radius: 23px;

        background: transparent;

        border: 1px solid #6c9aaa;

        color: #ffffff;

        font-size: 14px;
        font-weight: 700;

        cursor: pointer;

        transition: all 0.2s ease;
    }

    .logout-button:hover {
        background: #c43d3d;
        border-color: #c43d3d;
    }

    /* =========================================================
       MAIN CONTAINER
    ========================================================= */

    .create-container {
        width: 92%;
        max-width: 1080px;

        margin: 45px auto 70px;
    }

    /* =========================================================
       BREADCRUMB
    ========================================================= */

    .breadcrumb {
        display: flex;
        align-items: center;
        gap: 9px;

        margin-bottom: 15px;

        font-size: 14px;
    }

    .breadcrumb-main {
        color: #078caf;
        font-weight: 700;

        text-decoration: none;
    }

    .breadcrumb-main:hover {
        text-decoration: underline;
    }

    .breadcrumb-separator {
        width: 16px;
        height: 16px;

        color: #8ba7b1;
    }

    .breadcrumb-current {
        color: #718891;
    }

    /* =========================================================
       PAGE HEADER
    ========================================================= */

    .page-header {
        display: flex;
        align-items: center;

        gap: 17px;

        margin-bottom: 28px;
    }

    .page-header-icon {
        width: 60px;
        height: 60px;

        border-radius: 17px;

        background: linear-gradient(
            135deg,
            #d9f5fa,
            #c5edf5
        );

        color: #0795b8;

        display: flex;
        align-items: center;
        justify-content: center;

        flex-shrink: 0;
    }

    .page-header-icon svg {
        width: 31px;
        height: 31px;
    }

    .page-header h1 {
        margin: 0;

        color: #102f3d;

        font-size: 34px;
        font-weight: 800;

        letter-spacing: -0.8px;
    }

    .page-header p {
        margin: 6px 0 0;

        color: #708791;

        font-size: 15px;
    }

    /* =========================================================
       FORM CARD
    ========================================================= */

    .form-card {
        background: #ffffff;

        border: 1px solid #dbe7eb;

        border-radius: 20px;

        padding: 38px;

        box-shadow:
            0 15px 40px rgba(16, 62, 77, 0.08);
    }

    /* =========================================================
       ERROR
    ========================================================= */

    .error-message {
        display: flex;
        gap: 12px;

        background: #fff2f2;

        border: 1px solid #f2caca;

        color: #a32c2c;

        border-radius: 12px;

        padding: 15px 17px;

        margin-bottom: 25px;

        font-size: 14px;
    }

    .error-icon {
        width: 22px;
        height: 22px;

        flex-shrink: 0;
    }

    .error-content strong {
        display: block;

        margin-bottom: 5px;
    }

    .error-content ul {
        margin: 0;
        padding-left: 18px;
    }

    /* =========================================================
       FORM GRID
    ========================================================= */

    .form-grid {
        display: grid;

        grid-template-columns: 1fr 1fr;

        gap: 26px;
    }

    .form-group {
        margin-bottom: 24px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    /* =========================================================
       LABEL
    ========================================================= */

    .form-label {
        display: flex;
        align-items: center;

        gap: 8px;

        margin-bottom: 10px;

        color: #173b4b;

        font-size: 15px;
        font-weight: 800;
    }

    .form-label svg {
        width: 19px;
        height: 19px;

        color: #0798bb;

        flex-shrink: 0;
    }

    .required {
        color: #d24444;
        margin-left: 2px;
    }

    /* =========================================================
       INPUT
    ========================================================= */

    .input-wrapper {
        position: relative;
    }

    .input-prefix {
        position: absolute;

        left: 17px;
        top: 50%;

        transform: translateY(-50%);

        color: #718992;

        font-size: 15px;
        font-weight: 800;

        pointer-events: none;
    }

    .form-input,
    .form-textarea {
        width: 100%;

        border: 1px solid #cedee4;

        border-radius: 12px;

        background: #fbfdfe;

        color: #173b4b;

        outline: none;

        font-size: 15px;

        transition: all 0.2s ease;
    }

    .form-input {
        height: 54px;

        padding: 0 16px;
    }

    .form-input.price {
        padding-left: 45px;
    }

    .form-textarea {
        min-height: 165px;

        padding: 16px;

        resize: vertical;

        line-height: 1.6;
    }

    .form-input::placeholder,
    .form-textarea::placeholder {
        color: #9aaeb6;
    }

    .form-input:hover,
    .form-textarea:hover {
        border-color: #a9cbd5;
    }

    .form-input:focus,
    .form-textarea:focus {
        background: #ffffff;

        border-color: #079bc0;

        box-shadow:
            0 0 0 4px rgba(7, 155, 192, 0.10);
    }

    /* =========================================================
       FILE UPLOAD
    ========================================================= */

    .upload-box {
        position: relative;

        border: 1.5px dashed #b9d4dc;

        border-radius: 14px;

        background: #f9fcfd;

        padding: 20px;

        transition: all 0.2s ease;
    }

    .upload-box:hover {
        border-color: #079bc0;

        background: #f4fbfd;
    }

    .upload-content {
        display: flex;
        align-items: center;

        gap: 17px;
    }

    .upload-icon {
        width: 52px;
        height: 52px;

        border-radius: 13px;

        background: #e4f6fa;

        color: #078faf;

        display: flex;
        align-items: center;
        justify-content: center;

        flex-shrink: 0;
    }

    .upload-icon svg {
        width: 27px;
        height: 27px;
    }

    .upload-text strong {
        display: block;

        color: #173b4b;

        font-size: 15px;

        margin-bottom: 5px;
    }

    .upload-text span {
        color: #7b9099;

        font-size: 13px;
    }

    .file-input {
        width: 100%;

        margin-top: 15px;

        padding: 11px;

        border: 1px solid #d1e0e5;

        border-radius: 10px;

        background: #ffffff;

        color: #4f6873;

        cursor: pointer;

        font-size: 14px;
    }

    .file-input:hover {
        border-color: #079bc0;
    }

    /* =========================================================
       IMAGE PREVIEW
    ========================================================= */

    .image-preview {
        display: none;

        margin-top: 16px;

        padding: 15px;

        background: #ffffff;

        border: 1px solid #dbe7eb;

        border-radius: 12px;
    }

    .preview-title {
        display: flex;
        align-items: center;

        gap: 7px;

        margin-bottom: 10px;

        color: #4d6974;

        font-size: 13px;
        font-weight: 700;
    }

    .preview-title svg {
        width: 17px;
        height: 17px;

        color: #0798bb;
    }

    .preview-image {
        width: 150px;
        height: 150px;

        border-radius: 12px;

        object-fit: cover;

        border: 1px solid #d5e3e7;

        display: block;
    }

    /* =========================================================
       HELPER
    ========================================================= */

    .helper-text {
        display: block;

        margin-top: 8px;

        color: #82969e;

        font-size: 13px;

        line-height: 1.5;
    }

    /* =========================================================
       FORM FOOTER
    ========================================================= */

    .form-footer {
        display: flex;

        align-items: center;
        justify-content: space-between;

        gap: 15px;

        margin-top: 8px;

        padding-top: 27px;

        border-top: 1px solid #e4ecef;
    }

    .footer-info {
        display: flex;
        align-items: center;

        gap: 8px;

        color: #81949c;

        font-size: 13px;
    }

    .footer-info svg {
        width: 18px;
        height: 18px;

        color: #0a9abb;
    }

    .form-actions {
        display: flex;

        align-items: center;

        gap: 12px;
    }

    /* =========================================================
       BUTTON KEMBALI
    ========================================================= */

    .back-button {
        height: 48px;

        padding: 0 20px;

        border-radius: 11px;

        border: 1px solid #cbdce2;

        background: #ffffff;

        color: #496671;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        gap: 8px;

        text-decoration: none;

        font-size: 14px;
        font-weight: 700;

        transition: all 0.2s ease;
    }

    .back-button svg {
        width: 18px;
        height: 18px;
    }

    .back-button:hover {
        background: #f1f7f9;

        border-color: #9fc3ce;

        color: #173b4b;
    }

    /* =========================================================
       BUTTON SIMPAN
    ========================================================= */

    .save-button {
        height: 48px;

        padding: 0 24px;

        border: none;

        border-radius: 11px;

        background: linear-gradient(
            135deg,
            #0799bd,
            #087fa3
        );

        color: #ffffff;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        gap: 9px;

        font-size: 14px;
        font-weight: 800;

        cursor: pointer;

        box-shadow:
            0 7px 17px rgba(8, 127, 163, 0.20);

        transition: all 0.2s ease;
    }

    .save-button svg {
        width: 18px;
        height: 18px;
    }

    .save-button:hover {
        transform: translateY(-1px);

        box-shadow:
            0 10px 22px rgba(8, 127, 163, 0.25);
    }

    .save-button:active {
        transform: translateY(0);
    }

    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 800px) {

        .navbar {
            height: auto;

            min-height: 78px;

            padding: 12px 18px;
        }

        .brand-logo {
            width: 54px;
            height: 54px;
        }

        .brand-name {
            font-size: 22px;
        }

        .admin-role {
            display: none;
        }

        .admin-profile-button {
            padding-right: 9px;
        }

        .admin-info {
            display: none;
        }

        .profile-arrow {
            display: none;
        }

        .logout-button {
            height: 40px;

            padding: 0 14px;

            font-size: 13px;
        }

        .create-container {
            width: calc(100% - 24px);

            margin: 28px auto 45px;
        }

        .form-card {
            padding: 22px 18px;

            border-radius: 15px;
        }

        .form-grid {
            grid-template-columns: 1fr;

            gap: 0;
        }

        .form-group.full {
            grid-column: auto;
        }

        .page-header {
            align-items: flex-start;
        }

        .page-header-icon {
            width: 50px;
            height: 50px;
        }

        .page-header h1 {
            font-size: 27px;
        }

        .page-header p {
            font-size: 13px;
        }

        .form-footer {
            flex-direction: column;
            align-items: stretch;
        }

        .footer-info {
            justify-content: center;
        }

        .form-actions {
            width: 100%;
        }

        .back-button,
        .save-button {
            flex: 1;
        }
    }

    @media (max-width: 480px) {

        .navbar-right {
            gap: 7px;
        }

        .admin-profile-button {
            min-height: 44px;
        }

        .admin-avatar,
        .admin-avatar-default {
            width: 36px;
            height: 36px;
        }

        .logout-button {
            font-size: 12px;

            padding: 0 11px;
        }

        .breadcrumb {
            font-size: 12px;
        }

        .page-header {
            gap: 12px;
        }

        .page-header-icon {
            width: 45px;
            height: 45px;

            border-radius: 13px;
        }

        .page-header-icon svg {
            width: 24px;
            height: 24px;
        }

        .page-header h1 {
            font-size: 24px;
        }

        .page-header p {
            line-height: 1.5;
        }

        .upload-content {
            align-items: flex-start;
        }

        .upload-icon {
            width: 45px;
            height: 45px;
        }

        .form-actions {
            flex-direction: column;
        }

        .back-button,
        .save-button {
            width: 100%;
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
                alt="Logo TRX Tronix"
            >

        </div>

        <div class="brand-name">
            Tronix
        </div>

    </div>


    {{-- ADMIN --}}

    <div class="navbar-right">

        <a
            href="{{ route('admin.profile') }}"
            class="admin-profile-button"
        >

            @php
                $profilePhoto = auth()->user()->profile_photo ?? null;

                if ($profilePhoto) {
                    if (
                        str_starts_with($profilePhoto, 'profile/')
                    ) {
                        $profileUrl = asset(
                            'storage/' . $profilePhoto
                        );
                    } else {
                        $profileUrl = asset(
                            'storage/profile/' . $profilePhoto
                        );
                    }
                }
            @endphp


            {{-- FOTO PROFIL --}}

            @if($profilePhoto)

                <img
                    src="{{ $profileUrl }}"
                    alt="Foto profil {{ auth()->user()->name }}"
                    class="admin-avatar"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                >

                <div
                    class="admin-avatar-default"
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

                <div class="admin-avatar-default">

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


            {{-- ICON PANAH --}}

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


        {{-- LOGOUT --}}

        <form
            action="{{ route('logout') }}"
            method="POST"
        >

            @csrf

            <button
                type="submit"
                class="logout-button"
            >
                Keluar
            </button>

        </form>

    </div>

</header>


{{-- =========================================================
     KONTEN
========================================================= --}}

<main class="create-container">


    {{-- =====================================================
         BREADCRUMB
    ====================================================== --}}

    <div class="breadcrumb">

        <a
            href="{{ route('admin.products.index') }}"
            class="breadcrumb-main"
        >
            Kelola Produk
        </a>

        <svg
            class="breadcrumb-separator"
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
            Tambah Produk
        </span>

    </div>


    {{-- =====================================================
         HEADER
    ====================================================== --}}

    <div class="page-header">

        <div class="page-header-icon">

            {{-- SVG ICON TAMBAH PRODUK --}}

            <svg
                viewBox="0 0 24 24"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
            >

                <path
                    d="M12 20H21"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                />

                <path
                    d="M16.5 3.5C16.8978 3.10218 17.4374 2.87868 18 2.87868C18.5626 2.87868 19.1022 3.10218 19.5 3.5C19.8978 3.89782 20.1213 4.43739 20.1213 5C20.1213 5.56261 19.8978 6.10218 19.5 6.5L8 18L3 19L4 14L16.5 3.5Z"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                />

            </svg>

        </div>

        <div>

            <h1>
                Tambah Produk
            </h1>

            <p>
                Tambahkan produk baru ke katalog Tronix dengan informasi yang lengkap.
            </p>

        </div>

    </div>


    {{-- =====================================================
         FORM CARD
    ====================================================== --}}

    <div class="form-card">


        {{-- =================================================
             ERROR
        ================================================== --}}

        @if($errors->any())

            <div class="error-message">

                <svg
                    class="error-icon"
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
                        d="M12 8V13"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                    />

                    <circle
                        cx="12"
                        cy="16.5"
                        r="1"
                        fill="currentColor"
                    />

                </svg>

                <div class="error-content">

                    <strong>
                        Data belum dapat disimpan.
                    </strong>

                    <ul>

                        @foreach($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            </div>

        @endif


        {{-- =================================================
             FORM
        ================================================== --}}

        <form
            action="{{ route('admin.products.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf


            <div class="form-grid">


                {{-- =================================================
                     NAMA PRODUK
                ================================================== --}}

                <div class="form-group">

                    <label
                        for="name"
                        class="form-label"
                    >

                        {{-- SVG BOX / PRODUCT --}}

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >

                            <path
                                d="M21 8L12 3L3 8L12 13L21 8Z"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linejoin="round"
                            />

                            <path
                                d="M3 8V16L12 21L21 16V8"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linejoin="round"
                            />

                            <path
                                d="M12 13V21"
                                stroke="currentColor"
                                stroke-width="1.8"
                            />

                        </svg>

                        Nama Produk

                        <span class="required">*</span>

                    </label>


                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-input"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Pin Pramuka"
                        autocomplete="off"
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
                                y="5"
                                width="18"
                                height="14"
                                rx="2"
                                stroke="currentColor"
                                stroke-width="1.8"
                            />

                            <circle
                                cx="12"
                                cy="12"
                                r="3"
                                stroke="currentColor"
                                stroke-width="1.8"
                            />

                            <path
                                d="M7 9H7.01"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                            />

                            <path
                                d="M17 15H17.01"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                            />

                        </svg>

                        Harga Produk

                        <span class="required">*</span>

                    </label>


                    <div class="input-wrapper">

                        <span class="input-prefix">
                            Rp
                        </span>

                        <input
                            type="number"
                            id="price"
                            name="price"
                            class="form-input price"
                            value="{{ old('price') }}"
                            placeholder="250000"
                            min="0"
                            step="1"
                            required
                        >

                    </div>

                </div>


                {{-- =================================================
                     DESKRIPSI
                ================================================== --}}

                <div class="form-group full">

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
                                stroke-width="1.8"
                            />

                            <path
                                d="M8 8H16"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />

                            <path
                                d="M8 12H16"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />

                            <path
                                d="M8 16H13"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />

                        </svg>

                        Deskripsi Produk

                        <span class="required">*</span>

                    </label>


                    <textarea
                        id="description"
                        name="description"
                        class="form-textarea"
                        placeholder="Masukkan deskripsi produk secara lengkap..."
                        required
                    >{{ old('description') }}</textarea>


                    <small class="helper-text">
                        Jelaskan fitur, spesifikasi, fungsi, atau informasi penting mengenai produk.
                    </small>

                </div>

                {{-- =================================================
                     BAHAN PRODUK
                ================================================== --}}
                <div class="form-group">
                    <label for="bahan" class="form-label">
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path d="M4 7.5L12 3L20 7.5V16.5L12 21L4 16.5V7.5Z"
                                  stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                            <path d="M4 7.5L12 12L20 7.5L20 16.5"
                                  stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                            <path d="M12 12V21" stroke="currentColor" stroke-width="1.8"/>
                        </svg>

                        Bahan
                        <span class="required">*</span>
                    </label>

                    <select
                        id="bahan"
                        name="bahan"
                        class="form-input"
                        required
                    >
                        <option value="" disabled {{ old('bahan') ? '' : 'selected' }}>
                            -- Pilih bahan --
                        </option>

                        <option value="timah" {{ old('bahan') == 'timah' ? 'selected' : '' }}>
                            Timah
                        </option>

                        <option value="kuningan" {{ old('bahan') == 'kuningan' ? 'selected' : '' }}>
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

                <div class="form-group full">

                    <label
                        for="image"
                        class="form-label"
                    >

                        {{-- SVG CAMERA --}}

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >

                            <path
                                d="M4 7H7L9 4H15L17 7H20C21.1 7 22 7.9 22 9V18C22 19.1 21.1 20 20 20H4C2.9 20 2 19.1 2 18V9C2 7.9 2.9 7 4 7Z"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linejoin="round"
                            />

                            <circle
                                cx="12"
                                cy="13"
                                r="4"
                                stroke="currentColor"
                                stroke-width="1.8"
                            />

                        </svg>

                        Foto Produk

                        <span class="required">*</span>

                    </label>


                    <div class="upload-box">

                        <div class="upload-content">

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
                                        stroke-width="1.8"
                                        stroke-linecap="round"
                                    />

                                    <path
                                        d="M7 9L12 4L17 9"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />

                                    <path
                                        d="M5 20H19"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        stroke-linecap="round"
                                    />

                                </svg>

                            </div>


                            <div class="upload-text">

                                <strong>
                                    Pilih foto produk
                                </strong>

                                <span>
                                    Gunakan foto produk yang jelas dan berkualitas.
                                </span>

                            </div>

                        </div>


                        <input
                            type="file"
                            id="image"
                            name="image"
                            class="file-input"
                            accept=".jpg,.jpeg,.png,.webp"
                            required
                        >


                        {{-- PREVIEW --}}

                        <div
                            id="imagePreviewBox"
                            class="image-preview"
                        >

                            <div class="preview-title">

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    xmlns="http://www.w3.org/2000/svg"
                                >

                                    <rect
                                        x="3"
                                        y="3"
                                        width="18"
                                        height="18"
                                        rx="2"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                    />

                                    <circle
                                        cx="8.5"
                                        cy="8.5"
                                        r="1.5"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                    />

                                    <path
                                        d="M21 15L16 10L5 21"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        stroke-linejoin="round"
                                    />

                                </svg>

                                Preview Foto

                            </div>


                            <img
                                id="imagePreview"
                                class="preview-image"
                                src=""
                                alt="Preview foto produk"
                            >

                        </div>


                        <small class="helper-text">
                            Format JPG, JPEG, PNG, atau WEBP. Ukuran maksimal 200 MB.
                        </small>

                    </div>

                </div>

            </div>


            {{-- =================================================
                 FOOTER FORM
            ================================================== --}}

            <div class="form-footer">

                <div class="footer-info">

                    {{-- SVG INFO --}}

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >

                        <circle
                            cx="12"
                            cy="12"
                            r="9"
                            stroke="currentColor"
                            stroke-width="1.8"
                        />

                        <path
                            d="M12 11V16"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                        />

                        <circle
                            cx="12"
                            cy="8"
                            r="1"
                            fill="currentColor"
                        />

                    </svg>

                    Pastikan informasi produk sudah benar sebelum disimpan.

                </div>


                <div class="form-actions">

                    {{-- KEMBALI --}}

                    <a
                        href="{{ route('admin.products.index') }}"
                        class="back-button"
                    >

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >

                            <path
                                d="M19 12H5"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                            />

                            <path
                                d="M11 18L5 12L11 6"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />

                        </svg>

                        Kembali

                    </a>


                    {{-- SIMPAN --}}

                    <button
                        type="submit"
                        class="save-button"
                    >

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >

                            <path
                                d="M5 4H16L19 7V20H5V4Z"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linejoin="round"
                            />

                            <path
                                d="M8 4V9H16V4"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linejoin="round"
                            />

                            <rect
                                x="8"
                                y="13"
                                width="8"
                                height="5"
                                rx="1"
                                stroke="currentColor"
                                stroke-width="1.8"
                            />

                        </svg>

                        Simpan Produk

                    </button>

                </div>

            </div>

        </form>

    </div>

</main>


<script>
    /* =========================================================
       PREVIEW FOTO PRODUK
    ========================================================= */

    document.addEventListener('DOMContentLoaded', function () {

        const imageInput =
            document.getElementById('image');

        const previewBox =
            document.getElementById('imagePreviewBox');

        const previewImage =
            document.getElementById('imagePreview');


        if (!imageInput) {
            return;
        }


        imageInput.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) {

                previewBox.style.display = 'none';

                previewImage.src = '';

                return;
            }


            /* =================================================
               CEK FORMAT
            ================================================= */

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];


            if (!allowedTypes.includes(file.type)) {

                alert(
                    'Format foto harus JPG, JPEG, PNG, atau WEBP.'
                );

                this.value = '';

                previewBox.style.display = 'none';

                previewImage.src = '';

                return;
            }


            /* =================================================
               CEK UKURAN 2 MB
            ================================================= */

            if (file.size > 200 * 1024 * 1024) {

                alert(
                    'Ukuran foto maksimal 200 MB.'
                );

                this.value = '';

                previewBox.style.display = 'none';

                previewImage.src = '';

                return;
            }


            /* =================================================
               TAMPILKAN PREVIEW
            ================================================= */

            const reader = new FileReader();


            reader.onload = function (event) {

                previewImage.src =
                    event.target.result;

                previewBox.style.display =
                    'block';

            };


            reader.readAsDataURL(file);

        });

    });
</script>

@endsection