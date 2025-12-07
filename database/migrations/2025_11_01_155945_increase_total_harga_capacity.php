<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservasis', function (Blueprint $table) {
            // Mengubah tipe dari DECIMAL(10, 2) menjadi DECIMAL(14, 2)
            // Ini akan mengizinkan nilai hingga 99 Miliar.
            $table->decimal('total_harga', 14, 2)->change();
        });
    }

    public function down(): void
    {
        Schema::table('reservasis', function (Blueprint $table) {
            // Mengembalikan ke ukuran semula jika diperlukan
            $table->decimal('total_harga', 10, 2)->change();
        });
    }
};
