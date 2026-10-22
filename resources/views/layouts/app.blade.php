<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Aini Art Studio') - Galeri Digital</title>

    <link rel="stylesheet"
          href="{{ asset('Bootstrap/css/bootstrap.min.css') }}">

    <style>
        
/* Perbaikan navbar Aini Art */
.navbar-art {
    min-height: 76px;
    padding: 10px 0;
}

.navbar-art .container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: nowrap;
}

.navbar-art .navbar-brand {
    white-space: nowrap;
    margin-right: auto;
}

.navbar-art .navbar-toggler {
    display: none !important;
}

.navbar-art .navbar-collapse {
    display: flex !important;
    flex-basis: auto;
    flex-grow: 0;
}

.navbar-art .navbar-nav {
    display: flex;
    flex-direction: row;
    align-items: center;
    gap: 8px;
    margin-left: auto;
}

.navbar-art .nav-item {
    list-style: none;
}

.navbar-art .nav-link {
    display: inline-block;
    white-space: nowrap;
    padding: 10px 16px !important;
    border-radius: 25px;
    text-decoration: none;
}

@media (max-width: 700px) {
    .navbar-art .container {
        flex-wrap: wrap;
    }

    .navbar-art .navbar-collapse {
        width: 100%;
        flex-basis: 100%;
    }

    .navbar-art .navbar-nav {
        flex-direction: row;
        flex-wrap: wrap;
        justify-content: center;
        width: 100%;
        padding-top: 12px;
    }
}

    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-art sticky-top">
    <div class="container">
        <a class="navbar-brand brand-art" href="{{ route('home') }}">
            🎨 Aini Art ♡
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarArt"
                aria-controls="navbarArt" aria-expanded="false"
                aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarArt">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                       href="{{ route('home') }}">Beranda</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('gallery.*') ? 'active' : '' }}"
                       href="{{ route('gallery.index') }}">Koleksi</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                       href="{{ route('about') }}">Tentang</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                       href="{{ route('contact') }}">Kontak</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer class="footer-art">
    <div>Made with ♡ by Aini Art Studio 🎀</div>
    <small>Galeri Lukisan Digital · 2026</small>
</footer>

<script src="{{ asset('Bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
