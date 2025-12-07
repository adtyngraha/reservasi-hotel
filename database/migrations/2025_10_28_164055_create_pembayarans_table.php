<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();

            // Foreign Key (Menggunakan reservasis_id)
            $table->foreignId('reservasi_id')->constrained('reservasis')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); 

            // Data Pembayaran
            $table->decimal('jumlah_bayar', 10, 2);
            $table->string('metode_pembayaran')->nullable();
            $table->enum('status', ['paid', 'unpaid', 'refunded'])->default('unpaid');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};