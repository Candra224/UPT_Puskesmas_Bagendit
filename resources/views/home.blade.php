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
                    <article @class([
                        'card',
                        'service-card',
                        'dental-card' => ($l['variant'] ?? null) === 'dental',
                    ]) role="group" aria-roledescription="slide" aria-label="Layanan {{ $i + 1 }} dari {{ count($pkm['layanan']) }}: {{ $l['judul'] }}">
                        @if (($l['variant'] ?? null) === 'dental')
                        <x-service-visual name="tooth" variant="dental" label="POLI GIGI" />
                        <div class="service-body dental-body">
                            <span class="service-label">Konsultasi &amp; Tindakan Gigi</span>
                                <h3>{{ $l['judul'] }}</h3>
                                <p>{{ $l['isi'] }}</p>
                                <div class="service-footer">
                                    <span>Informasi layanan</span>
                                    <span class="go"><x-icon name="arrow" :size="15" /></span>
                                </div>
                            </div>
                        @else
                            <x-service-visual :name="$l['icon']" :variant="$l['variant'] ?? 'general'" :label="$l['visual_label'] ?? 'Layanan'" />
                            <div class="service-body">
                                <span class="service-label">Layanan Puskesmas</span>
                                <h3>{{ $l['judul'] }}</h3>
                                <p>{{ $l['isi'] }}</p>
                                <div class="service-footer">
                                    <span>Informasi layanan</span>
                                    <span class="go"><x-icon name="arrow" :size="15" /></span>
                                </div>
                            </div>
                        @endif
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

{{-- Galeri --}}
<section id="galeri" class="section gallery-section">
    <div class="wrap">
        <div class="head gallery-head">
            <div>
                <span class="eyebrow">Galeri kami</span>
                <h2>Kenali wajah <em>Puskesmas Bagendit.</em></h2>
            </div>
            <p>Dokumentasi fasilitas dan lingkungan layanan UPT Puskesmas Bagendit.</p>
        </div>
        <div class="gallery-grid">
            @for ($i = 1; $i <= 9; $i++)
                <figure @class(['gallery-item', 'gallery-item-' . $i, 'gallery-item-extra' => $i > 3]) @if ($i > 3) hidden @endif>
                    <img src="{{ asset('images/puskesmas-bagendit.png') }}" alt="Dokumentasi Puskesmas Bagendit {{ $i }}" loading="lazy">
                    <figcaption>
                        <span>Dokumentasi {{ sprintf('%02d', $i) }}</span>
                        <strong>Puskesmas Bagendit</strong>
                    </figcaption>
                </figure>
            @endfor
        </div>
        <div class="gallery-actions">
            <button class="btn btn-primary gallery-toggle" type="button" data-gallery-toggle aria-expanded="false">
                Selengkapnya
                <x-icon name="arrow" :size="16" />
            </button>
        </div>
    </div>
</section>

{{-- Berita --}}
<section id="berita" class="section news-section">
    <div class="wrap">
        <div class="head news-head">
            <div>
                <span class="eyebrow coral">Berita terbaru</span>
                <h2>Informasi dan <em>kegiatan terkini.</em></h2>
            </div>
            <p>Temukan informasi terbaru tentang kegiatan, layanan, dan edukasi kesehatan.</p>
        </div>
        <div class="news-grid">
            @foreach ($pkm['berita'] as $i => $berita)
                <article class="news-card">
                    <div class="news-media">
                        <img src="{{ asset('images/' . $berita['gambar']) }}" alt="{{ $berita['judul'] }}" loading="lazy">
                        <span class="news-category">{{ $berita['kategori'] }}</span>
                    </div>
                    <div class="news-body">
                        <time datetime="{{ $berita['tanggal_iso'] }}">{{ $berita['tanggal'] }}</time>
                        <h3>{{ $berita['judul'] }}</h3>
                        <p>{{ $berita['ringkasan'] }}</p>
                        <a href="#kontak" class="news-link">
                            Baca selengkapnya
                            <x-icon name="arrow" :size="15" />
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- Informasi Publik --}}
<section id="informasi-publik" class="section public-info-section">
    <div class="wrap public-info-grid">
        <article class="public-info-panel">
            <h2>Pengumuman</h2>
            <div class="public-info-content announcement-list">
                <a href="#kontak">ALUR PENGADUAN MASYARAKAT</a>
                <a href="#kontak" class="is-active">Sekretariat Puskesmas Bagendit</a>
                <a href="#kontak">Alur Pelayanan ILP</a>
                <a href="#kontak">KODE ETIK PUSKESMAS BAGENDIT</a>
                <a href="#kontak">MAKLUMAT PELAYANAN</a>
                <a href="#kontak">Standar Pelayanan UPT Puskesmas Bagendit</a>
                <a href="#kontak">Perubahan Retribusi Besaran Tarif Pelayanan Kesehatan Di Puskesmas</a>
                <a href="#kontak">Berdasarkan Peraturan Daerah Kabupaten Garut No. 1 Tahun 2024</a>
            </div>
        </article>
        <article class="public-info-panel" aria-label="Agenda">
            <h2>Agenda</h2>
            <div class="public-info-content public-info-empty">
                <span class="public-info-empty-icon"><x-icon name="clock" :size="26" /></span>
                <strong>Belum ada agenda</strong>
                <p>Informasi kegiatan dan jadwal akan ditampilkan di sini.</p>
            </div>
        </article>
        <article class="public-info-panel" aria-label="Government Public Relation">
            <h2>Government Public Relation</h2>
            <div class="public-info-content public-info-empty">
                <span class="public-info-empty-icon"><x-icon name="users" :size="26" /></span>
                <strong>Belum ada informasi</strong>
                <p>Informasi hubungan masyarakat akan tersedia segera.</p>
            </div>
        </article>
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
