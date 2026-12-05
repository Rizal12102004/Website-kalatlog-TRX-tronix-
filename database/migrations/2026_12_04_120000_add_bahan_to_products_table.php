<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom "bahan" (timah / kuningan) pada tabel products.
     * Dibuat nullable agar produk lama tidak error; admin tinggal
     * memilih bahan lewat halaman Edit Produk.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('bahan')->nullable()->after('image');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('bahan');
        });
    }
};