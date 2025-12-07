<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint; // Masih diperlukan jika ada manipulasi Schema
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // Diperlukan untuk DB::statement

return new class extends Migration
{
    /**
     * Run the migrations (Menambahkan 'pending_verification').
     */
    public function up(): void
    {
        // Perintah untuk mengubah kolom 'status' di tabel 'pembayarans'
        // Ini menambahkan nilai baru 'pending_verification' ke ENUM yang sudah ada.
        DB::statement("ALTER TABLE pembayarans MODIFY COLUMN status ENUM('unpaid', 'paid', 'cancelled', 'pending_verification') DEFAULT 'unpaid'");
    }

    /**
     * Reverse the migrations (Menghilangkan 'pending_verification').
     */
    public function down(): void
    {
        // Perintah untuk menghapus nilai 'pending_verification' dari ENUM
        DB::statement("ALTER TABLE pembayarans MODIFY COLUMN status ENUM('unpaid', 'paid', 'cancelled') DEFAULT 'unpaid'");
    }
};