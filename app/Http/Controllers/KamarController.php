<?php

namespace App\Http\Controllers;

use App\Models\Kamar;       // Panggil Model Kamar
use App\Models\TipeKamar; // Panggil Model TipeKamar
use Illuminate\Http\Request;

class KamarController extends Controller
{
    /**
     * Menampilkan semua data Kamar (Halaman Read)
     */
    public function index()
    {
        // 'with('tipeKamar')' -> Eager Loading
        $daftarKamar = Kamar::with('tipeKamar')->get();

        return view('kamar.index', [
            'daftarKamar' => $daftarKamar
        ]);
    }

    /**
     * Menampilkan form untuk menambah Kamar baru (Halaman Create)
     */
    public function create()
    {
        // Ambil data TipeKamar untuk dropdown
        $semuaTipeKamar = TipeKamar::all();

        return view('kamar.create', [
            'semuaTipeKamar' => $semuaTipeKamar
        ]);
    }

    /**
     * Menyimpan data Kamar baru ke database (Proses Store)
     */
    public function store(Request $request)
    {
        // Validasi
        $validated = $request->validate([
            'tipe_kamar_id' => 'required|exists:tipe_kamars,id',
            'nomor_kamar' => 'required|string|unique:kamars,nomor_kamar',
            'status' => 'required|in:tersedia,maintenance',
        ]);

        // Simpan data
        Kamar::create($validated);

        // Redirect ke halaman index Kamar
        return redirect()->route('kamar.index')->with('success', 'Kamar baru berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     * (Kita tidak pakai 'show' untuk saat ini, bisa dibiarkan)
     */
    public function show(Kamar $kamar)
    {
        //
    }

    /**
     * Menampilkan form untuk mengedit Kamar
     */
    public function edit(Kamar $kamar)
    {
        // Ambil data Kamar yang spesifik ($kamar)
        // Ambil SEMUA TipeKamar untuk dropdown (jika user mau ganti tipe)
        $semuaTipeKamar = TipeKamar::all();
        
        return view('kamar.edit', [
            'kamar' => $kamar,
            'semuaTipeKamar' => $semuaTipeKamar
        ]);
    }

    /**
     * Menyimpan perubahan data Kamar ke database (Proses Update)
     */
    public function update(Request $request, Kamar $kamar)
    {
        // Validasi
        $validated = $request->validate([
            'tipe_kamar_id' => 'required|exists:tipe_kamars,id',
            // Kita harus abaikan 'nomor_kamar' milik $kamar ini saat cek unique
            'nomor_kamar' => 'required|string|unique:kamars,nomor_kamar,' . $kamar->id,
            'status' => 'required|in:tersedia,dipesan,maintenance', // Tambahkan 'dipesan'
        ]);

        // Update datanya
        $kamar->update($validated);

        // Redirect ke halaman index
        return redirect()->route('kamar.index')->with('success', 'Data kamar berhasil di-update.');
    }

    /**
     * Menghapus data Kamar dari database (Proses Destroy)
     */
    public function destroy(Kamar $kamar)
    {
        // Hapus data
        $kamar->delete();
        
        // Redirect kembali
        return redirect()->route('kamar.index')->with('success', 'Kamar berhasil dihapus.');
    }

    
}