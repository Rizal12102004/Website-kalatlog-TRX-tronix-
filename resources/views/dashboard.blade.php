<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Selamat Datang - Tronix</title>


    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        html {
            scroll-behavior: smooth;
        }


        body {

            min-height: 100vh;

            font-family:
                Arial,
                Helvetica,
                sans-serif;

            background:
                linear-gradient(
                    135deg,
                    #eef7f9 0%,
                    #f8fbfc 45%,
                    #e8f3f6 100%
                );

            color: #163746;

            display: flex;

            align-items: center;

            justify-content: center;

            position: relative;

            overflow-x: hidden;

            padding: 35px 20px;
        }


        /* =====================================================
           BACKGROUND DECORATION
        ===================================================== */

        body::before {

            content: "";

            position: fixed;

            width: 650px;
            height: 650px;

            top: -220px;
            right: -220px;

            border-radius: 50%;

            background:
                radial-gradient(
                    circle,
                    rgba(7, 155, 192, 0.14),
                    transparent 68%
                );

            pointer-events: none;
        }


        body::after {

            content: "";

            position: fixed;

            width: 500px;
            height: 500px;

            bottom: -220px;
            left: -180px;

            border-radius: 50%;

            background:
                radial-gradient(
                    circle,
                    rgba(18, 59, 77, 0.09),
                    transparent 70%
                );

            pointer-events: none;
        }


        /* =====================================================
           BACKGROUND LOGO TRX
        ===================================================== */

        .background-logo {

            position: fixed;

            top: 50%;
            left: 50%;

            width: 620px;
            height: 620px;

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

            z-index: 0;
        }


        /* =====================================================
           MAIN WRAPPER
        ===================================================== */

        .welcome-wrapper {

            width: 100%;

            max-width: 1050px;

            position: relative;

            z-index: 2;
        }


        /* =====================================================
           MAIN CARD
        ===================================================== */

        .welcome-card {

            width: 100%;

            background:
                rgba(255, 255, 255, 0.94);

            border:
                1px solid rgba(211, 227, 232, 0.95);

            border-radius: 28px;

            overflow: hidden;

            box-shadow:
                0 25px 70px
                rgba(18, 59, 77, 0.13);

            position: relative;
        }


        /* =====================================================
           TOP BAR
        ===================================================== */

        .top-bar {

            height: 7px;

            background:
                linear-gradient(
                    90deg,
                    #087fa3,
                    #19aecb,
                    #6dcbdc,
                    #087fa3
                );
        }


        /* =====================================================
           CONTENT
        ===================================================== */

        .welcome-content {

            display: grid;

            grid-template-columns:
                1.05fr
                0.95fr;

            min-height: 570px;
        }


        /* =====================================================
           LEFT SIDE
        ===================================================== */

        .welcome-left {

            padding:
                65px 55px 55px;

            display: flex;

            flex-direction: column;

            justify-content: center;
        }


        /* =====================================================
           BRAND
        ===================================================== */

        .brand-label {

            display: inline-flex;

            align-items: center;

            gap: 9px;

            color: #0788aa;

            font-size: 13px;

            font-weight: 800;

            letter-spacing: 1.6px;

            margin-bottom: 20px;

            text-transform: uppercase;
        }


        .brand-dot {

            width: 9px;
            height: 9px;

            border-radius: 50%;

            background: #079bc0;

            box-shadow:
                0 0 0 5px
                rgba(7, 155, 192, 0.10);
        }


        /* =====================================================
           TITLE
        ===================================================== */

        .welcome-title {

            color: #123b4d;

            font-size: 52px;

            line-height: 1.08;

            font-weight: 800;

            letter-spacing: -1.8px;

            margin-bottom: 15px;
        }


        .welcome-title span {

            color: #0788aa;
        }


        /* =====================================================
           SUBTITLE
        ===================================================== */

        .welcome-subtitle {

            color: #476b79;

            font-size: 21px;

            line-height: 1.45;

            font-weight: 600;

            max-width: 550px;

            margin-bottom: 17px;
        }


        /* =====================================================
           DESCRIPTION
        ===================================================== */

        .welcome-description {

            color: #7b9099;

            font-size: 15px;

            line-height: 1.75;

            max-width: 540px;

            margin-bottom: 30px;
        }


        /* =====================================================
           CTA
        ===================================================== */

        .button-group {

            display: flex;

            align-items: center;

            gap: 13px;

            flex-wrap: wrap;
        }


        .catalog-button {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            gap: 10px;

            min-height: 52px;

            padding:
                0 25px;

            background:
                linear-gradient(
                    135deg,
                    #0799bd,
                    #087fa3
                );

            color: #ffffff;

            text-decoration: none;

            border-radius: 12px;

            font-size: 14px;

            font-weight: 800;

            box-shadow:
                0 9px 23px
                rgba(8, 127, 163, 0.22);

            transition:
                all 0.25s ease;
        }


        .catalog-button:hover {

            transform:
                translateY(-3px);

            box-shadow:
                0 13px 28px
                rgba(8, 127, 163, 0.28);
        }


        .catalog-button-arrow {

            font-size: 20px;

            line-height: 1;

            transition:
                transform 0.2s ease;
        }


        .catalog-button:hover
        .catalog-button-arrow {

            transform:
                translateX(4px);
        }


        /* =====================================================
           SMALL INFO
        ===================================================== */

        .quality-info {

            display: flex;

            align-items: center;

            gap: 10px;

            margin-top: 30px;

            color: #718992;

            font-size: 12px;

            font-weight: 600;
        }


        .quality-icon {

            width: 28px;
            height: 28px;

            border-radius: 50%;

            background: #e6f6fa;

            color: #078faf;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 14px;

            font-weight: 800;
        }


        /* =====================================================
           RIGHT SIDE
        ===================================================== */

        .welcome-right {

            position: relative;

            background:
                linear-gradient(
                    145deg,
                    #082b39,
                    #0c4658
                );

            display: flex;

            align-items: center;

            justify-content: center;

            overflow: hidden;

            padding: 40px;
        }


        .welcome-right::before {

            content: "";

            position: absolute;

            width: 420px;
            height: 420px;

            border-radius: 50%;

            border:
                1px solid
                rgba(119, 220, 239, 0.14);

            top: -170px;
            right: -150px;
        }


        .welcome-right::after {

            content: "";

            position: absolute;

            width: 330px;
            height: 330px;

            border-radius: 50%;

            border:
                1px solid
                rgba(119, 220, 239, 0.10);

            bottom: -150px;
            left: -120px;
        }


        /* =====================================================
           PRODUCT SHOWCASE
        ===================================================== */

        .showcase {

            width: 100%;

            max-width: 390px;

            position: relative;

            z-index: 2;

            text-align: center;
        }


        .showcase-logo {

            width: 115px;
            height: 115px;

            background: #ffffff;

            border-radius: 24px;

            padding: 13px;

            object-fit: contain;

            box-shadow:
                0 15px 35px
                rgba(0, 0, 0, 0.22);

            margin-bottom: 25px;
        }


        .showcase-title {

            color: #ffffff;

            font-size: 25px;

            font-weight: 800;

            margin-bottom: 9px;
        }


        .showcase-description {

            color: #b9d9e2;

            font-size: 13px;

            line-height: 1.6;

            max-width: 300px;

            margin:
                0 auto 25px;
        }


        /* =====================================================
           PRODUCT CATEGORIES
        ===================================================== */

        .category-list {

            display: grid;

            grid-template-columns:
                1fr
                1fr;

            gap: 10px;

            margin-top: 10px;
        }


        .category-item {

            min-height: 72px;

            padding: 12px;

            border:
                1px solid
                rgba(153, 219, 232, 0.18);

            background:
                rgba(255, 255, 255, 0.07);

            border-radius: 13px;

            display: flex;

            align-items: center;

            gap: 11px;

            text-align: left;

            backdrop-filter: blur(5px);
        }


        .category-icon {

            width: 38px;
            height: 38px;

            border-radius: 10px;

            background:
                rgba(72, 193, 218, 0.16);

            color: #77d7e9;

            display: flex;

            align-items: center;

            justify-content: center;

            flex-shrink: 0;

            font-size: 17px;

            font-weight: 800;
        }


        .category-text strong {

            display: block;

            color: #ffffff;

            font-size: 12px;

            margin-bottom: 3px;
        }


        .category-text span {

            color: #9fc2cc;

            font-size: 10px;

            line-height: 1.4;
        }


        /* =====================================================
           BOTTOM FOOTER
        ===================================================== */

        .welcome-footer {

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 20px;

            padding:
                18px 30px;

            border-top:
                1px solid #e3ecef;

            background:
                #fbfdfe;
        }


        .footer-brand {

            color: #68818b;

            font-size: 12px;

            font-weight: 700;
        }


        .footer-copy {

            color: #a0afb5;

            font-size: 11px;

            text-align: right;
        }


        /* =====================================================
           RESPONSIVE TABLET
        ===================================================== */

        @media (max-width: 850px) {

            body {
                padding: 20px 15px;
            }


            .welcome-content {

                grid-template-columns: 1fr;

            }


            .welcome-left {

                padding:
                    50px 35px 45px;

                text-align: center;

                align-items: center;
            }


            .welcome-description {

                max-width: 650px;
            }


            .button-group {

                justify-content: center;
            }


            .quality-info {

                justify-content: center;
            }


            .welcome-right {

                min-height: 440px;

                padding: 40px 25px;
            }


            .welcome-title {

                font-size: 44px;
            }

        }


        /* =====================================================
           RESPONSIVE MOBILE
        ===================================================== */

        @media (max-width: 520px) {

            body {

                padding:
                    10px;

            }


            .welcome-card {

                border-radius: 20px;

            }


            .welcome-left {

                padding:
                    40px 22px 35px;

            }


            .brand-label {

                font-size: 11px;

                letter-spacing: 1.2px;

            }


            .welcome-title {

                font-size: 35px;

                letter-spacing: -1px;

            }


            .welcome-subtitle {

                font-size: 17px;

            }


            .welcome-description {

                font-size: 14px;

            }


            .catalog-button {

                width: 100%;

            }


            .button-group {

                width: 100%;

            }


            .welcome-right {

                min-height: 420px;

            }


            .showcase-logo {

                width: 95px;

                height: 95px;

            }


            .showcase-title {

                font-size: 22px;

            }


            .category-list {

                gap: 8px;

            }


            .category-item {

                min-height: 65px;

                padding: 9px;

            }


            .category-icon {

                width: 33px;
                height: 33px;

                font-size: 14px;

            }


            .category-text strong {

                font-size: 10px;

            }


            .category-text span {

                font-size: 9px;

            }


            .welcome-footer {

                flex-direction: column;

                text-align: center;

                padding: 17px;

            }


            .footer-copy {

                text-align: center;

            }

        }

        /* =====================================================
           FULL SCREEN (menimpa ukuran kartu agar memenuhi halaman)
        ===================================================== */

        body {
            display: block;
            padding: 0;
        }

        .welcome-wrapper {
            max-width: none;
            width: 100%;
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
        }

        .welcome-card {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            min-height: 100dvh;
            border: none;
            border-radius: 0;
            box-shadow: none;
        }

        .welcome-content {
            flex: 1;
            min-height: 0;
        }

        /* Ukuran isi ikut membesar di layar lebar */
        @media (min-width: 851px) {

            .welcome-left {
                padding:
                    clamp(50px, 7vh, 100px)
                    clamp(45px, 6vw, 120px);
            }

            .brand-label {
                font-size: clamp(13px, 0.9vw, 16px);
            }

            .welcome-title {
                font-size: clamp(52px, 5.4vw, 96px);
            }

            .welcome-subtitle {
                font-size: clamp(21px, 1.8vw, 32px);
                max-width: 760px;
            }

            .welcome-description {
                font-size: clamp(15px, 1.2vw, 20px);
                max-width: 720px;
            }

            .catalog-button {
                min-height: clamp(52px, 4.5vh, 66px);
                padding: 0 clamp(25px, 2.2vw, 40px);
                font-size: clamp(14px, 1.05vw, 18px);
            }

            .quality-info {
                font-size: clamp(12px, 0.9vw, 15px);
            }

            .welcome-right {
                padding: clamp(40px, 5vw, 90px);
            }

            .showcase {
                max-width: clamp(390px, 36vw, 640px);
            }

            .showcase-logo {
                width: clamp(115px, 10vw, 190px);
                height: clamp(115px, 10vw, 190px);
            }

            .showcase-title {
                font-size: clamp(25px, 2.3vw, 42px);
            }

            .showcase-description {
                font-size: clamp(13px, 1vw, 17px);
                max-width: 480px;
            }

            .category-list {
                gap: clamp(10px, 1vw, 18px);
            }

            .category-item {
                min-height: clamp(72px, 6vw, 110px);
                padding: clamp(12px, 1vw, 20px);
            }

            .category-icon {
                width: clamp(38px, 3vw, 56px);
                height: clamp(38px, 3vw, 56px);
                font-size: clamp(17px, 1.3vw, 24px);
            }

            .category-text strong {
                font-size: clamp(12px, 0.95vw, 16px);
            }

            .category-text span {
                font-size: clamp(10px, 0.8vw, 13px);
            }

            .welcome-footer {
                padding: 18px clamp(30px, 4vw, 70px);
            }

            .footer-brand {
                font-size: clamp(12px, 0.9vw, 15px);
            }

            .footer-copy {
                font-size: clamp(11px, 0.85vw, 14px);
            }
        }

        /* =====================================================
           RUNNING TEXT
        ===================================================== */

        .running-text {
            width: 100%;
            overflow: hidden;
            background: #082c3a;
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

        /* =====================================================
           SLIDESHOW FOTO (latar bagian kanan)
        ===================================================== */

        .right-slideshow {
            position: absolute;
            inset: 0;
            z-index: 0;
            overflow: hidden;
        }

        .right-slide {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 0;
            transform: scale(1);
            transition: opacity 1.6s ease-in-out;
        }

        .right-slide.active {
            opacity: 1;
            animation: right-slide-zoom 9s ease-out forwards;
        }

        /* Lapisan gelap tipis agar tulisan tetap mudah dibaca */
        .right-slideshow::after {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(
                    145deg,
                    rgba(8, 43, 57, 0.72),
                    rgba(12, 70, 88, 0.55)
                );
        }

        @keyframes right-slide-zoom {
            from { transform: scale(1);    }
            to   { transform: scale(1.08); }
        }

        @media (prefers-reduced-motion: reduce) {
            .right-slide.active {
                animation: none;
            }
        }

    </style>

</head>


<body>


    {{-- BACKGROUND LOGO --}}

    <div class="background-logo"></div>


    <div class="welcome-wrapper">


        <div class="welcome-card">


            {{-- RUNNING TEXT --}}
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

            {{-- GARIS ATAS --}}

            <div class="top-bar"></div>



            <div class="welcome-content">


                {{-- =================================================
                     BAGIAN KIRI
                ================================================== --}}

                <section class="welcome-left">


                    <div class="brand-label">

                        <span class="brand-dot"></span>

                        TRONIX COLLECTION

                    </div>


                    <h1 class="welcome-title">

                        Selamat <span>Datang.</span>

                    </h1>


                    <div class="welcome-subtitle">

                        Temukan pin dan pangkat berkualitas
                        untuk melengkapi koleksi Anda.

                    </div>


                    <p class="welcome-description">

                        Jelajahi koleksi produk Tronix dengan
                        pilihan pin dan pangkat berkualitas,
                        lengkap dengan informasi harga dan
                        deskripsi produk.

                    </p>


                    <div class="button-group">

                        <a
                            href="{{ route('katalog') }}"
                            class="catalog-button"
                        >

                            Lihat Katalog Produk

                            <span class="catalog-button-arrow">
                                →
                            </span>

                        </a>

                    </div>


                    <div class="quality-info">

                        <div class="quality-icon">
                            ✓
                        </div>

                        Produk berkualitas dengan informasi
                        yang jelas dan lengkap.

                    </div>


                </section>



                {{-- =================================================
                     BAGIAN KANAN
                ================================================== --}}

                <section class="welcome-right">

                    {{-- SLIDESHOW FOTO PRODUK (otomatis dari data produk) --}}
                    @php
                        $slideImages = \App\Models\Product::whereNotNull('image')
                            ->latest()
                            ->take(8)
                            ->pluck('image');
                    @endphp

                    @if($slideImages->count())
                        <div class="right-slideshow" aria-hidden="true">
                            @foreach($slideImages as $img)
                                <div
                                    class="right-slide{{ $loop->first ? ' active' : '' }}"
                                    data-bg="{{ asset('storage/' . $img) }}"
                                ></div>
                            @endforeach
                        </div>
                    @endif



                    <div class="showcase">


                        <img
                            src="{{ asset('images/trx-logo.jpg') }}"
                            alt="Logo Tronix"
                            class="showcase-logo"
                        >


                        <div class="showcase-title">

                            Tronix Collection

                        </div>


                        <p class="showcase-description">

                            Koleksi pin dan pangkat pilihan
                            dengan tampilan profesional
                            dan kualitas yang terpercaya.

                        </p>


                        <div class="category-list">


                            {{-- PIN --}}

                            <div class="category-item">

                                <div class="category-icon">
                                    ◆
                                </div>

                                <div class="category-text">

                                    <strong>
                                        PIN
                                    </strong>

                                    <span>
                                        Koleksi pin berkualitas
                                    </span>

                                </div>

                            </div>


                            {{-- PANGKAT --}}

                            <div class="category-item">

                                <div class="category-icon">
                                    ★
                                </div>

                                <div class="category-text">

                                    <strong>
                                        PANGKAT
                                    </strong>

                                    <span>
                                        Berbagai pilihan pangkat
                                    </span>

                                </div>

                            </div>


                            {{-- KOLEKSI --}}

                            <div class="category-item">

                                <div class="category-icon">
                                    ✦
                                </div>

                                <div class="category-text">

                                    <strong>
                                        KOLEKSI
                                    </strong>

                                    <span>
                                        Pilihan produk Tronix
                                    </span>

                                </div>

                            </div>


                            {{-- KUALITAS --}}

                            <div class="category-item">

                                <div class="category-icon">
                                    ✓
                                </div>

                                <div class="category-text">

                                    <strong>
                                        BERKUALITAS
                                    </strong>

                                    <span>
                                        Produk pilihan terbaik
                                    </span>

                                </div>

                            </div>


                        </div>


                    </div>


                </section>


            </div>


            {{-- =================================================
                 FOOTER
            ================================================== --}}

            <footer class="welcome-footer">


                <div class="footer-brand">

                    TRX · Tronix Product Catalog

                </div>


                <div class="footer-copy">

                    © {{ date('Y') }} Tronix ·
                    Koleksi Pin & Pangkat

                </div>


            </footer>


        </div>


    </div>


    {{-- =====================================================
         SLIDESHOW JAVASCRIPT
    ====================================================== --}}

    <script>

        (function () {

            const slides =
                document.querySelectorAll('.right-slide');

            if (!slides.length) return;

            function setBg(slide) {
                if (slide.dataset.bg && !slide.style.backgroundImage) {
                    slide.style.backgroundImage =
                        "url('" + slide.dataset.bg + "')";
                }
            }

            // Foto pertama langsung dimuat, sisanya setelah halaman siap
            setBg(slides[0]);

            window.addEventListener('load', function () {
                slides.forEach(setBg);
            });

            if (slides.length < 2) return;

            let current = 0;

            setInterval(function () {

                slides[current].classList.remove('active');

                current = (current + 1) % slides.length;

                setBg(slides[current]);

                // restart animasi zoom
                void slides[current].offsetWidth;

                slides[current].classList.add('active');

            }, 5000);

        })();

    </script>

</body>

</html>