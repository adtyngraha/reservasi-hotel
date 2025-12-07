<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ARC Grand Hotel - Christmas & New Year Special ✨</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800;900&family=Montserrat:wght@400;500;600;700&display=swap');

        :root {
            --christmas-gold: #d4af37;
            --christmas-green: #0d5c3d;
            --christmas-blue: #16213e;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%);
            overflow-x: hidden;
        }

        h1, h2, h3 {
            font-family: 'Playfair Display', serif;
        }

        /* Snow Animation */
        .snow-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
            overflow: hidden;
        }

        .snowflake {
            position: absolute;
            top: -10px;
            color: rgba(255, 255, 255, 0.8);
            font-size: 1rem;
            animation: fall linear infinite;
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

        /* Ornaments */
        .ornament {
            position: absolute;
            font-size: 2rem;
            animation: floatOrnament 6s ease-in-out infinite;
            opacity: 0.2;
        }

        @keyframes floatOrnament {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-30px) rotate(10deg);
            }
        }

        /* Navbar */
        .christmas-nav {
            background: linear-gradient(135deg, rgba(13, 92, 61, 0.95) 0%, rgba(22, 33, 62, 0.95) 100%);
            border-bottom: 1px solid rgba(212, 175, 55, 0.3);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
        }

        .elegant-logo {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            overflow: hidden;
            border: 3px solid rgba(212, 175, 55, 0.5);
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.5);
            animation: shimmer 3s ease-in-out infinite;
            background: #1a1a1a;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            position: relative;
        }

        .elegant-logo::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle, rgba(13, 59, 47, 0.8) 0%, rgba(10, 31, 25, 0.95) 100%);
            z-index: 0;
        }

        .elegant-logo img {
            width: 110%;
            height: 110%;
            object-fit: cover;
            position: relative;
            z-index: 1;
            transform: scale(1.15);
        }

        @keyframes shimmer {
            0%, 100% {
                box-shadow: 0 0 20px rgba(212, 175, 55, 0.5);
                border-color: rgba(212, 175, 55, 0.5);
            }
            50% {
                box-shadow: 0 0 30px rgba(212, 175, 55, 0.8);
                border-color: rgba(212, 175, 55, 0.8);
            }
        }

        /* Hero Slider */
        .hero-slider {
            position: relative;
            height: 100vh;
            overflow: hidden;
        }

        .hero-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            opacity: 0;
            transform: scale(1.1);
            transition: all 2s ease-in-out;
        }

        .hero-slide.active {
            opacity: 1;
            transform: scale(1);
        }

        .hero-slide::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse at top, rgba(13, 92, 61, 0.3) 0%, transparent 50%),
                radial-gradient(ellipse at bottom, rgba(212, 175, 55, 0.2) 0%, transparent 50%),
                linear-gradient(180deg, rgba(15, 32, 39, 0.7) 0%, rgba(44, 83, 100, 0.8) 100%);
        }

        /* Text Effects */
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

        .elegant-glow {
            text-shadow: 0 0 20px rgba(212, 175, 55, 0.5),
                         0 0 40px rgba(212, 175, 55, 0.3);
        }

        /* Cards */
        .christmas-card {
            background: linear-gradient(145deg, rgba(22, 33, 62, 0.9) 0%, rgba(13, 92, 61, 0.9) 100%);
            border: 1px solid rgba(212, 175, 55, 0.3);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
            transition: all 0.5s ease;
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(10px);
        }

        .christmas-card::before {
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

        .christmas-card:hover {
            transform: translateY(-10px) scale(1.02);
            border-color: rgba(212, 175, 55, 0.6);
            box-shadow: 0 20px 60px rgba(212, 175, 55, 0.3);
        }

        .christmas-card:hover img {
            transform: scale(1.1);
        }

        .christmas-card img {
            transition: transform 0.6s ease;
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

        /* Feature Icons */
        .feature-icon {
            background: linear-gradient(135deg, #d4af37 0%, #0d5c3d 100%);
            width: 80px;
            height: 80px;
            border-radius: 20px;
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

        /* Hero Slider Navigation - REMOVED ARROWS */
        .slider-nav {
            display: none;
        }

        /* Hero Indicator Dots - FIXED POSITION */
        .slider-dots {
            position: absolute;
            bottom: 100px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 15px;
            z-index: 20;
        }

        .dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(212, 175, 55, 0.3);
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid rgba(212, 175, 55, 0.6);
        }

        .dot.active {
            background: #d4af37;
            width: 40px;
            border-radius: 6px;
            box-shadow: 0 0 15px rgba(212, 175, 55, 0.8);
        }

        /* Scroll Indicator - FIXED POSITION */
        .scroll-indicator {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            animation: bounce 2s infinite;
            z-index: 20;
            color: #d4af37;
            filter: drop-shadow(0 0 10px rgba(212, 175, 55, 0.5));
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateX(-50%) translateY(0);
            }
            40% {
                transform: translateX(-50%) translateY(-15px);
            }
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

        .elegant-btn:hover::before { left: 100%; }
        .elegant-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 15px 40px rgba(212, 175, 55, 0.5);
        }

        /* ROOM SLIDER - FIXED */
        .room-slider-wrapper {
            overflow: hidden;
            position: relative;
        }

        .room-slider-container {
            display: flex;
            gap: 30px;
            transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            padding-right: 30px;
        }

        .room-slide {
            flex: 0 0 calc((100% - 60px) / 3);
            min-width: calc((100% - 60px) / 3);
        }

        /* Room Slider Navigation - FIXED */
        .room-nav-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 30;
            background: rgba(212, 175, 55, 0.3);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(212, 175, 55, 0.6);
            color: #d4af37;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
        }

        .room-nav-btn:hover {
            background: rgba(212, 175, 55, 0.5);
            transform: translateY(-50%) scale(1.1);
            box-shadow: 0 8px 30px rgba(212, 175, 55, 0.5);
        }

        .room-nav-btn.disabled {
            opacity: 0.3;
            cursor: not-allowed;
        }

        .room-nav-prev { left: -80px; }
        .room-nav-next { right: -80px; }

        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: rgba(212, 175, 55, 0.1);
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(212, 175, 55, 0.4);
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(212, 175, 55, 0.6);
        }


        /* Room Indicators */
        .room-indicators {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-top: 40px;
        }

        .room-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(212, 175, 55, 0.3);
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid rgba(212, 175, 55, 0.6);
        }

        .room-dot.active {
            background: #d4af37;
            width: 40px;
            border-radius: 6px;
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.8);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .room-slide {
                flex: 0 0 calc((100% - 30px) / 2);
                min-width: calc((100% - 30px) / 2);
            }
            .room-nav-prev { left: -60px; }
            .room-nav-next { right: -60px; }
        }

        @media (max-width: 768px) {
            .room-slide {
                flex: 0 0 100%;
                min-width: 100%;
            }
            .room-slider-container {
                gap: 0;
                padding-right: 0;
            }
            .room-nav-btn {
                width: 50px;
                height: 50px;
            }
            .room-nav-prev { left: 10px; }
            .room-nav-next { right: 10px; }
        }

        .smoke {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 200px;
            background: linear-gradient(0deg, rgba(13, 92, 61, 0.2) 0%, transparent 100%);
            pointer-events: none;
        }

        .fade-in {
            animation: fadeIn 1.5s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="antialiased">

    <body class="antialiased">

@php
$fasilitasKamar = [
    'Standard' => [
        ['icon' => '👥', 'text' => 'Capacity: 2 Adults'],
        ['icon' => '🛏️', 'text' => '1 Double Bed'],
        ['icon' => '📺', 'text' => 'Cable TV'],
        ['icon' => '🌡️', 'text' => 'Air Conditioning'],
        ['icon' => '🚿', 'text' => 'Private Bathroom'],
        ['icon' => '📶', 'text' => 'Free WiFi'],
    ],
    'Superior' => [
        ['icon' => '👥', 'text' => 'Capacity: 2 Adults'],
        ['icon' => '🛏️', 'text' => '1 Queen Bed'],
        ['icon' => '📺', 'text' => 'Smart TV 43"'],
        ['icon' => '❄️', 'text' => 'Climate Control'],
        ['icon' => '🛁', 'text' => 'Bathtub & Shower'],
        ['icon' => '🍳', 'text' => 'Free Breakfast'],
        ['icon' => '📶', 'text' => 'High-Speed WiFi'],
        ['icon' => '☕', 'text' => 'Coffee Maker'],
    ],
    'VIP' => [
        ['icon' => '👥', 'text' => 'Capacity: 2-3 Adults'],
        ['icon' => '🛏️', 'text' => '1 King Bed'],
        ['icon' => '📺', 'text' => 'Smart TV 50"'],
        ['icon' => '❄️', 'text' => 'Premium Climate Control'],
        ['icon' => '🛁', 'text' => 'Jacuzzi & Rain Shower'],
        ['icon' => '🍽️', 'text' => 'Free Breakfast & Dinner'],
        ['icon' => '🏋️', 'text' => 'Gym Access'],
        ['icon' => '🧖', 'text' => '1x Spa Treatment'],
        ['icon' => '🍷', 'text' => 'Welcome Drink'],
        ['icon' => '📶', 'text' => 'Premium WiFi'],
    ],
    'Deluxe' => [
        ['icon' => '👥', 'text' => 'Capacity: 3 Adults'],
        ['icon' => '🛏️', 'text' => '1 King + 1 Single Bed'],
        ['icon' => '📺', 'text' => 'Smart TV 55"'],
        ['icon' => '🏙️', 'text' => 'City View Balcony'],
        ['icon' => '❄️', 'text' => 'Smart Climate Control'],
        ['icon' => '🛁', 'text' => 'Premium Jacuzzi'],
        ['icon' => '🍽️', 'text' => 'All Meals Included'],
        ['icon' => '🏊', 'text' => 'Pool & Gym Access'],
        ['icon' => '🧖', 'text' => '2x Spa Treatments'],
        ['icon' => '🍾', 'text' => 'Champagne Welcome'],
        ['icon' => '🚗', 'text' => 'Free Parking'],
        ['icon' => '📶', 'text' => 'Ultra-Fast WiFi'],
    ],
    'Suite' => [
        ['icon' => '👥', 'text' => 'Capacity: 4 Adults'],
        ['icon' => '🛏️', 'text' => '2 King Beds'],
        ['icon' => '🏠', 'text' => 'Separate Living Room'],
        ['icon' => '📺', 'text' => '2x Smart TV 65"'],
        ['icon' => '🌆', 'text' => 'Panoramic View'],
        ['icon' => '❄️', 'text' => 'Multi-Zone Climate'],
        ['icon' => '🛁', 'text' => 'Luxury Spa Bath'],
        ['icon' => '🍽️', 'text' => 'Personal Chef Available'],
        ['icon' => '🏊', 'text' => 'Private Pool Access'],
        ['icon' => '🧖', 'text' => 'Unlimited Spa'],
        ['icon' => '🍾', 'text' => 'Premium Minibar'],
        ['icon' => '🚗', 'text' => 'Valet Service'],
        ['icon' => '👔', 'text' => 'Butler Service 24/7'],
        ['icon' => '📶', 'text' => 'Fiber Optic WiFi'],
    ],
    'President Suite' => [
        ['icon' => '👥', 'text' => 'Capacity: 6 Adults'],
        ['icon' => '🛏️', 'text' => '3 King Beds'],
        ['icon' => '🏰', 'text' => '3 Bedrooms + 2 Living Rooms'],
        ['icon' => '📺', 'text' => '4x Smart TV 75"'],
        ['icon' => '🌃', 'text' => '360° Penthouse View'],
        ['icon' => '❄️', 'text' => 'Smart Home System'],
        ['icon' => '🛁', 'text' => 'Presidential Spa Suite'],
        ['icon' => '🍽️', 'text' => 'Private Chef 24/7'],
        ['icon' => '🏊', 'text' => 'Private Infinity Pool'],
        ['icon' => '🎬', 'text' => 'Home Theater'],
        ['icon' => '🧖', 'text' => 'Private Spa Room'],
        ['icon' => '🍾', 'text' => 'Premium Bar Collection'],
        ['icon' => '🚁', 'text' => 'Helipad Access'],
        ['icon' => '🚗', 'text' => 'Luxury Car Service'],
        ['icon' => '👔', 'text' => 'Personal Butler Team'],
        ['icon' => '🎹', 'text' => 'Grand Piano'],
        ['icon' => '📶', 'text' => 'Dedicated Network'],
        ['icon' => '🔒', 'text' => 'Advanced Security'],
    ],
];

function getFasilitas($namaTipe, $fasilitasKamar) {
    if (isset($fasilitasKamar[$namaTipe])) {
        return $fasilitasKamar[$namaTipe];
    }

    $namaTipeLower = strtolower($namaTipe);
    foreach ($fasilitasKamar as $key => $value) {
        if (stripos($namaTipe, $key) !== false || stripos($key, $namaTipe) !== false) {
            return $value;
        }
    }

    return [
        ['icon' => '👥', 'text' => 'Capacity: 2 Adults'],
        ['icon' => '🍳', 'text' => 'Free WiFi & Breakfast'],
        ['icon' => '❄️', 'text' => 'Climate Control & More'],
    ];
}
@endphp



    <!-- Snow Animation -->
    <div class="snow-container">
        <div class="snowflake" style="left: 10%; animation-duration: 10s; animation-delay: 0s;">❄</div>
        <div class="snowflake" style="left: 20%; animation-duration: 12s; animation-delay: 2s;">❅</div>
        <div class="snowflake" style="left: 30%; animation-duration: 8s; animation-delay: 4s;">❆</div>
        <div class="snowflake" style="left: 40%; animation-duration: 14s; animation-delay: 1s;">❄</div>
        <div class="snowflake" style="left: 50%; animation-duration: 11s; animation-delay: 3s;">❅</div>
        <div class="snowflake" style="left: 60%; animation-duration: 9s; animation-delay: 5s;">❆</div>
        <div class="snowflake" style="left: 70%; animation-duration: 13s; animation-delay: 0s;">❄</div>
        <div class="snowflake" style="left: 80%; animation-duration: 10s; animation-delay: 2s;">❅</div>
        <div class="snowflake" style="left: 90%; animation-duration: 12s; animation-delay: 4s;">❆</div>

        <div class="ornament" style="left: 5%; top: 15%; animation-delay: 0s;">🎄</div>
        <div class="ornament" style="left: 85%; top: 25%; animation-delay: 2s;">⭐</div>
        <div class="ornament" style="left: 15%; top: 70%; animation-delay: 4s;">🎁</div>
        <div class="ornament" style="left: 90%; top: 60%; animation-delay: 1s;">✨</div>
    </div>

    <!-- Navigation -->
    <nav class="christmas-nav fixed w-full backdrop-blur-md z-50 transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center gap-3">
                    <div class="elegant-logo w-14 h-14 rounded-xl flex items-center justify-center text-3xl">
                        <img src="{{ asset('images/hotel/logo.jpg') }}" alt="ARC Grand Hotel Logo" class="w-full h-full object-contain p-1">
                    </div>
                    <div>
                        <span class="text-2xl font-extrabold gold-text" style="letter-spacing: 2px;">ARC GRAND HOTEL</span>
                        <p class="text-xs font-semibold" style="color: #d4af37; margin-top: 2px;">✨ Christmas & New Year Special</p>
                    </div>
                </div>
                <div class="flex items-center space-x-6">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="elegant-btn px-6 py-2.5 text-white rounded-full font-bold">⭐ Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="font-bold" style="color: #d4af37;">Login</a>
                        <a href="{{ route('register') }}" class="elegant-btn px-7 py-3 text-white rounded-full font-bold">🎄 Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Slider -->
    <div class="hero-slider">
        <div class="hero-slide active" style="background-image: url('{{ asset('images/hotel/htl.jpg') }}')">
            <div class="smoke"></div>
            <div class="w-full h-full flex items-center justify-center relative z-10">
                <div class="text-center px-8 fade-in max-w-5xl">
                    <div class="inline-block px-5 py-2 elegant-badge rounded-full mb-6 text-sm font-bold" style="color: #d4af37;">
                        ✨ CHRISTMAS & NEW YEAR CELEBRATION
                    </div>
                    <h1 class="text-7xl font-black text-white mb-6 leading-tight elegant-glow">
                        Celebrate Magic<br/>This Season
                    </h1>
                    <p class="text-2xl mb-8 max-w-2xl mx-auto font-semibold" style="color: rgba(248, 249, 250, 0.9);">
                        Experience luxury and warmth in our festive haven ❄️
                    </p>
                    <div class="flex gap-4 justify-center">
                        <a href="#kamar-list" class="elegant-btn px-10 py-5 text-white font-bold rounded-full">
                            🎁 View Available Rooms
                        </a>
                        <a href="#features" class="px-10 py-5 font-bold rounded-full" style="background: rgba(212, 175, 55, 0.2); backdrop-filter: blur(10px); color: #d4af37; border: 1px solid rgba(212, 175, 55, 0.5);">
                            ⭐ Discover Features
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="hero-slide" style="background-image: url('{{ asset('images/hotel/hl1.jpg') }}')">
            <div class="smoke"></div>
            <div class="w-full h-full flex items-center justify-center relative z-10">
                <div class="text-center px-8 fade-in max-w-5xl">
                    <div class="inline-block px-5 py-2 elegant-badge rounded-full mb-6 text-sm font-bold" style="color: #d4af37;">
                        🎄 LUXURY WINTER SUITE
                    </div>
                    <h1 class="text-7xl font-black text-white mb-6 leading-tight elegant-glow">
                        Winter<br/>Elegance
                    </h1>
                    <p class="text-2xl mb-8 max-w-2xl mx-auto font-semibold" style="color: rgba(248, 249, 250, 0.9);">
                        Premium facilities for an unforgettable holiday experience ✨
                    </p>
                    <a href="#kamar-list" class="inline-block elegant-btn px-12 py-5 text-white font-bold rounded-full">
                        🌟 Book Now
                    </a>
                </div>
            </div>
        </div>

        <div class="hero-slide" style="background-image: url('{{ asset('images/hotel/htl1.jpg') }}')">
            <div class="smoke"></div>
            <div class="w-full h-full flex items-center justify-center relative z-10">
                <div class="text-center px-8 fade-in max-w-5xl">
                    <div class="inline-block px-5 py-2 elegant-badge rounded-full mb-6 text-sm font-bold" style="color: #d4af37;">
                        ⭐ PRIME LOCATION
                    </div>
                    <h1 class="text-7xl font-black text-white mb-6 leading-tight elegant-glow">
                        Perfect<br/>Location
                    </h1>
                    <p class="text-2xl mb-8 max-w-2xl mx-auto font-semibold" style="color: rgba(248, 249, 250, 0.9);">
                        In the heart of the city's festive celebrations 🎆
                    </p>
                    <a href="#kamar-list" class="inline-block elegant-btn px-12 py-5 text-white font-bold rounded-full">
                        🎁 Experience Now
                    </a>
                </div>
            </div>
        </div>

        <!-- Hero Indicator Dots - CLICKABLE -->
        <div class="slider-dots">
            <span class="dot active" onclick="goToSlide(0)"></span>
            <span class="dot" onclick="goToSlide(1)"></span>
            <span class="dot" onclick="goToSlide(2)"></span>
        </div>

        <div class="scroll-indicator">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
        </div>
    </div>

    <!-- Features -->
    <div id="features" class="py-20 relative" style="background: linear-gradient(180deg, #16213e 0%, #0d5c3d 100%);">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-0 w-full h-full" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23d4af37\' fill-opacity=\'0.4\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')"></div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16">
                <h2 class="text-6xl font-black text-white mb-4 elegant-glow">Why Choose Us?</h2>
                <p class="text-xl" style="color: rgba(212, 175, 55, 0.9);">An unforgettable holiday experience awaits you ✨</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="text-center p-8 christmas-card rounded-3xl">
                    <div class="feature-icon mx-auto mb-6">🏆</div>
                    <h3 class="text-xl font-bold mb-3 gold-text">Award Winner</h3>
                    <p style="color: rgba(248, 249, 250, 0.8);">Recognized for excellence in hospitality and service</p>
                </div>
                <div class="text-center p-8 christmas-card rounded-3xl">
                    <div class="feature-icon mx-auto mb-6">⭐</div>
                    <h3 class="text-xl font-bold mb-3 gold-text">24/7 Service</h3>
                    <p style="color: rgba(248, 249, 250, 0.8);">Round-the-clock assistance from our dedicated staff</p>
                </div>
                <div class="text-center p-8 christmas-card rounded-3xl">
                    <div class="feature-icon mx-auto mb-6">🍽️</div>
                    <h3 class="text-xl font-bold mb-3 gold-text">Gourmet Dining</h3>
                    <p style="color: rgba(248, 249, 250, 0.8);">Exquisite cuisine crafted by world-class chefs</p>
                </div>
                <div class="text-center p-8 christmas-card rounded-3xl">
                    <div class="feature-icon mx-auto mb-6">💎</div>
                    <h3 class="text-xl font-bold mb-3 gold-text">Premium Value</h3>
                    <p style="color: rgba(248, 249, 250, 0.8);">Luxury experiences at competitive rates</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Room Slider -->
    <div id="kamar-list" class="py-20 relative" style="background: linear-gradient(180deg, #0d5c3d 0%, #16213e 100%);">
        <div class="absolute inset-0 opacity-5">
            <div class="absolute" style="top: 10%; left: 5%; font-size: 100px; transform: rotate(-15deg);">🎄</div>
            <div class="absolute" style="top: 60%; right: 10%; font-size: 120px; transform: rotate(20deg);">⭐</div>
            <div class="absolute" style="bottom: 10%; left: 15%; font-size: 90px; transform: rotate(-25deg);">🎁</div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16">
                <div class="inline-block px-5 py-2 elegant-badge rounded-full mb-4 text-sm font-bold" style="color: #d4af37;">
                    🎄 AVAILABLE ROOMS
                </div>
                <h2 class="text-6xl font-black text-white mb-4 elegant-glow">Choose Your Dream Stay</h2>
                <p class="text-xl" style="color: rgba(212, 175, 55, 0.9);">Where luxury meets festive magic ✨</p>
            </div>

            <!-- Room Slider -->
            <div class="relative" style="padding: 0 100px;">
                <button class="room-nav-btn room-nav-prev" onclick="slideRooms('prev')" id="roomPrevBtn">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </button>

                <div class="room-slider-wrapper">
                    <div class="room-slider-container" id="roomSliderContainer">
                        @forelse ($tipeKamars as $index => $tipe)
                            <div class="room-slide">
                                <div class="christmas-card rounded-3xl overflow-hidden">
                                    <div class="relative h-64 w-full overflow-hidden">
                                        <div class="absolute top-4 right-4 z-10">
                                            <span class="elegant-badge px-4 py-2 text-white text-sm font-bold rounded-full shadow-lg">
                                                ⭐ Featured
                                            </span>
                                        </div>
                                        <img src="{{ asset('images/tipe_kamar/' . ($tipe->foto ?? 'kmr' . ($index + 1) . '.jpg')) }}"
                                             alt="{{ $tipe->nama_tipe }}"
                                             class="w-full h-full object-cover"
                                             onerror="this.src='{{ asset('images/hotel/card_default.jpg') }}'">
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                                    </div>

                                    <div class="p-8 relative">
                                        <h3 class="text-3xl font-black mb-4 gold-text">{{ $tipe->nama_tipe }}</h3>

                                        <div class="flex items-baseline gap-2 mb-6">
                                            <span class="text-4xl font-black gold-text">
                                                Rp {{ number_format($tipe->harga_per_malam, 0, ',', '.') }}
                                            </span>
                                            <span class="text-base font-normal" style="color: rgba(212, 175, 55, 0.8);">/ Malam</span>
                                        </div>

                                        <p class="mb-6 leading-relaxed" style="color: rgba(248, 249, 250, 0.8);">
                                            {{ $tipe->deskripsi ?? '✨ Elegant room with stunning views and premium amenities for a perfect holiday getaway.' }}
                                        </p>

                                        <div class="space-y-2 mb-6 max-h-48 overflow-y-auto custom-scrollbar">
                                            @foreach(getFasilitas($tipe->nama_tipe, $fasilitasKamar) as $fasilitas)
                                                <div class="flex items-center gap-3 text-sm py-1.5" style="color: rgba(212, 175, 55, 0.9);">
                                                    <span class="text-lg flex-shrink-0">{{ $fasilitas['icon'] }}</span>
                                                    <span class="font-medium">{{ $fasilitas['text'] }}</span>
                                                </div>
                                            @endforeach
                                        </div>

                                        <a href="{{ route('reservasi.check.form') }}"
                                           class="w-full block text-center elegant-btn text-white py-4 rounded-2xl font-bold">
                                            ✨ Book Now
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="w-full text-center py-16 christmas-card rounded-3xl">
                                <div class="text-8xl mb-4">🎄</div>
                                <p class="text-2xl font-bold gold-text">All rooms are fully booked...</p>
                                <p class="text-lg mt-2" style="color: rgba(248, 249, 250, 0.7);">Please check back later for availability ✨</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <button class="room-nav-btn room-nav-next" onclick="slideRooms('next')" id="roomNextBtn">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>
            </div>

            <div class="room-indicators" id="roomIndicators"></div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="py-24 relative overflow-hidden" style="background: linear-gradient(135deg, #0d5c3d 0%, #16213e 50%, #2c5364 100%);">
        <div class="absolute inset-0">
            <div class="ornament" style="left: 15%; top: 20%; animation-duration: 10s;">🎄</div>
            <div class="ornament" style="left: 75%; top: 40%; animation-duration: 12s; animation-delay: 2s;">⭐</div>
            <div class="ornament" style="left: 25%; top: 70%; animation-duration: 8s;">🎁</div>
            <div class="ornament" style="left: 85%; top: 60%; animation-duration: 10s; animation-delay: 3s;">✨</div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <div class="mb-8">
                <h2 class="text-6xl font-black text-white mb-6 elegant-glow">
                    Start Your Celebration
                </h2>
                <p class="text-3xl mb-4 font-bold gold-text">
                    Special Holiday Rates Available! 🎁
                </p>
                <p class="text-xl mb-8" style="color: rgba(212, 175, 55, 0.9);">
                    *Limited time offer for Christmas & New Year bookings
                </p>
                <a href="{{ route('login') }}" class="inline-block elegant-btn px-14 py-6 text-white font-black text-2xl rounded-full">
                    ✨ BOOK YOUR STAY
                </a>
            </div>
            <div class="mt-12 flex justify-center gap-8 flex-wrap" style="color: rgba(212, 175, 55, 0.9);">
                <div class="text-center">
                    <div class="text-4xl mb-2">🎄</div>
                    <p class="font-bold">Festive Décor</p>
                </div>
                <div class="text-center">
                    <div class="text-4xl mb-2">✨</div>
                    <p class="font-bold">Premium Service</p>
                </div>
                <div class="text-center">
                    <div class="text-4xl mb-2">💎</div>
                    <p class="font-bold">Luxury Value</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="py-12 relative" style="background: #0a0f1a;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <div class="flex items-center justify-center gap-3 mb-6">
                    <div class="elegant-logo w-14 h-14 rounded-xl flex items-center justify-center text-3xl">
                        <img src="{{ asset('images/hotel/logo.jpg') }}" alt="ARC Grand Hotel Logo" class="w-full h-full object-contain p-1">
                    </div>
                    <span class="text-3xl font-extrabold gold-text" style="letter-spacing: 2px;">ARC GRAND HOTEL</span>
                </div>
                <p class="text-sm font-bold mb-3" style="color: #d4af37;">CHRISTMAS & NEW YEAR SPECIAL ✨</p>
                <p class="text-sm mb-6" style="color: rgba(248, 249, 250, 0.6);">"Where Every Moment Becomes a Celebration"</p>

                <div class="flex justify-center gap-6 mb-8">
                    <a href="#" class="w-12 h-12 rounded-full flex items-center justify-center transition hover:scale-110" style="background: rgba(212, 175, 55, 0.2); border: 1px solid rgba(212, 175, 55, 0.5); color: #d4af37;">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    <a href="#" class="w-12 h-12 rounded-full flex items-center justify-center transition hover:scale-110" style="background: rgba(212, 175, 55, 0.2); border: 1px solid rgba(212, 175, 55, 0.5); color: #d4af37;">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                    </a>
                    <a href="#" class="w-12 h-12 rounded-full flex items-center justify-center transition hover:scale-110" style="background: rgba(212, 175, 55, 0.2); border: 1px solid rgba(212, 175, 55, 0.5); color: #d4af37;">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                    </a>
                </div>

                <hr class="my-6 w-1/3 mx-auto" style="border: none; border-top: 1px solid rgba(212, 175, 55, 0.2);">

                <p class="text-xs font-semibold mb-3 gold-text">✨ DEVELOPED BY GROUP 11 ✨</p>
                <div class="flex justify-center gap-6 text-xs flex-wrap" style="color: rgba(248, 249, 250, 0.5);">
                    <span>Aditya D. Nugraha</span>
                    <span>•</span>
                    <span>Afif Afzal Zaffarudin</span>
                    <span>•</span>
                    <span>Candra Ahmad Rifansyah</span>
                </div>
                <p class="text-xs mt-6" style="color: rgba(248, 249, 250, 0.4);">© 2025 ARC Grand Hotel. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Hero Slider - AUTO PLAY ONLY
        let currentSlide = 0;
        const slides = document.querySelectorAll('.hero-slide');
        const dots = document.querySelectorAll('.dot');
        const totalSlides = slides.length;
        let slideInterval;
        let isTransitioning = false;

        function showSlide(index) {
            if (isTransitioning) return;
            isTransitioning = true;
            slides.forEach(s => s.classList.remove('active'));
            dots.forEach(d => d.classList.remove('active'));
            slides[index].classList.add('active');
            dots[index].classList.add('active');
            setTimeout(() => isTransitioning = false, 2000);
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % totalSlides;
            showSlide(currentSlide);
        }

        function goToSlide(index) {
            currentSlide = index;
            showSlide(currentSlide);
            resetInterval();
        }

        function resetInterval() {
            clearInterval(slideInterval);
            slideInterval = setInterval(nextSlide, 5000);
        }

        // Auto-play every 5 seconds
        slideInterval = setInterval(nextSlide, 5000);

        // Pause on hover
        document.querySelector('.hero-slider').addEventListener('mouseenter', () => clearInterval(slideInterval));
        document.querySelector('.hero-slider').addEventListener('mouseleave', resetInterval);

        // Room Slider
        let currentRoomIndex = 0;
        let slidesPerView = 3;
        let roomSlides = [];
        let maxRoomIndex = 0;

        function initRoomSlider() {
            roomSlides = document.querySelectorAll('.room-slide');
            updateSlidesPerView();
            updateRoomSlider();
            createRoomIndicators();
        }

        function updateSlidesPerView() {
            const width = window.innerWidth;
            if (width <= 768) slidesPerView = 1;
            else if (width <= 1024) slidesPerView = 2;
            else slidesPerView = 3;

            maxRoomIndex = Math.max(0, roomSlides.length - slidesPerView);
            if (currentRoomIndex > maxRoomIndex) currentRoomIndex = maxRoomIndex;
        }

        function slideRooms(direction) {
            if (direction === 'next') {
                currentRoomIndex = Math.min(currentRoomIndex + 1, maxRoomIndex);
            } else {
                currentRoomIndex = Math.max(currentRoomIndex - 1, 0);
            }
            updateRoomSlider();
        }

        function goToRoomSlide(index) {
            currentRoomIndex = Math.max(0, Math.min(index, maxRoomIndex));
            updateRoomSlider();
        }

        function updateRoomSlider() {
            const container = document.getElementById('roomSliderContainer');
            if (!container) return;

            const slideWidth = 100 / slidesPerView;
            const offset = -currentRoomIndex * slideWidth;
            container.style.transform = `translateX(${offset}%)`;

            // Update indicators
            document.querySelectorAll('.room-dot').forEach((dot, idx) => {
                dot.classList.toggle('active', idx === currentRoomIndex);
            });

            // Update buttons
            const prevBtn = document.getElementById('roomPrevBtn');
            const nextBtn = document.getElementById('roomNextBtn');

            prevBtn.classList.toggle('disabled', currentRoomIndex === 0);
            nextBtn.classList.toggle('disabled', currentRoomIndex >= maxRoomIndex);
        }

        function createRoomIndicators() {
            const container = document.getElementById('roomIndicators');
            if (!container) return;

            container.innerHTML = '';
            const numIndicators = maxRoomIndex + 1;

            for (let i = 0; i < numIndicators; i++) {
                const dot = document.createElement('div');
                dot.className = 'room-dot';
                if (i === currentRoomIndex) dot.classList.add('active');
                dot.onclick = () => goToRoomSlide(i);
                container.appendChild(dot);
            }
        }

        // Touch support
        let touchStartX = 0;
        const sliderWrapper = document.querySelector('.room-slider-wrapper');
        if (sliderWrapper) {
            sliderWrapper.addEventListener('touchstart', e => {
                touchStartX = e.changedTouches[0].screenX;
            });
            sliderWrapper.addEventListener('touchend', e => {
                const diff = touchStartX - e.changedTouches[0].screenX;
                if (Math.abs(diff) > 50) {
                    slideRooms(diff > 0 ? 'next' : 'prev');
                }
            });
        }

        // Initialize
        window.addEventListener('load', initRoomSlider);
        window.addEventListener('resize', () => {
            updateSlidesPerView();
            updateRoomSlider();
            createRoomIndicators();
        });

        // Navbar scroll
        const navbar = document.querySelector('nav');
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 100) {
                navbar.style.boxShadow = '0 8px 30px rgba(0, 0, 0, 0.5)';
                navbar.style.background = 'linear-gradient(135deg, rgba(13, 92, 61, 0.98) 0%, rgba(22, 33, 62, 0.98) 100%)';
            } else {
                navbar.style.boxShadow = '0 4px 30px rgba(0, 0, 0, 0.3)';
                navbar.style.background = 'linear-gradient(135deg, rgba(13, 92, 61, 0.95) 0%, rgba(22, 33, 62, 0.95) 100%)';
            }
        });

        // Snowflakes
        function createSnowflake() {
            const container = document.querySelector('.snow-container');
            const flake = document.createElement('div');
            flake.className = 'snowflake';
            flake.innerHTML = ['❄', '❅', '❆'][Math.floor(Math.random() * 3)];
            flake.style.left = Math.random() * 100 + '%';
            flake.style.animationDuration = (Math.random() * 5 + 8) + 's';
            flake.style.opacity = Math.random() * 0.6 + 0.4;
            flake.style.fontSize = (Math.random() * 0.8 + 0.8) + 'rem';
            container.appendChild(flake);
            setTimeout(() => flake.remove(), 15000);
        }
        setInterval(createSnowflake, 300);
    </script>
</body>
</html>
