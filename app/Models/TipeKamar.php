<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipeKamar extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi
    protected $fillable = [
        'nama_tipe',
        'harga_per_malam',
        'deskripsi',
        'image',
    ];

    /**
     * Relasi: Satu TipeKamar (Induk) MEMILIKI BANYAK Kamar (Anak)
     */
    public function kamars()
    {
        return $this->hasMany(Kamar::class);
    }
}