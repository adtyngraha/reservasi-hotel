<?php

namespace App\Http\Controllers;

use App\Models\TipeKamar; // Panggil Model
use Illuminate\Http\Request;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;

class TipeKamarController extends Controller
{
    /**
     * Menampilkan semua data Tipe Kamar (Halaman Read)
     */
    public function index()
    {
        $semuaTipeKamar = TipeKamar::all(); // Ambil semua data
        
        return view('tipe_kamar.index', [
            'daftarTipeKamar' => $semuaTipeKamar
        ]);
    }

    /**
     * Menampilkan form untuk menambah data baru (Halaman Create)
     */
    public function create()
    {
        return view('tipe_kamar.create');
    }

    /**
     * Menyimpan data baru ke database (Proses Store)
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'nama_tipe' => 'required|string|max:255',
            'harga_per_malam' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
        ]);

        // Simpan data
        TipeKamar::create($validated);

        // Redirect (arahkan) kembali ke halaman index
        return redirect()->route('tipe-kamar.index')->with('success', 'Tipe kamar baru berhasil ditambah!');
    }

    /**
     * Display the specified resource.
     * (Kita tidak pakai 'show' untuk saat ini, bisa dibiarkan)
     */
    public function show(TipeKamar $tipeKamar)
    {
        //
    }

    /**
     * Menampilkan form untuk mengedit Tipe Kamar
     */
    public function edit(TipeKamar $tipeKamar)
    {
        // Tampilkan view 'edit.blade.php' dan kirim data $tipeKamar
        return view('tipe_kamar.edit', [
            'tipeKamar' => $tipeKamar
        ]);
    }

    /**
     * Menyimpan perubahan data Tipe Kamar ke database (Proses Update)
     */
    public function update(Request $request, TipeKamar $tipeKamar)
    {
        // Validasi input
        $validated = $request->validate([
            'nama_tipe' => 'required|string|max:255',
            'harga_per_malam' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
        ]);

        // Update data yang ada
        $tipeKamar->update($validated);

        // Redirect kembali ke halaman index
        return redirect()->route('tipe-kamar.index')->with('success', 'Tipe kamar berhasil di-update!');
    }

    /**
     * Menghapus data Tipe Kamar dari database (Proses Destroy)
     */
    public function destroy(TipeKamar $tipeKamar)
    {
        // Hapus data
        // Catatan: Ini akan otomatis menghapus semua 'Kamar' yang terkait
        // karena kita setting 'onDelete('cascade')' di migration.
        $tipeKamar->delete();
        
        // Redirect kembali ke halaman index
        return redirect()->route('tipe-kamar.index')->with('success', 'Tipe kamar berhasil dihapus!');
    }
}