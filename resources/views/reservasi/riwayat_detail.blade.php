<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Reservasi') }} #{{ $reservasi->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">

                <div class="p-6">
                    <h1 class="text-2xl font-bold text-gray-800">Bukti Konfirmasi Reservasi</h1>
                    
                    {{-- Pesan Notifikasi --}}
                    @if(session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative my-4">{{ session('error') }}</div>
                    @endif
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative my-4">{{ session('success') }}</div>
                    @endif

                    {{-- 1. DETAIL KAMAR & WAKTU --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-6 border-b pb-4">
                        <div>
                            <h2 class="text-lg font-semibold mb-2 text-indigo-600">Detail Kamar</h2>
                            <dl class="space-y-2 text-sm">
                                <div><dt class="text-gray-600">Tipe Kamar</dt><dd class="font-medium text-gray-900">{{ $reservasi->kamar->tipeKamar->nama_tipe ?? 'N/A' }}</dd></div>
                                <div><dt class="text-gray-600">Nomor Kamar</dt><dd class="font-medium text-gray-900">{{ $reservasi->kamar->nomor_kamar ?? 'N/A' }}</dd></div>
                                <div><dt class="text-gray-600">Jumlah Tamu</dt><dd class="font-medium text-gray-900">{{ $reservasi->jumlah_tamu }} Orang</dd></div>
                            </dl>
                        </div>
                        <div>
                            <h2 class="text-lg font-semibold mb-2 text-indigo-600">Periode</h2>
                            <dl class="space-y-2 text-sm">
                                <div><dt class="text-gray-600">Check-in</dt><dd class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($reservasi->check_in)->format('d M Y') }}</dd></div>
                                <div><dt class="text-gray-600">Check-out</dt><dd class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($reservasi->check_out)->format('d M Y') }}</dd></div>
                                <div><dt class="text-gray-600">Durasi</dt><dd class="font-medium text-gray-900">{{ (new \DateTime($reservasi->check_in))->diff(new \DateTime($reservasi->check_out))->days }} Malam</dd></div>
                            </dl>
                        </div>
                    </div>

                    {{-- 2. RINGKASAN BIAYA & PEMBAYARAN --}}
                    <div class="p-4 bg-gray-50 rounded-lg mt-4">
                        <h2 class="text-lg font-semibold mb-3 text-indigo-600">Status Pembayaran & Biaya</h2>
                        <div class="flex justify-between items-center text-lg font-bold mb-2">
                            <span class="text-gray-800">TOTAL AKHIR</span>
                            <span class="text-green-600">Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</span>
                        </div>
                        
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-600">Status Reservasi:</span>
                            <span class="font-semibold text-sm @if($reservasi->status === 'confirmed') text-green-700 @elseif($reservasi->status === 'pending') text-yellow-700 @elseif($reservasi->status === 'cancelled') text-red-700 @else text-gray-700 @endif">
                                @if($reservasi->status === 'cancelled')
                                    DIBATALKAN
                                @else
                                    {{ ucfirst($reservasi->status) }}
                                @endif
                            </span>
                        </div>
                        
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-600">Status Pembayaran:</span>
                            <span class="font-semibold text-sm">
                                @if($reservasi->status === 'canceled')
                                    {{-- PRIORITAS 1: Jika reservasi DIBATALKAN --}}
                                    <span class="text-red-700">TIDAK BERLAKU (DIBATALKAN)</span>
                                    
                                @elseif($reservasi->pembayaran && $reservasi->pembayaran->status === 'paid')
                                    {{-- PRIORITAS 2: Jika record pembayaran ada dan statusnya LUNAS --}}
                                    <span class="text-green-700">LUNAS</span>
                                    
                                @elseif($reservasi->pembayaran && $reservasi->pembayaran->status === 'pending_verification')
                                    {{-- PRIORITAS 3: Menunggu Verifikasi --}}
                                    <span class="text-yellow-600">MENUNGGU VERIFIKASI</span>
                                    
                                @else
                                    {{-- FALLBACK: Jika tidak dibatalkan, belum lunas, dan bukan pending_verification --}}
                                    <span class="text-red-600">BELUM DIBAYAR</span>
                                @endif
                            </span>
                        </div>
                    </div>

                    {{-- 3. TOMBOL AKSI --}}
                    <div class="mt-6 flex justify-end space-x-4">
    
                        @php
                            $pStatus = $reservasi->pembayaran->status ?? 'unpaid'; 
                            $rStatus = $reservasi->status;
                            $isPaid = ($pStatus === 'paid');
                            $isVerifying = ($pStatus === 'pending_verification');
                            $isCanceled = ($rStatus === 'cancelled');
                        @endphp

                        {{-- KONDISI UTAMA: JIKA RESERVASI BELUM DIBATALKAN/CHECKED_IN --}}
                        @if ($rStatus !== 'cancelled' && $rStatus !== 'checked_in')
                            
                            {{-- 1. Tombol Upload Bukti Transfer / Status Menunggu --}}
                            @if ($isPaid)
                                <span class="px-6 py-2 bg-green-100 text-green-700 font-semibold rounded-lg">
                                    ✓ Pembayaran Sudah Lunas
                                </span>
                            @elseif ($isVerifying)
                                <span class="px-6 py-2 bg-yellow-100 text-yellow-700 font-semibold rounded-lg">
                                    ⏳ Menunggu Verifikasi Admin
                                </span>
                            @else
                                {{-- Tombol UPLOAD hanya muncul jika belum dibayar dan belum ada proses verifikasi --}}
                                <a href="{{ route('reservasi.upload.form', $reservasi->id) }}" class="px-6 py-2 bg-blue-500 text-white font-semibold rounded-lg hover:bg-blue-600 transition">
                                    💳 Upload Bukti Transfer
                                </a>
                            @endif
                            
                            {{-- 2. Tombol Batalkan Reservasi --}}
                            {{-- Tombol Batalkan hanya muncul jika BELUM LUNAS --}}
                            @if (!$isPaid)
                                <form action="{{ route('reservasi.cancel', $reservasi->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" onclick="return confirm('Apakah Anda yakin ingin membatalkan reservasi ini?')" class="px-6 py-2 bg-red-500 text-white font-semibold rounded-lg hover:bg-red-600 transition">
                                        Batalkan Reservasi
                                    </button>
                                </form>
                            @endif

                        @elseif ($isCanceled)
                            {{-- KONDISI JIKA SUDAH DIBATALKAN --}}
                            <span class="px-6 py-2 bg-red-400 text-white font-semibold rounded-lg">Reservasi Dibatalkan</span>
                        @elseif ($rStatus === 'checked_in')
                            <span class="px-6 py-2 bg-gray-600 text-white rounded-lg">Tamu Sudah Check-In</span>
                        @endif
                        
                        {{-- Tombol Kembali ke Riwayat --}}
                        <a href="{{ route('dashboard') }}" class="px-6 py-2 border border-gray-300 text-gray-700 font-semibold rounded-lg hover:bg-gray-100 transition">
                            Kembali ke Riwayat
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>