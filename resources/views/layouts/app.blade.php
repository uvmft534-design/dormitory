<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unibase - Sewa Apartemen Mahasiswa</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>

    <header class="navbar">
        <div class="container">
            <a href="{{ url('/') }}" class="logo">unibase<span class="dot">.</span></a>
            
            <nav>
                <ul class="nav-menu">
                    <li><a href="#">Strona Główna</a></li>
                    <li><a href="#">O nas</a></li>
                    <li><a href="#">Oferta ▾</a></li>
                    <li><a href="#">Informacje</a></li>
                    <li><a href="#">Galeria</a></li>
                    <li><a href="#">Kontakt</a></li>
                </ul>
            </nav>
            
            <div class="nav-extra">
                <a href="#" class="btn-reserv">REZERWACJA</a>
                <a href="#" class="lang-switch">PL ▾</a>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 Unibase. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>