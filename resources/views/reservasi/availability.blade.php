<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kamar Tersedia ({{ $checkIn }} - {{ $checkOut }})</title>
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
        
        .festive-card {
            position: relative;
            overflow: hidden;
        }
        
        .festive-card::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, #ff0000, #00ff00, #ffd700, #ff0000);
            background-size: 400%;
            z-index: -1;
            filter: blur(5px);
            opacity: 0;
            transition: opacity 0.3s;
            animation: gradient 3s ease infinite;
        }
        
        .festive-card:hover::before {
            opacity: 0.7;
        }
        
        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        .badge-christmas {
            background: linear-gradient(135deg, #c41e3a 0%, #165b33 100%);
            animation: float 3s ease-in-out infinite;
        }
        
        .ornament {
            display: inline-block;
            animation: float 2s ease-in-out infinite;
        }
    </style>
</head>
<body class="antialiased bg-gradient-to-br from-red-900 via-green-900 to-blue-900 p-10 min-h-screen relative overflow-x-hidden">
    
    <!-- Snowflakes -->
    <div id="snowflakes"></div>
    
    <!-- Christmas Lights -->
    <div class="christmas-lights fixed top-0 left-0 right-0 z-10"></div>
    
    <div class="max-w-7xl mx-auto relative z-20">
        <!-- Header dengan ornamen Christmas -->
        <div class="text-center mb-8">
            <div class="mb-4 flex justify-center">
                <img 
                    src="{{ asset('images/hotel/logo.jpg') }}" 
                    alt="ARC Grand Hotel Logo" 
                    class="w-32 h-32 object-contain rounded-xl shadow-xl">
            </div>

            <h1 class="text-5xl font-bold text-white mb-4 drop-shadow-2xl">
                ✨ Hasil Cek Ketersediaan ✨
            </h1>
            <div class="inline-block bg-white/20 backdrop-blur-md px-8 py-4 rounded-2xl border-2 border-white/30 shadow-2xl">
                <p class="text-2xl text-white font-semibold mb-2">
                    🎅 Periode Menginap 🎁
                </p>
                <p class="text-xl text-yellow-300">
                    <span class="font-bold">{{ date('d M Y', strtotime($checkIn)) }}</span>
                    <span class="text-white mx-2">sampai</span>
                    <span class="font-bold">{{ date('d M Y', strtotime($checkOut)) }}</span>
                </p>
            </div>
        </div>

        <a href="{{ route('reservasi.check.form') }}"
           class="inline-flex items-center gap-2 text-yellow-300 hover:text-yellow-100 mb-8 bg-white/10 backdrop-blur-sm px-6 py-3 rounded-full font-semibold transition-all hover:bg-white/20 border-2 border-yellow-300/50">
            ← Ubah Tanggal
        </a>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mt-4">

            @forelse ($availableTipeKamars as $index => $tipe)
                @php
                    $fotoMap = [
                        'Suite' => 'kmr1.jpg',
                        'Deluxe' => 'kmr2.jpg',
                        'VIP' => 'kmr3.jpg',
                    ];
                    
                    $namaFoto = $fotoMap[$tipe->nama_tipe] ?? $tipe->foto ?? 'kmr' . ($index + 1) . '.jpg';
                    $fotoPath = 'images/tipe_kamar/' . $namaFoto;
                    
                    $ornaments = ['🎄', '⭐', '🎁', '🔔', '❄️', '🎅'];
                    $ornament = $ornaments[$index % count($ornaments)];
                @endphp
                
                <div class="festive-card bg-white shadow-2xl rounded-2xl overflow-hidden border-4 border-white/50 hover:scale-105 transition-all duration-300 transform">

                    <!-- Ornament Badge -->
                    <div class="absolute top-4 right-4 text-4xl z-10 ornament drop-shadow-lg">
                        {{ $ornament }}
                    </div>

                    <!-- Gambar tipe kamar dengan overlay festive -->
                    <div class="h-56 w-full overflow-hidden bg-gradient-to-br from-red-100 to-green-100 relative">
                        <div class="absolute inset-0 bg-gradient-to-b from-transparent to-black/30 z-10"></div>
                        <img src="{{ asset($fotoPath) }}" 
                            alt="Foto {{ $tipe->nama_tipe }}"
                            class="w-full h-full object-cover transform hover:scale-110 transition duration-500"
                            onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=500';">
                        
                        <!-- Sparkle effect -->
                        <div class="absolute top-2 left-2 text-2xl z-20 animate-pulse">✨</div>
                        <div class="absolute bottom-2 right-2 text-2xl z-20 animate-pulse" style="animation-delay: 0.5s;">✨</div>
                    </div>

                    <div class="p-6 bg-gradient-to-br from-white to-red-50">
                        <!-- Nama Tipe dengan dekorasi -->
                        <div class="flex items-center gap-2 mb-3">
                            <span class="text-2xl">🏨</span>
                            <h3 class="text-3xl font-bold bg-gradient-to-r from-red-600 to-green-600 bg-clip-text text-transparent">
                                {{ $tipe->nama_tipe }}
                            </h3>
                        </div>

                        <!-- Harga dengan styling festive -->
                        <div class="bg-gradient-to-r from-yellow-100 to-amber-100 p-4 rounded-xl mb-4 border-2 border-yellow-400 shadow-lg">
                            <p class="text-sm text-gray-600 mb-1">💰 Harga Special</p>
                            <p class="text-2xl font-black text-red-700">
                                Rp {{ number_format($tipe->harga_per_malam, 0, ',', '.') }}
                            </p>
                            <p class="text-xs text-gray-500">per malam</p>
                        </div>

                        <!-- Deskripsi -->
                        <p class="text-gray-600 mb-4 text-sm h-12 overflow-hidden leading-relaxed">
                            {{ $tipe->deskripsi ?? 'Nikmati pengalaman menginap istimewa di kamar kami!' }}
                        </p>

                        <!-- Badge ketersediaan -->
                        <div class="mb-4 p-4 badge-christmas rounded-xl border-2 border-white shadow-lg">
                            <div class="flex items-center justify-center gap-2">
                                <span class="text-2xl">🎉</span>
                                <p class="text-base text-white font-bold">
                                    Tersedia: {{ $tipe->available_count }} Kamar
                                </p>
                                <span class="text-2xl">🎊</span>
                            </div>
                        </div>

                        <!-- Tombol Pesan -->
                        <a href="{{ route('reservasi.show_form', $tipe->id) }}?check_in={{ $checkIn }}&check_out={{ $checkOut }}"
                           class="w-full inline-block text-center bg-gradient-to-r from-red-600 to-green-600 text-white py-4 px-6 rounded-xl hover:from-red-700 hover:to-green-700 font-bold shadow-xl transform hover:scale-105 transition-all duration-300 text-lg">
                            🎁 Pesan Sekarang! 🎄
                        </a>
                    </div>

                </div>
            @empty

                <div class="col-span-full">
                    <div class="bg-gradient-to-r from-red-100 to-green-100 border-4 border-red-400 text-red-800 px-8 py-8 rounded-2xl relative text-center shadow-2xl">
                        <div class="text-6xl mb-4">😢</div>
                        <h3 class="font-bold text-2xl mb-3">Kamar Penuh!</h3>
                        <p class="text-lg">Mohon maaf, tidak ada tipe kamar yang tersedia untuk periode tanggal yang Anda pilih.</p>
                        <p class="text-sm mt-3 text-gray-600">🎄 Coba pilih tanggal lain untuk rayakan Natal & Tahun Baru bersama kami! 🎉</p>
                    </div>
                </div>

            @endforelse

        </div>
        
        <!-- Footer festive -->
        <div class="text-center mt-12 text-white">
            <p class="text-3xl mb-2">🎄 Merry Christmas & Happy New Year! 🎊</p>
            <p class="text-lg opacity-80">Selamat Natal dan Tahun Baru 2025! ✨</p>
        </div>
    </div>

    <script>
        // Generate snowflakes
        function createSnowflakes() {
            const snowflakesContainer = document.getElementById('snowflakes');
            const snowflakeSymbols = ['❄', '❅', '❆', '🎄', '⭐'];
            
            for (let i = 0; i < 50; i++) {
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