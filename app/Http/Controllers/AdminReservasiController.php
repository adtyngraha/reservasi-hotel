<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use Illuminate\Http\Request;

class AdminReservasiController extends Controller
{
    /**
     * Menampilkan semua daftar reservasi untuk Admin.
     */
    public function index()
    {
        // Ambil semua reservasi dengan relasi yang diperlukan (Eager Loading)
        $reservations = Reservasi::with(['user', 'kamar.tipeKamar', 'pembayaran'])
                                 ->latest()
                                 ->get();
        
        return view('admin.reservasi.index', compact('reservations'));
    }

    /**
     * Menampilkan detail spesifik reservasi untuk Admin.
     */
    public function show(Reservasi $reservasi)
    {
        // Load detail reservasi, kamar, tipe, dan pembayaran
        $reservasi->load(['user', 'kamar.tipeKamar', 'pembayaran']);
        
        return view('admin.reservasi.show', compact('reservasi'));
    }

    /**
     * Mengubah status reservasi (Konfirmasi, Check-In, Pembayaran, Verifikasi, dll.)
     */
    public function updateStatus(Request $request, Reservasi $reservasi)
    {
        // Pastikan aksi yang dikirimkan valid (TAMBAH 'checkout' ke validasi)
        $request->validate([
            'action' => 'required|string|in:confirm,checkin,mark_paid,verify_paid,cancel,checkout',
        ]);
        
        $action = $request->action;
        $message = '';
        $shouldSave = true;

        // Logika Status Berdasarkan Aksi
        if ($action === 'confirm' && $reservasi->status === 'pending') {
            $reservasi->status = 'confirmed';
            $message = 'Reservasi berhasil Dikonfirmasi!';
        } 
        
        // --- LOGIKA PEMBAYARAN & VERIFIKASI ---
        elseif ($action === 'verify_paid' && $reservasi->pembayaran && $reservasi->pembayaran->status === 'pending_verification') {
            // Aksi 1: Verifikasi bukti transfer berhasil
            $reservasi->pembayaran->status = 'paid';
            $reservasi->pembayaran->save();

            // Aksi 2: Otomatis konfirmasi reservasi jika masih pending
            if ($reservasi->status === 'pending') {
                $reservasi->status = 'confirmed';
            }
            $message = 'Pembayaran DIVERIFIKASI dan status LUNAS!';
        } 
        elseif ($action === 'mark_paid' && $reservasi->pembayaran && $reservasi->pembayaran->status === 'unpaid') {
            // Aksi: Tandai pembayaran (offline/walk-in)
            $reservasi->pembayaran->status = 'paid';
            $reservasi->pembayaran->save();
            $message = 'Pembayaran berhasil Dikonfirmasi (Lunas).';
        }
        
        // --- LOGIKA OPERASIONAL (CHECK-IN / CHECK-OUT / PEMBATALAN) ---
        elseif ($action === 'checkin' && $reservasi->status === 'confirmed' && $reservasi->pembayaran && $reservasi->pembayaran->status === 'paid') {
            $reservasi->status = 'checked_in';
            $message = 'Tamu berhasil Check-In.';
        } 
        elseif ($action === 'checkout' && $reservasi->status === 'checked_in' && $reservasi->pembayaran && $reservasi->pembayaran->status === 'paid') {
            // LOGIKA CHECK-OUT BARU
            $reservasi->status = 'checked_out';
            
            // Opsional: Bebaskan kamar untuk pemesanan baru (Ganti status kamar fisik)
            if ($reservasi->kamar) {
                 $reservasi->kamar->status = 'tersedia';
                 $reservasi->kamar->save(); 
            }
            $message = 'Tamu berhasil Check-out. Siklus reservasi selesai.';
        }
        elseif ($action === 'cancel') {
            // Ubah status reservasi menjadi cancelled
            $reservasi->status = 'cancelled';
            
            // Update status pembayaran juga menjadi cancelled (jika ada record pembayaran)
            if ($reservasi->pembayaran) {
                $reservasi->pembayaran->status = 'cancelled';
                $reservasi->pembayaran->save();
            }
            $message = 'Reservasi berhasil Dibatalkan.';
        }
        
        // --- LOGIKA GAGAL/FALLBACK ---
        else {
            return back()->with('error', 'Aksi tidak valid atau status reservasi tidak memenuhi syarat.');
        }

        // Simpan perubahan status reservasi
        if ($shouldSave) {
            $reservasi->save();
        }
        
        return redirect()->route('admin.reservasi.show', $reservasi->id)->with('success', $message);
    }
    
}