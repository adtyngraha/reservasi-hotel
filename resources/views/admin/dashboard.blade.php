<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-3xl text-gray-800 leading-tight">
                    {{ __('Dashboard Admin') }} 🎯
                </h2>
                <p class="text-sm text-gray-600 mt-1">Kelola sistem reservasi hotel dengan mudah</p>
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

        .stat-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .stat-card:hover::before {
            opacity: 1;
        }

        .stat-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .stat-icon {
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        .stat-card:hover .stat-icon {
            transform: scale(1.2) rotate(10deg);
        }

        .action-card {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .action-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: left 0.6s;
        }

        .action-card:hover::before {
            left: 100%;
        }

        .action-card:hover {
            transform: translateX(8px) scale(1.02);
            box-shadow: 0 15px 30px -10px rgba(0, 0, 0, 0.2);
        }

        .table-row {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .table-row:hover {
            background: linear-gradient(90deg, #f0f9ff 0%, #e0f2fe 50%, #f0f9ff 100%);
            transform: scale(1.005);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .pulse-animation {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: .5;
            }
        }

        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .profile-ring {
            animation: rotate 4s linear infinite;
        }

        @keyframes rotate {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }

        .bounce-animation {
            animation: bounce 2s ease-in-out infinite;
        }

        @keyframes bounce {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-15px);
            }
        }

        .floating-animation {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-20px);
            }
        }

        .shimmer {
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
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

        .scale-on-hover {
            transition: transform 0.3s ease;
        }

        .scale-on-hover:hover {
            transform: scale(1.05);
        }

        .shadow-glow {
            box-shadow: 0 0 20px rgba(102, 126, 234, 0.3);
        }

        .stat-card:hover .shadow-glow {
            box-shadow: 0 0 40px rgba(102, 126, 234, 0.5);
        }

        .export-btn {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .export-btn::after {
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

        .export-btn:hover::after {
            width: 300px;
            height: 300px;
        }

        .badge-glow {
            animation: badge-pulse 2s ease-in-out infinite;
        }

        @keyframes badge-pulse {
            0%, 100% {
                box-shadow: 0 0 10px rgba(250, 204, 21, 0.5);
            }
            50% {
                box-shadow: 0 0 20px rgba(250, 204, 21, 0.8);
            }
        }
    </style>

    <div class="py-12 bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 min-h-screen relative overflow-hidden">
        <!-- Animated Background Elements -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-20 left-10 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 floating-animation"></div>
            <div class="absolute top-40 right-10 w-72 h-72 bg-yellow-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 floating-animation" style="animation-delay: 1s;"></div>
            <div class="absolute bottom-20 left-1/3 w-72 h-72 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 floating-animation" style="animation-delay: 2s;"></div>
        </div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 relative z-10">

            <!-- Enhanced Welcome Card with Profile Photo -->
            <div class="glass-effect overflow-hidden shadow-2xl rounded-3xl mb-8 border-l-8 border-indigo-600 relative">
                <div class="absolute inset-0 shimmer"></div>
                <div class="p-8 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 relative overflow-hidden">
                    <!-- Animated Background Pattern -->
                    <div class="absolute inset-0 opacity-10">
                        <div class="absolute top-0 left-0 w-96 h-96 bg-white rounded-full -translate-x-48 -translate-y-48 blur-3xl"></div>
                        <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full translate-x-48 translate-y-48 blur-3xl"></div>
                        <div class="absolute top-1/2 left-1/2 w-64 h-64 bg-white rounded-full -translate-x-32 -translate-y-32 blur-2xl"></div>
                    </div>

                    <div class="flex items-center justify-between relative z-10">
                        <div class="flex items-center space-x-6">
                            <!-- Profile Photo with Animated Ring -->
                            <div class="relative">
                                <!-- Rotating Ring -->
                                <div class="profile-ring absolute inset-0 rounded-full bg-gradient-to-r from-yellow-400 via-pink-400 to-purple-400 p-1 blur-sm"></div>

                                <!-- Profile Image -->
                                <div class="relative">
                                    <img src="{{ Auth::user()->profile_photo_path ? asset('storage/' . Auth::user()->profile_photo_path) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&color=FFFFFF&background=6366F1&size=200' }}"
                                         alt="{{ Auth::user()->name }}"
                                         class="w-28 h-28 rounded-full border-4 border-white shadow-2xl object-cover scale-on-hover">

                                    <!-- Online Status Badge -->
                                    <div class="absolute bottom-2 right-2 w-6 h-6 bg-green-400 rounded-full border-3 border-white shadow-lg pulse-animation"></div>

                                    <!-- Admin Badge -->
                                    <div class="absolute -top-2 -right-2 bg-yellow-400 text-yellow-900 text-xs font-black px-3 py-1.5 rounded-full shadow-lg flex items-center badge-glow">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                        ADMIN
                                    </div>
                                </div>
                            </div>

                            <!-- Welcome Text -->
                            <div>
                                <h3 class="text-4xl font-black text-white mb-2 flex items-center">
                                    Selamat Datang, {{ Auth::user()->name }}!
                                    <span class="ml-3 bounce-animation inline-block text-5xl">👋</span>
                                </h3>
                                <p class="text-indigo-100 text-lg mb-4 font-medium">Kelola hotel Anda dengan dashboard yang powerful dan intuitif.</p>

                                <!-- User Info Badges -->
                                <div class="flex flex-wrap gap-2">
                                    <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold bg-white/20 text-white backdrop-blur-sm border border-white/30 scale-on-hover">
                                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                        </svg>
                                        Administrator
                                    </span>
                                    <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold bg-white/20 text-white backdrop-blur-sm border border-white/30 scale-on-hover">
                                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                                        </svg>
                                        {{ Auth::user()->email }}
                                    </span>
                                    <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold bg-white/20 text-white backdrop-blur-sm border border-white/30 scale-on-hover">
                                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                        </svg>
                                        {{ \Carbon\Carbon::now()->format('H:i') }} WIB
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Profile Menu Button -->
                        <div class="hidden lg:block">
                            <a href="{{ route('profile.edit') }}" class="group flex items-center space-x-3 px-6 py-4 bg-white/10 backdrop-blur-md rounded-2xl hover:bg-white/20 transition-all border-2 border-white/20 hover:scale-105 shadow-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <span class="text-white font-bold text-lg">Profil Saya</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alerts -->
            @if (session('success'))
                <div class="bg-gradient-to-r from-green-500 to-emerald-500 text-white px-6 py-4 rounded-2xl shadow-xl mb-6 flex items-center scale-on-hover">
                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="font-semibold">{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="bg-gradient-to-r from-red-500 to-pink-500 text-white px-6 py-4 rounded-2xl shadow-xl mb-6 flex items-center scale-on-hover">
                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="font-semibold">{{ session('error') }}</span>
                </div>
            @endif

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

                <!-- Card 1: Reservasi Hari Ini -->
                <div class="stat-card glass-effect overflow-hidden shadow-xl rounded-3xl border-l-4 border-blue-500">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <p class="text-sm font-bold text-gray-600 uppercase tracking-wider">Reservasi Hari Ini</p>
                                <p class="text-5xl font-black text-gray-900 mt-2">{{ $stats['reservasiHariIni'] }}</p>
                            </div>
                            <div class="stat-icon bg-gradient-to-br from-blue-400 to-blue-600 p-5 rounded-2xl shadow-glow">
                                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="flex items-center text-sm">
                            <span class="text-green-600 font-bold flex items-center bg-green-100 px-3 py-1 rounded-full">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                </svg>
                                +12%
                            </span>
                            <span class="text-gray-500 ml-2 font-medium">vs kemarin</span>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Kamar Tersedia -->
                <div class="stat-card glass-effect overflow-hidden shadow-xl rounded-3xl border-l-4 border-green-500">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <p class="text-sm font-bold text-gray-600 uppercase tracking-wider">Kamar Tersedia</p>
                                <p class="text-5xl font-black text-gray-900 mt-2">{{ $stats['kamarTersedia'] }}</p>
                            </div>
                            <div class="stat-icon bg-gradient-to-br from-green-400 to-green-600 p-5 rounded-2xl shadow-glow">
                                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="flex items-center text-sm">
                            <span class="text-blue-600 font-bold flex items-center bg-blue-100 px-3 py-1 rounded-full">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                                Updated
                            </span>
                            <span class="text-gray-500 ml-2 font-medium">realtime</span>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Reservasi Aktif -->
                <div class="stat-card glass-effect overflow-hidden shadow-xl rounded-3xl border-l-4 border-yellow-500">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <p class="text-sm font-bold text-gray-600 uppercase tracking-wider">Reservasi Aktif</p>
                                <p class="text-5xl font-black text-gray-900 mt-2">{{ $stats['reservasiAktif'] }}</p>
                            </div>
                            <div class="stat-icon bg-gradient-to-br from-yellow-400 to-yellow-600 p-5 rounded-2xl shadow-glow">
                                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="flex items-center text-sm">
                            <span class="pulse-animation inline-block w-3 h-3 bg-yellow-600 rounded-full mr-2"></span>
                            <span class="text-gray-600 font-bold">Sedang Berlangsung</span>
                        </div>
                    </div>
                </div>

                <!-- Card 4: Total Revenue -->
                <div class="stat-card glass-effect overflow-hidden shadow-xl rounded-3xl border-l-4 border-purple-500">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <p class="text-sm font-bold text-gray-600 uppercase tracking-wider">Total Revenue</p>
                                <p class="text-5xl font-black gradient-text mt-2">
                                    {{ number_format($stats['totalRevenue'] / 1000000, 1) }}M
                                </p>
                            </div>
                            <div class="stat-icon bg-gradient-to-br from-purple-400 to-purple-600 p-5 rounded-2xl shadow-glow">
                                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="flex items-center text-sm">
                            <span class="text-purple-600 font-bold bg-purple-100 px-3 py-1 rounded-full">Rp {{ number_format($stats['totalRevenue'], 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Quick Actions -->
            <div class="glass-effect overflow-hidden shadow-2xl rounded-3xl mb-8">
                <div class="p-8">
                    <div class="flex items-center mb-6">
                        <div class="w-16 h-16 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-2xl flex items-center justify-center mr-4 shadow-glow">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-3xl font-black text-gray-900">Quick Actions</h3>
                            <p class="text-gray-600 font-medium">Akses cepat ke fitur-fitur penting</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                        <!-- Action 1 -->
                        <a href="{{ route('reservasi.check.form') }}" class="action-card flex items-center p-6 bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl hover:shadow-2xl border-2 border-blue-200">
                            <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mr-4 shadow-lg">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                            </div>
                            <div>
                                <span class="font-black text-gray-900 text-xl block">Reservasi Tamu Langsung</span>
                                <span class="text-sm text-gray-600 font-medium">Buat booking baru</span>
                            </div>
                        </a>

                        <!-- Action 2 -->
                        <a href="{{ route('admin.reservasi.index') }}" class="action-card flex items-center p-6 bg-gradient-to-br from-green-50 to-green-100 rounded-2xl hover:shadow-2xl border-2 border-green-200">
                            <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center mr-4 shadow-lg">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                            </div>
                            <div>
                                <span class="font-black text-gray-900 text-xl block">Semua Reservasi</span>
                                <span class="text-sm text-gray-600 font-medium">Kelola booking</span>
                            </div>
                        </a>

                        <!-- Action 3 -->
                        <a href="{{ route('tipe-kamar.index') }}" class="action-card flex items-center p-6 bg-gradient-to-br from-purple-50 to-purple-100 rounded-2xl hover:shadow-2xl border-2 border-purple-200">
                            <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mr-4 shadow-lg">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <span class="font-black text-gray-900 text-xl block">Kelola Kamar</span>
                                <span class="text-sm text-gray-600 font-medium">Atur tipe kamar</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Export Buttons -->
            <div class="flex justify-end space-x-4 mb-8">
                <a href="{{ route('admin.export.csv') }}" class="export-btn relative px-8 py-4 bg-gradient-to-r from-indigo-600 to-indigo-700 text-white rounded-2xl font-black text-lg hover:from-indigo-700 hover:to-indigo-800 transition-all shadow-xl hover:shadow-2xl transform hover:scale-105 flex items-center space-x-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>Export CSV</span>
                </a>
                <a href="{{ route('admin.export.pdf') }}" class="export-btn relative px-8 py-4 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-2xl font-black text-lg hover:from-red-700 hover:to-red-800 transition-all shadow-xl hover:shadow-2xl transform hover:scale-105 flex items-center space-x-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                    <span>Cetak PDF</span>
                </a>
            </div>

            <!-- Recent Reservations Table -->
            <div class="glass-effect overflow-hidden shadow-2xl rounded-3xl">
                <div class="p-8">
                    <div class="flex items-center justify-between mb-8">
                        <div class="flex items-center">
                            <div class="w-16 h-16 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-2xl flex items-center justify-center mr-4 shadow-glow">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-3xl font-black text-gray-900">Reservasi Terbaru</h3>
                                <p class="text-gray-600 font-medium">Daftar booking terkini</p>
                            </div>
                        </div>
                        <a href="{{ route('admin.reservasi.index') }}" class="px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-2xl font-black hover:shadow-2xl transition-all transform hover:scale-105 text-lg">
                            Lihat Semua →
                        </a>
                    </div>

                    @if($reservasiTerbaru->count() > 0)
                        <div class="overflow-x-auto rounded-2xl border-2 border-gray-100">
                            <table class="min-w-full">
                                <thead>
                                    <tr class="bg-gradient-to-r from-indigo-600 to-purple-600">
                                        <th class="px-6 py-5 text-left text-sm font-black text-white uppercase tracking-wider rounded-tl-2xl">
                                            <div class="flex items-center">
                                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                </svg>
                                                Tamu
                                            </div>
                                        </th>
                                        <th class="px-6 py-5 text-left text-sm font-black text-white uppercase tracking-wider">
                                            <div class="flex items-center">
                                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                                </svg>
                                                Kamar
                                            </div>
                                        </th>
                                        <th class="px-6 py-5 text-left text-sm font-black text-white uppercase tracking-wider">Check In</th>
                                        <th class="px-6 py-5 text-left text-sm font-black text-white uppercase tracking-wider">Check Out</th>
                                        <th class="px-6 py-5 text-left text-sm font-black text-white uppercase tracking-wider">Total Harga</th>
                                        <th class="px-6 py-5 text-left text-sm font-black text-white uppercase tracking-wider rounded-tr-2xl">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y-2 divide-gray-100">
                                    @foreach($reservasiTerbaru as $reservasi)
                                        <tr class="table-row">
                                            <td class="px-6 py-6">
                                                <div class="flex items-center">
                                                    @if($reservasi->user)
                                                        <img src="{{ $reservasi->user->profile_photo_path ? asset('storage/' . $reservasi->user->profile_photo_path) : 'https://ui-avatars.com/api/?name=' . urlencode($reservasi->user->name) . '&color=FFFFFF&background=667eea&size=100' }}"
                                                             alt="{{ $reservasi->user->name }}"
                                                             class="w-12 h-12 rounded-full border-2 border-indigo-200 shadow-lg object-cover mr-4 scale-on-hover">
                                                    @else
                                                        <div class="w-12 h-12 bg-gradient-to-br from-gray-400 to-gray-500 rounded-full flex items-center justify-center text-white font-bold mr-4">
                                                            T
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <div class="text-sm font-black text-gray-900">{{ $reservasi->user->name ?? 'Tamu Dihapus' }}</div>
                                                        <div class="text-xs text-gray-500 font-medium">{{ $reservasi->user->email ?? 'N/A' }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-6">
                                                <div class="text-sm font-black text-gray-900">{{ $reservasi->kamar->tipeKamar->nama_tipe ?? 'N/A' }}</div>
                                                <div class="text-xs text-gray-500 flex items-center font-semibold">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                                    </svg>
                                                    No. {{ $reservasi->kamar->nomor_kamar ?? 'N/A' }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-6">
                                                <div class="flex items-center text-sm text-gray-900 font-black">
                                                    <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                                                    </svg>
                                                    {{ \Carbon\Carbon::parse($reservasi->check_in)->format('d M Y') }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-6">
                                                <div class="flex items-center text-sm text-gray-900 font-black">
                                                    <svg class="w-5 h-5 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                                    </svg>
                                                    {{ \Carbon\Carbon::parse($reservasi->check_out)->format('d M Y') }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-6">
                                                <div class="text-sm font-black text-indigo-600 text-lg">
                                                    Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-6">
                                                @php
                                                    $statusConfig = [
                                                        'confirmed' => [
                                                            'bg' => 'bg-gradient-to-r from-green-400 to-emerald-500',
                                                            'text' => 'text-white',
                                                            'icon' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>',
                                                            'label' => 'Confirmed'
                                                        ],
                                                        'pending' => [
                                                            'bg' => 'bg-gradient-to-r from-yellow-400 to-orange-500',
                                                            'text' => 'text-white',
                                                            'icon' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>',
                                                            'label' => 'Pending'
                                                        ],
                                                        'cancelled' => [
                                                            'bg' => 'bg-gradient-to-r from-red-400 to-pink-500',
                                                            'text' => 'text-white',
                                                            'icon' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>',
                                                            'label' => 'Cancelled'
                                                        ],
                                                    ];
                                                    $config = $statusConfig[$reservasi->status] ?? [
                                                        'bg' => 'bg-gray-500',
                                                        'text' => 'text-white',
                                                        'icon' => '',
                                                        'label' => ucfirst($reservasi->status)
                                                    ];
                                                @endphp
                                                <span class="inline-flex items-center px-5 py-2 rounded-full text-xs font-black shadow-xl {{ $config['bg'] }} {{ $config['text'] }} scale-on-hover">
                                                    {!! $config['icon'] !!}
                                                    <span class="ml-1">{{ $config['label'] }}</span>
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-20 bg-gradient-to-br from-gray-50 to-gray-100 rounded-3xl border-4 border-dashed border-gray-200">
                            <div class="inline-block p-8 bg-white rounded-full shadow-2xl mb-6 floating-animation">
                                <svg class="w-20 h-20 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                            </div>
                            <h4 class="text-2xl font-black text-gray-900 mb-3">Belum Ada Reservasi</h4>
                            <p class="text-gray-600 mb-8 text-lg font-medium">Tidak ada reservasi terbaru yang tercatat saat ini.</p>
                            <a href="{{ route('reservasi.check.form') }}" class="inline-block px-10 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-2xl font-black text-lg hover:shadow-2xl transition-all transform hover:scale-105">
                                + Buat Reservasi Baru
                            </a>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
