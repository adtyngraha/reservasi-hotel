<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Reservasi;

class Kamar extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi
    protected $fillable = [
        'tipe_kamar_id',
        'nomor_kamar',
        'status',
    ];

    /**
     * Relasi: Satu Kamar (Anak) DIMILIKI OLEH SATU TipeKamar (Induk)
     */
    public function tipeKamar()
    {
        // Nama fungsi 'tipeKamar' (singular)
        return $this->belongsTo(TipeKamar::class);
    }

    // ... (di dalam class Kamar) ...

    public function reservasis()
    {
        return $this->hasMany(Reservasi::class);
    }

}