<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dormitory Website - Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@700&family=Open+Sans&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Open Sans', sans-serif; 
            margin: 0; 
            background: #f9f9f9ff; 
            color: #333; 
            padding-top: 0;
            position: relative; 
        }
        
        nav { 
            background: #DC3545; 
            padding: 10px 20px; 
            color: white; 
            position: fixed; 
            width: 100%; 
            top: 0; 
            z-index: 1000; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            box-sizing: border-box;
        }
        
    
        .nav-logo {
            display: flex; 
            align-items: center; 
            gap: 15px;  /* Jarak antara logo img dan teks */
            height: 40px; 
            width: auto; 
        }
        .nav-logo img {
            height: 100%; 
            width: auto; 
        }
        
        /* Styling baru untuk teks di samping logo */
        .logo-text {
            display: flex; 
            flex-direction: column; 
            justify-content: center; 
            margin: 0; 
            line-height: 1.1; 
        }
        .logo-text h2 {
            font-family: 'Roboto', sans-serif; 
            font-size: 1.2em; 
            font-weight: 700; 
            margin: 0; 
            color: white; 
            text-transform: uppercase; 
            letter-spacing: 1px; 
        }
        .logo-text p {
            font-size: 0.8em; 
            margin: 0; 
            color: rgba(255, 255, 255, 0.9); 
            font-style: italic; 
        }
        
        
        .nav-menu {
            display: flex; 
            list-style: none; 
            margin: 0; 
            padding: 0; 
            justify-content: center; 
        }
        .nav-menu li a { 
            color: white; 
            margin: 0 15px; 
            text-decoration: none; 
            font-weight: bold; 
        }
        .nav-menu li a:hover { 
            text-decoration: underline; 
        }
        
        
        .nav-right {
            display: flex; 
            align-items: center; 
            gap: 15px; 
        }
        .nav-right a {
            color: white; 
            text-decoration: none; 
            font-weight: bold; 
            font-size: 0.9em; 
        }
        .nav-right a:hover {
            text-decoration: underline; 
        }
        .nav-date {
            font-size: 0.85em; 
            color: white; 
            background: rgba(255,255,255,0.2); 
            padding: 5px 10px; 
            border-radius: 3px; 
        }
        .nav-cs {
            height: 30px; 
            width: auto; 
            cursor: pointer; 
            border-radius: 3px; 
            transition: opacity 0.3s; 
        }
        .nav-cs:hover {
            opacity: 0.8; 
        }
        .nav-cs img {
            height: 100%; 
            width: auto; 
        }
        
       
        .bg-slideshow {
            position: fixed; 
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh; 
            z-index: -1; 
        }
        .bg-slide1, .bg-slide2 {
            position: absolute; 
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 0; 
            transition: opacity 1s ease; 
        }
        .bg-slide1.active, .bg-slide2.active {
            opacity: 1; 
        }
        .bg-slide1 {
            background-image: url('UBD.jpg');  {{-- Gunakan asset() untuk path gambar --}}
        }
        .bg-slide2 {
            background-image: url('UBD2.jpg');  {{-- Simpan gambar di public/images/ --}}
        }
        
        header { 
            height: 100vh; 
            display: flex; 
            flex-direction: column; 
            justify-content: center; 
            align-items: center; 
            text-align: center; 
            color: white; 
            position: relative; 
            overflow: visible; 
            z-index: 1; 
        }
        
        header::before { 
            content: ''; 
            position: absolute; 
            top: 0; 
            left: 0; 
            width: 100%; 
            height: 100%; 
            background: rgba(0, 0, 0, 0.6); /* Overlay lebih gelap untuk form login */
            z-index: 0; 
        }
        header > * { 
            position: relative; 
            z-index: 1; 
        }
        
        h1 { 
            font-family: 'Roboto', sans-serif; 
            font-size: 2.5em; 
            margin: 0 0 10px 0; 
        }
        header p { 
            font-size: 1.2em; 
            margin: 0 0 30px 0; 
        }
        
        /* Form login dengan background putih transparan */
        .login-form {
             background: rgba(117, 117, 117, 0.83);
            padding: 40px;
            border-radius: 10px;
            max-width: 800px;
            z-index: 2; /* Pastikan konten di atas background dan overlay */
            position: relative;
        }
        
        .login-form h2 {
            font-family: 'Roboto', sans-serif;
            color: #ffffffff;  /* Merah untuk aksen */
            margin: 0 0 20px 0;
            font-size: 1.8em;
            text-align: center;
        }
        
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #ffffffff;  /* Gelap untuk readability di background putih */
        }
        
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1em;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #ffffffff;
        }
        
        /* Styling untuk error message */
        .error-message {
            color: #ff0019ff;
            font-size: 0.9em;
            margin-top: 5px;
            display: block;
        }
        
        .cta {
            background: #7ED321; 
            color: white; 
            padding: 12px 30px; 
            border: none; 
            width: 100%; 
            cursor: pointer; 
            font-size: 1.1em; 
            border-radius: 5px; 
            transition: background 0.3s; 
            margin-bottom: 15px;
        }
        .cta:hover { 
            background: #5BBE15; 
        }
        
        .login-links {
            text-align: center;
            margin-top: 15px;
        }
        
        .login-links a {
            color: #ffffffff;  /* Merah untuk link */
            text-decoration: none;
            font-size: 0.9em;
        }
        
        .login-links a:hover {
            text-decoration: underline;
        }
        
        footer { 
            background: #FFFFFF; 
            color: #333; 
            text-align: center; 
            padding: 20px; 
            margin-top: 50px; 
            border-top: 1px solid #eee; 
            position: relative; 
            z-index: 1; 
        }
        
       
        @media (max-width: 768px) { 
            nav {
                flex-direction: column; 
                padding: 10px; 
                gap: 10px; 
            }
            .nav-logo { 
                height: 30px; 
                justify-content: center;  /* Center di mobile */
            } 
            .nav-logo img { height: 30px; }
            .logo-text h2 { font-size: 1em; }  /* Ukuran teks lebih kecil di mobile */
            .logo-text p { font-size: 0.7em; }
            .nav-menu {
                flex-direction: column; 
                width: 100%; 
                align-items: center; 
            }
            .nav-menu li { margin: 5px 0; }
            .nav-menu li a { margin: 0; }
            .nav-right {
                flex-wrap: wrap; 
                justify-content: center; 
                gap: 10px; 
            }
            .nav-cs { height: 25px; }
            h1 { font-size: 2em; } 
            header { height: 100vh; }
            .login-form {
                padding: 30px 20px;
                margin: 20px;
            }
            footer { margin-top: 20px; padding: 15px; }
        }
    </style>
</head>
<body>
   
    <div class="bg-slideshow">
        <div class="bg-slide1 active"></div>
        <div class="bg-slide2"></div>
    </div>

    <nav>
        <div class="nav-logo">
            <img src="logo.png">  {{-- Gunakan asset() untuk gambar --}}
            <div class="logo-text">
                <h2>BUDDHI DHARMA</h2>
                <p>Kreativitas Membangun Inovasi</p>
            </div>
        </div>

        <div class="nav-right">
            <a href="{{ url('/homepage2') }}">Home</a>  {{-- Perbaiki spasi --}}
            <a href="#">Informasi</a> 
            <span class="nav-date" id="currentDate"></span> 
            
            <a href="https://wa.me/628123456789" target="_blank"> 
                <div class="nav-cs">
                    <img src="{{ asset('images/cs.png') }}">  {{-- Gunakan asset() --}}
                </div>
            </a>
        </div>
    </nav>

    <header>
        <h1>Login to Your Account</h1>
        <p>Masuk ke akun Anda untuk mengakses fasilitas dormitory.</p>
        
        <!-- Wrap form dengan div login-form untuk background putih transparan -->
        <div class="login-form">
            <form method="POST" action="{{ route('login.process') }}">
                @csrf
                
                <h2>Log In</h2>
                
                <!-- Tampilkan error jika login gagal (dari controller) -->
                @if ($errors->any())
                    <div style="color: #DC3545; background: rgba(255, 0, 0, 0.1); padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center;">
                        {{ $errors->first() }}  {{-- E.g., "Email atau password salah" --}}
                    </div>
                @endif
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                    @error('email')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                    @error('password')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <button type="submit" class="cta">Login</button>
                
                <div class="login-links">
                    <p><a href="#">Forgot Password?</a> | <a href="#">Register New Account</a></p>
                </div>
            </form>
        </div>
    </header>

    <footer>
        <p>&copy; 2023 Cozy Dorm. All rights reserved. | Contact: info@cozydorm.com | Follow us on Instagram</p>
    </footer>

   
    <script>
        
        let currentSlide = 1;
        const slides = document.querySelectorAll('.bg-slide1, .bg-slide2');
        const intervalTime = 5000;

        function nextSlide() {
            slides.forEach(slide => slide.classList.remove('active'));
            const nextSlideIndex = currentSlide === 1 ? 2 : 1;
            document.querySelector(`.bg-slide${nextSlideIndex}`).classList.add('active');
            currentSlide = nextSlideIndex;
        }
        setInterval(nextSlide, intervalTime);

        function updateDate() {
            const now = new Date();
            const options = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            };
            const dateString = now.toLocaleDateString('id-ID', options); 
            document.getElementById('currentDate').textContent = dateString;
        }
        updateDate(); 
        // Hilangkan JS demo; sekarang pakai backend Laravel
    </script>
</body>
</html>