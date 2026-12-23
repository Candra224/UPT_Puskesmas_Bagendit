<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $pkm['nama'])</title>
    <meta name="description" content="@yield('description', 'Informasi layanan dan kontak ' . $pkm['nama'])">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="topbar">
        <div class="wrap">
            <span><i class="dot"></i> Informasi kesehatan yang lebih dekat untuk keluarga Bagendit</span>
            <span class="hide-sm">Ramah · Peduli · Terpercaya</span>
        </div>
    </div>

    <header class="nav">
        <div class="wrap">
            <a href="{{ route('home') }}" class="brand">
                <img class="logo" src="{{ asset('images/logo-puskesmas-bagendit.png') }}" alt="">
                <span>UPT Puskesmas<small>Bagendit</small></span>
            </a>
            <button class="menu-toggle" id="mobile-nav-toggle" type="button" aria-expanded="false" aria-controls="main-navigation">
                <span class="menu-toggle-icon" aria-hidden="true"><span></span><span></span><span></span></span>
                <span>Menu</span>
            </button>
            <nav class="links" id="main-navigation" aria-label="Navigasi utama" data-open="false">
                <a href="{{ route('home') }}">Beranda</a>
                <div class="nav-dropdown" data-open="false">
                    <button class="dropdown-trigger" type="button" aria-expanded="false" aria-controls="menu-profil">Profil</button>
                    <div class="dropdown-menu" id="menu-profil">
                        <a href="#profil">Visi Misi</a>
                        <a href="#profil">Tugas Pokok dan Fungsi</a>
                        <a href="#profil">Sarana dan Prasarana</a>
                        <a href="#profil">Motto Layanan</a>
                        <a href="#profil">Maklumat Pelayanan</a>
                    </div>
                </div>
                <a href="#informasi">Inovasi</a>
                <a href="#berita">Berita</a>
                <div class="nav-dropdown" data-open="false">
                    <button class="dropdown-trigger" type="button" aria-expanded="false" aria-controls="menu-ppid">PPID</button>
                    <div class="dropdown-menu" id="menu-ppid">
                        <a href="#informasi">Profil PPID</a>
                        <a href="#informasi">Dasar Hukum</a>
                        <a href="#informasi">Data Informasi Publik</a>
                    </div>
                </div>
                <div class="nav-dropdown" data-open="false">
                    <button class="dropdown-trigger" type="button" aria-expanded="false" aria-controls="menu-evaluasi">Evaluasi Kinerja</button>
                    <div class="dropdown-menu" id="menu-evaluasi">
                        <a href="#informasi">Renstra</a>
                        <a href="#informasi">Gambaran Umum Puskesmas</a>
                        <a href="#informasi">Renja</a>
                        <a href="#informasi">Puskesmas Dalam Angka</a>
                        <a href="#informasi">Pelaksanaan Tusi</a>
                        <a href="#informasi">Evaluasi Kegiatan Sarpras</a>
                        <a href="#informasi">Evaluasi Kegiatan Fisik</a>
                        <a href="#informasi">Evaluasi Kegiatan Non Fisik</a>
                    </div>
                </div>
                <div class="nav-dropdown" data-open="false">
                    <button class="dropdown-trigger" type="button" aria-expanded="false" aria-controls="menu-kontak">Kontak</button>
                    <div class="dropdown-menu" id="menu-kontak">
                        <a href="#kontak">Sarana Pengaduan</a>
                        <a href="#kontak">Mekanisme dan Waktu</a>
                        <a href="#kontak">Pengelolaan Pengaduan</a>
                    </div>
                </div>
                <a href="#profil">Struktur Organisasi</a>
            </nav>
        </div>
    </header>

    <main>@yield('content')</main>

    <footer class="footer">
        <div class="wrap">
            <div class="footer-grid">
                <div class="footer-about">
                    <a href="{{ route('home') }}" class="footer-title">{{ $pkm['nama'] }}</a>
                    <p>Pelayanan kesehatan yang ramah dan terpercaya untuk masyarakat Bagendit.</p>
                    <div class="footer-map">
                        <iframe
                            src="https://www.google.com/maps?q=-7.1581238,107.9509103&z=18&output=embed"
                            title="Lokasi {{ $pkm['nama'] }}"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen
                        ></iframe>
                    </div>
                </div>
                <div class="footer-navigation">
                    <h2>Navigasi</h2>
                    <a href="{{ route('home') }}">Beranda</a>
                    <a href="#profil">Tentang</a>
                    <a href="#layanan">Layanan</a>
                    <a href="#galeri">Galeri</a>
                    <a href="#kontak">Kontak</a>
                </div>
                <div class="footer-contact">
                    <h2>Kontak</h2>
                    <p>{{ $pkm['alamat'] }}</p>
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $pkm['telepon']) }}">{{ $pkm['telepon'] }}</a>
                    <a href="mailto:{{ $pkm['email'] }}">{{ $pkm['email'] }}</a>
                </div>
            </div>
            <div class="footer-bottom">
                <span>&copy; {{ date('Y') }} {{ $pkm['nama'] }}</span>
                <span>Merawat kesehatan, menguatkan kebersamaan.</span>
            </div>
        </div>
    </footer>
</body>
</html>
