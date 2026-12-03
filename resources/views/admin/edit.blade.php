@extends('layouts.app')

@section('title', 'Edit Produk - Tronix')

@section('content')

<header class="navbar">

    <div class="brand">

        <div class="brand-logo">
            TRX
        </div>

        <div class="brand-name">
            Tronix
        </div>

    </div>


    <a
        href="{{ route(
            'admin.products.index'
        ) }}"
        class="nav-button"
    >
        Kembali
    </a>

</header>


<div class="form-container">

    <h1 style="margin-bottom:25px;">
        Edit produk
    </h1>


    @if($errors->any())

        <div
            style="
                background:#5a2525;
                color:#ffb0b0;
                padding:15px;
                border-radius:10px;
                margin-bottom:20px;
            "
        >

            {{ $errors->first() }}

        </div>

    @endif


    <form
        action="{{ route(
            'admin.products.update',
            $product
        ) }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf

        @method('PUT')


        @if($product->image)

            <div class="form-group">

                <label>
                    Foto saat ini
                </label>

                <br>

                <img
                    src="{{ asset(
                        'storage/' .
                        $product->image
                    ) }}"
                    style="
                        width:180px;
                        height:180px;
                        object-fit:cover;
                        border-radius:15px;
                        margin-top:8px;
                    "
                >

            </div>

        @endif


        <div class="form-group">

            <label>
                Ganti foto
            </label>

            <input
                type="file"
                name="image"
                class="form-control"
                accept=".jpg,.jpeg,.png,.webp"
            >

        </div>


        <div class="form-group">

            <label>
                Nama produk
            </label>

            <input
                type="text"
                name="name"
                class="form-control"
                value="{{ $product->name }}"
                required
            >

        </div>


        <div class="form-group">

            <label>
                Harga
            </label>

            <input
                type="number"
                name="price"
                class="form-control"
                value="{{ $product->price }}"
                min="0"
                required
            >

        </div>


        <div class="form-group">

            <label>
                Deskripsi
            </label>

            <textarea
                name="description"
                class="form-control"
                required
            >{{ $product->description }}</textarea>

        </div>


        <button
            type="submit"
            class="save-button"
        >
            Simpan perubahan
        </button>

    </form>

</div>

@endsection