@extends('layout')
@section('c')
<style>
/* ========================================================
   KONTAK PAGE – Raja Bakery Design System (Responsive)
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

.kontak-page,
.kontak-page *,
.kontak-page *::before,
.kontak-page *::after { box-sizing: border-box }

.kontak-page {
    font-family: 'Poppins', sans-serif;
    background: var(--bg);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    color: var(--text);
    overflow-x: hidden;
    width: 100%;
}

/* ---- HEADER / NAVBAR (sama dengan home.blade.php, responsive di semua device) ---- */
.kontak-header-wrap {
    background: #F7E7C9;
    position: sticky;
    top: 0;
    z-index: 100;
    box-shadow: 0 2px 8px rgba(163,82,15,.08);
    width: 100%;
}
.kontak-header {
    min-height: 86px;
    display: flex;
    align-items: center;
    gap: 32px;
    width: min(1156px, calc(100% - 48px));
    margin: 0 auto;
    padding: 8px 0;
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
    flex-shrink: 0;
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
    flex-shrink: 0;
}
.kontak-brand-mark img { width: 100%; height: 100%; object-fit: cover; display: block }
.kontak-nav {
    display: flex;
    align-items: center;
    gap: clamp(16px, 2.6vw, 40px);
}
.kontak-nav a {
    text-decoration: none;
    text-transform: uppercase;
    color: var(--brown);
    font-size: clamp(12px, 1.2vw, 16px);
    font-weight: 500;
    white-space: nowrap;
    padding: 4px 0;
    border-bottom: 2px solid transparent;
    transition: color .2s, border-color .2s;
}
.kontak-nav a:hover,
.kontak-nav a:focus-visible,
.kontak-nav a.active {
    color: var(--orange);
    border-bottom-color: var(--orange);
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
    flex-shrink: 0;
}
.kontak-account:hover { opacity: .8 }

/* ---- HERO ---- */
.kontak-hero {
    background: linear-gradient(135deg, var(--brown) 0%, var(--brown2) 100%);
    color: var(--white);
    text-align: center;
    padding: clamp(38px, 6vw, 64px) 24px clamp(34px, 5vw, 56px);
    width: 100%;
}
.kontak-hero-inner {
    max-width: 640px;
    margin: 0 auto;
}
.kontak-hero-icon {
    font-size: clamp(2.1rem, 4vw, 3rem);
    margin: 0 0 12px;
    line-height: 1;
}
.kontak-hero h1 {
    font-size: clamp(1.55rem, 3.8vw, 2.4rem);
    font-weight: 800;
    letter-spacing: .02em;
    line-height: 1.25;
    margin: 0 0 12px;
}
.kontak-hero p {
    font-size: clamp(.88rem, 1.4vw, 1rem);
    opacity: .9;
    max-width: 500px;
    margin: 0 auto;
    line-height: 1.65;
}

/* ---- MAIN GRID ---- */
.kontak-main {
    flex: 1;
    width: min(1156px, calc(100% - 48px));
    margin: 44px auto;
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    gap: 28px;
    align-items: stretch;
}
.kontak-main > * { min-width: 0 }
.kontak-side {
    display: flex;
    flex-direction: column;
    gap: 24px;
    min-width: 0;
}

/* ---- CARDS ---- */
.kontak-card {
    background: var(--white);
    border-radius: 20px;
    padding: 30px;
    box-shadow: var(--shadow);
    min-width: 0;
}
.kontak-card-map {
    display: flex;
    flex-direction: column;
}
.kontak-card h2 {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--brown);
    margin: 0 0 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.kontak-card h2 span { font-size: 1.3rem; flex-shrink: 0 }

/* ---- MAP ---- */
.kontak-map-wrap {
    border-radius: 14px;
    overflow: hidden;
    background: #ece7df;
    min-height: 300px;
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
}
.kontak-map-wrap iframe {
    width: 100%;
    height: 100%;
    min-height: 320px;
    border: 0;
    display: block;
}
.kontak-map-empty {
    text-align: center;
    padding: 28px 20px;
    color: #7c6f63;
    font-size: .9rem;
    width: 100%;
}
.kontak-map-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: var(--brown);
    color: var(--white);
    text-decoration: none;
    padding: 12px 22px;
    border-radius: 10px;
    font-weight: 600;
    font-size: .9rem;
    transition: background .2s;
    max-width: 100%;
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
    min-width: 0;
}
.kontak-info-body {
    flex: 1;
    min-width: 0;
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
    font-size: .92rem;
    color: var(--text);
    font-weight: 500;
    margin-top: 2px;
    line-height: 1.5;
    overflow-wrap: anywhere;
    word-break: break-word;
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
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
}
.kontak-sosmed-btn {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 16px;
    min-height: 58px;
    border-radius: 14px;
    text-decoration: none;
    font-weight: 600;
    font-size: .88rem;
    transition: transform .18s, opacity .18s;
    color: var(--white);
    min-width: 0;
}
.kontak-sosmed-btn:hover { transform: translateY(-2px); opacity: .92 }
.kontak-sosmed-btn.instagram { background: linear-gradient(135deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888) }
.kontak-sosmed-btn.facebook  { background: #1877f2 }
.kontak-sosmed-btn.tiktok    { background: #010101 }
.kontak-sosmed-btn.whatsapp  { background: #25d366 }
.kontak-sosmed-icon { font-size: 1.3rem; flex-shrink: 0; line-height: 1 }
.kontak-sosmed-info { min-width: 0; flex: 1 }
.kontak-sosmed-info > div {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.kontak-sosmed-name { font-size: .78rem; opacity: .86; font-weight: 400 }

/* span full width when only 1 item */
.kontak-sosmed-grid a:only-child { grid-column: 1 / -1 }

/* ---- FOOTER ---- */
.kontak-footer {
    background: var(--brown);
    color: rgba(255,255,255,.78);
    padding: 44px 0 0;
    margin-top: auto;
    width: 100%;
}
.kontak-footer-inner {
    width: min(1156px, calc(100% - 48px));
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1.6fr 1fr 1fr 1.2fr;
    gap: 32px;
}
.kontak-footer-brand {
    display: flex; align-items: center; gap: 10px;
    font-weight: 800; font-size: 1.1rem; color: var(--white);
    margin: 0 0 10px;
}
.kontak-footer-brand-mark {
    width: 38px; height: 38px;
    background: var(--gold);
    border: 2px solid #fff3d4;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
}
.kontak-footer-brand-mark img { width: 100%; height: 100%; object-fit: cover; display: block }
.kontak-footer-tagline { font-size: .82rem; line-height: 1.6; max-width: 240px; margin: 0 }
.kontak-footer h4 {
    color: var(--white);
    font-size: .82rem;
    font-weight: 700;
    margin: 0 0 14px;
    text-transform: uppercase;
    letter-spacing: .07em;
}
.kontak-footer-links { display: flex; flex-direction: column; gap: 8px }
.kontak-footer-links a {
    color: rgba(255,255,255,.76);
    text-decoration: none;
    font-size: .82rem;
    line-height: 1.5;
    transition: color .2s;
    overflow-wrap: anywhere;
}
.kontak-footer-links a:hover { color: var(--gold) }
.kontak-footer-bottom {
    border-top: 1px solid rgba(255,255,255,.14);
    margin-top: 34px;
    padding: 16px 24px;
    text-align: center;
    font-size: .78rem;
    color: rgba(255,255,255,.58);
}

/* ========================================================
   RESPONSIVE BREAKPOINTS
   ======================================================== */

/* Laptop kecil & Tablet Landscape */
@media (max-width: 980px) {
    .kontak-header { gap: 18px }
    .kontak-brand { font-size: 19px }
    .kontak-brand-mark { width: 42px; height: 42px }
    .kontak-nav { gap: 16px }
    .kontak-nav a { font-size: 12.5px }
    .kontak-main { gap: 22px; margin: 36px auto }
    .kontak-card { padding: 24px }
}

/* Tablet Portrait: Stack Map & Info/Sosmed */
@media (max-width: 900px) {
    .kontak-main {
        grid-template-columns: 1fr;
        margin: 32px auto;
        gap: 24px;
    }
    .kontak-map-wrap {
        flex: none;
        min-height: 290px;
    }
    .kontak-map-wrap iframe {
        height: 300px;
        min-height: 290px;
    }
    .kontak-footer-inner {
        grid-template-columns: 1fr 1fr;
        gap: 28px 24px;
    }
    .kontak-footer-brand-col {
        grid-column: 1 / -1;
    }
    .kontak-footer-tagline {
        max-width: 420px;
    }
}

/* Tablet Kecil & Mobile Header Wrap */
@media (max-width: 820px) {
    .kontak-header {
        height: auto;
        min-height: 76px;
        flex-wrap: wrap;
        gap: 10px 14px;
        padding: 12px 0;
    }
    .kontak-nav {
        order: 3;
        width: 100%;
        justify-content: center;
        flex-wrap: wrap;
        gap: 6px 18px;
        padding: 4px 0 4px;
        border-top: 1px solid rgba(163,82,15,.12);
    }
    .kontak-nav a {
        font-size: 12.5px;
        padding: 5px 2px;
    }
}

/* Mobile Standard */
@media (max-width: 640px) {
    .kontak-header { width: calc(100% - 32px) }
    .kontak-brand { font-size: 18px; gap: 10px }
    .kontak-brand-mark { width: 40px; height: 40px }
    .kontak-account { width: 34px; height: 34px }
    .kontak-nav { gap: 6px 14px }
    .kontak-nav a { font-size: 11.5px }

    .kontak-main {
        width: calc(100% - 32px);
        margin: 24px auto;
        gap: 18px;
    }
    .kontak-side { gap: 18px }
    .kontak-card {
        padding: 20px 18px;
        border-radius: 16px;
    }
    .kontak-card h2 {
        font-size: 1.02rem;
        margin-bottom: 16px;
    }
    .kontak-footer-inner {
        width: calc(100% - 32px);
    }
}

/* Mobile Kecil (< 520px) */
@media (max-width: 520px) {
    .kontak-map-wrap {
        min-height: 240px;
    }
    .kontak-map-wrap iframe {
        height: 240px;
        min-height: 240px;
    }
    .kontak-sosmed-grid {
        grid-template-columns: 1fr;
        gap: 10px;
    }
    .kontak-footer {
        padding: 34px 0 0;
    }
    .kontak-footer-inner {
        grid-template-columns: 1fr;
        gap: 22px;
    }
    .kontak-footer-tagline {
        max-width: none;
    }
    .kontak-footer-bottom {
        margin-top: 26px;
        padding: 14px 16px;
        font-size: .74rem;
    }
}

/* Extra Small Mobile (<= 380px) */
@media (max-width: 380px) {
    .kontak-brand { font-size: 16px; gap: 8px }
    .kontak-brand-mark { width: 36px; height: 36px }
    .kontak-account { width: 32px; height: 32px }
    .kontak-nav { gap: 4px 10px }
    .kontak-nav a { font-size: 10.5px }
    .kontak-hero { padding: 32px 14px 28px }
    .kontak-card { padding: 18px 14px }
    .kontak-info-icon { width: 36px; height: 36px; font-size: 1.05rem }
    .kontak-info-value { font-size: .86rem }
    .kontak-sosmed-btn { padding: 12px 14px; min-height: 52px }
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
        <div class="kontak-hero-inner">
            <div class="kontak-hero-icon">📍</div>
            <h1>Hubungi Raja Bakery</h1>
            <p>Temukan kami di peta, hubungi via WhatsApp, atau follow media sosial kami. Kami siap melayani!</p>
        </div>
    </section>

    <!-- MAIN CONTENT -->
    <main class="kontak-main">

        <!-- MAPS -->
        <div class="kontak-card kontak-card-map">
            <h2><span>🗺️</span> Lokasi Toko</h2>
            <div class="kontak-map-wrap">
                @if(!empty($p->link_maps))
                    @if(str_contains($p->link_maps, '/embed'))
                        <iframe
                            src="{{ $p->link_maps }}"
                            allowfullscreen
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Peta Lokasi Raja Bakery"
                        ></iframe>
                    @else
                        <div class="kontak-map-empty">
                            <p style="margin-bottom:16px;color:#666">Klik untuk membuka peta lokasi kami</p>
                            <a class="kontak-map-btn" href="{{ $p->link_maps }}" target="_blank" rel="noopener noreferrer">
                                🗺️ Buka di Google Maps
                            </a>
                        </div>
                    @endif
                @else
                    <div class="kontak-map-empty">Peta belum tersedia</div>
                @endif
            </div>
        </div>

        <!-- INFO & SOSMED -->
        <div class="kontak-side">

            <!-- INFO KONTAK -->
            <div class="kontak-card">
                <h2><span>📞</span> Informasi Kontak</h2>
                <div class="kontak-info-list">
                    @if(!empty($p->alamat))
                    <div class="kontak-info-item">
                        <div class="kontak-info-icon">📍</div>
                        <div class="kontak-info-body">
                            <div class="kontak-info-label">Alamat</div>
                            <div class="kontak-info-value">{{ $p->alamat }}</div>
                        </div>
                    </div>
                    @endif

                    @if(!empty($p->whatsapp))
                    <div class="kontak-info-item">
                        <div class="kontak-info-icon">💬</div>
                        <div class="kontak-info-body">
                            <div class="kontak-info-label">WhatsApp</div>
                            <div class="kontak-info-value">
                                <a href="https://wa.me/{{ preg_replace('/\D/', '', $p->whatsapp) }}" target="_blank" rel="noopener noreferrer">
                                    {{ $p->whatsapp }}
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if(!empty($p->email))
                    <div class="kontak-info-item">
                        <div class="kontak-info-icon">✉️</div>
                        <div class="kontak-info-body">
                            <div class="kontak-info-label">Email</div>
                            <div class="kontak-info-value">
                                <a href="mailto:{{ $p->email }}">{{ $p->email }}</a>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="kontak-info-item">
                        <div class="kontak-info-icon">🕐</div>
                        <div class="kontak-info-body">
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
                    <a class="kontak-sosmed-btn instagram" href="{{ $p->instagram }}" target="_blank" rel="noopener noreferrer">
                        <span class="kontak-sosmed-icon">📸</span>
                        <div class="kontak-sosmed-info">
                            <div>Instagram</div>
                            <div class="kontak-sosmed-name">@rajabakery</div>
                        </div>
                    </a>
                    @endif

                    @if(!empty($p->facebook))
                    <a class="kontak-sosmed-btn facebook" href="{{ $p->facebook }}" target="_blank" rel="noopener noreferrer">
                        <span class="kontak-sosmed-icon">👍</span>
                        <div class="kontak-sosmed-info">
                            <div>Facebook</div>
                            <div class="kontak-sosmed-name">Raja Bakery</div>
                        </div>
                    </a>
                    @endif

                    @if(!empty($p->tiktok))
                    <a class="kontak-sosmed-btn tiktok" href="{{ $p->tiktok }}" target="_blank" rel="noopener noreferrer">
                        <span class="kontak-sosmed-icon">🎵</span>
                        <div class="kontak-sosmed-info">
                            <div>TikTok</div>
                            <div class="kontak-sosmed-name">@rajabakery</div>
                        </div>
                    </a>
                    @endif

                    @if(!empty($p->whatsapp))
                    <a class="kontak-sosmed-btn whatsapp" href="https://wa.me/{{ preg_replace('/\D/', '', $p->whatsapp) }}" target="_blank" rel="noopener noreferrer">
                        <span class="kontak-sosmed-icon">💬</span>
                        <div class="kontak-sosmed-info">
                            <div>WhatsApp</div>
                            <div class="kontak-sosmed-name">Chat Langsung</div>
                        </div>
                    </a>
                    @endif

                    @if(empty($p->instagram) && empty($p->facebook) && empty($p->tiktok) && empty($p->whatsapp))
                    <div style="grid-column:1/-1;text-align:center;color:#999;font-size:.88rem;padding:16px">
                        <a href = "https://www.instagram.com/rajabakery.mlg/" target="_blank" rel="noopener noreferrer" style = "color:black; text-decoration:none;">@rajabakery.mlg</a><br>
                        <a href = "#" style = "color:black; text-decoration:none;">085198984388</a>
                    </div>
                    @endif
                </div>
            </div>

        </div>
    </main>

    <!-- FOOTER -->
    <footer class="kontak-footer">
        <div class="kontak-footer-inner">
            <div class="kontak-footer-brand-col">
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
                    <a href="/produk?kategori=donat">Donat</a>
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
                    <a href="/kontak">Jam operasional 07.00 – 21.00</a>
                </div>
            </div>
        </div>
        <div class="kontak-footer-bottom">
            &copy; {{ date('Y') }} Raja Bakery. Semua hak dilindungi undang-undang.
        </div>
    </footer>
</div>
@endsection
