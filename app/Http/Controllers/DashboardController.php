<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Reservasi;
use App\Models\Kamar;
use App\Models\TipeKamar;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil data user yang sedang login
        $user = Auth::user();

        // Dapatkan tanggal hari ini dalam format Y-m-d
        $today = now()->toDateString();

        // =====================================================
        // =============== DASHBOARD ADMIN =====================
        // =====================================================
        if ($user->role === 'admin') {

            // 1️⃣ Hitung statistik utama untuk admin
            $reservasiHariIni = Reservasi::whereDate('created_at', $today)->count();

            $kamarTersedia = Kamar::where('status', 'tersedia')->count();

            $reservasiAktif = Reservasi::where('status', 'confirmed')
                ->where('check_out', '>', $today)
                ->count();

            $totalRevenue = Reservasi::whereIn('status', ['confirmed', 'checked_in'])
                ->sum('total_harga');

            // 2️⃣ Gabungkan ke dalam array statistik
            $stats = [
                'reservasiHariIni' => $reservasiHariIni,
                'kamarTersedia'    => $kamarTersedia,
                'reservasiAktif'   => $reservasiAktif,
                'totalRevenue'     => $totalRevenue,
            ];

            // 3️⃣ Ambil 5 reservasi terbaru dengan relasi user dan kamar
            $reservasiTerbaru = Reservasi::with(['user', 'kamar.tipeKamar'])
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();

            // 4️⃣ Tampilkan ke halaman dashboard admin
            return view('admin.dashboard', [
                'stats' => $stats,
                'reservasiTerbaru' => $reservasiTerbaru,
            ]);
        }

        // =====================================================
        // =============== DASHBOARD USER ======================
        // =====================================================

        // 1️⃣ Ambil semua reservasi milik user yang login
        $reservations = Reservasi::with(['kamar.tipeKamar', 'pembayaran'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // 2️⃣ Hitung total reservasi (semua status)
        $totalReservasi = $reservations->count();

        // 3️⃣ Hitung jumlah reservasi aktif
        //     (aktif = bukan cancelled dan belum check out)
        $reservasiAktif = $reservations->filter(function ($r) {
            return $r->status !== 'cancelled' && $r->status !== 'checked_out';
        })->count();

        // 4️⃣ Hitung total pengeluaran
        //     (hanya yang status pembayaran = 'paid' dan tidak cancelled)
        $totalPengeluaran = $reservations->filter(function ($r) {
            return $r->status !== 'cancelled'
                && $r->pembayaran
                && $r->pembayaran->status === 'paid';
        })->sum('total_harga');

        // 5️⃣ Tampilkan ke view dashboard user
        return view('user.dashboard', [
            'reservations'      => $reservations,
            'totalReservasi'    => $totalReservasi,
            'reservasiAktif'    => $reservasiAktif,
            'totalPengeluaran'  => $totalPengeluaran,
        ]);
    }
}
