<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>{{ $product->name }} - Tronix</title>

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

    
/* ===== HALAMAN DETAIL PRODUK ===== */

.detail-container {
    position: relative;
    z-index: 1;
    width: 92%;
    max-width: 1080px;
    margin: 0 auto;
    padding: 45px 0 70px;
}

.back-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 22px;
    color: #087fa3;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
}

.back-link svg {
    width: 18px;
    height: 18px;
}

.back-link:hover {
    text-decoration: underline;
}

.detail-card {
    display: grid;
    grid-template-columns: minmax(0, 1.05fr) minmax(0, 1fr);
    gap: 36px;
    padding: 28px;
    background: rgba(255, 255, 255, 0.97);
    border: 1px solid #dce7ea;
    border-radius: 20px;
    box-shadow: 0 14px 40px rgba(18, 59, 77, 0.09);
}

.detail-image-wrap {
    aspect-ratio: 1 / 1;
    padding: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background: #f5f9fa;
    border-radius: 16px;
}

.detail-image {
    width: 100%;
    height: 100%;
    object-fit: contain;
    border-radius: 10px;
}

.detail-info {
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.detail-name {
    margin-bottom: 18px;
    color: #125d78;
    font-size: 34px;
    line-height: 1.2;
    font-weight: 800;
    overflow-wrap: anywhere;
}

.detail-price-label {
    color: #8a9ca3;
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 4px;
}

.detail-price {
    color: #123b4d;
    font-size: 32px;
    font-weight: 800;
    margin-bottom: 16px;
}

.detail-stock {
    align-self: flex-start;
    padding: 8px 16px;
    border-radius: 999px;
    font-size: 14px;
    font-weight: 700;
}

.detail-stock.stock-available {
    background: #e7f6ee;
}

.detail-stock.stock-empty {
    background: #fdecec;
}

.detail-divider {
    height: 1px;
    margin: 24px 0 20px;
    background: #e3edf0;
}

.detail-section-title {
    margin-bottom: 10px;
    color: #123b4d;
    font-size: 16px;
    font-weight: 800;
}

.detail-description {
    color: #4d6872;
    font-size: 15px;
    line-height: 1.8;
    overflow-wrap: anywhere;
}

.detail-description.is-empty {
    color: #9bb0b7;
    font-style: italic;
}

.detail-back-btn {
    align-self: flex-start;
    margin-top: 28px;
    padding: 12px 24px;
    border-radius: 11px;
    background: #087fa3;
    color: #ffffff;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    border-bottom: 3px solid #0a5f7a;
    transition: background 0.2s ease;
}

.detail-back-btn:hover {
    background: #0a8db5;
}

@media (max-width: 800px) {

    .detail-card {
        grid-template-columns: 1fr;
        gap: 22px;
        padding: 18px;
    }

    .detail-name {
        font-size: 26px;
    }

    .detail-price {
        font-size: 26px;
    }
}

    
/* ===== BAHAN (DETAIL) ===== */

.detail-bahan {
    align-self: flex-start;
    padding: 8px 16px;
    border-radius: 999px;
    font-size: 14px;
    font-weight: 700;
}

.detail-bahan.bahan-timah {
    background: #eaf0f4;
    color: #46606f;
}

.detail-bahan.bahan-kuningan {
    background: #fdf3d7;
    color: #8a5d00;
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
             DETAIL PRODUK
        ====================================================== --}}

        <main class="detail-container">

            <a href="{{ route('katalog') }}" class="back-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 12H5M12 19l-7-7 7-7"/>
                </svg>
                Kembali ke Katalog
            </a>

            <article class="detail-card">

                {{-- FOTO PRODUK --}}
                <div class="detail-image-wrap">
                    @if($product->image)
                        <img
                            src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->name }}"
                            class="detail-image"
                        >
                    @else
                        <div class="no-image">
                            Tidak ada foto
                        </div>
                    @endif
                </div>

                {{-- INFORMASI PRODUK --}}
                <div class="detail-info">

                    <h1 class="detail-name">
                        {{ $product->name }}
                    </h1>

                    <div class="detail-price-label">Harga</div>
                    <div class="detail-price">
                        Rp{{ number_format($product->price, 0, ',', '.') }}
                    </div>

                    @if($product->bahan)
                        <div class="detail-bahan bahan-{{ $product->bahan }}">
                            Bahan: {{ ucfirst($product->bahan) }}
                        </div>
                    @endif

                    <div class="detail-divider"></div>

                    <h2 class="detail-section-title">Deskripsi Produk</h2>

                    @if(filled($product->description))
                        <div class="detail-description">
                            {!! nl2br(e($product->description)) !!}
                        </div>
                    @else
                        <div class="detail-description is-empty">
                            Belum ada deskripsi untuk produk ini.
                        </div>
                    @endif

                    <a href="{{ route('katalog') }}" class="detail-back-btn">
                        Lihat Produk Lainnya
                    </a>

                </div>

            </article>

            <footer class="footer">
                <strong>TRX · Tronix Product Catalog</strong>
                <br>
                Temukan produk Tronix dengan mudah.
                <br>
                © {{ date('Y') }} Tronix · All Rights Reserved
            </footer>

        </main>

</body>
</html>