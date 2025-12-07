<x-app-layout>
    <x-slot name="header">
        <div class="relative overflow-hidden bg-gradient-to-r from-teal-800 via-teal-700 to-teal-800 rounded-lg shadow-xl">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute transform rotate-12 text-6xl">❄️</div>
                <div class="absolute right-10 top-2 transform -rotate-12 text-5xl">✨</div>
                <div class="absolute right-32 bottom-1 text-4xl">⭐</div>
            </div>
            <h2 class="relative font-bold text-2xl text-white leading-tight py-4 px-6 tracking-wide">
                ✨ {{ __('Detail Reservasi') }} #{{ $reservasi->id }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12 bg-gradient-to-b from-teal-900 via-teal-800 to-teal-900 min-h-screen relative overflow-hidden">
        <!-- Elegant snowflakes decoration matching landing page -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="absolute top-10 left-10 text-xl text-white opacity-20 animate-pulse">❄️</div>
            <div class="absolute top-20 right-20 text-lg text-white opacity-15 animate-pulse" style="animation-delay: 0.5s">❄️</div>
            <div class="absolute top-40 left-1/4 text-2xl text-white opacity-20 animate-pulse" style="animation-delay: 1s">❄️</div>
            <div class="absolute top-60 right-1/3 text-xl text-white opacity-15 animate-pulse" style="animation-delay: 1.5s">❄️</div>
            <div class="absolute top-32 left-2/3 text-lg text-white opacity-10 animate-pulse" style="animation-delay: 0.8s">❄️</div>
            <div class="absolute bottom-40 left-1/3 text-lg text-white opacity-15 animate-pulse" style="animation-delay: 2s">❄️</div>
            <div class="absolute bottom-60 right-1/4 text-2xl text-white opacity-20 animate-pulse" style="animation-delay: 2.5s">❄️</div>
            <div class="absolute bottom-32 left-1/4 text-xl text-white opacity-10 animate-pulse" style="animation-delay: 1.8s">❄️</div>
            <div class="absolute top-1/3 right-10 text-lg text-white opacity-15 animate-pulse" style="animation-delay: 1.2s">❄️</div>
            <div class="absolute bottom-20 right-2/3 text-xl text-white opacity-20 animate-pulse" style="animation-delay: 2.2s">❄️</div>
        </div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 relative z-10">
            <div class="bg-white overflow-hidden shadow-2xl sm:rounded-2xl border-t-4 border-amber-400">

                <div class="p-6 md:p-8">
                    <!-- Header with festive touch -->
                    <div class="flex items-center justify-between mb-6 pb-4 border-b-2 border-dashed border-teal-200">
                        <div class="flex items-center gap-3">
                            <div class="w-14 h-14 bg-gradient-to-br from-teal-700 to-teal-900 rounded-xl flex items-center justify-center shadow-lg">
                                <span class="text-3xl">📋</span>
                            </div>
                            <div>
                                <h1 class="text-2xl font-bold text-teal-900">Detail Lengkap Reservasi</h1>
                                <p class="text-sm text-amber-600 font-semibold">Christmas & New Year Special</p>
                            </div>
                        </div>
                        <div class="flex gap-2 text-2xl">
                            <span class="animate-pulse">❄️</span>
                            <span class="animate-pulse" style="animation-delay: 0.5s">✨</span>
                        </div>
                    </div>
                    
                    @php
                        $pStatus = $reservasi->pembayaran->status ?? 'unpaid'; 
                        $rStatus = $reservasi->status;
                        $isPaid = ($pStatus === 'paid');
                        $isVerifying = ($pStatus === 'pending_verification');
                        $isConfirmed = ($rStatus === 'confirmed');
                        $showCancelButton = ($rStatus !== 'cancelled' && $rStatus !== 'checked_in' && !$isPaid); 
                        $canCheckin = ($isConfirmed && $isPaid);
                    @endphp
                    
                    {{-- Pesan Notifikasi --}}
                    @if(session('success'))
                        <div class="bg-gradient-to-r from-emerald-50 to-teal-50 border-l-4 border-emerald-500 text-teal-800 px-6 py-4 rounded-lg relative mb-6 shadow-md">
                            <div class="flex items-center gap-3">
                                <span class="text-2xl">✨</span>
                                <span class="font-semibold">{{ session('success') }}</span>
                            </div>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="bg-gradient-to-r from-red-50 to-pink-50 border-l-4 border-red-500 text-red-800 px-6 py-4 rounded-lg relative mb-6 shadow-md">
                            <div class="flex items-center gap-3">
                                <span class="text-2xl">⚠️</span>
                                <span class="font-semibold">{{ session('error') }}</span>
                            </div>
                        </div>
                    @endif

                    <!-- Tombol Aksi Admin dengan Festive Design -->
                    <div class="mb-8 p-6 bg-gradient-to-r from-teal-50 to-emerald-50 rounded-xl border-2 border-teal-200 shadow-md">
                        <div class="flex items-center justify-between flex-wrap gap-4">
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-teal-700" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-sm font-bold text-teal-800">Aksi Manajemen:</span>
                            </div>
                            
                            <div class="flex flex-wrap gap-3">
                                {{-- 1. Tombol Verifikasi/Mark Paid --}}
                                @if ($isVerifying)
                                    <form action="{{ route('admin.reservasi.update_status', $reservasi->id) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="action" value="verify_paid">
                                        <button type="submit" onclick="return confirm('Verifikasi pembayaran ini sebagai LUNAS?')" 
                                                class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-pink-500 to-pink-600 text-white rounded-lg text-sm font-bold hover:from-pink-600 hover:to-pink-700 transition-all duration-300 shadow-lg hover:shadow-xl">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                            </svg>
                                            Verifikasi & Lunas
                                        </button>
                                    </form>
                                @elseif ($pStatus === 'unpaid' && $rStatus === 'pending')
                                    <form action="{{ route('admin.reservasi.update_status', $reservasi->id) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="action" value="mark_paid">
                                        <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-indigo-500 to-indigo-600 text-white rounded-lg text-sm font-bold hover:from-indigo-600 hover:to-indigo-700 transition-all duration-300 shadow-lg hover:shadow-xl">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"></path>
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"></path>
                                            </svg>
                                            Mark Paid (Tunai/Lunas)
                                        </button>
                                    </form>
                                @endif

                                {{-- 2. Tombol Check-In --}}
                                @if ($canCheckin)
                                    <form action="{{ route('admin.reservasi.update_status', $reservasi->id) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="action" value="checkin">
                                        <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg text-sm font-bold hover:from-blue-600 hover:to-blue-700 transition-all duration-300 shadow-lg hover:shadow-xl">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                            </svg>
                                            Check-In Tamu
                                        </button>
                                    </form>
                                @endif

                                @if ($rStatus === 'checked_in')
                                    <form action="{{ route('admin.reservasi.update_status', $reservasi->id) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="action" value="checkout">
                                        <button type="submit" onclick="return confirm('Konfirmasi Check-out tamu?')"
                                                class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-emerald-600 to-emerald-700 text-white rounded-lg text-sm font-bold hover:from-emerald-700 hover:to-emerald-800 transition-all duration-300 shadow-lg hover:shadow-xl">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                            </svg>
                                            Check-out
                                        </button>
                                    </form>
                                @endif

                                {{-- 3. Tombol Pembatalan / Status --}}
                                @if ($rStatus !== 'cancelled' && $rStatus !== 'checked_in' && !$isPaid) 
                                    <form action="{{ route('admin.reservasi.update_status', $reservasi->id) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="action" value="cancel">
                                        <button type="submit" onclick="return confirm('PERINGATAN: Batalkan reservasi ini?')" 
                                                class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-lg text-sm font-bold hover:from-red-600 hover:to-red-700 transition-all duration-300 shadow-lg hover:shadow-xl">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                            </svg>
                                            Batalkan Reservasi
                                        </button>
                                    </form>
                                @elseif ($rStatus === 'checked_in')
                                    <span class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-gray-500 to-gray-600 text-white rounded-lg text-sm font-bold shadow-lg">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                        </svg>
                                        Tamu Sudah Check-In
                                    </span>
                                @elseif ($rStatus === 'cancelled')
                                    <span class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-red-400 to-red-500 text-white rounded-lg text-sm font-bold shadow-lg">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                        </svg>
                                        Reservasi Dibatalkan
                                    </span>
                                @elseif ($isPaid)
                                    <span class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-emerald-400 to-emerald-500 text-white rounded-lg text-sm font-bold shadow-lg">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                        </svg>
                                        Tidak Dapat Dibatalkan (Lunas)
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <!-- END Tombol Aksi Admin -->


                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- Kolom Kiri (Detail Kamar & Periode) -->
                        <div class="lg:col-span-2 bg-gradient-to-br from-teal-50 to-emerald-50 p-6 rounded-xl border-2 border-teal-200 shadow-lg">
                            <div class="flex items-center gap-3 mb-4 pb-3 border-b-2 border-dashed border-teal-300">
                                <div class="w-10 h-10 bg-gradient-to-br from-amber-400 to-amber-500 rounded-lg flex items-center justify-center shadow-md">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <h4 class="text-xl font-bold text-teal-800">Detail Pemesanan</h4>
                            </div>
                            
                            <div class="space-y-6">
                                <!-- Data Kamar -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="bg-white p-5 rounded-xl shadow-md border border-teal-100">
                                        <p class="text-teal-600 text-xs font-bold mb-2 flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                                            </svg>
                                            TIPE & NOMOR KAMAR
                                        </p>
                                        <p class="text-2xl font-bold text-teal-900 mb-1">{{ $reservasi->kamar->tipeKamar->nama_tipe ?? 'N/A' }}</p>
                                        <p class="text-sm text-gray-600 font-semibold">Kamar No. {{ $reservasi->kamar->nomor_kamar ?? 'N/A' }}</p>
                                    </div>
                                    <div class="bg-white p-5 rounded-xl shadow-md border border-teal-100">
                                        <p class="text-teal-600 text-xs font-bold mb-2 flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                            </svg>
                                            PELANGGAN
                                        </p>
                                        <p class="text-2xl font-bold text-teal-900 mb-1">{{ $reservasi->user->name ?? 'Tamu Dihapus' }}</p>
                                        <p class="text-sm text-gray-600">{{ $reservasi->user->email ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                
                                <!-- Data Periode -->
                                <div class="bg-white p-5 rounded-xl shadow-md border border-teal-100">
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        <div>
                                            <p class="text-teal-600 text-xs font-bold mb-2 flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                                                </svg>
                                                CHECK-IN
                                            </p>
                                            <p class="text-lg font-bold text-teal-900">{{ \Carbon\Carbon::parse($reservasi->check_in)->format('d M Y') }}</p>
                                        </div>
                                        <div>
                                            <p class="text-teal-600 text-xs font-bold mb-2 flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                                                </svg>
                                                CHECK-OUT
                                            </p>
                                            <p class="text-lg font-bold text-teal-900">{{ \Carbon\Carbon::parse($reservasi->check_out)->format('d M Y') }}</p>
                                        </div>
                                        <div>
                                            <p class="text-teal-600 text-xs font-bold mb-2 flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                                </svg>
                                                LAMA INAP
                                            </p>
                                            <p class="text-lg font-bold text-teal-900">{{ (new \DateTime($reservasi->check_in))->diff(new \DateTime($reservasi->check_out))->days }} Malam</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Kolom Kanan (Status & Pembayaran) -->
                        <div class="space-y-4">
                            
                            <!-- Status Reservasi -->
                            <div class="bg-gradient-to-br from-white to-teal-50 p-6 rounded-xl shadow-lg border-2 border-teal-200 relative overflow-hidden">
                                <div class="absolute top-2 right-2 text-3xl opacity-10">✨</div>
                                <p class="text-teal-600 text-xs font-bold mb-3 flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                                    </svg>
                                    STATUS RESERVASI
                                </p>
                                <div class="flex items-center gap-2">
                                    @if($rStatus === 'confirmed')
                                        <svg class="w-6 h-6 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                        </svg>
                                    @elseif($rStatus === 'pending')
                                        <svg class="w-6 h-6 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                        </svg>
                                    @elseif($rStatus === 'cancelled')
                                        <svg class="w-6 h-6 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                        </svg>
                                    @else
                                        <svg class="w-6 h-6 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                                        </svg>
                                    @endif
                                    <span class="text-2xl font-bold @if($rStatus === 'confirmed') text-emerald-600 @elseif($rStatus === 'pending') text-amber-600 @elseif($rStatus === 'cancelled') text-red-600 @else text-gray-600 @endif">
                                        {{ ucfirst($rStatus) }}
                                    </span>
                                </div>
                            </div>

                            <!-- Status Pembayaran -->
                            <div class="bg-gradient-to-br from-white to-amber-50 p-6 rounded-xl shadow-lg border-2 border-amber-200 relative overflow-hidden">
                                <div class="absolute top-2 right-2 text-3xl opacity-10">💰</div>
                                <p class="text-amber-600 text-xs font-bold mb-3 flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"></path>
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"></path>
                                    </svg>
                                    STATUS PEMBAYARAN
                                </p>
                                <div class="space-y-2">
                                    @if ($rStatus === 'cancelled')
                                        <div class="flex items-center gap-2">
                                            <svg class="w-6 h-6 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M13.477 14.89A6 6 0 015.11 6.524l8.367 8.368zm1.414-1.414L6.524 5.11a6 6 0 018.367 8.367zM18 10a8 8 0 11-16 0 8 8 0 0116 0z" clip-rule="evenodd"></path>
                                            </svg>
                                            <span class="text-2xl font-bold text-red-600">TIDAK BERLAKU</span>
                                        </div>
                                    @elseif($isPaid)
                                        <div class="flex items-center gap-2">
                                            <svg class="w-6 h-6 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                            </svg>
                                            <span class="text-2xl font-bold text-emerald-600">LUNAS</span>
                                        </div>
                                    @elseif($isVerifying)
                                        <div class="flex items-center gap-2">
                                            <svg class="w-6 h-6 text-amber-600 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                            </svg>
                                            <span class="text-2xl font-bold text-amber-600">MENUNGGU VERIFIKASI</span>
                                        </div>
                                    @else
                                        <div class="flex items-center gap-2">
                                            <svg class="w-6 h-6 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                            </svg>
                                            <span class="text-2xl font-bold text-red-600">BELUM DIBAYAR</span>
                                        </div>
                                    @endif
                                    <p class="text-sm text-gray-600 ml-8 font-semibold">Metode: {{ $reservasi->pembayaran->metode_pembayaran ?? 'N/A' }}</p>
                                </div>
                            </div>

                            <!-- Total Harga -->
                            <div class="bg-gradient-to-br from-teal-700 to-teal-800 p-6 rounded-xl shadow-xl border-2 border-amber-400 relative overflow-hidden">
                                <div class="absolute top-0 right-0 text-6xl opacity-10">💎</div>
                                <div class="absolute bottom-0 left-0 text-4xl opacity-10">✨</div>
                                <p class="text-amber-300 text-xs font-bold mb-3 flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                                    </svg>
                                    TOTAL HARGA AKHIR
                                </p>
                                <p class="text-4xl font-bold text-white relative">Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>
                    <!-- END Grid Detail -->
                    
                    {{-- SECTION BUKTI TRANSFER --}}
                    @if($reservasi->pembayaran && $reservasi->pembayaran->bukti_transfer)
                        <div class="mt-8 bg-gradient-to-r from-amber-50 to-yellow-50 border-2 border-amber-300 rounded-xl p-6 shadow-lg relative overflow-hidden">
                            <div class="absolute top-2 right-2 text-5xl opacity-10">📸</div>
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-amber-400 to-amber-500 rounded-lg flex items-center justify-center shadow-md">
                                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-xl font-bold text-amber-800 flex items-center gap-2">
                                        Bukti Transfer Pelanggan
                                    </h4>
                                    <p class="text-sm text-gray-600 font-semibold">Ref: {{ $reservasi->pembayaran->nomor_referensi ?? 'N/A' }}</p>
                                </div>
                            </div>
                            
                            <a href="{{ asset('storage/' . $reservasi->pembayaran->bukti_transfer) }}" target="_blank" 
                               class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-bold rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all duration-300 shadow-lg hover:shadow-xl">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                Lihat Bukti Transfer
                            </a>
                        </div>
                    @endif


                    <div class="mt-8 flex justify-end">
                        <a href="{{ route('admin.reservasi.index') }}" 
                           class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-teal-600 to-teal-700 text-white font-bold rounded-lg hover:from-teal-700 hover:to-teal-800 transition-all duration-300 shadow-lg hover:shadow-xl">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Kembali ke Daftar Reservasi
                        </a>
                    </div>
                </div>
            </div>

            <!-- Bottom festive message -->
            <div class="mt-8 text-center">
                <div class="inline-block px-8 py-4 bg-gradient-to-r from-teal-700 to-teal-800 rounded-full shadow-xl">
                    <p class="text-lg font-bold text-white flex items-center gap-3">
                        <span class="text-xl">✨</span>
                        Merry Christmas & Happy New Year 2025
                        <span class="text-xl">✨</span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes snowfall {
            0% { transform: translateY(-10px) rotate(0deg); }
            100% { transform: translateY(100vh) rotate(360deg); }
        }
    </style>
</x-app-layout>