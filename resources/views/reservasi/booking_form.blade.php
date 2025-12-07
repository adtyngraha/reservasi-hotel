<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Konfirmasi Pemesanan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js']) 
    <style>
        @keyframes snowfall {
            0% { transform: translateY(-10vh) translateX(0); opacity: 1; }
            100% { transform: translateY(100vh) translateX(10vw); opacity: 0.3; }
        }
        
        @keyframes twinkle {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        @keyframes shine {
            0% { background-position: -200% center; }
            100% { background-position: 200% center; }
        }
        
        .snowflake {
            position: fixed;
            top: -10vh;
            color: white;
            font-size: 1em;
            animation: snowfall linear infinite;
            z-index: 1;
            pointer-events: none;
        }
        
        .christmas-lights {
            background: linear-gradient(90deg, 
                #ff0000 0%, #00ff00 25%, #ffff00 50%, 
                #0000ff 75%, #ff00ff 100%);
            height: 4px;
            animation: twinkle 2s ease-in-out infinite;
        }
        
        .ornament {
            display: inline-block;
            animation: float 2s ease-in-out infinite;
        }
        
        .festive-input:focus {
            border-color: #c41e3a;
            box-shadow: 0 0 0 3px rgba(196, 30, 58, 0.1);
        }
        
        .festive-button {
            background: linear-gradient(135deg, #c41e3a 0%, #165b33 50%, #c41e3a 100%);
            background-size: 200% auto;
            transition: all 0.3s;
        }
        
        .festive-button:hover {
            background-position: right center;
            transform: scale(1.02);
            box-shadow: 0 10px 30px rgba(196, 30, 58, 0.4);
        }
        
        .gift-box {
            position: relative;
            animation: float 3s ease-in-out infinite;
        }
        
        .ribbon {
            background: linear-gradient(45deg, #ffd700, #ffed4e, #ffd700);
            animation: shine 3s linear infinite;
            background-size: 200% auto;
        }
    </style>
</head>
<body class="antialiased bg-gradient-to-br from-red-900 via-green-900 to-blue-900 p-10 min-h-screen relative overflow-x-hidden">

    <!-- Snowflakes -->
    <div id="snowflakes"></div>
    
    <!-- Christmas Lights -->
    <div class="christmas-lights fixed top-0 left-0 right-0 z-10"></div>

    @php
        // 1. Tentukan apakah yang sedang login adalah Admin
        $isAdmin = Auth::check() && (Auth::user()->role === 'admin');

        // 2. Tentukan apakah form harus diisi otomatis (Hanya untuk user biasa, bukan Admin)
        $isPreFilled = Auth::check() && !$isAdmin; 

        // 3. Tentukan nilai input dan status read-only
        $userName = $isPreFilled ? Auth::user()->name : old('name');
        $userEmail = $isPreFilled ? Auth::user()->email : old('email');
        
        // Data Baru (Akan diambil dari user yang login jika $isPreFilled true)
        $userNIK = $isPreFilled ? (Auth::user()->nik ?? old('nik')) : old('nik');
        $userPhone = $isPreFilled ? (Auth::user()->phone ?? old('phone')) : old('phone');
        $userAddress = $isPreFilled ? (Auth::user()->address ?? old('address')) : old('address');
    @endphp

    <div class="max-w-4xl mx-auto relative z-20">
        <!-- Header Festive -->
        <div class="text-center mb-8">
            <div class="text-6xl mb-4 ornament">🎁</div>
            <h1 class="text-5xl font-bold text-white mb-2 drop-shadow-2xl">
                ✨ Konfirmasi Pemesanan ✨
            </h1>
            <p class="text-yellow-300 text-xl">Rayakan momen spesial bersama kami! 🎄</p>
        </div>

        <!-- Main Form Card -->
        <div class="bg-white/95 backdrop-blur-lg p-8 rounded-2xl shadow-2xl border-4 border-white/50 relative overflow-hidden">
            
            <!-- Decorative elements -->
            <div class="absolute top-4 right-4 text-4xl ornament">⭐</div>
            <div class="absolute top-4 left-4 text-4xl ornament" style="animation-delay: 0.5s;">🎄</div>
            
            <!-- Room Type Header -->
            <div class="text-center mb-6 pb-6 border-b-4 border-red-200">
                <div class="inline-block bg-gradient-to-r from-red-100 to-green-100 px-8 py-4 rounded-2xl border-2 border-red-300 shadow-lg">
                    <p class="text-sm text-gray-600 mb-1">🏨 Tipe Kamar Pilihan</p>
                    <h2 class="text-3xl font-bold bg-gradient-to-r from-red-600 to-green-600 bg-clip-text text-transparent">
                        {{ $tipeKamar->nama_tipe }}
                    </h2>
                </div>
            </div>

            @if ($errors->any())
                <div class="bg-red-100 border-4 border-red-400 text-red-700 px-6 py-4 rounded-xl relative mb-6 shadow-lg">
                    <div class="flex items-start gap-3">
                        <span class="text-3xl">⚠️</span>
                        <div class="flex-1">
                            <p class="font-bold text-lg mb-2">Mohon periksa kembali input Anda:</p>
                            <ul class="list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <form action="{{ route('reservasi.store_final') }}" method="POST">
                @csrf
                
                <input type="hidden" name="tipe_kamar_id" value="{{ $tipeKamar->id }}">
                <input type="hidden" name="check_in" value="{{ $checkIn }}">
                <input type="hidden" name="check_out" value="{{ $checkOut }}">
                <input type="hidden" name="total_harga" value="{{ $totalHarga }}"> 
                
                <!-- Summary Box -->
                <div class="ribbon p-6 rounded-2xl mb-8 shadow-2xl border-4 border-yellow-400">
                    <div class="bg-white/90 backdrop-blur-sm p-6 rounded-xl">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                                <span class="text-3xl">📋</span>
                                Ringkasan Pemesanan
                            </h3>
                            <span class="text-4xl gift-box">🎁</span>
                        </div>
                        
                        <div class="space-y-3 mb-4">
                            <div class="flex items-center gap-3 bg-blue-50 p-3 rounded-lg">
                                <span class="text-2xl">📅</span>
                                <div>
                                    <p class="text-xs text-gray-600">Periode Menginap</p>
                                    <p class="font-semibold text-gray-800">
                                        {{ date('d M Y', strtotime($checkIn)) }} - {{ date('d M Y', strtotime($checkOut)) }}
                                    </p>
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-3 bg-purple-50 p-3 rounded-lg">
                                <span class="text-2xl">🌙</span>
                                <div>
                                    <p class="text-xs text-gray-600">Durasi Menginap</p>
                                    <p class="font-semibold text-gray-800">{{ $totalNights }} Malam</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-gradient-to-r from-red-600 to-green-600 p-6 rounded-xl text-white text-center shadow-xl">
                            <p class="text-sm opacity-90 mb-1">💰 Total Pembayaran</p>
                            <p class="text-4xl font-black">
                                Rp {{ number_format($totalHarga, 0, ',', '.') }}
                            </p>
                            <p class="text-xs opacity-75 mt-2">🎉 Harga Special Season!</p>
                        </div>
                    </div>
                </div>

                <!-- Guest Count -->
                <div class="mb-6">
                    <label for="jumlah_tamu" class="block text-sm font-bold text-gray-700 mb-2 flex items-center gap-2">
                        <span class="text-xl">👥</span>
                        Jumlah Tamu:
                    </label>
                    <input type="number" name="jumlah_tamu" id="jumlah_tamu" min="1" value="{{ old('jumlah_tamu', 1) }}" required 
                           class="festive-input mt-1 block w-full rounded-xl border-2 border-gray-300 shadow-md px-4 py-3 text-lg focus:outline-none transition">
                </div>
                
                <!-- Section Header -->
                <div class="my-8 text-center">
                    <div class="inline-block bg-gradient-to-r from-red-100 to-green-100 px-6 py-3 rounded-xl border-2 border-red-300 shadow-lg">
                        <h3 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                            <span class="text-2xl">📝</span>
                            Data Pribadi Tamu
                            <span class="text-2xl">🎅</span>
                        </h3>
                    </div>
                </div>
                
                @if ($isPreFilled)
                    <div class="mb-6 p-4 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border-2 border-blue-300 shadow-lg">
                        <div class="flex items-center gap-3">
                            <span class="text-3xl">ℹ️</span>
                            <p class="text-gray-700">
                                Pemesanan atas nama: <strong class="text-indigo-700">{{ Auth::user()->name }}</strong>
                                <br>
                                <span class="text-sm text-gray-600">Data diambil dari profil Anda</span>
                            </p>
                        </div>
                    </div>
                @endif

                <!-- Form Fields -->
                <div class="space-y-5">
                    <div>
    <label for="name" class="block text-sm font-bold text-gray-700 mb-2 flex items-center gap-2">
        <span class="text-xl">👤</span>
        Nama Lengkap Tamu:
    </label>
    <input type="text" name="name" id="name" required
           value="{{ $userName }}"
           class="festive-input mt-1 block w-full rounded-xl border-2 border-gray-300 shadow-md px-4 py-3 focus:outline-none transition">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-bold text-gray-700 mb-2 flex items-center gap-2">
                            <span class="text-xl">📧</span>
                            Email Tamu:
                        </label>
                        <input type="email" name="email" id="email" required
                            value="{{ $userEmail }}"
                            class="festive-input mt-1 block w-full rounded-xl border-2 border-gray-300 shadow-md px-4 py-3 focus:outline-none transition">
                    </div>

                    <div>
                        <label for="nik" class="block text-sm font-bold text-gray-700 mb-2 flex items-center gap-2">
                            <span class="text-xl">🪪</span>
                            NIK (Nomor KTP):
                        </label>
                        <input type="text" name="nik" id="nik" required
                            value="{{ $userNIK }}"
                            class="festive-input mt-1 block w-full rounded-xl border-2 border-gray-300 shadow-md px-4 py-3 focus:outline-none transition">
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-bold text-gray-700 mb-2 flex items-center gap-2">
                            <span class="text-xl">📱</span>
                            Nomor Telepon:
                        </label>
                        <input type="tel" name="phone" id="phone" required
                            value="{{ $userPhone }}"
                            class="festive-input mt-1 block w-full rounded-xl border-2 border-gray-300 shadow-md px-4 py-3 focus:outline-none transition">
                    </div>

                    <div>
                        <label for="address" class="block text-sm font-bold text-gray-700 mb-2 flex items-center gap-2">
                            <span class="text-xl">🏠</span>
                            Alamat Lengkap:
                        </label>
                        <textarea name="address" id="address" rows="3" required
                                class="festive-input mt-1 block w-full rounded-xl border-2 border-gray-300 shadow-md px-4 py-3 focus:outline-none transition">{{ $userAddress }}</textarea>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="mt-10">
                    <button type="submit" class="festive-button w-full py-5 px-6 text-white font-bold rounded-xl shadow-2xl text-xl flex items-center justify-center gap-3">
                        <span class="text-3xl">🎁</span>
                        Konfirmasi & Proses Pembayaran
                        <span class="text-3xl">💳</span>
                    </button>
                </div>
            </form>

        </div>
        
        <!-- Footer -->
        <div class="text-center mt-8 text-white">
            <p class="text-2xl mb-2">🎄 Terima kasih telah memilih kami! 🎊</p>
            <p class="text-sm opacity-80">Selamat Natal dan Tahun Baru 2025! ✨</p>
        </div>
    </div>

    <script>
        // Generate snowflakes
        function createSnowflakes() {
            const snowflakesContainer = document.getElementById('snowflakes');
            const snowflakeSymbols = ['❄', '❅', '❆', '⭐', '🎄'];
            
            for (let i = 0; i < 40; i++) {
                const snowflake = document.createElement('div');
                snowflake.className = 'snowflake';
                snowflake.textContent = snowflakeSymbols[Math.floor(Math.random() * snowflakeSymbols.length)];
                snowflake.style.left = Math.random() * 100 + 'vw';
                snowflake.style.animationDuration = (Math.random() * 3 + 5) + 's';
                snowflake.style.animationDelay = Math.random() * 5 + 's';
                snowflake.style.fontSize = (Math.random() * 0.5 + 0.5) + 'em';
                snowflakesContainer.appendChild(snowflake);
            }
        }
        
        createSnowflakes();
    </script>

</body>
</html>