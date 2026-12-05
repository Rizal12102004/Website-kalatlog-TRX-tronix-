<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Tronix - Katalog Produk</title>

    <style>

        /* =====================================================
           RESET
        ===================================================== */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }



        /* =====================================================
           BODY
        ===================================================== */

        body {

            min-height: 100vh;

            font-family:
                Arial,
                Helvetica,
                sans-serif;

            color: #123b4d;

            background:
                linear-gradient(
                    135deg,
                    #edf6f8 0%,
                    #f7fafb 50%,
                    #eaf4f6 100%
                );

            position: relative;

            overflow-x: hidden;
        }



        /* =====================================================
           BACKGROUND LOGO TRX
        ===================================================== */

        body::before {

            content: "";

            position: fixed;

            width: 700px;
            height: 700px;

            top: 55%;
            left: 50%;

            transform:
                translate(-50%, -50%);

            background-image:
                url("{{ asset('images/trx-logo.jpg') }}");

            background-repeat: no-repeat;

            background-position: center;

            background-size: contain;

            opacity: 0.035;

            filter: grayscale(100%);

            pointer-events: none;

            z-index: -1;
        }



        /* =====================================================
           HEADER
        ===================================================== */

        .navbar {

            width: 100%;

            min-height: 92px;

            padding: 14px 4%;

            background:
                linear-gradient(
                    135deg,
                    #082c3a,
                    #103f50
                );

            border-bottom:
                2px solid #159bc0;

            display: flex;

            align-items: center;

            justify-content: space-between;

            box-shadow:
                0 8px 25px
                rgba(0, 0, 0, 0.12);

            position: relative;

            z-index: 10;
        }



        /* =====================================================
           BRAND
        ===================================================== */

        .brand {

            display: flex;

            align-items: center;

            gap: 18px;
        }



        .brand-logo {

            width: 74px;
            height: 74px;

            background: #ffffff;

            border-radius: 13px;

            display: flex;

            align-items: center;

            justify-content: center;

            overflow: hidden;

            box-shadow:
                0 6px 18px
                rgba(0, 0, 0, 0.16);
        }



        .brand-logo img {

            width: 58px;
            height: 58px;

            object-fit: contain;
        }



        .brand-info {

            display: flex;

            flex-direction: column;

            gap: 3px;
        }



        .brand-name {

            color: white;

            font-size: 30px;

            font-weight: 800;

            letter-spacing: -0.5px;
        }



        .brand-subtitle {

            color: #b8d1d9;

            font-size: 14px;

            font-weight: 500;
        }



        /* =====================================================
           ADMIN BUTTON
        ===================================================== */

        .admin-login {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            gap: 9px;

            padding: 11px 19px;

            border:
                1px solid
                rgba(255,255,255,0.45);

            border-radius: 30px;

            color: white;

            text-decoration: none;

            font-size: 14px;

            font-weight: 700;

            background:
                rgba(255,255,255,0.04);

            transition:
                all 0.25s ease;
        }



        .admin-login:hover {

            background:
                rgba(255,255,255,0.12);

            border-color:
                #57c5df;

            transform:
                translateY(-2px);
        }



        .admin-login svg {

            width: 18px;
            height: 18px;
        }



        /* =====================================================
           MAIN
        ===================================================== */

        .catalog-container {

            width: 92%;

            max-width: 1180px;

            margin: 0 auto;

            padding: 55px 0 70px;
        }



        /* =====================================================
           HEADER KATALOG
        ===================================================== */

        .catalog-heading {

            display: flex;

            align-items: flex-end;

            justify-content: space-between;

            gap: 30px;

            margin-bottom: 38px;
        }



        .heading-content {

            max-width: 650px;
        }



        .heading-label {

            display: inline-flex;

            align-items: center;

            gap: 8px;

            color: #087fa3;

            font-size: 12px;

            font-weight: 800;

            letter-spacing: 1px;

            text-transform: uppercase;

            margin-bottom: 10px;
        }



        .heading-label svg {

            width: 17px;
            height: 17px;
        }



        .catalog-title {

            color: #123b4d;

            font-size: 42px;

            line-height: 1.1;

            font-weight: 800;

            letter-spacing: -1px;

            margin-bottom: 10px;
        }



        .catalog-description {

            color: #71858d;

            font-size: 15px;

            line-height: 1.7;
        }



        /* =====================================================
           SEARCH
        ===================================================== */

        .search-box {

            width: 300px;

            flex-shrink: 0;

            position: relative;
        }



        .search-box svg {

            position: absolute;

            left: 15px;

            top: 50%;

            transform:
                translateY(-50%);

            width: 18px;
            height: 18px;

            color: #6e858d;
        }



        .search-input {

            width: 100%;

            height: 48px;

            padding:
                0 16px 0 45px;

            border:
                1px solid #d7e4e8;

            border-radius: 13px;

            outline: none;

            background: #ffffff;

            color: #123b4d;

            font-size: 14px;

            box-shadow:
                0 7px 20px
                rgba(18, 59, 77, 0.07);

            transition:
                all 0.2s ease;
        }



        .search-input:focus {

            border-color:
                #1297b9;

            box-shadow:
                0 0 0 4px
                rgba(18, 151, 185, 0.10);
        }



        /* =====================================================
           PRODUCT GRID
        ===================================================== */

        .product-grid {

            display: grid;

            grid-template-columns:
                repeat(3, minmax(0, 1fr));

            gap: 24px;

            align-items: stretch;
        }



        /* =====================================================
           PRODUCT CARD
        ===================================================== */

        .product-card {

            width: 100%;

            background:
                rgba(255,255,255,0.97);

            border:
                1px solid #dce7ea;

            border-radius: 18px;

            overflow: hidden;

            box-shadow:
                0 10px 30px
                rgba(18, 59, 77, 0.07);

            transition:
                transform 0.25s ease,
                box-shadow 0.25s ease,
                border-color 0.25s ease;

            display: flex;

            flex-direction: column;

            min-width: 0;
        }



        .product-card:hover {

            transform:
                translateY(-6px);

            box-shadow:
                0 18px 40px
                rgba(18, 59, 77, 0.13);

            border-color:
                #bcdce4;
        }



        /* =====================================================
           PRODUCT IMAGE
        ===================================================== */

        .product-image-wrapper {

            width: 100%;

            aspect-ratio: 4 / 3;

            min-height: 230px;

            padding: 14px;

            background: #f5f9fa;

            position: relative;

            display: flex;

            align-items: center;

            justify-content: center;

            overflow: hidden;
        }



        .product-image {

            width: 100%;

            height: 100%;

            object-fit: contain;

            object-position: center;

            display: block;

            border-radius: 10px;

            transition:
                transform 0.3s ease;
        }



        .product-card:hover .product-image {

            transform:
                scale(1.025);
        }



        /* =====================================================
           NO IMAGE
        ===================================================== */

        .no-image {

            width: 100%;

            height: 100%;

            border-radius: 10px;

            background:
                linear-gradient(
                    135deg,
                    #edf5f7,
                    #e4eef1
                );

            display: flex;

            flex-direction: column;

            align-items: center;

            justify-content: center;

            color: #7b929b;

            gap: 8px;

            font-size: 13px;

            font-weight: 600;
        }



        .no-image svg {

            width: 38px;

            height: 38px;

            color: #7fa1ab;
        }



        /* =====================================================
           PRODUCT CONTENT
        ===================================================== */

        .product-content {

            padding: 22px;

            display: flex;

            flex-direction: column;

            flex: 1;

            min-width: 0;
        }



        .product-name {

            color: #125d78;

            font-size: 21px;

            line-height: 1.3;

            font-weight: 800;

            margin-bottom: 8px;

            overflow-wrap: anywhere;
        }



        .product-description {

            color: #71838b;

            font-size: 14px;

            line-height: 1.65;

            min-height: 46px;

            margin-bottom: 18px;

            display: -webkit-box;

            -webkit-box-orient: vertical;

            -webkit-line-clamp: 3;

            overflow: hidden;
        }



        /* =====================================================
           PRODUCT BOTTOM
        ===================================================== */

        .product-bottom {

            margin-top: auto;

            padding-top: 17px;

            border-top:
                1px solid #edf1f2;

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 12px;
        }



        .product-price-label {

            color: #91a1a7;

            font-size: 11px;

            font-weight: 600;

            margin-bottom: 3px;
        }



        .product-price {

            color: #123b4d;

            font-size: 18px;

            font-weight: 800;

            white-space: nowrap;
        }



        /* =====================================================
           STATUS STOK
        ===================================================== */

        .stock-status {
            margin-top: 8px;
            font-size: 13px;
            font-weight: 700;
        }

        .stock-available {
            color: #16804a;
        }

        .stock-empty {
            color: #c03939;
        }



        /* =====================================================
           EMPTY STATE
        ===================================================== */

        .empty-state {

            grid-column: 1 / -1;

            padding: 65px 30px;

            background:
                rgba(255,255,255,0.92);

            border:
                1px solid #dce7ea;

            border-radius: 18px;

            text-align: center;
        }



        .empty-icon {

            width: 60px;

            height: 60px;

            margin:
                0 auto 15px;

            color: #5f929f;
        }



        .empty-state h3 {

            color: #123b4d;

            font-size: 20px;

            margin-bottom: 7px;
        }



        .empty-state p {

            color: #84949a;

            font-size: 14px;
        }



        /* =====================================================
           FOOTER
        ===================================================== */

        .footer {

            border-top:
                1px solid #dce7ea;

            margin-top: 55px;

            padding-top: 24px;

            text-align: center;

            color: #8a9ca3;

            font-size: 12px;

            line-height: 1.7;
        }



        .footer strong {

            color: #58727c;
        }



        /* =====================================================
           RESPONSIVE TABLET
        ===================================================== */

        @media (max-width: 900px) {

            .product-grid {

                grid-template-columns:
                    repeat(2, minmax(0, 1fr));
            }



            .catalog-heading {

                align-items:
                    flex-start;

                flex-direction:
                    column;
            }



            .search-box {

                width: 100%;
            }



            .product-image-wrapper {

                aspect-ratio: 4 / 3;

                min-height: 210px;
            }
        }



        /* =====================================================
           RESPONSIVE HP
        ===================================================== */

        @media (max-width: 600px) {

            .navbar {

                padding:
                    12px 18px;
            }



            .brand-logo {

                width: 58px;

                height: 58px;
            }



            .brand-logo img {

                width: 46px;

                height: 46px;
            }



            .brand-name {

                font-size: 23px;
            }



            .brand-subtitle {

                font-size: 12px;
            }



            .admin-login {

                width: 42px;

                height: 42px;

                padding: 0;

                border-radius: 50%;
            }



            .admin-login span {

                display: none;
            }



            .catalog-container {

                width: 90%;

                padding:
                    38px 0 50px;
            }



            .catalog-title {

                font-size: 32px;
            }



            .catalog-description {

                font-size: 14px;
            }



            .product-grid {

                grid-template-columns: 1fr;

                gap: 18px;
            }



            .product-image-wrapper {

                aspect-ratio: 4 / 3;

                min-height: 0;

                height: auto;

                padding: 12px;
            }



            .product-content {

                padding: 18px;
            }



            .product-name {

                font-size: 19px;
            }



            .product-description {

                font-size: 13px;

                line-height: 1.6;
            }
        }



        /* =====================================================
           VERY SMALL HP
        ===================================================== */

        @media (max-width: 380px) {

            .brand {

                gap: 10px;
            }



            .brand-subtitle {

                display: none;
            }



            .product-bottom {

                align-items:
                    flex-start;

                flex-direction:
                    column;
            }



            .product-image-wrapper {

                padding: 10px;
            }
        }

        /* =====================================================
           RUNNING TEXT
        ===================================================== */

        .running-text {
            width: 100%;
            overflow: hidden;
            background: #082c3a;
            border-bottom: 2px solid #159bc0;
            padding: 10px 0;
            white-space: nowrap;
            position: relative;
            z-index: 5;
        }

        .running-text-track {
            display: inline-flex;
            width: max-content;
            animation: running-text-scroll 28s linear infinite;
        }

        .running-text:hover .running-text-track {
            animation-play-state: paused;
        }

        .running-text-item {
            display: inline-block;
            padding-right: 80px;
            font-size: 16px;
            font-weight: 800;
            letter-spacing: 0.5px;
        }

        .running-text-item::before {
            content: "\2605";
            margin-right: 12px;
            color: #ffd740;
        }

        /* Tiap kata punya warna sendiri dan berkedip bergantian */
        .running-text-item .w {
            display: inline-block;
            margin-right: 6px;
            animation: running-text-blink 1.4s ease-in-out infinite;
        }

        .running-text-item .w:nth-child(1) { color: #ff5252; animation-delay: 0s;    }
        .running-text-item .w:nth-child(2) { color: #ffd740; animation-delay: 0.2s;  }
        .running-text-item .w:nth-child(3) { color: #69f0ae; animation-delay: 0.4s;  }
        .running-text-item .w:nth-child(4) { color: #40c4ff; animation-delay: 0.6s;  }
        .running-text-item .w:nth-child(5) { color: #ff80ab; animation-delay: 0.8s;  }
        .running-text-item .w:nth-child(6) { color: #ffab40; animation-delay: 1.0s;  }
        .running-text-item .w:nth-child(7) { color: #b388ff; animation-delay: 1.2s;  }

        @keyframes running-text-scroll {
            from { transform: translateX(0); }
            to   { transform: translateX(-50%); }
        }

        @keyframes running-text-blink {
            0%, 100% { opacity: 1;    }
            50%      { opacity: 0.15; }
        }

        @media (prefers-reduced-motion: reduce) {
            .running-text-track,
            .running-text-item .w {
                animation: none;
            }
        }

    
/* ===== TOMBOL FILTER + PANEL (DI SAMPING KOTAK CARI) ===== */

.search-filter {
    position: relative;
    width: 430px;
    flex-shrink: 0;
}

.search-row {
    display: flex;
    align-items: center;
    gap: 10px;
}

.search-row .search-box {
    flex: 1;
    width: auto;
    min-width: 0;
}

.filter-toggle {
    height: 48px;
    padding: 0 16px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border: 1px solid #d7e4e8;
    border-radius: 13px;
    background: #ffffff;
    color: #123b4d;
    font-size: 14px;
    font-weight: 700;
    font-family: inherit;
    cursor: pointer;
    box-shadow: 0 7px 20px rgba(18, 59, 77, 0.07);
    transition: all 0.2s ease;
    flex-shrink: 0;
}

.filter-toggle svg {
    width: 18px;
    height: 18px;
}

.filter-toggle:hover,
.filter-toggle[aria-expanded="true"] {
    border-color: #087fa3;
    color: #087fa3;
}

.filter-badge {
    min-width: 20px;
    height: 20px;
    padding: 0 6px;
    border-radius: 10px;
    background: #087fa3;
    color: #ffffff;
    font-size: 12px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.filter-dropdown {
    position: absolute;
    right: 0;
    top: calc(100% + 12px);
    width: 100%;
    min-width: 340px;
    z-index: 60;
    padding: 20px;
    display: flex;
    flex-direction: column;
    gap: 14px;
    background: #ffffff;
    border: 1px solid #dce7ea;
    border-radius: 16px;
    box-shadow: 0 18px 45px rgba(18, 59, 77, 0.18);
}

.filter-dropdown[hidden] {
    display: none;
}

.filter-dropdown-title {
    font-size: 16px;
    font-weight: 800;
    color: #123b4d;
}

.filter-label {
    display: block;
    margin-bottom: 6px;
    font-size: 12px;
    font-weight: 700;
    color: #5f7882;
}

.filter-two {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
}

.filter-input,
.filter-select {
    width: 100%;
    height: 44px;
    border: 1px solid #d7e4e8;
    border-radius: 10px;
    outline: none;
    background: #ffffff;
    color: #123b4d;
    font-size: 14px;
    font-family: inherit;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.filter-input {
    padding: 0 12px;
}

.filter-input::placeholder {
    color: #9bb0b7;
}

.filter-select {
    padding: 0 36px 0 12px;
    cursor: pointer;
    appearance: none;
    -webkit-appearance: none;
    background-image:
        url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'><path d='M1 1l5 5 5-5z' fill='%23627d86'/></svg>");
    background-repeat: no-repeat;
    background-position: right 13px center;
}

.filter-input:focus,
.filter-select:focus {
    border-color: #087fa3;
    box-shadow: 0 0 0 3px rgba(8, 127, 163, 0.14);
}

.filter-actions {
    display: flex;
    gap: 10px;
    margin-top: 4px;
}

.filter-apply,
.filter-reset {
    height: 44px;
    flex: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 700;
    font-family: inherit;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.2s ease;
}

.filter-apply {
    border: none;
    border-bottom: 3px solid #0a5f7a;
    background: #087fa3;
    color: #ffffff;
}

.filter-apply:hover {
    background: #0a8db5;
}

.filter-reset {
    border: 1px solid #d7e4e8;
    background: #ffffff;
    color: #c03939;
}

.filter-reset:hover {
    background: #fdf3f3;
    border-color: #e9b9b9;
}

/* Ringkasan hasil filter */

.result-bar {
    margin-bottom: 20px;
    padding: 14px 18px;
    background: #ffffff;
    border: 1px solid #dce7ea;
    border-radius: 12px;
    font-size: 14px;
    color: #5f7882;
}

.result-bar strong {
    color: #123b4d;
}

.empty-reset-link {
    display: inline-block;
    margin-top: 16px;
    padding: 10px 22px;
    border-radius: 10px;
    background: #087fa3;
    color: #ffffff;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
}

@media (max-width: 900px) {

    .search-filter {
        width: 100%;
    }

    .filter-dropdown {
        min-width: 0;
    }
}

@media (max-width: 420px) {

    .filter-toggle span.filter-text {
        display: none;
    }

    .filter-two {
        grid-template-columns: 1fr;
    }
}

    
/* ===== KARTU PRODUK BISA DIKLIK (menuju halaman detail) ===== */

.product-card {
    position: relative;
}

.card-link {
    position: absolute;
    inset: 0;
    z-index: 2;
    border-radius: 18px;
}

.card-link:focus-visible {
    outline: 3px solid #087fa3;
    outline-offset: -3px;
}

    
/* ===== LABEL BAHAN ===== */

.bahan-chip {
    display: inline-block;
    margin-top: 10px;
    padding: 5px 13px;
    border-radius: 999px;
    font-size: 12.5px;
    font-weight: 700;
}

.bahan-chip.bahan-timah {
    background: #eaf0f4;
    color: #46606f;
}

.bahan-chip.bahan-kuningan {
    background: #fdf3d7;
    color: #8a5d00;
}

    
/* ===== KARTU TANPA DESKRIPSI (deskripsi hanya di halaman detail) ===== */

.product-card .product-name {
    margin-bottom: 22px;
}

    </style>

</head>



<body>



    {{-- =====================================================
         NAVBAR
    ====================================================== --}}

    <header class="navbar">

        {{-- BRAND TRONIX --}}

        <div class="brand">

            <div class="brand-logo">

                <img
                    src="{{ asset('images/trx-logo.jpg') }}"
                    alt="Logo TRX Tronix"
                >

            </div>



            <div class="brand-info">

                <div class="brand-name">
                    Tronix
                </div>

                <div class="brand-subtitle">
                    Katalog Produk
                </div>

            </div>

        </div>



        {{-- LOGIN ADMIN --}}

        <a
            href="{{ route('login') }}"
            class="admin-login"
        >

            <svg
                viewBox="0 0 24 24"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
            >

                <path
                    d="M15 7L20 12L15 17"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                />

                <path
                    d="M20 12H9"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                />

                <path
                    d="M12 5H6C5.44772 5 5 5.44772 5 6V18C5 18.5523 5.44772 19 6 19H12"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                />

            </svg>

            <span>
                Masuk sebagai admin
            </span>

        </a>

    </header>

    {{-- =====================================================
         RUNNING TEXT
    ====================================================== --}}
    <div class="running-text" aria-label="Selamat datang di website TRX Tronix Atribut">
        <div class="running-text-track" aria-hidden="true">
            @for ($i = 0; $i < 8; $i++)
                <span class="running-text-item">
                    <span class="w">Selamat</span>
                    <span class="w">datang</span>
                    <span class="w">di</span>
                    <span class="w">website</span>
                    <span class="w">TRX</span>
                    <span class="w">Tronix</span>
                    <span class="w">Atribut</span>
                </span>
            @endfor
        </div>
    </div>




    {{-- =====================================================
         MAIN CATALOG
    ====================================================== --}}

    <main class="catalog-container">



        {{-- =================================================
             HEADER
        ================================================== --}}

        <section class="catalog-heading">

            <div class="heading-content">

                <div class="heading-label">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >

                        <path
                            d="M4 7.5L12 3L20 7.5V16.5L12 21L4 16.5V7.5Z"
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

                    Tronix Collection

                </div>



                <h1 class="catalog-title">
                    Katalog Produk
                </h1>



                <p class="catalog-description">

                    Jelajahi berbagai produk Tronix
                    lengkap dengan informasi harga dan bahan.
                    Klik produk untuk melihat detail dan deskripsinya.

                </p>

            </div>



        {{-- SEARCH + FILTER --}}
            @php
                $activeFilterCount =
                    (($minPrice !== null || $maxPrice !== null) ? 1 : 0) +
                    ($bahan !== null ? 1 : 0) +
                    ($sort !== 'terbaru' ? 1 : 0);
            @endphp

            <form
                method="GET"
                action="{{ route('katalog') }}"
                class="search-filter"
                id="searchFilterForm"
            >

                <div class="search-row">

                    {{-- KOTAK CARI --}}
                    <div class="search-box">
                        <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >

                    <circle
                        cx="11"
                        cy="11"
                        r="6.5"
                        stroke="currentColor"
                        stroke-width="1.8"
                    />

                    <path
                        d="M16 16L20 20"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                    />

                </svg>
                        <input
                            type="text"
                            id="productSearch"
                            name="q"
                            class="search-input"
                            placeholder="Cari produk..."
                            autocomplete="off"
                            value="{{ $keyword }}"
                        >
                    </div>

                    {{-- TOMBOL FILTER --}}
                    <button
                        type="button"
                        class="filter-toggle"
                        id="filterToggle"
                        aria-expanded="false"
                        aria-controls="filterPanel"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 5h18l-7 8v6l-4 2v-8L3 5z"/>
                        </svg>
                        <span class="filter-text">Filter</span>
                        @if($activeFilterCount > 0)
                            <span class="filter-badge">{{ $activeFilterCount }}</span>
                        @endif
                    </button>

                </div>

                {{-- PANEL FILTER --}}
                <div class="filter-dropdown" id="filterPanel" hidden>

                    <div class="filter-dropdown-title">
                        Filter Produk
                    </div>

                    {{-- RENTANG HARGA --}}
                    <div>
                        <label class="filter-label">Rentang harga (Rp)</label>
                        <div class="filter-two">
                            <input
                                type="text"
                                inputmode="numeric"
                                name="min_price"
                                class="filter-input js-rupiah"
                                placeholder="Harga min"
                                autocomplete="off"
                                value="{{ $minPrice !== null ? number_format($minPrice, 0, ',', '.') : '' }}"
                            >
                            <input
                                type="text"
                                inputmode="numeric"
                                name="max_price"
                                class="filter-input js-rupiah"
                                placeholder="Harga maks"
                                autocomplete="off"
                                value="{{ $maxPrice !== null ? number_format($maxPrice, 0, ',', '.') : '' }}"
                            >
                        </div>
                    </div>

                    {{-- BAHAN --}}
                    <div>
                        <label class="filter-label" for="bahan">Bahan</label>
                        <select id="bahan" name="bahan" class="filter-select">
                            <option value="">Semua</option>
                            <option value="timah" {{ $bahan === 'timah' ? 'selected' : '' }}>
                                Timah
                            </option>
                            <option value="kuningan" {{ $bahan === 'kuningan' ? 'selected' : '' }}>
                                Kuningan
                            </option>
                        </select>
                    </div>

                    {{-- URUTAN --}}
                    <div>
                        <label class="filter-label" for="sort">Urutkan</label>
                        <select id="sort" name="sort" class="filter-select">
                            <option value="terbaru" {{ $sort === 'terbaru' ? 'selected' : '' }}>
                                Terbaru
                            </option>
                            <option value="termurah" {{ $sort === 'termurah' ? 'selected' : '' }}>
                                Harga Termurah
                            </option>
                            <option value="termahal" {{ $sort === 'termahal' ? 'selected' : '' }}>
                                Harga Termahal
                            </option>
                        </select>
                    </div>

                    {{-- TOMBOL --}}
                    <div class="filter-actions">
                        <a href="{{ route('katalog') }}" class="filter-reset">
                            Reset
                        </a>
                        <button type="submit" class="filter-apply">
                            Terapkan
                        </button>
                    </div>

                </div>

            </form>
</section>



        {{-- RINGKASAN HASIL PENCARIAN / FILTER --}}
        @if($isFiltered)
            <div class="result-bar">
                Menampilkan <strong>{{ $products->count() }}</strong> produk

                @if($keyword !== '')
                    untuk "<strong>{{ $keyword }}</strong>"
                @endif

                @if($minPrice !== null && $maxPrice !== null)
                    · harga
                    <strong>Rp{{ number_format($minPrice, 0, ',', '.') }}</strong>
                    sampai
                    <strong>Rp{{ number_format($maxPrice, 0, ',', '.') }}</strong>
                @elseif($minPrice !== null)
                    · harga mulai
                    <strong>Rp{{ number_format($minPrice, 0, ',', '.') }}</strong>
                @elseif($maxPrice !== null)
                    · harga sampai
                    <strong>Rp{{ number_format($maxPrice, 0, ',', '.') }}</strong>
                @endif

                @if($bahan !== null)
                    · bahan <strong>{{ ucfirst($bahan) }}</strong>
                @endif

            </div>
        @endif

        {{-- =================================================
             PRODUCT GRID
        ================================================== --}}

        <section
            class="product-grid"
            id="productGrid"
        >

            @forelse($products as $product)

                <article
                    class="product-card"
                    data-product-name="{{ strtolower($product->name) }}"
                >

                    {{-- LINK KE HALAMAN DETAIL (seluruh kartu bisa diklik) --}}
                    <a
                        href="{{ route('katalog.show', $product) }}"
                        class="card-link"
                        aria-label="Lihat detail {{ $product->name }}"
                    ></a>


                    {{-- FOTO PRODUK --}}

                    <div class="product-image-wrapper">

                        @if($product->image)

                            <img
                                src="{{ asset('storage/' . $product->image) }}"
                                alt="{{ $product->name }}"
                                class="product-image"
                                loading="lazy"
                            >

                        @else

                            <div class="no-image">

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    xmlns="http://www.w3.org/2000/svg"
                                >

                                    <rect
                                        x="3"
                                        y="4"
                                        width="18"
                                        height="16"
                                        rx="2"
                                        stroke="currentColor"
                                        stroke-width="1.6"
                                    />

                                    <circle
                                        cx="8"
                                        cy="9"
                                        r="1.5"
                                        stroke="currentColor"
                                        stroke-width="1.6"
                                    />

                                    <path
                                        d="M4 17L9 12L13 16L16 13L20 17"
                                        stroke="currentColor"
                                        stroke-width="1.6"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />

                                </svg>

                                Tidak ada foto

                            </div>

                        @endif

                    </div>



                    {{-- INFORMASI PRODUK --}}

                    <div class="product-content">

                        <h2 class="product-name">

                            {{ $product->name }}

                        </h2>



                        {{-- PRODUCT BOTTOM --}}

                        <div class="product-bottom">

                            <div>

                                <div class="product-price-label">
                                    Harga
                                </div>

                                <div class="product-price">

                                    Rp{{ number_format(
                                        $product->price,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </div>

                                @if($product->bahan)
                                    <div class="bahan-chip bahan-{{ $product->bahan }}">
                                        Bahan: {{ ucfirst($product->bahan) }}
                                    </div>
                                @endif


                            </div>

                        </div>

                    </div>

                </article>

            @empty

                <div class="empty-state">

                    <svg
                        class="empty-icon"
                        viewBox="0 0 24 24"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >

                        <path
                            d="M4 7H20"
                            stroke="currentColor"
                            stroke-width="1.7"
                            stroke-linecap="round"
                        />

                        <path
                            d="M6 7L7 20H17L18 7"
                            stroke="currentColor"
                            stroke-width="1.7"
                            stroke-linejoin="round"
                        />

                        <path
                            d="M9 7V5C9 4.44772 9.44772 4 10 4H14C14.5523 4 15 4.44772 15 5V7"
                            stroke="currentColor"
                            stroke-width="1.7"
                        />

                    </svg>



                    @if($isFiltered)

                        <h3>
                            Produk Tidak Ditemukan
                        </h3>
                        <p>
                            Tidak ada produk yang cocok
                            dengan pencarian atau filter Anda.
                        </p>
                        <a href="{{ route('katalog') }}" class="empty-reset-link">
                            Tampilkan Semua Produk
                        </a>

                    @else

                        <h3>
                            Belum Ada Produk
                        </h3>
                        <p>
                            Produk Tronix belum tersedia
                            di dalam katalog.
                        </p>

                    @endif

                </div>

            @endforelse

        </section>



        {{-- =================================================
             FOOTER
        ================================================== --}}

        <footer class="footer">

            <strong>
                TRX · Tronix Product Catalog
            </strong>

            <br>

            Temukan produk Tronix dengan mudah.

            <br>

            © {{ date('Y') }} Tronix · All Rights Reserved

        </footer>

    </main>



    {{-- =====================================================
         SEARCH JAVASCRIPT
    ====================================================== --}}

    <script>

        const searchInput =
            document.getElementById('productSearch');

        const productCards =
            document.querySelectorAll('.product-card');



        if (searchInput) {

            searchInput.addEventListener(
                'input',
                function () {

                    const keyword =
                        this.value
                            .toLowerCase()
                            .trim();



                    productCards.forEach(
                        function (card) {

                            const productName =
                                card.dataset.productName;



                            if (
                                productName.includes(keyword)
                            ) {

                                card.style.display =
                                    'flex';

                            } else {

                                card.style.display =
                                    'none';

                            }

                        }
                    );

                }
            );

        }

    
        // =====================================================
        // PANEL FILTER: buka / tutup
        // =====================================================
        const filterToggle = document.getElementById('filterToggle');
        const filterPanel  = document.getElementById('filterPanel');

        function setFilterOpen(open) {
            if (!filterToggle || !filterPanel) return;
            if (open) {
                filterPanel.removeAttribute('hidden');
            } else {
                filterPanel.setAttribute('hidden', '');
            }
            filterToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        }

        if (filterToggle && filterPanel) {

            filterToggle.addEventListener('click', function (e) {
                e.stopPropagation();
                setFilterOpen(filterPanel.hasAttribute('hidden'));
            });

            // Klik di luar panel -> tutup
            document.addEventListener('click', function (e) {
                if (
                    !filterPanel.contains(e.target) &&
                    !filterToggle.contains(e.target)
                ) {
                    setFilterOpen(false);
                }
            });

            // Tombol Esc -> tutup
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    setFilterOpen(false);
                }
            });
        }

        // =====================================================
        // FORMAT RUPIAH SAAT MENGETIK (10000 -> 10.000)
        // =====================================================
        document.querySelectorAll('.js-rupiah').forEach(function (input) {
            input.addEventListener('input', function () {
                const digits = this.value.replace(/\D/g, '');
                this.value = digits
                    ? digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.')
                    : '';
            });
        });
    </script>

</body>

</html>