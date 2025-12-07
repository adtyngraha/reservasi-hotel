<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ini untuk KAMAR FISIK (101, 102, 201)
        Schema::create('kamars', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tipe_kamar_id'); // Foreign key
            $table->string('nomor_kamar')->unique();
            $table->enum('status', ['tersedia', 'dipesan', 'maintenance'])->default('tersedia');
            $table->timestamps();

            // Relasi ke tabel 'tipe_kamars'
            $table->foreign('tipe_kamar_id')->references('id')->on('tipe_kamars')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kamars');
    }
};