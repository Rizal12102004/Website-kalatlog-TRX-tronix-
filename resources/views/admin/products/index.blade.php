@extends('layouts.app')

@section('title', 'Kelola Produk - Tronix')

@section('content')

<style>
    /* =========================================================
       GLOBAL
    ========================================================= */

    body {
        margin: 0;
        background: #f3f8fa;
        color: #163746;
        font-family: Arial, Helvetica, sans-serif;
        overflow-x: hidden;
    }

    /* =========================================================
       BACKGROUND LOGO TRX
    ========================================================= */

    body::before {
        content: "";
        position: fixed;

        top: 52%;
        left: 50%;

        width: 750px;
        height: 750px;

        transform: translate(-50%, -50%);

        background-image: url("{{ asset('images/trx-logo.jpg') }}");
        background-repeat: no-repeat;
        background-position: center;
        background-size: contain;

        /* Logo dibuat lebih terlihat tetapi tetap redup */
        opacity: 0.08;

        filter: grayscale(100%);

        z-index: 0;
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
        padding: 0 46px;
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
        width: 70px;
        height: 70px;
        background: #ffffff;
        border-radius: 13px;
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
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -0.5px;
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
        color: #ffffff;
        transform: translateY(-1px);
    }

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
       LOGOUT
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

    .admin-container {
        width: 92%;
        max-width: 1420px;
        margin: 115px auto 70px;

        position: relative;
        z-index: 1;
    }


    /* =========================================================
       HEADER HALAMAN
    ========================================================= */

    .admin-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
        margin-bottom: 65px;
    }

    .title-area {
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .page-icon {
        width: 62px;
        height: 62px;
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

    .page-icon svg {
        width: 32px;
        height: 32px;
    }

    .page-title {
        margin: 0;
        color: #102f3d;
        font-size: 40px;
        font-weight: 800;
        letter-spacing: -1px;
    }

    .page-description {
        margin: 7px 0 0;
        color: #708791;
        font-size: 16px;
    }


    /* =========================================================
       BUTTON TAMBAH PRODUK
    ========================================================= */

    .add-button {
        min-width: 218px;
        height: 59px;
        padding: 0 27px;
        border-radius: 14px;
        background: linear-gradient(
            135deg,
            #0799bd,
            #087fa3
        );
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        text-decoration: none;
        font-size: 16px;
        font-weight: 800;
        box-shadow:
            0 9px 22px rgba(8, 127, 163, 0.20);
        transition: all 0.2s ease;
    }

    .add-button:hover {
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow:
            0 13px 28px rgba(8, 127, 163, 0.27);
    }

    .add-button svg {
        width: 22px;
        height: 22px;
    }


    /* =========================================================
       ALERT
    ========================================================= */

    .success-alert {
        background: #e3f7eb;
        color: #187447;
        border: 1px solid #b9e5cb;
        padding: 13px 18px;
        border-radius: 11px;
        margin-bottom: 20px;
        font-size: 14px;
        font-weight: 700;
    }

    .error-alert {
        background: #fff0f0;
        color: #a32c2c;
        border: 1px solid #f0caca;
        padding: 13px 18px;
        border-radius: 11px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .error-alert ul {
        margin: 0;
        padding-left: 20px;
    }


    /* =========================================================
       TABLE
    ========================================================= */

    .product-table-wrapper {
        width: 100%;
        overflow-x: auto;
        background: #ffffff;
        border: 1px solid #dbe7eb;
        border-radius: 21px;
        box-shadow:
            0 15px 40px rgba(16, 62, 77, 0.07);
    }

    .product-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        min-width: 1100px;
    }

    .product-table thead th {
        background: #f3f9f9;
        color: #456672;
        font-size: 14px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        text-align: left;
        padding: 23px 24px;
        border-bottom: 1px solid #dbe7eb;
    }

    .product-table thead th:first-child {
        border-top-left-radius: 21px;
    }

    .product-table thead th:last-child {
        border-top-right-radius: 21px;
    }

    .product-table tbody td {
        padding: 21px 24px;
        border-bottom: 1px solid #e5edef;
        color: #173b4b;
        font-size: 15px;
        vertical-align: middle;
    }

    .product-table tbody tr:last-child td {
        border-bottom: none;
    }

    .product-table tbody tr:hover {
        background: #fbfdfe;
    }


    /* =========================================================
       FOTO PRODUK
    ========================================================= */

    .admin-product-image {
        width: 82px;
        height: 82px;
        border-radius: 12px;
        object-fit: cover;
        display: block;
        border: 1px solid #dbe4e8;
        background: #f5f8f9;
    }


    /* =========================================================
       NAMA PRODUK
    ========================================================= */

    .product-name {
        font-size: 17px;
        font-weight: 800;
        color: #123b4d;
        margin-bottom: 5px;
    }

    .product-subtitle {
        color: #8ba1aa;
        font-size: 13px;
        font-weight: 600;
    }


    /* =========================================================
       HARGA
    ========================================================= */

    .price-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 14px;
        border-radius: 11px;
        background: #eaf8fb;
        border: 1px solid #c8eaf1;
        color: #0784a5;
        font-size: 15px;
        font-weight: 800;
        white-space: nowrap;
    }

    .price-badge svg {
        width: 17px;
        height: 17px;
    }


    /* =========================================================
       DESKRIPSI
    ========================================================= */

    .description-text {
        max-width: 300px;
        color: #647d87;
        line-height: 1.55;
    }


    /* =========================================================
       STATUS STOK
    ========================================================= */

    .stock-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 16px;
        border-radius: 22px;
        font-size: 13px;
        font-weight: 800;
        white-space: nowrap;
    }

    .stock-available {
        background: #e5f7ed;
        border: 1px solid #b9e5cb;
        color: #187447;
    }

    .stock-empty {
        background: #fff0f0;
        border: 1px solid #f0caca;
        color: #c43d3d;
    }


    /* =========================================================
       AKSI
    ========================================================= */

    .actions {
        display: flex;
        align-items: center;
        gap: 10px;
        white-space: nowrap;
    }

    .edit-link,
    .delete-button {
        height: 44px;
        padding: 0 15px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        font-size: 14px;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .edit-link {
        background: #eef9fb;
        border: 1px solid #c8e7ed;
        color: #0788aa;
        text-decoration: none;
    }

    .edit-link:hover {
        background: #dff3f7;
        color: #067b99;
        transform: translateY(-1px);
    }

    .delete-button {
        background: #fff3f3;
        border: 1px solid #f1cccc;
        color: #c43d3d;
    }

    .delete-button:hover {
        background: #ffe5e5;
        border-color: #eeb4b4;
        transform: translateY(-1px);
    }

    .edit-link svg,
    .delete-button svg {
        width: 17px;
        height: 17px;
    }


    /* =========================================================
       EMPTY STATE
    ========================================================= */

    .empty-state {
        text-align: center;
        padding: 45px 20px !important;
        color: #78909a;
    }


    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 900px) {

        .navbar {
            padding: 0 20px;
        }

        .brand-logo {
            width: 58px;
            height: 58px;
        }

        .brand-name {
            font-size: 24px;
        }

        .admin-info {
            display: none;
        }

        .profile-arrow {
            display: none;
        }

        .admin-container {
            width: calc(100% - 30px);
            margin-top: 65px;
        }

        .admin-header {
            align-items: flex-start;
        }

        .page-title {
            font-size: 32px;
        }

        .page-description {
            font-size: 14px;
        }
    }


    @media (max-width: 600px) {

        .navbar {
            height: auto;
            min-height: 76px;
            padding: 10px 14px;
        }

        .brand {
            gap: 9px;
        }

        .brand-logo {
            width: 50px;
            height: 50px;
            border-radius: 10px;
        }

        .brand-name {
            font-size: 21px;
        }

        .admin-profile-button {
            min-height: 44px;
            padding: 4px 8px 4px 5px;
        }

        .admin-avatar,
        .admin-avatar-default {
            width: 35px;
            height: 35px;
        }

        .logout-button {
            height: 40px;
            padding: 0 12px;
            font-size: 12px;
        }

        .admin-header {
            flex-direction: column;
            gap: 25px;
            margin-bottom: 35px;
        }

        .title-area {
            align-items: flex-start;
        }

        .page-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
        }

        .page-icon svg {
            width: 27px;
            height: 27px;
        }

        .page-title {
            font-size: 28px;
        }

        .page-description {
            line-height: 1.5;
        }

        .add-button {
            width: 100%;
            height: 53px;
        }
    }

    /* =========================================================
       BAHAN
    ========================================================= */

    .bahan-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 9px 16px;
        border-radius: 22px;
        font-size: 13px;
        font-weight: 800;
        white-space: nowrap;
    }

    .bahan-badge.bahan-timah {
        background: #eaf0f4;
        border: 1px solid #cddbe3;
        color: #46606f;
    }

    .bahan-badge.bahan-kuningan {
        background: #fdf3d7;
        border: 1px solid #f0dca0;
        color: #8a5d00;
    }

    .bahan-kosong {
        color: #9bb0b7;
        font-weight: 700;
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

                $profilePhoto =
                    auth()->user()->profile_photo ?? null;

                if ($profilePhoto) {

                    if (
                        str_starts_with(
                            $profilePhoto,
                            'profile/'
                        )
                    ) {

                        $profileUrl =
                            asset(
                                'storage/' .
                                $profilePhoto
                            );

                    } else {

                        $profileUrl =
                            asset(
                                'storage/profile/' .
                                $profilePhoto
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
                    onerror="
                        this.style.display='none';
                        this.nextElementSibling.style.display='flex';
                    "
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
     KONTEN ADMIN
========================================================= --}}

<main class="admin-container">


    {{-- =====================================================
         HEADER HALAMAN
    ====================================================== --}}

    <div class="admin-header">

        <div class="title-area">

            <div class="page-icon">

                {{-- SVG ICON PRODUK --}}

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >

                    <path
                        d="M12 3L20 7.5V16.5L12 21L4 16.5V7.5L12 3Z"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linejoin="round"
                    />

                    <path
                        d="M4 7.5L12 12L20 7.5"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linejoin="round"
                    />

                    <path
                        d="M12 12V21"
                        stroke="currentColor"
                        stroke-width="1.8"
                    />

                </svg>

            </div>


            <div>

                <h1 class="page-title">
                    Kelola Produk
                </h1>

                <p class="page-description">
                    Kelola informasi, harga, foto, bahan, dan deskripsi.
                </p>

            </div>

        </div>


        {{-- TOMBOL TAMBAH PRODUK --}}

        <a
            href="{{ route('admin.products.create') }}"
            class="add-button"
        >

            {{-- SVG PLUS --}}

            <svg
                viewBox="0 0 24 24"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
            >

                <path
                    d="M12 5V19"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                />

                <path
                    d="M5 12H19"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                />

            </svg>

            Tambah Produk

        </a>

    </div>


    {{-- =====================================================
         PESAN SUKSES
    ====================================================== --}}

    @if(session('success'))

        <div class="success-alert">
            {{ session('success') }}
        </div>

    @endif


    {{-- =====================================================
         PESAN ERROR
    ====================================================== --}}

    @if($errors->any())

        <div class="error-alert">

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
         TABEL PRODUK
    ====================================================== --}}

    <div class="product-table-wrapper">

        <table class="product-table">


            {{-- =================================================
                 HEADER TABEL
            ================================================== --}}

            <thead>

                <tr>

                    <th>
                        FOTO
                    </th>

                    <th>
                        PRODUK
                    </th>

                    <th>
                        HARGA
                    </th>

                    <th>
                        DESKRIPSI
                    </th>

                        <th>
                            BAHAN
                        </th>

                    <th>
                        AKSI
                    </th>

                </tr>

            </thead>


            {{-- =================================================
                 DATA PRODUK
            ================================================== --}}

            <tbody>

                @forelse($products as $product)

                    <tr>


                        {{-- FOTO PRODUK --}}

                        <td>

                            @if($product->image)

                                <img
                                    src="{{ asset(
                                        'storage/' .
                                        $product->image
                                    ) }}"
                                    alt="{{ $product->name }}"
                                    class="admin-product-image"
                                >

                            @else

                                <div
                                    class="admin-product-image"
                                    style="
                                        display:flex;
                                        align-items:center;
                                        justify-content:center;
                                        color:#173b4d;
                                        font-weight:bold;
                                    "
                                >
                                    TRX
                                </div>

                            @endif

                        </td>


                        {{-- NAMA PRODUK --}}

                        <td>

                            <div class="product-name">
                                {{ $product->name }}
                            </div>

                            <div class="product-subtitle">
                                Produk Tronix
                            </div>

                        </td>


                        {{-- HARGA PRODUK --}}

                        <td>

                            <span class="price-badge">

                                {{-- SVG TAG HARGA --}}

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    xmlns="http://www.w3.org/2000/svg"
                                >

                                    <path
                                        d="M20 13L13 20L4 11V4H11L20 13Z"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        stroke-linejoin="round"
                                    />

                                    <circle
                                        cx="8"
                                        cy="8"
                                        r="1.3"
                                        fill="currentColor"
                                    />

                                </svg>

                                Rp{{ number_format(
                                    $product->price,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </span>

                        </td>


                        {{-- DESKRIPSI PRODUK --}}

                        <td>

                            <div class="description-text">

                                {{ \Illuminate\Support\Str::limit(
                                    $product->description,
                                    55
                                ) }}

                            </div>

                        </td>


                        {{-- BAHAN --}}

                        <td>

                            @if($product->bahan)
                                <span class="bahan-badge bahan-{{ $product->bahan }}">
                                    {{ ucfirst($product->bahan) }}
                                </span>
                            @else
                                <span class="bahan-kosong">-</span>
                            @endif

                        </td>


                        {{-- AKSI --}}

                        <td>

                            <div class="actions">


                                {{-- EDIT PRODUK --}}

                                <a
                                    href="{{ route(
                                        'admin.products.edit',
                                        $product
                                    ) }}"
                                    class="edit-link"
                                >

                                    {{-- SVG EDIT --}}

                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg"
                                    >

                                        <path
                                            d="M12 20H21"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            stroke-linecap="round"
                                        />

                                        <path
                                            d="M16.5 3.5C16.8978 3.10218 17.4374 2.87868 18 2.87868C18.5626 2.87868 19.1022 3.10218 19.5 3.5C19.8978 3.89782 20.1213 4.43739 20.1213 5C20.1213 5.56261 19.8978 6.10218 19.5 6.5L8 18L3 19L4 14L16.5 3.5Z"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        />

                                    </svg>

                                    Edit

                                </a>


                                {{-- HAPUS PRODUK --}}

                                <form
                                    action="{{ route(
                                        'admin.products.destroy',
                                        $product
                                    ) }}"
                                    method="POST"
                                    style="display:inline"
                                    onsubmit="
                                        return confirm(
                                            'Hapus produk ini?'
                                        )
                                    "
                                >

                                    @csrf

                                    @method('DELETE')


                                    <button
                                        type="submit"
                                        class="delete-button"
                                    >

                                        {{-- SVG DELETE --}}

                                        <svg
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            xmlns="http://www.w3.org/2000/svg"
                                        >

                                            <path
                                                d="M4 7H20"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                stroke-linecap="round"
                                            />

                                            <path
                                                d="M10 11V17"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                stroke-linecap="round"
                                            />

                                            <path
                                                d="M14 11V17"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                stroke-linecap="round"
                                            />

                                            <path
                                                d="M6 7L7 20H17L18 7"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                stroke-linejoin="round"
                                            />

                                            <path
                                                d="M9 7V5C9 4.44772 9.44772 4 10 4H14C14.5523 4 15 4.44772 15 5V7"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                            />

                                        </svg>

                                        Hapus

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>


                @empty

                    {{-- =================================================
                         JIKA BELUM ADA PRODUK
                    ================================================== --}}

                    <tr>

                        <td
                            colspan="6"
                            class="empty-state"
                        >
                            Belum ada produk.
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</main>

@endsection