<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasis', function (Blueprint $table) {
            $table->id();

            // Foreign Keys
            // Pastikan tabel 'users' dan 'kamars' sudah ada sebelum ini
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); 
            $table->foreignId('kamar_id')->constrained('kamars')->onDelete('cascade'); 

            // Data Booking
            $table->date('check_in');
            $table->date('check_out');
            $table->integer('jumlah_tamu');
            $table->decimal('total_harga', 10, 2)->nullable();
            $table->enum('status', ['pending', 'confirmed', 'checked_in', 'checked_out', 'cancelled'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasis');
    }
};