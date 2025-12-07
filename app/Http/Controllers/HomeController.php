<?php

namespace App\Http\Controllers;

use App\Models\TipeKamar; // <-- Pastikan Model ini di-import
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Variabel yang dibutuhkan oleh welcome.blade.php
        $tipeKamars = TipeKamar::all(); 
        
        // Mengirim data ke view
        return view('welcome', [
            'tipeKamars' => $tipeKamars // <-- VARIABEL INI HARUS DIKIRIM
        ]);
    }
}