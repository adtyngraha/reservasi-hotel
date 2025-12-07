<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Nama class harus sesuai nama file
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ini untuk TIPE KAMAR (Standard, Deluxe, Suite)
        Schema::create('tipe_kamars', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tipe');
            $table->decimal('harga_per_malam', 10, 2);
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipe_kamars');
    }
};