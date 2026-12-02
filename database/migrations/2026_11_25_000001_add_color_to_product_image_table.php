<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // color = NULL  -> foto utama / umum produk
    // color = 'Pink' -> foto khusus warna Pink (tampil saat pelanggan memilih warna itu)
    public function up(): void
    {
        if (! Schema::hasColumn('product_image', 'color')) {
            Schema::table('product_image', function (Blueprint $table) {
                $table->string('color', 50)->nullable()->after('alt_text');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('product_image', 'color')) {
            Schema::table('product_image', function (Blueprint $table) {
                $table->dropColumn('color');
            });
        }
    }
};
