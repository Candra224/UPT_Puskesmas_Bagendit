@extends('layouts.app')

@section('content')
{{-- Hero --}}
<section class="hero">
    <div class="wrap hero-grid">
        <div>
            <span class="pill"><x-icon name="heart" :size="14" /> Puskesmas untuk semua generasi</span>
            <h1>Sehat dimulai dari <em>kepedulian.</em></h1>
            <p class="lead">{{ $pkm['nama'] }} hadir sebagai sahabat kesehatan keluarga&mdash;dengan informasi yang jelas, suasana yang ramah, dan perhatian untuk setiap warga.</p>
            <div class="actions">
                <a href="#layanan" class="btn btn-primary">Kenali layanan <x-icon name="arrow" :size="16" /></a>
                <a href="#profil" class="btn btn-ghost">Tentang puskesmas</a>
            </div>
            <p class="trust"><x-icon name="shield" :size="18" /> Tempat bertanya, merawat, dan tumbuh lebih sehat bersama.</p>
        </div>
        <figure class="hero-photo">
            <img src="{{ asset('images/puskesmas-bagendit.png') }}" alt="Tampak depan gedung UPT Puskesmas Bagendit" fetchpriority="high">
            <figcaption class="hero-photo-caption backdrop-blur-lg">
                <span class="hero-photo-mark"><x-icon name="pin" :size="18" /></span>
                <span><b>UPT Puskesmas Bagendit</b><small>Melayani masyarakat Bagendit</small></span>
            </figcaption>
        </figure>
    </div>
    <div class="wrap believe">
        <small>Kami percaya pada</small>
        <span class="tag"><x-icon name="heart" :size="14" /> Kepedulian</span>
        <span class="tag"><x-icon name="pulse" :size="14" /> Pencegahan</span>
        <span class="tag"><x-icon name="users" :size="14" /> Kebersamaan</span>
    </div>
</section>

{{-- Tentang --}}
<section id="profil" class="section">
    <div class="wrap about-layout">
        <div class="about-intro">
            <span class="eyebrow">Tentang kami</span>
            <h2>Bergerak bersama menuju <em>masyarakat yang lebih sehat.</em></h2>
            <p>Kenali arah pelayanan dan semangat kami dalam mendampingi kesehatan masyarakat Bagendit.</p>
        </div>
        <div class="about-cards">
            <article class="glass-card vision-card backdrop-blur-md">
                <span class="glass-icon"><x-icon name="pulse" :size="22" /></span>
                <span class="glass-label">Arah pelayanan</span>
                <h3>Visi &amp; Misi</h3>
                <div class="vision-copy">
                    <b>Visi</b>
                    <p>{{ $pkm['visi'] }}</p>
                </div>
                <div class="mission-copy">
                    <b>Misi</b>
                    <ol>
                        @foreach ($pkm['misi'] as $misi)
                            <li>{{ $misi }}</li>
                        @endforeach
                    </ol>
                </div>
            </article>
            <article class="glass-card motto-card backdrop-blur-md">
                <span class="glass-icon"><x-icon name="heart" :size="22" /></span>
                <span class="glass-label">Semangat kami</span>
                <h3>Moto</h3>
                <blockquote>&ldquo;{{ $pkm['moto'] }}&rdquo;</blockquote>
                <span class="motto-foot"><x-icon name="users" :size="16" /> Untuk masyarakat Bagendit</span>
            </article>
        </div>
    </div>
</section>

{{-- Layanan --}}
<section id="layanan" class="section tint">
    <div class="wrap">
        <div class="head">
            <div>
                <span class="eyebrow coral">Informasi layanan</span>
                <h2>Dukungan kesehatan <em>untuk setiap keluarga.</em></h2>
            </div>
            <p>Kenali pilihan layanan dan temukan informasi yang sesuai dengan kebutuhan Anda.</p>
        </div>
        <div class="service-slider" data-service-slider role="region" aria-roledescription="carousel" aria-label="Layanan Puskesmas Bagendit">
            <div class="cards" data-service-track role="group" aria-label="Daftar layanan" tabindex="0">
                @foreach ($pkm['layanan'] as $i => $l)
                    <article class="card" role="group" aria-roledescription="slide" aria-label="Layanan {{ $i + 1 }} dari {{ count($pkm['layanan']) }}: {{ $l['judul'] }}">
                        <div class="card-top">
                            <span class="ico"><x-icon :name="$l['icon']" :size="22" /></span>
                            <span class="num">{{ sprintf('%02d', $i + 1) }}</span>
                        </div>
                        <h3>{{ $l['judul'] }}</h3>
                        <p>{{ $l['isi'] }}</p>
                        <span class="go"><x-icon name="arrow" :size="14" /></span>
                    </article>
                @endforeach
            </div>
            <div class="service-slider-controls" role="group" aria-label="Navigasi daftar layanan">
                <button class="service-arrow" type="button" data-service-previous aria-label="Layanan sebelumnya" disabled>
                    <x-icon name="arrow" :size="16" class="is-previous" />
                </button>
                <div class="service-page-status">
                    <div class="service-pagination" role="group" aria-label="Pilih halaman layanan" data-service-pages></div>
                    <span class="service-count" aria-live="polite"><span data-service-current>01</span> / <span data-service-page-count>01</span></span>
                </div>
                <button class="service-arrow" type="button" data-service-next aria-label="Layanan berikutnya">
                    <x-icon name="arrow" :size="16" />
                </button>
            </div>
        </div>
    </div>
</section>

{{-- Ajakan --}}
<section id="informasi" class="section slim">
    <div class="wrap">
        <div class="cta">
            <span class="ico light"><x-icon name="clock" :size="24" /></span>
            <div>
                <small>Butuh informasi lebih lanjut?</small>
                <strong>Mulai dengan bertanya. Kami siap membantu.</strong>
                <p>Untuk jadwal, persyaratan, dan informasi layanan terbaru, silakan hubungi puskesmas.</p>
            </div>
            <a href="#kontak" class="btn btn-light">Lihat informasi kontak <x-icon name="arrow" :size="16" /></a>
        </div>
    </div>
</section>

{{-- Kontak --}}
<section id="kontak" class="section">
    <div class="wrap contact">
        <div>
            <span class="eyebrow">Hubungi kami</span>
            <h2>Ada yang ingin ditanyakan?</h2>
            <p>Kami ingin membantu Anda menemukan informasi yang tepat. Hubungi atau kunjungi {{ $pkm['nama'] }}.</p>
            <ul class="info">
                <li><span class="ico sm"><x-icon name="pin" :size="18" /></span><div><b>Alamat</b><span>{{ $pkm['alamat'] }}</span></div></li>
                <li><span class="ico sm"><x-icon name="clock" :size="18" /></span><div><b>Jam pelayanan</b><span>{{ $pkm['jam'] }}</span></div></li>
                <li><span class="ico sm"><x-icon name="phone" :size="18" /></span><div><b>Telepon</b><span>{{ $pkm['telepon'] }}</span></div></li>
                <li><span class="ico sm"><x-icon name="mail" :size="18" /></span><div><b>Email</b><span><a href="mailto:{{ $pkm['email'] }}">{{ $pkm['email'] }}</a></span></div></li>
            </ul>
        </div>
        <div class="visit">
            <span class="ico"><x-icon name="pin" :size="22" /></span>
            <small>Kunjungi kami</small>
            <strong>{{ $pkm['nama'] }}</strong>
            <p>{{ $pkm['alamat'] }}</p>
        </div>
    </div>
</section>
@endsection
