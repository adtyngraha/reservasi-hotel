<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-black text-3xl bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent leading-tight">
                    {{ __('Dashboard') }} ✨
                </h2>
                <p class="text-sm text-gray-600 mt-1">Kelola semua reservasi Anda dengan mudah</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-600">{{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}</p>
                <p class="text-xs text-gray-500">{{ \Carbon\Carbon::now()->format('H:i') }} WIB</p>
            </div>
        </div>
    </x-slot>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .stat-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .stat-card:hover {
            transform: translateY(-10px) scale(1.02);
        }

        .stat-icon {
            transition: all 0.4s ease;
        }

        .stat-card:hover .stat-icon {
            transform: scale(1.15) rotate(10deg);
        }

        .reservation-card {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .reservation-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: left 0.6s;
        }

        .reservation-card:hover::before {
            left: 100%;
        }

        .reservation-card:hover {
            transform: translateX(8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-15px);
            }
        }

        .gradient-border {
            position: relative;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 3px;
            border-radius: 1.5rem;
        }

        .gradient-border-inner {
            background: white;
            border-radius: 1.5rem;
        }

        .pulse-dot {
            animation: pulse-dot 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes pulse-dot {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: .5;
            }
        }

        .shimmer {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: shimmer 2s infinite;
        }

        @keyframes shimmer {
            0% {
                background-position: -200% 0;
            }
            100% {
                background-position: 200% 0;
            }
        }

        .cta-button {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .cta-button::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .cta-button:hover::after {
            width: 300px;
            height: 300px;
        }

        .status-badge {
            animation: badge-appear 0.5s ease-out;
        }

        @keyframes badge-appear {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
    </style>

    <div class="py-12 bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Welcome Hero Card -->
            <div class="glass-card overflow-hidden shadow-2xl rounded-3xl mb-8 relative">
                <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-indigo-400/20 to-purple-400/20 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 w-64 h-64 bg-gradient-to-tr from-pink-400/20 to-yellow-400/20 rounded-full blur-3xl"></div>

                <div class="relative p-8">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-20 h-20 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-2xl flex items-center justify-center shadow-2xl mr-6">
                                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-4xl font-black text-gray-900 mb-2">
                                    Selamat Datang, {{ Auth::user()->name }}! 👋
                                </h3>
                                <p class="text-gray-600 text-lg">Kelola dan pantau semua reservasi kamar hotel Anda di sini dengan mudah.</p>
                            </div>
                        </div>
                        <div class="hidden lg:block floating">
                            <div class="w-32 h-32 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-full flex items-center justify-center shadow-2xl">
                                <span class="text-5xl">🏨</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alerts -->
            @if(session('success'))
                <div class="bg-gradient-to-r from-green-500 to-emerald-500 text-white px-8 py-5 rounded-2xl shadow-2xl mb-8 flex items-center transform hover:scale-105 transition">
                    <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <span class="font-bold text-lg">{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="bg-gradient-to-r from-red-500 to-pink-500 text-white px-8 py-5 rounded-2xl shadow-2xl mb-8 flex items-center transform hover:scale-105 transition">
                    <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <span class="font-bold text-lg">{{ session('error') }}</span>
                </div>
            @endif

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">

                <!-- Total Reservasi -->
                <div class="stat-card glass-card overflow-hidden shadow-2xl rounded-3xl">
                    <div class="p-8">
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <p class="text-sm font-bold text-gray-600 uppercase tracking-wider mb-2">Total Reservasi</p>
                                <p class="text-5xl font-black bg-gradient-to-r from-blue-600 to-cyan-600 bg-clip-text text-transparent">
                                    {{ $reservations->count() }}
                                </p>
                            </div>
                            <div class="stat-icon bg-gradient-to-br from-blue-500 to-cyan-500 p-5 rounded-2xl shadow-2xl">
                                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="h-2 bg-gradient-to-r from-blue-200 to-cyan-200 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-blue-600 to-cyan-600 rounded-full shimmer" style="width: 75%"></div>
                        </div>
                    </div>
                </div>

                <!-- Reservasi Aktif -->
                <div class="stat-card glass-card overflow-hidden shadow-2xl rounded-3xl">
                    <div class="p-8">
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <p class="text-sm font-bold text-gray-600 uppercase tracking-wider mb-2">Reservasi Aktif</p>
                                <p class="text-5xl font-black bg-gradient-to-r from-green-600 to-emerald-600 bg-clip-text text-transparent">
                                    {{ $reservations->where('status', 'confirmed')->count() }}
                                </p>
                            </div>
                            <div class="stat-icon bg-gradient-to-br from-green-500 to-emerald-500 p-5 rounded-2xl shadow-2xl">
                                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="flex items-center text-sm">
                            <span class="pulse-dot inline-block w-2 h-2 bg-green-600 rounded-full mr-2"></span>
                            <span class="text-gray-700 font-semibold">Sedang Berlangsung</span>
                        </div>
                    </div>
                </div>

                <!-- Total Pengeluaran -->
                <div class="stat-card glass-card overflow-hidden shadow-2xl rounded-3xl">
                    <div class="p-8">
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <p class="text-sm font-bold text-gray-600 uppercase tracking-wider mb-2">Total Pengeluaran</p>
                                <p class="text-3xl font-black bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">
                                    Rp {{ number_format($reservations->where('status', 'confirmed')->sum('total_harga') / 1000000, 1) }}M
                                </p>
                            </div>
                            <div class="stat-icon bg-gradient-to-br from-purple-500 to-pink-500 p-5 rounded-2xl shadow-2xl">
                                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="text-xs text-gray-600 font-semibold">
                            Rp {{ number_format($reservations->where('status', 'confirmed')->sum('total_harga'), 0, ',', '.') }}
                        </div>
                    </div>
                </div>

            </div>

            <!-- CTA Banner -->
            <div class="mb-8 overflow-hidden shadow-2xl rounded-3xl">
                <div class="p-8 lg:p-10 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600">
                    <div class="flex flex-col lg:flex-row items-center justify-between gap-6 lg:gap-8">
                        <div class="flex items-start lg:items-center gap-4 lg:gap-6 flex-1 w-full lg:w-auto">
                            <div class="w-16 h-16 lg:w-20 lg:h-20 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-8 h-8 lg:w-10 lg:h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-xl lg:text-3xl font-black text-white mb-1 lg:mb-2">Cari Kamar Hotel Impian? 🏨</h3>
                                <p class="text-white/90 text-sm lg:text-lg">Pesan kamar hotel sekarang dengan harga terbaik dan fasilitas premium!</p>
                            </div>
                        </div>
                        <a href="{{ route('reservasi.check.form') }}" class="cta-button bg-white text-indigo-600 px-6 lg:px-10 py-3 lg:py-4 rounded-2xl font-black text-sm lg:text-lg hover:shadow-2xl transition-all transform hover:scale-105 shadow-xl flex items-center whitespace-nowrap w-full lg:w-auto justify-center">
                            <svg class="w-5 h-5 lg:w-6 lg:h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            Cek Ketersediaan
                        </a>
                    </div>
                </div>
            </div>

            <!-- Reservations List -->
            <div class="glass-card overflow-hidden shadow-2xl rounded-3xl">
                <div class="p-8">
                    <div class="flex items-center justify-between mb-8">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-xl flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-2xl font-black text-gray-900">Riwayat Reservasi Saya</h3>
                                <p class="text-gray-600">{{ $reservations->count() }} Total Reservasi</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="inline-block px-4 py-2 bg-indigo-100 rounded-full text-indigo-600 text-sm font-bold">
                                📊 {{ $reservations->where('status', 'confirmed')->count() }} Aktif
                            </span>
                        </div>
                    </div>

                    @if($reservations->count() > 0)
                        <div class="space-y-6">
                            @foreach($reservations as $reservasi)
                                <div class="reservation-card glass-card border-2 border-gray-100 rounded-3xl p-6 shadow-lg">

                                    <!-- Header -->
                                    <div class="flex justify-between items-start mb-6 pb-6 border-b-2 border-gray-100">
                                        <div class="flex items-center">
                                            <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-2xl flex items-center justify-center mr-4 shadow-lg">
                                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                                </svg>
                                            </div>
                                            <div>
                                                <h4 class="text-2xl font-black text-gray-900 mb-1">
                                                    {{ $reservasi->kamar->tipeKamar->nama_tipe ?? 'Tipe Dihapus' }}
                                                </h4>
                                                <div class="flex items-center gap-4">
                                                    <span class="text-sm text-gray-600 flex items-center">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                                        </svg>
                                                        Kamar No. {{ $reservasi->kamar->nomor_kamar ?? 'N/A' }}
                                                    </span>
                                                    <span class="text-lg font-black bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                                                        Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        @php
                                            $statusConfig = [
                                                'confirmed' => [
                                                    'bg' => 'bg-gradient-to-r from-green-500 to-emerald-500',
                                                    'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>',
                                                    'label' => 'Confirmed'
                                                ],
                                                'pending' => [
                                                    'bg' => 'bg-gradient-to-r from-yellow-500 to-orange-500',
                                                    'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>',
                                                    'label' => 'Pending'
                                                ],
                                                'cancelled' => [
                                                    'bg' => 'bg-gradient-to-r from-red-500 to-pink-500',
                                                    'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>',
                                                    'label' => 'Cancelled'
                                                ],
                                            ];
                                            $config = $statusConfig[$reservasi->status] ?? [
                                                'bg' => 'bg-gray-500',
                                                'icon' => '',
                                                'label' => ucfirst($reservasi->status)
                                            ];
                                        @endphp
                                        <span class="status-badge inline-flex items-center px-5 py-3 rounded-2xl text-sm font-black text-white shadow-xl {{ $config['bg'] }}">
                                            {!! $config['icon'] !!}
                                            <span class="ml-2">{{ $config['label'] }}</span>
                                        </span>
                                    </div>

                                    <!-- Details Grid -->
                                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-6">
                                        <div class="text-center p-4 bg-gradient-to-br from-blue-50 to-cyan-50 rounded-2xl">
                                            <div class="flex justify-center mb-2">
                                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                                                </svg>
                                            </div>
                                            <p class="text-xs text-gray-600 font-semibold mb-1">Check In</p>
                                            <p class="font-black text-gray-900">{{ \Carbon\Carbon::parse($reservasi->check_in)->format('d M Y') }}</p>
                                        </div>
                                        <div class="text-center p-4 bg-gradient-to-br from-red-50 to-pink-50 rounded-2xl">
                                            <div class="flex justify-center mb-2">
                                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                                </svg>
                                            </div>
                                            <p class="text-xs text-gray-600 font-semibold mb-1">Check Out</p>
                                            <p class="font-black text-gray-900">{{ \Carbon\Carbon::parse($reservasi->check_out)->format('d M Y') }}</p>
                                        </div>
                                        <div class="text-center p-4 bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl">
                                            <div class="flex justify-center mb-2">
                                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                                </svg>
                                            </div>
                                            <p class="text-xs text-gray-600 font-semibold mb-1">Jumlah Tamu</p>
                                            <p class="font-black text-gray-900">{{ $reservasi->jumlah_tamu }} Orang</p>
                                        </div>
                                        <div class="text-center p-4 bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl">
                                            <div class="flex justify-center mb-2">
                                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                                </svg>
                                            </div>
                                            <p class="text-xs text-gray-600 font-semibold mb-1">Status Bayar</p>
                                            <p class="font-black text-gray-900">{{ $reservasi->pembayaran->status ?? 'N/A' }}</p>
                                        </div>
                                    </div>

                                    <!-- Actions -->
                                    <div class="flex justify-end gap-3 pt-6 border-t-2 border-gray-100">
                                        <a href="{{ route('reservasi.detail', $reservasi->id) }}" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-2xl hover:shadow-2xl text-sm font-black transition-all transform hover:scale-105">
                                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                            Lihat Detail
                                        </a>

                                        @if($reservasi->status === 'confirmed' || $reservasi->status === 'pending')
                                            <form action="{{ route('reservasi.cancel', $reservasi->id) }}" method="POST" onsubmit="return confirm('⚠️ Apakah Anda yakin ingin membatalkan reservasi ini?');" class="inline">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-red-500 to-pink-500 text-white rounded-2xl hover:shadow-2xl text-sm font-black transition-all transform hover:scale-105">
                                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                    </svg>
                                                    Batalkan
                                                </button>
                                            </form>
                                        @else
                                            <span class="inline-flex items-center px-8 py-4 text-gray-400 bg-gray-100 rounded-2xl text-sm font-bold cursor-not-allowed">
                                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                                </svg>
                                                Tidak Tersedia
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination Info (if needed) -->
                        @if($reservations->count() > 5)
                            <div class="mt-8 text-center">
                                <button class="px-8 py-4 bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 rounded-2xl font-bold hover:shadow-xl transition-all transform hover:scale-105">
                                    Muat Lebih Banyak
                                </button>
                            </div>
                        @endif

                    @else
                        <!-- Empty State -->
                        <div class="text-center py-16">
                            <div class="inline-block mb-6">
                                <div class="w-32 h-32 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center shadow-xl">
                                    <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                    </svg>
                                </div>
                            </div>
                            <h3 class="text-3xl font-black text-gray-900 mb-3">Belum Ada Reservasi 📝</h3>
                            <p class="text-lg text-gray-600 mb-8 max-w-md mx-auto">
                                Mulai petualangan Anda! Pesan kamar hotel impian untuk liburan yang tak terlupakan.
                            </p>
                            <a href="{{ route('reservasi.check.form') }}" class="inline-flex items-center px-12 py-5 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-white rounded-2xl font-black text-lg hover:shadow-2xl transition-all transform hover:scale-110 shadow-xl">
                                <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Buat Reservasi Pertama
                                <svg class="w-6 h-6 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                </svg>
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Additional Features Section (Optional) -->
            @if($reservations->count() > 0)
                <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">

                    <!-- Tips Card -->
                    <div class="glass-card p-6 rounded-3xl shadow-xl hover:shadow-2xl transition">
                        <div class="w-12 h-12 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h4 class="text-lg font-black text-gray-900 mb-2">💡 Tips Menginap</h4>
                        <p class="text-sm text-gray-600">Check-in biasanya jam 14:00 dan check-out jam 12:00. Hubungi resepsionis untuk early check-in.</p>
                    </div>

                    <!-- Support Card -->
                    <div class="glass-card p-6 rounded-3xl shadow-xl hover:shadow-2xl transition">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-cyan-500 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                        <h4 class="text-lg font-black text-gray-900 mb-2">🆘 Butuh Bantuan?</h4>
                        <p class="text-sm text-gray-600">Hubungi customer service kami 24/7 untuk bantuan reservasi atau pertanyaan lainnya.</p>
                    </div>

                    <!-- Promo Card -->
                    <div class="glass-card p-6 rounded-3xl shadow-xl hover:shadow-2xl transition">
                        <div class="w-12 h-12 bg-gradient-to-br from-pink-400 to-red-500 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path>
                            </svg>
                        </div>
                        <h4 class="text-lg font-black text-gray-900 mb-2">🎁 Promo Spesial</h4>
                        <p class="text-sm text-gray-600">Dapatkan diskon hingga 30% untuk pemesanan 3 malam atau lebih. Promo terbatas!</p>
                    </div>

                </div>
            @endif

        </div>
    </div>
</x-app-layout>
