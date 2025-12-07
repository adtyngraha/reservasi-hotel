<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check Availability - ARC Grand Hotel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;800&family=Montserrat:wght@400;500;600;700&display=swap');

        body {
            font-family: 'Montserrat', sans-serif;
            background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        h1, h2, h3 {
            font-family: 'Playfair Display', serif;
        }

        /* Snow Animation */
        .snowflake {
            position: fixed;
            top: -10px;
            color: rgba(255, 255, 255, 0.8);
            font-size: 1rem;
            animation: fall linear infinite;
            pointer-events: none;
            z-index: 1;
        }

        @keyframes fall {
            0% {
                transform: translateY(-10px) rotate(0deg);
                opacity: 1;
            }
            100% {
                transform: translateY(100vh) rotate(360deg);
                opacity: 0.3;
            }
        }

        /* Main Container */
        .christmas-container {
            background: linear-gradient(145deg, rgba(22, 33, 62, 0.95) 0%, rgba(13, 92, 61, 0.95) 100%);
            border: 1px solid rgba(212, 175, 55, 0.4);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5), 0 0 40px rgba(212, 175, 55, 0.3);
            backdrop-filter: blur(20px);
            position: relative;
            overflow: hidden;
        }

        .christmas-container::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(212, 175, 55, 0.1) 0%, transparent 70%);
            animation: rotateGlow 10s linear infinite;
            pointer-events: none;
        }

        @keyframes rotateGlow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* Gold Text */
        .gold-text {
            background: linear-gradient(135deg, #d4af37 0%, #f8f9fa 50%, #d4af37 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            background-size: 200% auto;
            animation: goldShine 3s ease-in-out infinite;
        }

        @keyframes goldShine {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        /* Input Styling */
        .christmas-input {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: 12px;
            color: #f8f9fa;
            padding: 14px 18px;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .christmas-input:focus {
            outline: none;
            border-color: rgba(212, 175, 55, 0.8);
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.3);
        }

        .christmas-input::placeholder {
            color: rgba(248, 249, 250, 0.4);
        }

        /* Date input specific */
        input[type="date"]::-webkit-calendar-picker-indicator {
            filter: invert(1) brightness(1.5);
            cursor: pointer;
        }

        /* Label Styling */
        .christmas-label {
            color: rgba(212, 175, 55, 0.9);
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Button */
        .elegant-btn {
            background: linear-gradient(135deg, #d4af37 0%, #0d5c3d 100%);
            box-shadow: 0 10px 30px rgba(212, 175, 55, 0.3);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .elegant-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        .elegant-btn:hover::before {
            left: 100%;
        }

        .elegant-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 15px 40px rgba(212, 175, 55, 0.5);
        }

        /* Alert */
        .alert-error {
            background: rgba(220, 38, 38, 0.2);
            border: 1px solid rgba(220, 38, 38, 0.5);
            border-radius: 12px;
            padding: 14px 18px;
            color: #fca5a5;
            backdrop-filter: blur(10px);
            animation: shake 0.5s;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }

        /* Badge */
        .elegant-badge {
            background: linear-gradient(135deg, rgba(212, 175, 55, 0.3) 0%, rgba(13, 92, 61, 0.3) 100%);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(212, 175, 55, 0.5);
            animation: badgePulse 2s ease-in-out infinite;
        }

        @keyframes badgePulse {
            0%, 100% { box-shadow: 0 0 10px rgba(212, 175, 55, 0.3); }
            50% { box-shadow: 0 0 20px rgba(212, 175, 55, 0.5); }
        }

        /* Back Button */
        .back-btn {
            background: rgba(212, 175, 55, 0.2);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(212, 175, 55, 0.5);
            color: #d4af37;
            transition: all 0.3s ease;
        }

        .back-btn:hover {
            background: rgba(212, 175, 55, 0.3);
            transform: translateX(-5px);
            box-shadow: 0 5px 20px rgba(212, 175, 55, 0.3);
        }

        /* Icon Container */
        .icon-circle {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #d4af37 0%, #0d5c3d 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            box-shadow: 0 10px 30px rgba(212, 175, 55, 0.3);
            animation: iconFloat 3s ease-in-out infinite;
        }

        @keyframes iconFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
    </style>
</head>
<body class="antialiased">

    <!-- Snowflakes -->
    <div class="snowflake" style="left: 10%; animation-duration: 10s; animation-delay: 0s;">❄</div>
    <div class="snowflake" style="left: 20%; animation-duration: 12s; animation-delay: 2s;">❅</div>
    <div class="snowflake" style="left: 30%; animation-duration: 8s; animation-delay: 4s;">❆</div>
    <div class="snowflake" style="left: 40%; animation-duration: 14s; animation-delay: 1s;">❄</div>
    <div class="snowflake" style="left: 50%; animation-duration: 11s; animation-delay: 3s;">❅</div>
    <div class="snowflake" style="left: 60%; animation-duration: 9s; animation-delay: 5s;">❆</div>
    <div class="snowflake" style="left: 70%; animation-duration: 13s; animation-delay: 0s;">❄</div>
    <div class="snowflake" style="left: 80%; animation-duration: 10s; animation-delay: 2s;">❅</div>
    <div class="snowflake" style="left: 90%; animation-duration: 12s; animation-delay: 4s;">❆</div>

    <div class="min-h-screen flex items-center justify-center p-4 sm:p-10 relative z-10">
        <div class="w-full max-w-lg">
            
            <!-- Back Button -->
            <a href="{{ url('/') }}" class="back-btn inline-flex items-center gap-2 px-4 py-2 rounded-full mb-6 font-semibold text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Home
            </a>

            <!-- Main Container -->
            <div class="christmas-container rounded-3xl p-8 sm:p-10">
                
                <!-- Header -->
                <div class="text-center mb-8">
                    <div class="icon-circle mx-auto mb-6 overflow-hidden">
                        <img 
                            src="{{ asset('images/hotel/logo.jpg') }}" 
                            alt="ARC Grand Hotel Logo" 
                            class="w-full h-full object-cover rounded-full">
                    </div>

                    
                    <div class="elegant-badge inline-block px-4 py-2 rounded-full mb-4 text-sm font-bold" style="color: #d4af37;">
                        ✨ HOLIDAY BOOKING
                    </div>
                    
                    <h2 class="text-4xl font-black mb-3 gold-text">
                        Check Availability
                    </h2>
                    
                    <p class="text-base" style="color: rgba(248, 249, 250, 0.7);">
                        Find your perfect room for the festive season
                    </p>
                </div>

                <!-- Error Alert -->
                @if ($errors->any())
                    <div class="alert-error mb-6 flex items-start gap-3">
                        <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <div>
                            <p class="font-semibold mb-1">Please check your dates</p>
                            <ul class="text-sm space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>• {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <!-- Form -->
                <form action="{{ route('reservasi.check') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Check-in Date -->
                    <div>
                        <label for="check_in" class="christmas-label">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Check-in Date
                        </label>
                        <input 
                            type="date" 
                            name="check_in" 
                            id="check_in" 
                            value="{{ old('check_in') }}" 
                            required 
                            class="christmas-input w-full"
                            min="{{ date('Y-m-d') }}"
                        >
                    </div>

                    <!-- Check-out Date -->
                    <div>
                        <label for="check_out" class="christmas-label">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Check-out Date
                        </label>
                        <input 
                            type="date" 
                            name="check_out" 
                            id="check_out" 
                            value="{{ old('check_out') }}" 
                            required 
                            class="christmas-input w-full"
                            min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                        >
                    </div>

                    <!-- Info Box -->
                    <div class="elegant-badge rounded-xl p-4 text-sm" style="color: rgba(212, 175, 55, 0.9);">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <p class="font-semibold mb-1">Holiday Season Notice</p>
                                <p class="text-xs" style="color: rgba(248, 249, 250, 0.7);">
                                    Special rates apply for Christmas & New Year bookings. Check-in time: 2 PM, Check-out time: 12 PM.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit" 
                        class="elegant-btn w-full py-4 text-white font-bold text-lg rounded-2xl flex items-center justify-center gap-2"
                    >
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        Check Available Rooms
                    </button>
                </form>

                <!-- Footer Note -->
                <div class="mt-8 text-center">
                    <p class="text-sm" style="color: rgba(248, 249, 250, 0.5);">
                        🎁 Book now and enjoy exclusive holiday benefits
                    </p>
                </div>
            </div>

            <!-- Additional Info -->
            <div class="mt-6 text-center">
                <p class="text-sm" style="color: rgba(248, 249, 250, 0.6);">
                    Need help? Contact us at 
                    <a href="tel:+62123456789" class="gold-text font-semibold">+62 123 456 789</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        // Dynamic snowflake generation
        function createSnowflake() {
            const snowflake = document.createElement('div');
            snowflake.className = 'snowflake';
            snowflake.innerHTML = ['❄', '❅', '❆'][Math.floor(Math.random() * 3)];
            snowflake.style.left = Math.random() * 100 + '%';
            snowflake.style.animationDuration = (Math.random() * 5 + 8) + 's';
            snowflake.style.fontSize = (Math.random() * 0.8 + 0.8) + 'rem';
            document.body.appendChild(snowflake);
            
            setTimeout(() => snowflake.remove(), 15000);
        }
        
        setInterval(createSnowflake, 300);

        // Auto-update check-out min date based on check-in
        document.getElementById('check_in').addEventListener('change', function() {
            const checkInDate = new Date(this.value);
            checkInDate.setDate(checkInDate.getDate() + 1);
            document.getElementById('check_out').min = checkInDate.toISOString().split('T')[0];
        });
    </script>

</body>
</html>