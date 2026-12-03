<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pesan Produk - Tronix</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f7f9;
            min-height: 100vh;
        }

        .header {
            background: #092f3d;
            padding: 18px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid #16a5c8;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .brand img {
            width: 65px;
            height: 65px;
            object-fit: contain;
            background: white;
            border-radius: 10px;
        }

        .brand h1 {
            color: white;
            font-size: 25px;
        }

        .back {
            color: white;
            text-decoration: none;
            border: 1px solid #8fb3bf;
            padding: 10px 20px;
            border-radius: 25px;
        }

        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .08);
        }

        .title {
            color: #073f55;
            margin-bottom: 25px;
        }

        .product {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #ddd;
        }

        .product img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
        }

        .product h2 {
            color: #123b4d;
            margin-bottom: 10px;
        }

        .price {
            color: #087fa3;
            font-size: 20px;
            font-weight: bold;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccd6da;
            border-radius: 8px;
            font-size: 15px;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .btn {
            width: 100%;
            border: none;
            background: #087fa3;
            color: white;
            padding: 14px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn:hover {
            background: #066b89;
        }

        .error {
            background: #ffe5e5;
            color: #c62828;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

<header class="header">

    <div class="brand">

        <img
            src="{{ asset('images/trx-logo.jpg') }}"
            alt="TRX"
        >

        <h1>Tronix</h1>

    </div>

    <a href="{{ route('home') }}" class="back">
        Kembali
    </a>

</header>


<div class="container">

    <div class="card">

        <h1 class="title">
            Pesan Produk
        </h1>


        {{-- ERROR --}}

        @if ($errors->any())

            <div class="error">

                @foreach ($errors->all() as $error)

                    <div>{{ $error }}</div>

                @endforeach

            </div>

        @endif


        {{-- PRODUK --}}

        <div class="product">

            @if ($product->image)

                <img
                    src="{{ asset('storage/' . $product->image) }}"
                    alt="{{ $product->name }}"
                >

            @endif


            <div>

                <h2>
                    {{ $product->name }}
                </h2>

                <p>
                    {{ $product->description }}
                </p>

                <br>

                <div class="price">
                    Rp{{ number_format($product->price, 0, ',', '.') }}
                </div>

            </div>

        </div>


        {{-- FORM --}}

        <form
            action="{{ route('orders.store', $product) }}"
            method="POST"
        >

            @csrf


            <div class="form-group">

                <label for="name">
                    Nama
                </label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama Anda"
                    required
                >

            </div>


            <div class="form-group">

                <label for="phone">
                    Nomor HP
                </label>

                <input
                    type="text"
                    name="phone"
                    id="phone"
                    value="{{ old('phone') }}"
                    placeholder="Masukkan nomor HP"
                    required
                >

            </div>


            <div class="form-group">

                <label for="quantity">
                    Jumlah
                </label>

                <input
                    type="number"
                    name="quantity"
                    id="quantity"
                    value="{{ old('quantity', 1) }}"
                    min="1"
                    required
                >

            </div>


            <div class="form-group">

                <label for="custom_description">
                    Keterangan Pesanan
                </label>

                <textarea
                    name="custom_description"
                    id="custom_description"
                    placeholder="Tuliskan keterangan pesanan jika diperlukan"
                >{{ old('custom_description') }}</textarea>

            </div>


            <button
                type="submit"
                class="btn"
            >
                🛒 Pesan Sekarang
            </button>

        </form>

    </div>

</div>

</body>

</html>