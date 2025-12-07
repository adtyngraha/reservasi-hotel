<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Reservasi;
use App\Models\TipeKamar;
use App\Models\User; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class ReservasiController extends Controller
{
    
    /**
     * Menampilkan form untuk cek ketersediaan.
     */
    public function checkAvailabilityForm()
    {
        return view('reservasi.check_form');
    }


    /**
     * Memeriksa ketersediaan kamar berdasarkan tanggal.
     */
    public function checkAvailability(Request $request)
    {
        // 1. Validasi Tanggal
        $validated = $request->validate([
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
        ]);

        $checkIn = $validated['check_in'];
        $checkOut = $validated['check_out'];

        // Simpan tanggal ke session
        $request->session()->put('check_in', $checkIn);
        $request->session()->put('check_out', $checkOut);

        // 2. Cari Kamar yang SUDAH dibooking pada periode ini
        $bookedKamarIds = Reservasi::query()
            ->where('status', '!=', 'cancelled')
            ->where(function ($query) use ($checkIn, $checkOut) {
                $query->where('check_in', '<', $checkOut)
                      ->where('check_out', '>', $checkIn);
            })
            ->pluck('kamar_id');

        // 3. Ambil semua Tipe Kamar
        $semuaTipeKamar = TipeKamar::all();

        // 4. Filter Tipe Kamar berdasarkan ketersediaan kamar fisik
        $availableTipeKamars = $semuaTipeKamar->filter(function ($tipe) use ($bookedKamarIds) {
            
            $availableCount = $tipe->kamars()
                ->where('status', 'tersedia')
                ->whereNotIn('id', $bookedKamarIds)
                ->count();
            
            $tipe->available_count = $availableCount;

            return $availableCount > 0;
        });

        // 5. Kirim hasilnya ke halaman tampilan ketersediaan
        return view('reservasi.availability', [
            'availableTipeKamars' => $availableTipeKamars,
            'checkIn' => $checkIn,
            'checkOut' => $checkOut,
        ]);
    }

    

    public function showBookingForm(Request $request, TipeKamar $tipeKamar)
    {

        $checkIn = $request->query('check_in') ?? $request->session()->get('check_in');
        $checkOut = $request->query('check_out') ?? $request->session()->get('check_out');

        if (!$checkIn || !$checkOut) {
            return redirect()->route('reservasi.check.form')->withErrors(['Pilih tanggal terlebih dahulu.']);
        }
        
        $request->session()->put('check_in', $checkIn);
        $request->session()->put('check_out', $checkOut);

        $checkInDate = new \DateTime($checkIn);
        $checkOutDate = new \DateTime($checkOut);
        $interval = $checkInDate->diff($checkOutDate);
        $totalNights = $interval->days;
        $totalHarga = $totalNights * $tipeKamar->harga_per_malam;

        return view('reservasi.booking_form', [
            'tipeKamar' => $tipeKamar,
            'checkIn' => $checkIn,
            'checkOut' => $checkOut,
            'totalNights' => $totalNights,
            'totalHarga' => $totalHarga,
        ]);
    }
    
    /**
     * Fungsi baru: Memproses data reservasi final dan menyimpannya ke database.
     */
    public function storeReservation(Request $request)
    {
        // 1. Validasi data
        $validated = $request->validate([
            'tipe_kamar_id' => 'required|exists:tipe_kamars,id',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'jumlah_tamu' => 'required|integer|min:1',
            'total_harga' => 'required|numeric',

            // Jika user login, field tamu tidak wajib
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'nik' => 'nullable|string|max:16',
            'phone' => 'nullable|string|max:15',
            'address' => 'nullable|string',
        ]);


        $checkIn = $validated['check_in'];
        $checkOut = $validated['check_out'];
        $tipeKamarId = $validated['tipe_kamar_id'];
        
        // 2. Tentukan Role User yang Sedang Login
        $isUserLoggedIn = Auth::check();
        $isAdmin = $isUserLoggedIn && (Auth::user()->role === 'admin'); // Tambahkan cek Admin

        // 3. Ambil User ID (Logic Final)
        $isUserLoggedIn = Auth::check();
        $isAdmin = $isUserLoggedIn && (Auth::user()->role === 'admin'); // Tambahkan cek Admin

        // Jika user login BUKAN Admin (artinya user biasa memesan untuk dirinya sendiri)
        if ($isUserLoggedIn && !$isAdmin) {
            // Skenario 1: User biasa login, memesan untuk dirinya sendiri (ambil ID-nya)
            $userId = Auth::id();
            
            // Pastikan validasi name dan email TIDAK dijalankan untuk user yang sudah login
            $validated['name'] = Auth::user()->name;
            $validated['email'] = Auth::user()->email;
        } else {
            // Skenario 2: Admin memesan untuk tamu BARU, ATAU Tamu publik memesan (Guest).
            // KITA HARUS MEMBUAT USER BARU.

            // Tambahkan validasi ketat untuk Nama dan Email
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email|max:255',
            ]);

            // Membuat user baru untuk tamu/pemesan offline
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => bcrypt(Str::random(10)),
                'nik' => $validated['nik'],     
                'phone' => $validated['phone'], 
                'address' => $validated['address'],
            ]);
            $userId = $user->id;
        }
        
        // 4. Cari Kamar Tersedia (Safety Check)
        $bookedKamarIds = Reservasi::query()
            ->where('status', '!=', 'cancelled')
            ->where(function ($query) use ($checkIn, $checkOut) {
                $query->where('check_in', '<', $checkOut)
                      ->where('check_out', '>', $checkIn);
            })
            ->pluck('kamar_id');

        $availableKamar = Kamar::where('tipe_kamar_id', $tipeKamarId)
            ->where('status', 'tersedia')
            ->whereNotIn('id', $bookedKamarIds)
            ->first();

        if (!$availableKamar) {
            return back()->withInput()->withErrors(['Kamar' => 'Mohon maaf, kamar yang Anda pilih sudah terisi oleh pemesan lain. Silakan cek ulang ketersediaan.']);
        }

        // 5. Buat Reservasi
        $reservasi = Reservasi::create([
            'user_id' => $userId,
            'kamar_id' => $availableKamar->id,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'jumlah_tamu' => $validated['jumlah_tamu'],
            'total_harga' => $validated['total_harga'],
            'status' => 'confirmed', // Set langsung confirmed untuk pemesanan offline
        ]);

        // 5b. Buat data pembayaran otomatis
        \App\Models\Pembayaran::create([
            'reservasi_id' => $reservasi->id,
            'jumlah_bayar' => $reservasi->total_harga,
            'user_id' => $userId, // Tambahkan user_id ke tabel pembayaran
            'status' => 'unpaid',
            'metode_pembayaran' => 'offline',
        ]);

        // 6. Redirect ke halaman sukses
        return redirect()->route('dashboard')->with('success', 'Reservasi kamar ' . $availableKamar->nomor_kamar . ' berhasil dikonfirmasi! Total harga Rp ' . number_format($reservasi->total_harga, 0, ',', '.'));
    }

    public function showDetailForm(Request $request)
    {
        // 1. Validasi Sederhana
        $request->validate([
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'jumlah_kamar' => 'required|integer|min:1',
        ]);
        
        // 2. Simpan data yang diterima dari form
        $reservasi_data = [
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'jumlah_kamar' => (int) $request->jumlah_kamar,
        ];

        // 3. Mock Data Kamar Tersedia
        $kamar_tersedia = [
            [
                'id' => 1,
                'nama' => 'Deluxe Room',
                'harga' => 500000, 
            ],
            [
                'id' => 2,
                'nama' => 'Suite Room',
                'harga' => 850000, 
            ],
        ];

        // 4. Kirim data ke view detail
        return view('reservasi.detail', [
            'data_reservasi' => $reservasi_data,
            'kamar_tersedia' => $kamar_tersedia
        ]);
    }

    public function showUserReservation(Reservasi $reservasi)
    {
        // 1. Otorisasi: Pastikan user yang login adalah pemilik reservasi
        if (Auth::id() !== $reservasi->user_id) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak. Anda tidak memiliki izin untuk melihat detail reservasi ini.');
        }

        // 2. Memuat relasi (kamar->tipeKamar, pembayaran)
        return view('reservasi.riwayat_detail', [
            'reservasi' => $reservasi->load(['kamar.tipeKamar', 'pembayaran'])
        ]);
    }

    public function cancelReservation(Reservasi $reservasi)
    {
        // 1. Otorisasi
        if (Auth::id() !== $reservasi->user_id) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        // 2. Cek Status yang Boleh Dibatalkan
        if ($reservasi->status === 'cancelled' || $reservasi->status === 'checked_in') { 
            return redirect()->back()->with('error', 'Reservasi tidak dapat dibatalkan karena sudah dibatalkan sebelumnya atau sudah Check-in.');
        }

        try {
            // 3. LOGIKA PEMBATALAN
            $reservasi->status = 'cancelled';
            
            // 4. Update status pembayaran juga menjadi cancelled
            if ($reservasi->pembayaran) {
                $reservasi->pembayaran->status = 'cancelled';
                $reservasi->pembayaran->save();
            }
            
            $reservasi->save();

            return redirect()->route('dashboard')->with('success', 'Reservasi ID #' . $reservasi->id . ' berhasil dibatalkan.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal membatalkan reservasi. ' . $e->getMessage());
        }
    }

    /**
 * Tampilkan form upload bukti transfer
 */
    public function showUploadBukti(Reservasi $reservasi)
    {
        // 1. Otorisasi
        if (Auth::id() !== $reservasi->user_id) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak.');
        }

        // 2. Cek apakah sudah punya pembayaran
        if (!$reservasi->pembayaran) {
            return redirect()->route('dashboard')->with('error', 'Data pembayaran tidak ditemukan.');
        }

        // 3. Cek apakah sudah lunas
        if ($reservasi->pembayaran->status === 'paid') {
            return redirect()->route('dashboard')->with('info', 'Pembayaran sudah lunas.');
        }

        // 4. Cek apakah reservasi sudah dibatalkan
        if ($reservasi->status === 'cancelled') {
            return redirect()->route('dashboard')->with('error', 'Tidak dapat upload bukti karena reservasi sudah dibatalkan.');
        }

        return view('reservasi.upload_bukti', compact('reservasi'));
    }

/**
 * Proses upload bukti transfer
 */
    public function uploadBukti(Request $request, Reservasi $reservasi)
    {
    // 1. Otorisasi (Hanya user pemilik reservasi yang boleh upload)
    if (Auth::id() !== $reservasi->user_id) {
        return redirect()->route('dashboard')->with('error', 'Akses ditolak.');
    }

    // 2. Validasi
    $request->validate([
        'bank_tujuan' => 'required|string|max:50', // Mengubah 'in:...' menjadi max:50 (lebih fleksibel)
        'nomor_referensi' => 'required|string|max:100',
        'bukti_transfer' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
    ]);

    // 3. Setup File Upload
    $file = $request->file('bukti_transfer');
    // Membuat nama file unik: bukti_[ID_RES]_timestamp.ext
    $filename = 'bukti_' . $reservasi->id . '_' . time() . '.' . $file->getClientOriginalExtension();
    $path = $file->storeAs('bukti_transfer', $filename, 'public');

    // 4. Update record Pembayaran
    $pembayaran = $reservasi->pembayaran;

    // Pengecekan keamanan: Pastikan record pembayaran ada
    if (!$pembayaran) {
        return back()->with('error', 'Record pembayaran tidak ditemukan.');
    }
    
    // Lakukan update data
    $pembayaran->metode_pembayaran = 'Transfer Bank'; // Nilai string yang lebih jelas
    $pembayaran->bank_tujuan = $request->bank_tujuan;
    $pembayaran->nomor_referensi = $request->nomor_referensi;
    $pembayaran->bukti_transfer = $path; // Menyimpan path file
    $pembayaran->status = 'pending_verification'; // Kunci utama: Mengubah status
    $pembayaran->save();

    // 5. Redirect ke halaman detail dengan notifikasi
    return redirect()->route('reservasi.detail', $reservasi->id)
        ->with('success', 'Bukti transfer berhasil diupload! Menunggu verifikasi admin.');
    }

}