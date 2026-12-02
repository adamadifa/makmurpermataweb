<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pacific Chili — Bubuk Cabe & Saus Pedas Premium')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { box-sizing: border-box; }
        html, body { overflow-x: hidden; max-width: 100%; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #fff8f5; margin: 0; }
        @media (max-width: 768px) {
            .header-inner { padding: 0 16px !important; }
            .header-nav-wrap { height: 64px !important; }
            .header-logo-img { height: 30px !important; }
        }
        .font-display { font-family: 'Oswald', sans-serif; }
        [x-cloak] { display: none !important; }
        
        /* ===== HEADER & NAVBAR ===== */
        .header-inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 40px;
        }
        .header-nav-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 76px;
        }
        .header-logo-img {
            height: 38px;
            width: auto;
            display: block;
            filter: drop-shadow(0 2px 6px rgba(0,0,0,0.25));
            transition: transform .2s ease;
        }
        .header-actions {
            display: flex;
            gap: 12px;
            align-items: center;
        }
        .header-round-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all .2s ease;
            position: relative;
        }
        .bantuan-btn {
            display: none;
        }

        /* ===== FOOTER ===== */
        .footer-wrap {
            background: #1c1c1c;
            padding: 48px 0 24px;
        }
        .footer-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 40px;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 32px;
            padding-bottom: 32px;
        }

        /* ===== RESPONSIVE MEDIA QUERIES ===== */
        @media (max-width: 1024px) {
            .header-inner { padding: 0 24px; }
            .footer-container { padding: 0 24px; }
            .footer-grid { grid-template-columns: repeat(2, 1fr); gap: 28px; }
        }

        @media (max-width: 768px) {
            .nav-desktop { display: none !important; }
            .header-inner { padding: 0 16px; }
            .header-nav-wrap { height: 60px; }
            .header-logo-img { height: 28px; }
            .header-actions { gap: 8px; }
            .header-round-btn { width: 34px; height: 34px; }
            .header-round-btn svg { width: 16px !important; height: 16px !important; }
            .header-cart-badge { width: 16px !important; height: 16px !important; font-size: 8.5px !important; top: -4px !important; right: -4px !important; }
            .bantuan-btn { display: inline-flex !important; font-size: 10.5px; padding: 5px 10px; }

            /* Footer Mobile: rapih vertikal 1 kolom */
            .footer-wrap { padding: 36px 0 24px; }
            .footer-container { padding: 0 20px; }
            .footer-grid { 
                grid-template-columns: 1fr; 
                gap: 24px; 
                padding-bottom: 24px; 
            }
        }
    </style>
</head>
<body x-data="{ cartCount: 3, scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 40)" style="min-height:100vh;display:flex;flex-direction:column;">

    {{-- ===== NAVBAR ===== --}}
    @php
        $isHome = request()->routeIs('home');
    @endphp

    <header 
        style="{{ $isHome 
            ? 'position:absolute;top:0;left:0;right:0;z-index:100;background:transparent;transition:all .25s ease;' 
            : 'position:sticky;top:0;left:0;right:0;z-index:100;background:linear-gradient(135deg, #e4001c 0%, #b90017 100%);box-shadow:0 4px 20px rgba(0,0,0,0.15);' }}"
        @if($isHome)
            :style="scrolled 
                ? 'position:fixed;top:0;left:0;right:0;z-index:100;background:rgba(228,0,28,0.96);backdrop-filter:blur(10px);box-shadow:0 4px 25px rgba(0,0,0,0.18);' 
                : 'position:absolute;top:0;left:0;right:0;z-index:100;background:transparent;box-shadow:none;'"
        @endif
    >
        <div class="header-inner">
            <div class="header-nav-wrap">

                {{-- Logo Makmur Permata (Putih) --}}
                <a href="{{ route('home') }}" style="text-decoration:none;display:inline-flex;align-items:center;">
                    <img src="{{ asset('images/logo-white.png') }}" 
                         alt="Makmur Permata" 
                         class="header-logo-img"
                         onmouseover="this.style.transform='scale(1.04)'"
                         onmouseout="this.style.transform='none'">
                </a>

                {{-- Nav Items (Desktop) --}}
                <nav class="nav-desktop" style="display:flex;align-items:center;gap:32px;">
                    <a href="{{ route('home') }}" style="color:white;text-decoration:none;font-size:11.5px;font-weight:800;text-transform:uppercase;letter-spacing:.1em;opacity:{{ request()->routeIs('home') ? '1' : '0.85' }};transition:opacity .2s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='{{ request()->routeIs('home') ? '1' : '0.85' }}'">Beranda</a>
                    <a href="{{ route('home') }}#menu-section" style="color:white;text-decoration:none;font-size:11.5px;font-weight:800;text-transform:uppercase;letter-spacing:.1em;opacity:.85;transition:opacity .2s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='.85'">Produk</a>
                    <a href="{{ route('home') }}#keunggulan-section" style="color:white;text-decoration:none;font-size:11.5px;font-weight:800;text-transform:uppercase;letter-spacing:.1em;opacity:.85;transition:opacity .2s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='.85'">Keunggulan</a>
                    <a href="{{ route('home') }}#lokasi-section" style="color:white;text-decoration:none;font-size:11.5px;font-weight:800;text-transform:uppercase;letter-spacing:.1em;opacity:.85;transition:opacity .2s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='.85'">Lokasi Cabang</a>
                    <a href="{{ route('home') }}#lokasi-section" style="color:white;text-decoration:none;font-size:11.5px;font-weight:800;text-transform:uppercase;letter-spacing:.1em;opacity:.85;transition:opacity .2s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='.85'">Mitra Distribusi</a>
                    <a href="{{ route('komplain.index') }}" style="color:white;text-decoration:none;font-size:11.5px;font-weight:800;text-transform:uppercase;letter-spacing:.1em;opacity:1;{{ request()->routeIs('komplain.index') ? 'background:rgba(255,255,255,0.2);padding:6px 16px;border-radius:999px;border:1px solid rgba(255,255,255,0.3);' : '' }}transition:all .2s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='1'">
                        <i class="ti ti-headset" style="font-size:14px;vertical-align:text-bottom;margin-right:2px;"></i> Pengaduan
                    </a>
                </nav>

                {{-- Action Buttons --}}
                <div class="header-actions">
                    @if(!request()->routeIs('komplain.index'))
                    <a href="{{ route('komplain.index') }}" class="bantuan-btn" style="color:white;text-decoration:none;font-weight:800;text-transform:uppercase;background:rgba(255,255,255,0.2);border-radius:999px;align-items:center;gap:4px;">
                        <i class="ti ti-headset"></i> <span>Bantuan</span>
                    </a>
                    @endif
                    <button type="button" title="Akun Pengguna" class="header-round-btn" style="border:2px solid rgba(255,255,255,0.5);background:rgba(255,255,255,0.1);cursor:pointer;" onmouseover="this.style.background='rgba(255,255,255,0.25)'" onmouseout="this.style.background='rgba(255,255,255,0.1)'">
                        <svg style="width:18px;height:18px;" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </button>
                    <button type="button" title="Keranjang Belanja" class="header-round-btn" style="background:white;border:none;cursor:pointer;box-shadow:0 4px 16px rgba(0,0,0,0.2);" onmouseover="this.style.transform='scale(1.06)'" onmouseout="this.style.transform='none'">
                        <svg style="width:18px;height:18px;" fill="none" stroke="#e4001c" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        <span x-text="cartCount" class="header-cart-badge" style="position:absolute;top:-5px;right:-5px;background:#111;color:white;font-size:9px;font-weight:900;width:18px;height:18px;border-radius:50%;display:flex;align-items:center;justify-content:center;border:2px solid white;"></span>
                    </button>
                </div>

            </div>
        </div>
    </header>

    <main style="flex:1;">
        @yield('content')
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="footer-wrap">
        <div class="footer-container">
            <div class="footer-grid">
                <div>
                    <div style="display:flex;align-items:center;margin-bottom:14px;">
                        <img src="{{ asset('images/logo-white.png') }}" 
                             alt="Makmur Permata" 
                             style="height: 32px; width: auto; display: block; opacity: 0.95;">
                    </div>
                    <p style="color:#9ca3af;font-size:13px;line-height:1.7;">Produsen Saus Cabe Cap SWAN dan Cabe Bubuk AIDA berkualitas tinggi sejak 1968. Pedas alami dan mantap untuk setiap sajian.</p>
                </div>
                <div>
                    <h4 style="color:white;font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.1em;margin-bottom:16px;">Produk Kami</h4>
                    <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:8px;">
                        <li><a href="#" style="color:#9ca3af;text-decoration:none;font-size:13px;">Bubuk Cabe Rawit</a></li>
                        <li><a href="#" style="color:#9ca3af;text-decoration:none;font-size:13px;">Saus Cabe Premium</a></li>
                        <li><a href="#" style="color:#9ca3af;text-decoration:none;font-size:13px;">Paket Combo</a></li>
                    </ul>
                </div>
                <div>
                    <h4 style="color:white;font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.1em;margin-bottom:16px;">Layanan</h4>
                    <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:8px;">
                        <li><a href="{{ route('komplain.index') }}" style="color:#9ca3af;text-decoration:none;font-size:13px;">Layanan Pelanggan</a></li>
                        <li><a href="#" style="color:#9ca3af;text-decoration:none;font-size:13px;">Kebijakan Privasi</a></li>
                    </ul>
                </div>
                <div>
                    <h4 style="color:white;font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.1em;margin-bottom:16px;">Keluhan &amp; Saran</h4>
                    <p style="color:#9ca3af;font-size:13px;margin-bottom:16px;">Kepuasan Anda adalah prioritas kami.</p>
                    <a href="{{ route('komplain.index') }}" style="display:inline-flex;align-items:center;gap:8px;padding:10px 20px;background:#e4001c;color:white;font-size:11px;font-weight:800;border-radius:999px;text-decoration:none;text-transform:uppercase;letter-spacing:.08em;">
                        Pusat Pengaduan
                    </a>
                </div>
            </div>
            <div style="border-top:1px solid #333;padding-top:24px;text-align:center;color:#6b7280;font-size:12px;">
                &copy; {{ date('Y') }} PT Makmur Permata. Seluruh Hak Cipta Dilindungi.
            </div>
        </div>
    </footer>

    @include('components.aida-chat-widget')

    @stack('scripts')
</body>
</html>