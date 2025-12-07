<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* [START: COPY PASTE CSS BLOCK DARI KODE ANDA] */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { height: 100%; margin: 0; padding: 0; overflow-x: hidden; }
        body { width: 100%; min-height: 100vh; background: linear-gradient(145deg, #0a1f19 0%, #0d3b2f 25%, #1a472a 50%, #006400 100%); position: relative; display: flex; align-items: center; justify-content: center; font-family: 'Poppins', sans-serif; padding: 20px 0; }
        .bg-animation { position: fixed; top: 0; left: 0; width: 100%; height: 100%; overflow: hidden; z-index: 0; pointer-events: none; }
        .circle { position: absolute; border-radius: 50%; background: radial-gradient(circle, rgba(144, 238, 144, 0.2) 0%, transparent 70%); animation: float-circle 20s infinite ease-in-out; }
        .circle:nth-child(1) { width: 300px; height: 300px; top: 10%; left: 10%; animation-delay: 0s; animation-duration: 15s; }
        .circle:nth-child(2) { width: 200px; height: 200px; top: 60%; right: 15%; animation-delay: 3s; animation-duration: 18s; }
        .circle:nth-child(3) { width: 250px; height: 250px; bottom: 10%; left: 20%; animation-delay: 6s; animation-duration: 22s; }
        .circle:nth-child(4) { width: 180px; height: 180px; top: 30%; right: 25%; animation-delay: 9s; animation-duration: 20s; }
        .circle:nth-child(5) { width: 220px; height: 220px; top: 70%; left: 50%; animation-delay: 12s; animation-duration: 25s; }
        @keyframes float-circle {
            0%, 100% { transform: translate(0, 0) scale(1); opacity: 0.3; } 25% { transform: translate(50px, -50px) scale(1.1); opacity: 0.5; }
            50% { transform: translate(-30px, 30px) scale(0.9); opacity: 0.4; } 75% { transform: translate(30px, 50px) scale(1.05); opacity: 0.6; }
        }
        .particle { position: absolute; width: 4px; height: 4px; background: rgba(144, 238, 144, 0.6); border-radius: 50%; animation: particle-float 15s infinite linear; box-shadow: 0 0 10px rgba(144, 238, 144, 0.8); }
        @keyframes particle-float {
            0% { transform: translateY(100vh) translateX(0) rotate(0deg); opacity: 0; } 10% { opacity: 1; }
            90% { opacity: 1; } 100% { transform: translateY(-100px) translateX(100px) rotate(360deg); opacity: 0; }
        }
        .wave { position: fixed; bottom: 0; left: 0; width: 200%; height: 150px; z-index: 0; pointer-events: none; }
        .wave path { fill: rgba(144, 238, 144, 0.1); animation: wave-animation 20s infinite linear; }
        .wave:nth-child(2) path { animation-delay: 0s; animation-duration: 25s; fill: rgba(144, 238, 144, 0.08); }
        .wave:nth-child(3) path { animation-delay: 0s; animation-duration: 30s; fill: rgba(144, 238, 144, 0.06); }
        @keyframes wave-animation { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
        .orb { position: absolute; border-radius: 50%; filter: blur(40px); animation: orb-pulse 8s infinite ease-in-out; }
        .orb:nth-child(1) { width: 400px; height: 400px; background: rgba(212, 175, 55, 0.15); top: -100px; right: -100px; animation-delay: 0s; }
        .orb:nth-child(2) { width: 350px; height: 350px; background: rgba(144, 238, 144, 0.12); bottom: -100px; left: -100px; animation-delay: 4s; }
        @keyframes orb-pulse { 0%, 100% { transform: scale(1); opacity: 0.3; } 50% { transform: scale(1.2); opacity: 0.6; } }
        .stars { position: fixed; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 0; }
        .star { position: absolute; width: 2px; height: 2px; background: rgba(212, 175, 55, 0.8); border-radius: 50%; animation: twinkle 3s infinite ease-in-out; box-shadow: 0 0 4px rgba(212, 175, 55, 0.8); }
        @keyframes twinkle { 0%, 100% { opacity: 0.3; transform: scale(1); } 50% { opacity: 1; transform: scale(1.5); } }
        .register-container { background: linear-gradient(145deg, rgba(13, 59, 47, 0.95) 0%, rgba(26, 71, 42, 0.95) 50%, rgba(0, 100, 0, 0.95) 100%); border: 2px solid rgba(144, 238, 144, 0.4); border-radius: 30px; padding: 35px 40px; box-shadow: 0 30px 80px rgba(0, 0, 0, 0.6), 0 0 60px rgba(0, 255, 0, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.1); backdrop-filter: blur(20px); position: relative; overflow: visible; max-width: 500px; width: 90%; z-index: 10; }
        .register-container::before { content: '🎄'; position: absolute; top: -80px; right: -80px; font-size: 280px; opacity: 0.08; animation: rotateTree 20s linear infinite; pointer-events: none; z-index: -1; }
        @keyframes rotateTree { 0%, 100% { transform: rotate(-5deg) scale(1); } 50% { transform: rotate(5deg) scale(1.05); } }
        .register-container::after { content: '✨'; position: absolute; top: 30px; right: 30px; font-size: 50px; animation: twinkle-icon 2s ease-in-out infinite; filter: drop-shadow(0 0 20px rgba(144, 238, 144, 0.8)); }
        @keyframes twinkle-icon { 0%, 100% { opacity: 0.4; transform: scale(1) rotate(0deg); } 50% { opacity: 1; transform: scale(1.3) rotate(180deg); } }
        .icon-container { text-align: center; margin-bottom: 15px; position: relative; z-index: 1; display: flex; justify-content: center; align-items: center; }
        .logo-circle { width: 100px; height: 100px; border-radius: 50%; overflow: hidden; border: 3px solid rgba(144, 238, 144, 0.5); box-shadow: 0 10px 30px rgba(144, 238, 144, 0.4); animation: iconBounce 3s ease-in-out infinite; background: transparent; display: flex; align-items: center; justify-content: center; padding: 0; }
        .logo-circle img { width: 100%; height: 100%; object-fit: cover; }
        .main-icon { font-size: 55px; animation: iconBounce 3s ease-in-out infinite; filter: drop-shadow(0 10px 30px rgba(144, 238, 144, 0.6)); display: inline-block; }
        @keyframes iconBounce { 0%, 100% { transform: translateY(0) rotate(-5deg); } 25% { transform: translateY(-10px) rotate(5deg); } 50% { transform: translateY(0) rotate(-5deg); } 75% { transform: translateY(-5px) rotate(3deg); } }
        .title { font-family: 'Playfair Display', serif; font-size: 32px; font-weight: 900; text-align: center; margin-bottom: 8px; background: linear-gradient(135deg, #90ee90 0%, #ffffff 30%, #90ee90 60%, #ffffff 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; background-size: 200% auto; animation: shimmer 3s linear infinite; position: relative; z-index: 1; text-shadow: 0 0 30px rgba(144, 238, 144, 0.5); }
        @keyframes shimmer { to { background-position: 200% center; } }
        .subtitle { text-align: center; color: rgba(144, 238, 144, 0.95); font-size: 13px; margin-bottom: 20px; font-weight: 600; position: relative; z-index: 1; letter-spacing: 1px; }
        .input-group { margin-bottom: 16px; position: relative; z-index: 1; }
        .label { display: block; color: rgba(144, 238, 144, 0.95); font-size: 13px; font-weight: 700; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 1px; transition: all 0.3s ease; }
        .input { width: 100%; padding: 12px 16px; background: rgba(255, 255, 255, 0.08); border: 2px solid rgba(144, 238, 144, 0.3); border-radius: 15px; color: #ffffff; font-size: 14px; transition: all 0.4s ease; backdrop-filter: blur(10px); box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2); }
        .input:focus { outline: none; border-color: rgba(144, 238, 144, 0.9); background: rgba(255, 255, 255, 0.12); box-shadow: 0 0 30px rgba(144, 238, 144, 0.4), 0 5px 20px rgba(0, 0, 0, 0.3); transform: translateY(-2px); }
        .input::placeholder { color: rgba(255, 255, 255, 0.4); }
        .input-glow { position: relative; }
        .input-glow::before { content: ''; position: absolute; top: -2px; left: -2px; right: -2px; bottom: -2px; background: linear-gradient(45deg, #90ee90, #00ff00, #32cd32, #90ee90); background-size: 400% 400%; border-radius: 15px; opacity: 0; z-index: -1; animation: gradientShift 3s ease infinite; transition: opacity 0.3s ease; }
        .input-glow:focus-within::before { opacity: 0.6; }
        @keyframes gradientShift { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
        .btn { width: 100%; padding: 14px; background: linear-gradient(135deg, #00a651 0%, #006400 50%, #228b22 100%); border: none; border-radius: 15px; color: white; font-size: 15px; font-weight: 800; cursor: pointer; transition: all 0.4s ease; box-shadow: 0 15px 35px rgba(0, 166, 81, 0.4), 0 5px 15px rgba(0, 0, 0, 0.3); position: relative; overflow: hidden; text-transform: uppercase; letter-spacing: 2px; margin-top: 8px; }
        .btn::before { content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent); transition: left 0.6s; }
        .btn:hover::before { left: 100%; }
        .btn:hover { transform: translateY(-4px) scale(1.02); box-shadow: 0 20px 50px rgba(0, 166, 81, 0.6), 0 0 40px rgba(144, 238, 144, 0.4); }
        .btn:active { transform: translateY(-2px) scale(0.98); }
        .link { color: rgba(144, 238, 144, 0.95); text-decoration: none; font-size: 14px; font-weight: 600; transition: all 0.3s ease; position: relative; display: inline-block; }
        .link::after { content: ''; position: absolute; bottom: -2px; left: 0; width: 0; height: 2px; background: linear-gradient(90deg, #90ee90, #00ff00); transition: width 0.3s ease; }
        .link:hover { color: #90ee90; text-shadow: 0 0 15px rgba(144, 238, 144, 0.6); transform: translateX(5px); }
        .link:hover::after { width: 100%; }
        .divider { display: flex; align-items: center; text-align: center; margin: 16px 0; color: rgba(144, 238, 144, 0.6); font-size: 13px; font-weight: 600; }
        .divider::before, .divider::after { content: ''; flex: 1; border-bottom: 1px solid rgba(144, 238, 144, 0.3); }
        .divider span { padding: 0 20px; }
        .form-footer { display: flex; justify-content: space-between; align-items: center; margin-top: 0; flex-wrap: wrap; gap: 15px; }
        .floating-decoration { position: absolute; font-size: 30px; opacity: 0.15; animation: float 6s ease-in-out infinite; pointer-events: none; }
        .decoration-1 { top: 15%; left: 5%; animation-delay: 0s; }
        .decoration-2 { top: 60%; right: 8%; animation-delay: 2s; }
        .decoration-3 { bottom: 20%; left: 10%; animation-delay: 4s; }
        @keyframes float { 0%, 100% { transform: translateY(0) rotate(0deg); } 50% { transform: translateY(-20px) rotate(10deg); } }
        .sparkle { position: absolute; pointer-events: none; animation: sparkleAnim 1.5s ease-out forwards; }
        @keyframes sparkleAnim { 0% { opacity: 1; transform: scale(0) rotate(0deg); } 100% { opacity: 0; transform: scale(2) rotate(360deg); } }
        @media (max-width: 640px) {
            .register-container { padding: 30px 20px; width: 95%; margin: 20px auto; }
            .title { font-size: 28px; }
            .main-icon { font-size: 50px; }
            .form-footer { flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>
<body>
    <div class="bg-animation">
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="orb"></div>
        <div class="orb"></div>
    </div>

    <div class="stars" id="starsContainer"></div>

    <div id="particlesContainer"></div>

    <svg class="wave" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320" preserveAspectRatio="none">
        <path d="M0,96L48,112C96,128,192,160,288,165.3C384,171,480,149,576,133.3C672,117,768,107,864,122.7C960,139,1056,181,1152,186.7C1248,192,1344,160,1392,144L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z M0,96L48,112C96,128,192,160,288,165.3C384,171,480,149,576,133.3C672,117,768,107,864,122.7C960,139,1056,181,1152,186.7C1248,192,1344,160,1392,144L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
    </svg>
    <svg class="wave" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320" preserveAspectRatio="none">
        <path d="M0,160L48,144C96,128,192,96,288,101.3C384,107,480,149,576,165.3C672,181,768,171,864,149.3C960,128,1056,96,1152,90.7C1248,85,1344,107,1392,117.3L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z M0,160L48,144C96,128,192,96,288,101.3C384,107,480,149,576,165.3C672,181,768,171,864,149.3C960,128,1056,96,1152,90.7C1248,85,1344,107,1392,117.3L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
    </svg>
    <svg class="wave" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320" preserveAspectRatio="none">
        <path d="M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,213.3C672,224,768,224,864,208C960,192,1056,160,1152,154.7C1248,149,1344,171,1392,181.3L1440,192L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,213.3C672,224,768,224,864,208C960,192,1056,160,1152,154.7C1248,149,1344,171,1392,181.3L1440,192L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
    </svg>

    <div class="register-container">
        <div class="floating-decoration decoration-1">🎁</div>
        <div class="floating-decoration decoration-2">⭐</div>
        <div class="floating-decoration decoration-3">🔔</div>

        <div class="icon-container">
            <div class="logo-circle">
                <img src="images/hotel/logo.jpg" alt="Hotel Logo">
            </div>
        </div>

        <h2 class="title">Join Us!</h2>
        <p class="subtitle">✨ Create your account for holiday magic ✨</p>

        <form method="POST" action="{{ route('register') }}" id="registerForm">
            @csrf
            <div class="input-group">
                <div class="input-glow">
                    <label for="name" class="label">👤 Full Name</label>
                    <input
                        id="name"
                        class="input"
                        type="text"
                        name="name"
                        required
                        placeholder="Enter your full name"
                    />
                </div>
            </div>

            <div class="input-group">
                <div class="input-glow">
                    <label for="email" class="label">📧 Email Address</label>
                    <input
                        id="email"
                        class="input"
                        type="email"
                        name="email"
                        required
                        placeholder="Enter your email address"
                    />
                </div>
            </div>

            <div class="input-group">
                <div class="input-glow">
                    <label for="password" class="label">🔐 Password</label>
                    <input
                        id="password"
                        class="input"
                        type="password"
                        name="password"
                        required
                        placeholder="Create a strong password"
                    />
                </div>
            </div>

            <div class="input-group">
                <div class="input-glow">
                    <label for="password_confirmation" class="label">🔒 Confirm Password</label>
                    <input
                        id="password_confirmation"
                        class="input"
                        type="password"
                        name="password_confirmation"
                        required
                        placeholder="Confirm your password"
                    />
                </div>
            </div>

            <button type="submit" class="btn">🎁 Register Now</button>

            <div class="divider">
                <span>or</span>
            </div>

            <div class="form-footer">
                <a class="link" href="{{ route('login') }}">← Already registered? Sign in</a>
            </div>
        </form>
    </div>

    <script>
        // Create Stars
        function createStars() {
            const container = document.getElementById('starsContainer');
            for (let i = 0; i < 100; i++) {
                const star = document.createElement('div');
                star.classList.add('star');
                star.style.left = Math.random() * 100 + '%';
                star.style.top = Math.random() * 100 + '%';
                star.style.animationDelay = Math.random() * 3 + 's';
                star.style.animationDuration = (Math.random() * 2 + 2) + 's';
                container.appendChild(star);
            }
        }

        // Create Floating Particles
        function createParticles() {
            const container = document.getElementById('particlesContainer');
            setInterval(() => {
                const particle = document.createElement('div');
                particle.classList.add('particle');
                particle.style.left = Math.random() * 100 + '%';
                particle.style.animationDuration = (Math.random() * 10 + 10) + 's';
                particle.style.animationDelay = Math.random() * 5 + 's';
                container.appendChild(particle);

                setTimeout(() => particle.remove(), 20000);
            }, 500);
        }

        // Handle Register Form Submit (Includes Sparkle Animation)
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            e.preventDefault(); // Mencegah submit default untuk animasi

            const btn = this.querySelector('.btn');

            // Calculate center of button for sparkle effect
            const rect = btn.getBoundingClientRect();
            const x = rect.width / 2;
            const y = rect.height / 2;

            // Sparkle effect
            const sparkles = ['✨', '⭐', '🌟', '💫'];
            const colors = ['#d4af37', '#f8f9fa', '#ffffff'];

            for (let i = 0; i < 12; i++) {
                setTimeout(() => {
                    const sparkle = document.createElement('div');
                    sparkle.classList.add('sparkle');
                    sparkle.innerHTML = sparkles[Math.floor(Math.random() * sparkles.length)];
                    sparkle.style.left = x + (Math.random() - 0.5) * 100 + 'px';
                    sparkle.style.top = y + (Math.random() - 0.5) * 100 + 'px';
                    sparkle.style.color = colors[Math.floor(Math.random() * colors.length)];
                    sparkle.style.fontSize = Math.random() * 20 + 15 + 'px';
                    sparkle.style.position = 'absolute';
                    btn.appendChild(sparkle);

                    setTimeout(() => sparkle.remove(), 1500);
                }, i * 50);
            }

            // Show loading state
            btn.innerHTML = '⏳ Registering...';
            btn.disabled = true;

            // Submit form setelah animasi selesai
            const form = this;
            setTimeout(() => {
                form.submit();
            }, 600); // Waktu yang cukup untuk animasi awal
        });

        // Input focus animations
        document.querySelectorAll('.input').forEach(input => {
            input.addEventListener('focus', function() {
                this.closest('.input-group').style.transform = 'translateX(3px)';
                this.closest('.input-group').style.transition = 'transform 0.3s ease';
            });

            input.addEventListener('blur', function() {
                this.closest('.input-group').style.transform = 'translateX(0)';
            });
        });

        // Icon glow pulse
        const icon = document.querySelector('.logo-circle');
        if (icon) {
            setInterval(() => {
                icon.style.boxShadow = '0 10px 40px rgba(144, 238, 144, 0.7)';
                setTimeout(() => {
                    icon.style.boxShadow = '0 10px 30px rgba(144, 238, 144, 0.4)';
                }, 500);
            }, 2000);
        }

        // Initialize
        window.addEventListener('load', () => {
            createStars();
            createParticles();
        });
    </script>
</body>
</html>
