<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | DATA PELANGGAN
            |--------------------------------------------------------------------------
            */

            $table->string('customer_name');

            $table->string('email')->nullable();

            $table->string('phone', 20);


            /*
            |--------------------------------------------------------------------------
            | PRODUK
            |--------------------------------------------------------------------------
            |
            | product_id boleh NULL karena pelanggan juga dapat
            | membuat pesanan custom.
            |
            */

            $table->foreignId('product_id')
                ->nullable()
                ->constrained('products')
                ->nullOnDelete();


            /*
            |--------------------------------------------------------------------------
            | JUMLAH DAN HARGA
            |--------------------------------------------------------------------------
            */

            $table->unsignedInteger('quantity')
                ->default(1);

            $table->decimal('price', 15, 2)
                ->nullable();


            /*
            |--------------------------------------------------------------------------
            | JENIS PESANAN
            |--------------------------------------------------------------------------
            |
            | product = membeli produk yang tersedia
            | custom  = meminta produk/custom khusus
            |
            */

            $table->string('order_type')
                ->default('product');


            /*
            |--------------------------------------------------------------------------
            | DETAIL PESANAN CUSTOM
            |--------------------------------------------------------------------------
            */

            $table->text('custom_description')
                ->nullable();


            /*
            |--------------------------------------------------------------------------
            | CATATAN PELANGGAN
            |--------------------------------------------------------------------------
            */

            $table->text('notes')
                ->nullable();


            /*
            |--------------------------------------------------------------------------
            | STATUS PESANAN
            |--------------------------------------------------------------------------
            |
            | pending   = menunggu
            | process   = sedang diproses
            | completed = selesai
            | cancelled = dibatalkan
            |
            */

            $table->string('status')
                ->default('pending');


            /*
            |--------------------------------------------------------------------------
            | WAKTU
            |--------------------------------------------------------------------------
            */

            $table->timestamps();
        });
    }


    /**
     * Membatalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};