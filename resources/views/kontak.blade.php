@extends('layout')
@section('c')
<style>
/* ========================================================
   KONTAK PAGE – Raja Bakery Design System
   ======================================================== */
:root {
    --brown:  #a3520f;
    --brown2: #7a3b08;
    --gold:   #f3a821;
    --orange: #fd9a02;
    --bg:     #F7E7C9;
    --cream:  #fdf6ec;
    --white:  #ffffff;
    --text:   #2d1a08;
    --shadow: 0 4px 24px rgba(163,82,15,.12);
}

/* hide layout shell */
body:has(.kontak-page) > nav,
body:has(.kontak-page) > .adm,
body:has(.kontak-page) > footer { display: none }
body:has(.kontak-page) > .w { width: 100% !important; max-width: none !important; margin: 0 !important; padding: 0 !important }

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0 }

.kontak-page {
    font-family: 'Poppins', sans-serif;
    background: var(--bg);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    color: var(--text);
}

/* ---- HEADER / NAVBAR (sama persis dengan home.blade.php) ---- */
.kontak-header {
    height: 86px;
    display: flex;
    align-items: center;
    gap: 32px;
    width: min(1156px, calc(100% - 48px));
    margin: 0 auto;
}
.kontak-header-wrap {
    background: #F7E7C9;
    position: sticky;
    top: 0;
    z-index: 100;
    box-shadow: 0 2px 8px rgba(163,82,15,.08);
}
.kontak-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-right: auto;
    text-decoration: none;
    color: var(--brown) !important;
    font-size: 21px;
    font-weight: 800;
    letter-spacing: .02em;
    white-space: nowrap;
}
.kontak-brand-mark {
    width: 48px; height: 48px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    background: var(--gold);
    border: 2px solid var(--brown);
    color: var(--brown);
    font-size: 15px;
    font-weight: 900;
    box-shadow: inset 0 0 0 3px #fff3d4;
    overflow: hidden;
}
.kontak-brand-mark img { width: 100%; height: 100%; object-fit: cover }
.kontak-nav { display: flex; align-items: center; gap: clamp(18px, 3vw, 44px) }
.kontak-nav a {
    text-decoration: none;
    text-transform: uppercase;
    color: var(--brown);
    font-size: clamp(12px, 1.25vw, 16px);
    font-weight: 500;
    white-space: nowrap;
}
.kontak-nav a:hover,
.kontak-nav a:focus-visible,
.kontak-nav a.active {
    color: var(--orange);
    border-bottom: 2px solid var(--orange);
    padding-bottom: 2px;
}
.kontak-account {
    width: 36px; height: 36px;
    border-radius: 50%;
    background: #ddd;
    display: grid;
    place-items: center;
    text-decoration: none;
    color: var(--brown) !important;
    font-size: 17px;
}
.kontak-account:hover { opacity: .8 }

/* ---- HERO ---- */
.kontak-hero {
    background: linear-gradient(135deg, var(--brown) 0%, var(--brown2) 100%);
    color: var(--white);
    text-align: center;
    padding: 64px 24px 56px;
}
.kontak-hero-icon {
    font-size: 3rem;
    margin-bottom: 16px;
}
.kontak-hero h1 {
    font-size: 2.4rem;
    font-weight: 800;
    letter-spacing: .02em;
    margin-bottom: 12px;
}
.kontak-hero p {
    font-size: 1rem;
    opacity: .88;
    max-width: 480px;
    margin: 0 auto;
    line-height: 1.65;
}

/* ---- MAIN GRID ---- */
.kontak-main {
    flex: 1;
    max-width: 1100px;
    width: 100%;
    margin: 48px auto;
    padding: 0 24px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 32px;
}
@media (max-width: 768px) {
    .kontak-main { grid-template-columns: 1fr; margin: 32px auto }
    .kontak-header { padding: 0 20px }
    .kontak-nav { gap: 14px }
    .kontak-nav a { font-size: .72rem }
    .kontak-hero h1 { font-size: 1.8rem }
}

/* ---- CARDS ---- */
.kontak-card {
    background: var(--white);
    border-radius: 20px;
    padding: 32px;
    box-shadow: var(--shadow);
}
.kontak-card h2 {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--brown);
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.kontak-card h2 span { font-size: 1.3rem }

/* ---- MAP ---- */
.kontak-map-wrap {
    border-radius: 14px;
    overflow: hidden;
    background: #e8e8e8;
    min-height: 260px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.kontak-map-wrap iframe {
    width: 100%; height: 300px; border: 0; display: block
}
.kontak-map-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--brown);
    color: var(--white);
    text-decoration: none;
    padding: 12px 24px;
    border-radius: 10px;
    font-weight: 600;
    font-size: .9rem;
    transition: background .2s;
}
.kontak-map-btn:hover { background: var(--brown2) }

/* ---- INFO LIST ---- */
.kontak-info-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
}
.kontak-info-item {
    display: flex;
    align-items: flex-start;
    gap: 14px;
}
.kontak-info-icon {
    width: 42px; height: 42px;
    border-radius: 12px;
    background: var(--bg);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
}
.kontak-info-label {
    font-size: .72rem;
    font-weight: 600;
    color: var(--gold);
    text-transform: uppercase;
    letter-spacing: .08em;
}
.kontak-info-value {
    font-size: .9rem;
    color: var(--text);
    font-weight: 500;
    margin-top: 2px;
}
.kontak-info-value a {
    color: var(--brown);
    text-decoration: none;
    font-weight: 600;
}
.kontak-info-value a:hover { color: var(--gold) }

/* ---- SOSMED ---- */
.kontak-sosmed-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}
.kontak-sosmed-btn {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 18px;
    border-radius: 14px;
    text-decoration: none;
    font-weight: 600;
    font-size: .88rem;
    transition: transform .18s, opacity .18s;
    color: var(--white);
}
.kontak-sosmed-btn:hover { transform: translateY(-2px); opacity: .92 }
.kontak-sosmed-btn.instagram { background: linear-gradient(135deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888) }
.kontak-sosmed-btn.facebook  { background: #1877f2 }
.kontak-sosmed-btn.tiktok    { background: #010101 }
.kontak-sosmed-btn.whatsapp  { background: #25d366 }
.kontak-sosmed-icon { font-size: 1.3rem }
.kontak-sosmed-info {}
.kontak-sosmed-name { font-size: .78rem; opacity: .82; font-weight: 400 }

/* span full width when only 1 item */
.kontak-sosmed-grid a:only-child { grid-column: 1 / -1 }

/* ---- FOOTER ---- */
.kontak-footer {
    background: var(--brown);
    color: rgba(255,255,255,.75);
    padding: 48px 0 0;
    margin-top: auto;
    width: 100%;
}
.kontak-footer-inner {
    max-width: 1100px;
    margin: 0 auto;
    padding: 0 32px;
    display: grid;
    grid-template-columns: 1.6fr 1fr 1fr 1.2fr;
    gap: 32px;
}
@media (max-width: 900px) {
    .kontak-footer-inner { grid-template-columns: 1fr 1fr }
}
@media (max-width: 540px) {
    .kontak-footer-inner { grid-template-columns: 1fr }
}
.kontak-footer-brand {
    display: flex; align-items: center; gap: 10px;
    font-weight: 800; font-size: 1.1rem; color: var(--white);
    margin-bottom: 10px;
}
.kontak-footer-brand-mark {
    width: 36px; height: 36px;
    background: var(--gold);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    overflow: hidden;
}
.kontak-footer-brand-mark img { width: 28px; height: 28px; object-fit: contain }
.kontak-footer-tagline { font-size: .82rem; line-height: 1.6; max-width: 220px }
.kontak-footer h4 {
    color: var(--white);
    font-size: .82rem;
    font-weight: 700;
    margin-bottom: 14px;
    text-transform: uppercase;
    letter-spacing: .07em;
}
.kontak-footer-links { display: flex; flex-direction: column; gap: 8px }
.kontak-footer-links a {
    color: rgba(255,255,255,.70);
    text-decoration: none;
    font-size: .82rem;
    transition: color .2s;
}
.kontak-footer-links a:hover { color: var(--gold) }
.kontak-footer-bottom {
    border-top: 1px solid rgba(255,255,255,.12);
    margin-top: 36px;
    padding: 16px 32px;
    text-align: center;
    font-size: .78rem;
    color: rgba(255,255,255,.5);
}
</style>

<div class="kontak-page">
    <!-- NAVBAR -->
    <div class="kontak-header-wrap">
        <header class="kontak-header">
            <a class="kontak-brand" href="/" aria-label="Raja Bakery – Beranda">
                <img class="kontak-brand-mark" src="{{ asset('images/logo.png') }}" alt="Logo Raja Bakery">
                <span>RAJA BAKERY</span>
            </a>
            <nav class="kontak-nav" aria-label="Navigasi utama">
                <a href="/">BERANDA</a>
                <a href="/produk">MENU</a>
                <a href="/peringkat">ROTI TERPOPULER</a>
                <a href="/sponsorship">SPONSORSHIP</a>
                <a href="/kontak" class="active">CONTACT US</a>
            </nav>
            <a class="kontak-account" href="/login" aria-label="Masuk admin">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.7"/>
                    <path d="M5.5 20c.4-3.5 2.7-5.3 6.5-5.3s6.1 1.8 6.5 5.3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                </svg>
            </a>
        </header>
    </div>

    <!-- HERO -->
    <section class="kontak-hero">
        <div class="kontak-hero-icon">📍</div>
        <h1>Hubungi Raja Bakery</h1>
        <p>Temukan kami di peta, hubungi via WhatsApp, atau follow media sosial kami. Kami siap melayani!</p>
    </section>

    <!-- MAIN CONTENT -->
    <main class="kontak-main">

        <!-- MAPS -->
        <div class="kontak-card">
            <h2><span>🗺️</span> Lokasi Toko</h2>
            <div class="kontak-map-wrap">
                @if(!empty($p->link_maps))
                    @if(str_contains($p->link_maps, '/embed'))
                        <iframe
                            src="{{ $p->link_maps }}"
                            allowfullscreen
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                        ></iframe>
                    @else
                        <div style="text-align:center;padding:32px">
                            <p style="margin-bottom:16px;color:#666;font-size:.9rem">Klik untuk membuka peta lokasi kami</p>
                            <a class="kontak-map-btn" href="{{ $p->link_maps }}" target="_blank">
                                🗺️ Buka di Google Maps
                            </a>
                        </div>
                    @endif
                @else
                    <div style="text-align:center;padding:32px;color:#999;font-size:.9rem">Peta belum tersedia</div>
                @endif
            </div>
        </div>

        <!-- INFO & SOSMED -->
        <div style="display:flex;flex-direction:column;gap:24px">

            <!-- INFO KONTAK -->
            <div class="kontak-card">
                <h2><span>📞</span> Informasi Kontak</h2>
                <div class="kontak-info-list">
                    @if(!empty($p->alamat))
                    <div class="kontak-info-item">
                        <div class="kontak-info-icon">📍</div>
                        <div>
                            <div class="kontak-info-label">Alamat</div>
                            <div class="kontak-info-value">{{ $p->alamat }}</div>
                        </div>
                    </div>
                    @endif

                    @if(!empty($p->whatsapp))
                    <div class="kontak-info-item">
                        <div class="kontak-info-icon">💬</div>
                        <div>
                            <div class="kontak-info-label">WhatsApp</div>
                            <div class="kontak-info-value">
                                <a href="https://wa.me/{{ preg_replace('/\D/', '', $p->whatsapp) }}" target="_blank">
                                    {{ $p->whatsapp }}
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if(!empty($p->email))
                    <div class="kontak-info-item">
                        <div class="kontak-info-icon">✉️</div>
                        <div>
                            <div class="kontak-info-label">Email</div>
                            <div class="kontak-info-value">
                                <a href="mailto:{{ $p->email }}">{{ $p->email }}</a>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="kontak-info-item">
                        <div class="kontak-info-icon">🕐</div>
                        <div>
                            <div class="kontak-info-label">Jam Operasional</div>
                            <div class="kontak-info-value">08.00 – 22.00 WIB</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SOSIAL MEDIA -->
            <div class="kontak-card">
                <h2><span>📱</span> Media Sosial</h2>
                <div class="kontak-sosmed-grid">
                    @if(!empty($p->instagram))
                    <a class="kontak-sosmed-btn instagram" href="{{ $p->instagram }}" target="_blank">
                        <span class="kontak-sosmed-icon">📸</span>
                        <div class="kontak-sosmed-info">
                            <div>Instagram</div>
                            <div class="kontak-sosmed-name">@rajabakery</div>
                        </div>
                    </a>
                    @endif

                    @if(!empty($p->facebook))
                    <a class="kontak-sosmed-btn facebook" href="{{ $p->facebook }}" target="_blank">
                        <span class="kontak-sosmed-icon">👍</span>
                        <div class="kontak-sosmed-info">
                            <div>Facebook</div>
                            <div class="kontak-sosmed-name">Raja Bakery</div>
                        </div>
                    </a>
                    @endif

                    @if(!empty($p->tiktok))
                    <a class="kontak-sosmed-btn tiktok" href="{{ $p->tiktok }}" target="_blank">
                        <span class="kontak-sosmed-icon">🎵</span>
                        <div class="kontak-sosmed-info">
                            <div>TikTok</div>
                            <div class="kontak-sosmed-name">@rajabakery</div>
                        </div>
                    </a>
                    @endif

                    @if(!empty($p->whatsapp))
                    <a class="kontak-sosmed-btn whatsapp" href="https://wa.me/{{ preg_replace('/\D/', '', $p->whatsapp) }}" target="_blank">
                        <span class="kontak-sosmed-icon">💬</span>
                        <div class="kontak-sosmed-info">
                            <div>WhatsApp</div>
                            <div class="kontak-sosmed-name">Chat Langsung</div>
                        </div>
                    </a>
                    @endif

                    @if(empty($p->instagram) && empty($p->facebook) && empty($p->tiktok) && empty($p->whatsapp))
                    <div style="grid-column:1/-1;text-align:center;color:#999;font-size:.88rem;padding:16px">
                        Media sosial belum diatur.
                    </div>
                    @endif
                </div>
            </div>

        </div>
    </main>

    <!-- FOOTER -->
    <footer class="kontak-footer">
        <div class="kontak-footer-inner">
            <div>
                <div class="kontak-footer-brand">
                    <span class="kontak-footer-brand-mark">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo">
                    </span>
                    RAJA BAKERY
                </div>
                <p class="kontak-footer-tagline">Roti, Kue, dan Camilan Terbaik untuk Kamu!</p>
            </div>
            <div>
                <h4>Belanja</h4>
                <div class="kontak-footer-links">
                    <a href="/produk">Semua roti</a>
                    <a href="/produk">Donat</a>
                    <a href="/peringkat">Roti populer</a>
                </div>
            </div>
            <div>
                <h4>Bantuan</h4>
                <div class="kontak-footer-links">
                    <a href="/kontak">Cara pesan</a>
                    <a href="/kontak">Pengiriman</a>
                    <a href="/kontak">FAQ</a>
                </div>
            </div>
            <div>
                <h4>Hubungi Kami</h4>
                <div class="kontak-footer-links">
                    @if(!empty($p->email))<a href="mailto:{{ $p->email }}">{{ $p->email }}</a>@endif
                    <a href="#">Jam operasional 08.00 – 22.00</a>
                </div>
            </div>
        </div>
        <div class="kontak-footer-bottom">
            &copy; {{ date('Y') }} Raja Bakery. Semua hak dilindungi undang-undang.
        </div>
    </footer>
</div>
@endsection
