@extends('layouts.app')

@section('title', 'Cap SWAN & AIDA — Ekstra Pedas & Cabe Bubuk Alami')

@section('content')

{{-- ============================================================
     HERO SECTION — Bold Red KFC Style + Lottie Realistic Fire & Smoke
     ============================================================ --}}
<section class="hero-container" style="
    background: radial-gradient(ellipse at 72% 45%, #ff2638 0%, #e4001c 42%, #b80016 85%, #9b0012 100%);
    min-height: 88vh;
    padding-top: 95px;
    padding-bottom: 60px;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
">
    {{-- Lingkaran dekoratif geometris (sama persis referensi KFC) --}}
    <div style="position:absolute;right:-120px;top:-120px;width:640px;height:640px;border-radius:50%;border:60px solid rgba(255,255,255,0.06);pointer-events:none;"></div>
    <div style="position:absolute;right:100px;top:40px;width:420px;height:420px;border-radius:50%;border:45px solid rgba(255,255,255,0.05);pointer-events:none;"></div>
    <div style="position:absolute;left:-80px;bottom:-80px;width:380px;height:380px;border-radius:50%;border:50px solid rgba(255,255,255,0.04);pointer-events:none;"></div>

    <div class="hero-inner" style="max-width:1300px;margin:0 auto;padding:0 40px;width:100%;position:relative;z-index:10;">
        <div class="hero-grid" style="display:grid;grid-template-columns:0.95fr 1.25fr;align-items:center;gap:15px;">

            {{-- ---- SISI KIRI: Headline + Deskripsi + Tombol + Dots ---- --}}
            <div style="position:relative;z-index:20;">

                {{-- Headline Utama --}}
                <h1 style="
                    font-family: 'Oswald', sans-serif;
                    font-size: clamp(2.8rem, 5.2vw, 4.8rem);
                    font-weight: 900;
                    color: white;
                    text-transform: uppercase;
                    line-height: 0.98;
                    letter-spacing: 0.02em;
                    text-shadow: 0 4px 24px rgba(0,0,0,0.3);
                ">
                    PEDASNYA<br>
                    <span style="color: #fbbf24;">ALAMI</span>
                </h1>

                {{-- Deskripsi --}}
                <p style="
                    margin-top: 22px;
                    color: rgba(255,255,255,0.92);
                    font-size: 13.5px;
                    line-height: 1.7;
                    max-width: 360px;
                    font-weight: 500;
                    text-shadow: 0 2px 8px rgba(0,0,0,0.25);
                ">
                    Sensasi pedas legendaris Saus Cabe <strong>Cap SWAN</strong> Ekstra Pedas dan Cabe Bubuk <strong>AIDA</strong> Pedas Alami. Racikan istimewa sejak 1968 untuk kenikmatan setiap santapan.
                </p>

                {{-- ORDER NOW Pill Button --}}
                <div style="margin-top:36px;display:flex;align-items:center;gap:18px;flex-wrap:wrap;">
                    <a href="#menu-section" style="
                        display: inline-flex;
                        align-items: center;
                        gap: 10px;
                        padding: 14px 34px;
                        border: 2.5px solid white;
                        border-radius: 999px;
                        color: white;
                        font-weight: 800;
                        font-size: 12px;
                        text-transform: uppercase;
                        letter-spacing: 0.14em;
                        text-decoration: none;
                        transition: all .3s cubic-bezier(0.4, 0, 0.2, 1);
                        box-shadow: 0 8px 24px rgba(0,0,0,0.2);
                        white-space: nowrap;
                    " onmouseover="this.style.background='white';this.style.color='#e4001c';this.style.transform='translateY(-2px) scale(1.03)'"
                       onmouseout="this.style.background='transparent';this.style.color='white';this.style.transform='none'">
                        ORDER NOW
                        <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7-7 7M3 12h18"/></svg>
                    </a>

                    <a href="{{ route('komplain.index') }}" style="
                        color: rgba(255,255,255,0.9);
                        font-size: 12px;
                        font-weight: 700;
                        text-transform: uppercase;
                        letter-spacing: 0.1em;
                        text-decoration: none;
                        transition: color .2s;
                    " onmouseover="this.style.color='#fbbf24'" onmouseout="this.style.color='rgba(255,255,255,0.9)'">
                        Layanan Pelanggan →
                    </a>
                </div>

                {{-- Dot Indicators Slider (sama persis referensi KFC: 1 pill panjang + 3 dot) --}}
                <div style="display:flex;align-items:center;gap:8px;margin-top:48px;">
                    <span style="display:inline-block;width:28px;height:10px;border-radius:999px;background:white;box-shadow:0 2px 6px rgba(0,0,0,0.2);"></span>
                    <span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:rgba(255,255,255,0.4);"></span>
                    <span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:rgba(255,255,255,0.4);"></span>
                    <span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:rgba(255,255,255,0.4);"></span>
                </div>

            </div>

            {{-- ---- SISI KANAN: Produk Bersih + LOTTIE REALISTIC FIRE & SMOKE ANIMATION ---- --}}
            <div style="position:relative;display:flex;justify-content:center;align-items:center;">

                {{-- ================= 1. REALISTIC SMOKE / STEAM PUFFS (ASAP UAP MENGEPUL NAIK DI ATAS) ================= --}}
                <div id="smoke-container" style="
                    position: absolute;
                    top: -80px;
                    left: 50%;
                    transform: translateX(-50%);
                    width: 520px;
                    height: 240px;
                    pointer-events: none;
                    z-index: 28;
                ">
                    <div class="smoke-puff smoke-1"></div>
                    <div class="smoke-puff smoke-2"></div>
                    <div class="smoke-puff smoke-3"></div>
                    <div class="smoke-puff smoke-4"></div>
                    <div class="smoke-puff smoke-5"></div>
                </div>

                {{-- ================= 2. PERCIKAN BARA API BETERBANGAN DI DEPAN ================= --}}
                <div style="position:absolute;inset:0;pointer-events:none;z-index:45;">
                    <div class="fire-ember ember-1" style="left:26%;bottom:80px;"></div>
                    <div class="fire-ember ember-2" style="left:42%;bottom:60px;"></div>
                    <div class="fire-ember ember-3" style="left:60%;bottom:75px;"></div>
                    <div class="fire-ember ember-4" style="left:35%;bottom:100px;"></div>
                    <div class="fire-ember ember-5" style="left:72%;bottom:90px;"></div>
                    <div class="fire-ember ember-6" style="left:50%;bottom:120px;"></div>
                    <div class="fire-ember ember-7" style="left:18%;bottom:70px;"></div>
                    <div class="fire-ember ember-8" style="left:78%;bottom:85px;"></div>
                </div>

                {{-- Ornamen Cabe Merah Segar Asli (Pilihan User) Kiri Atas --}}
                <div style="position:absolute;top:15px;left:10px;z-index:35;animation:chiliFloatNatural1 5.5s ease-in-out infinite;pointer-events:none;">
                    <img src="{{ asset('images/chili-clean.png') }}" 
                         alt="Cabe Merah Segar Asli" 
                         style="width:85px;height:auto;filter:drop-shadow(0 12px 20px rgba(0,0,0,0.45));transform:rotate(-35deg) scaleX(-1);">
                </div>

                {{-- Ornamen Cabe Merah Segar Asli (Pilihan User) Kanan Atas --}}
                <div style="position:absolute;top:50px;right:-5px;z-index:35;animation:chiliFloatNatural2 6.2s ease-in-out infinite 0.8s;pointer-events:none;">
                    <img src="{{ asset('images/chili-clean.png') }}" 
                         alt="Cabe Merah Segar Asli" 
                         style="width:80px;height:auto;filter:drop-shadow(0 12px 20px rgba(0,0,0,0.45));transform:rotate(35deg);">
                </div>

                {{-- Sleek Micro Badge "ISI 10% LEBIH BANYAK" di Kiri --}}
                <div class="hero-pill-left" style="
                    position: absolute;
                    top: 135px;
                    left: -20px;
                    z-index: 42;
                    background: #ffffff;
                    padding: 8px 18px;
                    border-radius: 999px;
                    box-shadow: 0 12px 30px rgba(0,0,0,0.22);
                    border: 2px solid #fff5f5;
                    display: inline-flex;
                    align-items: center;
                    gap: 9px;
                    animation: floatPill 5s ease-in-out infinite;
                ">
                    <span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:#e4001c;box-shadow:0 0 8px #e4001c;"></span>
                    <span style="font-family:'Oswald',sans-serif;font-size:12.5px;font-weight:900;color:#c4001d;letter-spacing:.06em;text-transform:uppercase;">
                        Isi 10% Lebih Banyak
                    </span>
                </div>

                {{-- Sleek Micro Badge "100% PEDAS ALAMI" di Kanan Tengah --}}
                <div class="hero-pill-right" style="
                    position: absolute;
                    top: 170px;
                    right: -25px;
                    z-index: 42;
                    background: #18181b;
                    padding: 8px 18px;
                    border-radius: 999px;
                    box-shadow: 0 12px 30px rgba(0,0,0,0.35);
                    border: 1.5px solid rgba(251,191,36,0.35);
                    display: inline-flex;
                    align-items: center;
                    gap: 9px;
                    animation: floatPill 5.5s ease-in-out infinite 1s;
                ">
                    <span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:#fbbf24;box-shadow:0 0 8px #fbbf24;"></span>
                    <span style="font-family:'Oswald',sans-serif;font-size:12px;font-weight:900;color:#fbbf24;letter-spacing:.08em;text-transform:uppercase;">
                        100% Pedas Alami
                    </span>
                </div>

                {{-- Panah Sketsa Halus Kiri Atas menunjuk ke produk (Gaya Chalk Arrow KFC) --}}
                <div style="position:absolute;top:-15px;left:25px;z-index:30;opacity:0.92;pointer-events:none;">
                    <svg style="width:72px;height:72px;filter:drop-shadow(0 3px 6px rgba(0,0,0,0.3))" viewBox="0 0 80 80" fill="none">
                        <path d="M14 60 C 26 22, 45 14, 66 22" stroke="white" stroke-width="3.5" stroke-linecap="round" fill="none"/>
                        <path d="M54 14 L 67 22 L 53 32" stroke="white" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                    </svg>
                </div>

                {{-- BRANDING BADGE: "SEJAK 1968 - EKSTRA PEDAS - RESEP ASLI" (Heritage Seal) --}}
                <div class="hero-heritage-seal" style="
                    position: absolute;
                    top: -15px;
                    right: 15px;
                    z-index: 40;
                    background: #ffffff;
                    border-radius: 50%;
                    width: 126px;
                    height: 126px;
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    justify-content: center;
                    box-shadow: 0 16px 38px rgba(0,0,0,0.28), 0 2px 6px rgba(0,0,0,0.1);
                    border: 4px solid #fff5f5;
                    outline: 1.5px dashed rgba(228,0,28,0.35);
                    outline-offset: -7px;
                    animation: floatBadge 4.5s ease-in-out infinite;
                    text-align: center;
                    padding: 8px;
                ">
                    <span style="font-size:9px;font-weight:800;color:#9ca3af;text-transform:uppercase;letter-spacing:.16em;">SEJAK 1968</span>
                    <span style="font-family:'Oswald',sans-serif;font-size:22px;font-weight:900;color:#e4001c;line-height:0.92;margin:3px 0;">
                        EKSTRA<br><span style="font-size:19px;color:#d97706;">PEDAS</span>
                    </span>
                    <span style="font-size:8.5px;font-weight:800;color:#b45309;text-transform:uppercase;letter-spacing:.1em;background:#fef3c7;padding:2px 8px;border-radius:999px;">
                        RESEP ASLI
                    </span>
                </div>

                {{-- Panah Sketsa Halus Kanan Bawah menunjuk ke produk (Gaya Chalk Arrow KFC) --}}
                <div style="position:absolute;bottom:-5px;right:50px;z-index:36;opacity:0.92;pointer-events:none;">
                    <svg style="width:68px;height:68px;filter:drop-shadow(0 3px 6px rgba(0,0,0,0.3))" viewBox="0 0 80 80" fill="none">
                        <path d="M66 18 C 55 56, 36 62, 18 50" stroke="white" stroke-width="3.5" stroke-linecap="round" fill="none"/>
                        <path d="M30 60 L 17 50 L 32 40" stroke="white" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                    </svg>
                </div>

                {{-- ================= 3. STAGE PRODUK + LOTTIE FIRE (BELAKANG & DEPAN) ================= --}}
                <div style="
                    position: relative;
                    z-index: 20;
                    animation: floatProduct 4.2s ease-in-out infinite;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                ">
                    {{-- [BELAKANG 1] LOTTIE FLAMES ANIMATION — PROPORSIONAL PAS TIDAK MELEBIHI TINGGI PRODUK --}}
                    {{-- Kiri (Belakang Saset Cap Swan): Tinggi 195px (di bawah tinggi saset 220px) --}}
                    <div id="lottie-fire-back-left" style="
                        position: absolute;
                        bottom: 5px;
                        left: 5%;
                        width: 230px;
                        height: 195px;
                        pointer-events: none;
                        z-index: 10;
                        opacity: 0.88;
                        filter: drop-shadow(0 0 18px rgba(255,80,0,0.7));
                    "></div>

                    {{-- Tengah (Belakang Pouch Cap Swan): Tinggi 280px (di bawah tinggi pouch 325px) --}}
                    <div id="lottie-fire-back" style="
                        position: absolute;
                        bottom: 0px;
                        left: 50%;
                        transform: translateX(-50%);
                        width: 380px;
                        height: 280px;
                        pointer-events: none;
                        z-index: 10;
                        opacity: 0.95;
                        filter: drop-shadow(0 0 25px rgba(255,90,0,0.85));
                    "></div>

                    {{-- Kanan (Belakang AIDA Cabe Bubuk): Tinggi 205px (di bawah tinggi AIDA 235px) --}}
                    <div id="lottie-fire-back-right" style="
                        position: absolute;
                        bottom: 5px;
                        right: 5%;
                        width: 230px;
                        height: 205px;
                        pointer-events: none;
                        z-index: 10;
                        opacity: 0.88;
                        filter: drop-shadow(0 0 18px rgba(255,80,0,0.7));
                    "></div>

                    {{-- [BELAKANG 2] Inti Panas Berdenyut (Heat Glow Halus) --}}
                    <div style="
                        position: absolute;
                        width: 75%;
                        height: 65%;
                        border-radius: 50%;
                        background: radial-gradient(circle at 50% 60%, rgba(255, 220, 0, 0.6) 0%, rgba(255, 100, 0, 0.35) 40%, rgba(255, 30, 0, 0.15) 65%, transparent 80%);
                        filter: blur(28px);
                        pointer-events: none;
                        animation: fireHeartbeat 2.6s ease-in-out infinite;
                    "></div>

                    {{-- [TENGAH] FOTO PRODUK BERSIH TRANSPARAN ASLI (CAP SWAN POUCH, SACHET, & AIDA) --}}
                    <img class="hero-product-img" src="{{ asset('images/hero-products-clean.png') }}" 
                         alt="Cap SWAN Ekstra Pedas & AIDA Cabe Bubuk" 
                         style="
                            max-width: none;
                            width: 650px;
                            height: auto;
                            display: block;
                            position: relative;
                            z-index: 25;
                            filter: drop-shadow(0 25px 35px rgba(0,0,0,0.55)) drop-shadow(0 0 25px rgba(255,140,0,0.35));
                            transition: transform .3s ease;
                         "
                         onmouseover="this.style.transform='scale(1.02)'"
                         onmouseout="this.style.transform='scale(1)'">

                    {{-- ================= [DEPAN] LOTTIE FLAMES HALUS DI DEPAN BAWAH (HANYA MENJILAT DASAR PRODUK) ================= --}}
                    <div id="lottie-fire-front" style="
                        position: absolute;
                        bottom: -15px;
                        left: 50%;
                        transform: translateX(-50%);
                        width: 480px;
                        height: 60px;
                        pointer-events: none;
                        z-index: 30;
                        overflow: hidden;
                        opacity: 0.82;
                        mix-blend-mode: screen;
                        filter: drop-shadow(0 0 15px rgba(255,120,0,0.8));
                    ">
                        <div id="lottie-fire-front-inner" style="
                            width: 480px;
                            height: 280px;
                            position: absolute;
                            bottom: -190px;
                            left: 0;
                        "></div>
                    </div>

                    {{-- Cabe Merah Segar Asli (Pilihan User) di Sela-Sela Api Depan Bawah --}}
                    <div style="
                        position: absolute;
                        bottom: -15px;
                        left: 10%;
                        z-index: 42;
                        animation: chiliFloatNatural3 5s ease-in-out infinite;
                        pointer-events: none;
                    ">
                        <img src="{{ asset('images/chili-clean.png') }}" 
                             alt="Cabe Segar Asli" 
                             style="width:105px;height:auto;filter:drop-shadow(0 10px 18px rgba(0,0,0,0.55));transform:rotate(-20deg);">
                    </div>

                    <div style="
                        position: absolute;
                        bottom: -5px;
                        right: 12%;
                        z-index: 42;
                        animation: chiliFloatNatural1 5.4s ease-in-out infinite 0.6s;
                        pointer-events: none;
                    ">
                        <img src="{{ asset('images/chili-clean.png') }}" 
                             alt="Cabe Segar Asli" 
                             style="width:95px;height:auto;filter:drop-shadow(0 10px 18px rgba(0,0,0,0.55));transform:rotate(30deg) scaleX(-1);">
                    </div>

                    {{-- [DEPAN 4] Dudukan Bara Api Bawah Paling Depan (Glow Bed) --}}
                    <div style="
                        position: absolute;
                        bottom: -25px;
                        width: 86%;
                        height: 95px;
                        border-radius: 50%;
                        background: radial-gradient(ellipse at center, rgba(255, 230, 0, 0.75) 0%, rgba(255, 80, 0, 0.55) 45%, transparent 75%);
                        filter: blur(14px);
                        pointer-events: none;
                        z-index: 39;
                        animation: fireGlowPulse 2.2s ease-in-out infinite;
                    "></div>
                </div>

            </div>

        </div>
    </div>
</section>

{{-- ============================================================
     CATEGORY SLIDER SECTION
     Pill Tab "MENUS" di atas tengah, panah navigasi kiri-kanan
     ============================================================ --}}
<section id="menu-section" style="position:relative;z-index:30;margin-top:-32px;">
    <div class="menu-section-inner" style="max-width:1280px;margin:0 auto;padding:0 48px;">
        <div class="menu-card-wrap" style="
            background: white;
            border-radius: 22px;
            box-shadow: 0 12px 35px rgba(0,0,0,0.08);
            border: 1px solid #f3ece5;
            padding: 22px 50px;
            position: relative;
        ">
            {{-- Pill "MENUS" kuning di tengah atas (persis referensi KFC) --}}
            <div style="position:absolute;top:-16px;left:50%;transform:translateX(-50%);">
                <span style="
                    display: inline-block;
                    background: #f59e0b;
                    color: #1a1a1a;
                    font-family: 'Plus Jakarta Sans', sans-serif;
                    font-weight: 800;
                    font-size: 11px;
                    text-transform: uppercase;
                    letter-spacing: .12em;
                    padding: 5px 24px;
                    border-radius: 999px;
                    box-shadow: 0 4px 14px rgba(245,158,11,0.35);
                    white-space: nowrap;
                ">MENUS</span>
            </div>

            {{-- Slider Container dengan Tombol Panah --}}
            <div style="position:relative;margin-top:6px;">

                {{-- Panah Kiri --}}
                <button class="swiper-btn-prev" style="
                    position:absolute;left:-34px;top:50%;transform:translateY(-50%);z-index:10;
                    width:34px;height:34px;border-radius:50%;background:#f5f5f5;border:none;cursor:pointer;
                    display:flex;align-items:center;justify-content:center;
                    box-shadow:0 2px 8px rgba(0,0,0,0.08);
                    transition:background .2s, transform .2s;
                " onmouseover="this.style.background='#ebebeb';this.style.transform='translateY(-50%) scale(1.08)'" 
                   onmouseout="this.style.background='#f5f5f5';this.style.transform='translateY(-50%)'">
                    <svg style="width:14px;height:14px;" fill="none" stroke="#444" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                </button>

                {{-- Swiper Menu Produk PacificV4 --}}
                <div class="swiper menu-swiper" style="padding:10px 0;">
                    <div class="swiper-wrapper" style="align-items:flex-end;">
                        @foreach($products as $index => $prod)
                        <div class="swiper-slide product-menu-slide" 
                             data-code="{{ $prod['kode_produk'] }}"
                             data-name="{{ $prod['nama_produk'] }}"
                             data-brand="{{ $prod['kategori'] }}"
                             style="width:auto !important;text-align:center;cursor:pointer;padding:0 14px;">
                            <div class="slide-inner-box" style="display:flex;flex-direction:column;align-items:center;gap:8px;">
                                <div class="product-thumb-circle" style="
                                    width: 72px; height: 72px;
                                    border-radius: 50%;
                                    overflow: hidden;
                                    background: linear-gradient(135deg, #fff9f6 0%, #fff0eb 100%);
                                    display: flex; align-items: center; justify-content: center;
                                    box-shadow: 0 4px 12px rgba(0,0,0,0.06);
                                    border: 1px solid #fee2e2;
                                    transition: all .25s ease;
                                    position: relative;
                                    {{ $index === 0 ? 'outline: 3px solid #e4001c; outline-offset: 3px;' : '' }}
                                " onmouseover="this.style.transform='scale(1.08)'" onmouseout="this.style.transform='scale(1)'">
                                    <img src="{{ !empty($prod['foto_url']) ? $prod['foto_url'] : asset('images/products/' . ($prod['image'] ?? 'swan-pouch.png')) }}" 
                                         alt="{{ $prod['nama_produk'] }}" 
                                         style="max-height: 54px; max-width: 54px; object-fit: contain; filter: drop-shadow(0 3px 5px rgba(0,0,0,0.18));">
                                </div>
                                <div style="display:flex;flex-direction:column;align-items:center;gap:2px;">
                                    <span class="product-menu-title" style="
                                        font-size: 11px;
                                        font-weight: 800;
                                        text-transform: uppercase;
                                        letter-spacing: .05em;
                                        {{ $index === 0 ? 'color:#e4001c;border-bottom:2.5px solid #e4001c;padding-bottom:2px;' : 'color:#4b5563;' }}
                                        display: block;
                                        white-space: nowrap;
                                        transition: color .2s;
                                    ">{{ $prod['short_name'] ?? $prod['nama_produk'] }}</span>
                                    <span style="
                                        font-size: 9px;
                                        font-weight: 600;
                                        color: #9ca3af;
                                        text-transform: uppercase;
                                        letter-spacing: .04em;
                                    ">{{ $prod['isi_dus'] ?? $prod['type'] }}</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Panah Kanan --}}
                <button class="swiper-btn-next" style="
                    position:absolute;right:-34px;top:50%;transform:translateY(-50%);z-index:10;
                    width:34px;height:34px;border-radius:50%;background:#f5f5f5;border:none;cursor:pointer;
                    display:flex;align-items:center;justify-content:center;
                    box-shadow:0 2px 8px rgba(0,0,0,0.08);
                    transition:background .2s, transform .2s;
                " onmouseover="this.style.background='#ebebeb';this.style.transform='translateY(-50%) scale(1.08)'" 
                   onmouseout="this.style.background='#f5f5f5';this.style.transform='translateY(-50%)'">
                    <svg style="width:14px;height:14px;" fill="none" stroke="#444" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </button>

            </div>
        </div>
    </div>
</section>

{{-- ============================================================
     SECTION KEUNGGULAN PRODUK & BRAND AMBASSADOR (CHEF WITA)
     Pilihan Para MasterChef Kuliner & Resep Legendaris Sejak 1968
     ============================================================ --}}
<section id="keunggulan-section" style="
    background: linear-gradient(180deg, #ffffff 0%, #fff6f2 40%, #fff0ea 100%);
    padding: 95px 0 100px;
    position: relative;
    overflow: hidden;
">
    {{-- Background Accent Glows & Fast-Food Energy Rings --}}
    <div style="position:absolute;top:-120px;right:-120px;width:580px;height:580px;border-radius:50%;background:radial-gradient(circle, rgba(251,191,36,0.15) 0%, transparent 70%);pointer-events:none;"></div>
    <div style="position:absolute;bottom:-140px;left:-120px;width:620px;height:620px;border-radius:50%;background:radial-gradient(circle, rgba(228,0,28,0.09) 0%, transparent 70%);pointer-events:none;"></div>

    <div style="max-width: 1280px; margin: 0 auto; padding: 0 48px; position: relative; z-index: 10;">
        
        {{-- Section Top Badge & Headline --}}
        <div style="text-align: center; max-width: 820px; margin: 0 auto 55px; font-family: 'Plus Jakarta Sans', sans-serif;">
            <div style="display: inline-flex; align-items: center; gap: 8px; background: #fff1f2; border: 1.5px solid #ffe4e6; padding: 7px 22px; border-radius: 999px; margin-bottom: 16px; box-shadow: 0 2px 8px rgba(228,0,28,0.06);">
                <i class="ti ti-chef-hat" style="font-size: 16px; color: #e4001c; line-height: 1;"></i>
                <span style="font-size: 11px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; color: #e4001c;">
                    Pilihan Utama Master Kuliner &amp; Keluarga Indonesia
                </span>
            </div>
            
            <h2 style="font-size: clamp(28px, 3.4vw, 42px); font-weight: 800; color: #111827; line-height: 1.22; letter-spacing: -0.025em; margin: 0 0 16px;">
                Pedasnya Juara, <span style="color: #e4001c;">Kualitasnya Nyata</span><br>
                Keunggulan Produk CV Makmur Permata
            </h2>
            
            <p style="font-size: 15.5px; color: #4b5563; line-height: 1.65; margin: 0; font-weight: 450;">
                Dipercaya oleh jutaan keluarga dan ribuan pelaku usaha kuliner nusantara sejak 1968. 
                Hadirkan sensasi cita rasa pedas gurih alami dengan resep otentik warisan turun-temurun.
            </p>
        </div>

        {{-- 2 Columns Grid: Left (Brand Ambassador) & Right (Keunggulan Cards) --}}
        <div class="ambassador-grid" style="display: grid; grid-template-columns: 1.05fr 1.35fr; gap: 50px; align-items: center; font-family: 'Plus Jakarta Sans', sans-serif;">
            
            {{-- ================= KOLOM KIRI: BRAND AMBASSADOR CHEF WITA ================= --}}
            <div style="position: relative; display: flex; justify-content: center; align-items: center; min-height: 520px;">
                
                {{-- Backdrop Circle Glow Hangat --}}
                <div style="
                    position: absolute;
                    width: 440px;
                    height: 440px;
                    border-radius: 50%;
                    background: radial-gradient(circle, #fde68a 0%, #fed7aa 55%, transparent 75%);
                    filter: blur(8px);
                    z-index: 1;
                "></div>

                {{-- Fast-Food Fast Dynamic Orbit Rings --}}
                <div style="
                    position: absolute;
                    width: 470px;
                    height: 470px;
                    border-radius: 50%;
                    border: 2.5px dashed rgba(245, 158, 11, 0.4);
                    z-index: 2;
                    animation: spinRings 50s linear infinite;
                "></div>

                {{-- Foto Model Chef Wita Cutout --}}
                <div style="position: relative; z-index: 5; text-align: center;">
                    <img src="{{ asset('images/ambassador-wita-smooth.png') }}" 
                         alt="Chef Wita - Brand Ambassador CV Makmur Permata"
                         style="
                            width: 100%;
                            max-width: 430px;
                            height: auto;
                            display: block;
                            filter: drop-shadow(0 20px 32px rgba(0,0,0,0.22));
                            transition: transform .35s ease;
                         "
                         onmouseover="this.style.transform='scale(1.02)'"
                         onmouseout="this.style.transform='scale(1)'">
                </div>

                {{-- Floating Pill Badge 1: Chef Wita MasterChef (Kiri Atas) --}}
                <div style="
                    position: absolute;
                    top: 25px;
                    left: -15px;
                    z-index: 10;
                    background: white;
                    border-radius: 20px;
                    padding: 10px 18px;
                    box-shadow: 0 12px 28px rgba(0,0,0,0.12);
                    border: 1px solid #fee2e2;
                    display: flex;
                    align-items: center;
                    gap: 12px;
                    animation: floatBadge1 3.8s ease-in-out infinite;
                ">
                    <div style="
                        width: 44px; height: 44px;
                        border-radius: 50%;
                        background: linear-gradient(135deg, #e4001c 0%, #990013 100%);
                        display: flex; align-items: center; justify-content: center;
                        box-shadow: 0 4px 12px rgba(228,0,28,0.35);
                    ">
                        <i class="ti ti-chef-hat" style="font-size: 22px; color: white; line-height: 1;"></i>
                    </div>
                    <div>
                        <div style="font-size:16px; font-weight:800; color:#111827; line-height:1.15; letter-spacing:-0.01em;">
                            Chef Wita
                        </div>
                        <div style="font-size:11px; font-weight:700; color:#e4001c; letter-spacing:.02em;">
                            MasterChef Indonesia
                        </div>
                    </div>
                </div>

                {{-- Floating Pill Badge 2: 100% Pedas Alami (Kanan Atas) --}}
                <div style="
                    position: absolute;
                    top: 130px;
                    right: -15px;
                    z-index: 10;
                    background: #111827;
                    color: white;
                    border-radius: 999px;
                    padding: 8px 18px;
                    box-shadow: 0 10px 25px rgba(0,0,0,0.25);
                    display: flex;
                    align-items: center;
                    gap: 8px;
                    animation: floatBadge2 4.2s ease-in-out infinite 0.5s;
                ">
                    <i class="ti ti-flame" style="font-size: 16px; color: #fbbf24; line-height: 1;"></i>
                    <span style="font-size: 11.5px; font-weight: 700; letter-spacing: .04em; color: #fbbf24;">
                        100% Pedas Alami
                    </span>
                </div>

                {{-- Floating Quote Box (Bawah Foto) --}}
                <div style="
                    position: absolute;
                    bottom: -22px;
                    left: 15px;
                    right: 15px;
                    z-index: 10;
                    background: rgba(255, 255, 255, 0.96);
                    backdrop-filter: blur(10px);
                    border-radius: 20px;
                    padding: 16px 22px;
                    box-shadow: 0 14px 35px rgba(0,0,0,0.12);
                    border: 1px solid #fecdd3;
                ">
                    <div style="display:flex;align-items:flex-start;gap:12px;">
                        <i class="ti ti-quote" style="color:#e4001c;font-size:24px;line-height:1;margin-top:2px;"></i>
                        <div style="flex:1;">
                            <p style="font-size: 13px; font-weight: 500; color: #374151; line-height: 1.5; margin: 0 0 6px;">
                                “Rasa pedas Cap SWAN &amp; AIDA itu otentik, aroma cabainya segar dan gurih alami—bikin setiap masakan punya cita rasa khas yang juara!”
                            </p>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span style="font-size: 11.5px; font-weight: 700; color: #e4001c;">
                                    Chef Wita • Brand Ambassador
                                </span>
                                <div style="display:flex;gap:3px;color:#f59e0b;font-size:12px;">
                                    <i class="ti ti-star-filled"></i>
                                    <i class="ti ti-star-filled"></i>
                                    <i class="ti ti-star-filled"></i>
                                    <i class="ti ti-star-filled"></i>
                                    <i class="ti ti-star-filled"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- ================= KOLOM KANAN: 4 KEUNGGULAN PRODUK ================= --}}
            <div style="display: flex; flex-direction: column; gap: 16px;">
                
                {{-- Keunggulan 1: Cabai Murni Pilihan --}}
                <div style="
                    background: white;
                    border-radius: 20px;
                    padding: 22px 24px;
                    box-shadow: 0 4px 18px rgba(0,0,0,0.04);
                    border: 1.5px solid #f3ece5;
                    display: flex;
                    align-items: flex-start;
                    gap: 18px;
                    transition: transform .25s ease, box-shadow .25s ease;
                " onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 12px 28px rgba(228,0,28,0.1)'"
                   onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 18px rgba(0,0,0,0.04)'">
                    <div style="
                        width: 50px; height: 50px; min-width: 50px;
                        border-radius: 14px;
                        background: linear-gradient(135deg, #fee2e2 0%, #fecdd3 100%);
                        display: flex; align-items: center; justify-content: center;
                        box-shadow: 0 4px 12px rgba(228,0,28,0.15);
                    ">
                        <i class="ti ti-flame" style="font-size: 26px; color: #e4001c; line-height: 1;"></i>
                    </div>
                    <div>
                        <div style="display:flex;align-items:center;gap:10px;margin-bottom:5px;">
                            <h3 style="font-size: 17px; font-weight: 800; color: #111827; letter-spacing: -0.015em; margin: 0;">
                                100% Cabai Alami Pilihan Nusantara
                            </h3>
                            <span style="background:#fee2e2;color:#e4001c;font-size:9.5px;font-weight:800;padding:2px 8px;border-radius:999px;">Murni</span>
                        </div>
                        <p style="font-size: 13px; color: #4b5563; line-height: 1.55; margin: 0; font-weight: 450;">
                            Diproduksi langsung dari cabai kering pilihan petani lokal terbaik tanpa tambahan pewarna sintetis maupun pengawet buatan. Menghasilkan warna merah menyala alami dan aroma pedas segar khas rempah Indonesia.
                        </p>
                    </div>
                </div>

                {{-- Keunggulan 2: Resep Legendaris Sejak 1968 --}}
                <div style="
                    background: white;
                    border-radius: 20px;
                    padding: 22px 24px;
                    box-shadow: 0 4px 18px rgba(0,0,0,0.04);
                    border: 1.5px solid #f3ece5;
                    display: flex;
                    align-items: flex-start;
                    gap: 18px;
                    transition: transform .25s ease, box-shadow .25s ease;
                " onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 12px 28px rgba(245,158,11,0.12)'"
                   onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 18px rgba(0,0,0,0.04)'">
                    <div style="
                        width: 50px; height: 50px; min-width: 50px;
                        border-radius: 14px;
                        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
                        display: flex; align-items: center; justify-content: center;
                        box-shadow: 0 4px 12px rgba(245,158,11,0.2);
                    ">
                        <i class="ti ti-award" style="font-size: 26px; color: #b45309; line-height: 1;"></i>
                    </div>
                    <div>
                        <div style="display:flex;align-items:center;gap:10px;margin-bottom:5px;">
                            <h3 style="font-size: 17px; font-weight: 800; color: #111827; letter-spacing: -0.015em; margin: 0;">
                                Resep Legendaris Lebih dari 50 Tahun
                            </h3>
                            <span style="background:#fef3c7;color:#b45309;font-size:9.5px;font-weight:800;padding:2px 8px;border-radius:999px;">Sejak 1968</span>
                        </div>
                        <p style="font-size: 13px; color: #4b5563; line-height: 1.55; margin: 0; font-weight: 450;">
                            Warisan racikan bumbu otentik turun-temurun dari Tasikmalaya yang telah membumbui jutaan hidangan kuliner favorit keluarga dan UMKM nusantara. Konsistensi gurih dan pedasnya teruji sepanjang masa.
                        </p>
                    </div>
                </div>

                {{-- Keunggulan 3: Sertifikasi BPOM & 100% Halal --}}
                <div style="
                    background: white;
                    border-radius: 20px;
                    padding: 22px 24px;
                    box-shadow: 0 4px 18px rgba(0,0,0,0.04);
                    border: 1.5px solid #f3ece5;
                    display: flex;
                    align-items: flex-start;
                    gap: 18px;
                    transition: transform .25s ease, box-shadow .25s ease;
                " onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 12px 28px rgba(16,185,129,0.1)'"
                   onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 18px rgba(0,0,0,0.04)'">
                    <div style="
                        width: 50px; height: 50px; min-width: 50px;
                        border-radius: 14px;
                        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
                        display: flex; align-items: center; justify-content: center;
                        box-shadow: 0 4px 12px rgba(16,185,129,0.2);
                    ">
                        <i class="ti ti-shield-check" style="font-size: 26px; color: #047857; line-height: 1;"></i>
                    </div>
                    <div>
                        <div style="display:flex;align-items:center;gap:10px;margin-bottom:5px;">
                            <h3 style="font-size: 17px; font-weight: 800; color: #111827; letter-spacing: -0.015em; margin: 0;">
                                Higienis, Terverifikasi BPOM &amp; Halal MUI
                            </h3>
                            <span style="background:#d1fae5;color:#047857;font-size:9.5px;font-weight:800;padding:2px 8px;border-radius:999px;">Resmi BPOM</span>
                        </div>
                        <p style="font-size: 13px; color: #4b5563; line-height: 1.55; margin: 0; font-weight: 450;">
                            Diproduksi secara higienis dengan standar CPPOB industri modern yang ketat. Seluruh produk terdaftar resmi di BPOM RI dan mengantongi sertifikasi Halal MUI untuk kepastian mutu dan rasa aman bagi keluarga.
                        </p>
                    </div>
                </div>

                {{-- Keunggulan 4: Isi Lebih Banyak & Ekonomis --}}
                <div style="
                    background: white;
                    border-radius: 20px;
                    padding: 22px 24px;
                    box-shadow: 0 4px 18px rgba(0,0,0,0.04);
                    border: 1.5px solid #f3ece5;
                    display: flex;
                    align-items: flex-start;
                    gap: 18px;
                    transition: transform .25s ease, box-shadow .25s ease;
                " onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 12px 28px rgba(126,34,206,0.1)'"
                   onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 18px rgba(0,0,0,0.04)'">
                    <div style="
                        width: 50px; height: 50px; min-width: 50px;
                        border-radius: 14px;
                        background: linear-gradient(135deg, #f3e8ff 0%, #e9d5ff 100%);
                        display: flex; align-items: center; justify-content: center;
                        box-shadow: 0 4px 12px rgba(126,34,206,0.15);
                    ">
                        <i class="ti ti-package" style="font-size: 26px; color: #7e22ce; line-height: 1;"></i>
                    </div>
                    <div>
                        <div style="display:flex;align-items:center;gap:10px;margin-bottom:5px;">
                            <h3 style="font-size: 17px; font-weight: 800; color: #111827; letter-spacing: -0.015em; margin: 0;">
                                Isi Lebih Banyak, Harga Paling Hemat
                            </h3>
                            <span style="background:#f3e8ff;color:#7e22ce;font-size:9.5px;font-weight:800;padding:2px 8px;border-radius:999px;">Ekonomis</span>
                        </div>
                        <p style="font-size: 13px; color: #4b5563; line-height: 1.55; margin: 0; font-weight: 450;">
                            Komitmen nyata CV Makmur Permata: kemasan ekstra isi lebih banyak dengan harga yang tetap ramah di kantong. Solusi paling hemat untuk hidangan dapur rumah tangga hingga marjin untung maksimal bagi pedagang kuliner.
                        </p>
                    </div>
                </div>

            </div>

        </div>

        {{-- Bottom Counter / Trust Metrics Strip (Fast Food Style) --}}
        <div class="ambassador-metrics" style="
            margin-top: 55px;
            background: linear-gradient(135deg, #e4001c 0%, #b90017 100%);
            border-radius: 22px;
            padding: 28px 40px;
            color: white;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            box-shadow: 0 16px 36px rgba(228,0,28,0.22);
            text-align: center;
            border: 1px solid rgba(255,255,255,0.18);
        ">
            <div>
                <div style="font-size: 34px; font-weight: 800; letter-spacing: -0.02em; color: #fbbf24; line-height: 1;">1968</div>
                <div style="font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: .06em; margin-top: 6px; opacity: .95;">Tahun Berdiri</div>
                <div style="font-size: 11px; opacity: .75; margin-top: 2px;">> 50 Tahun Pengalaman</div>
            </div>
            <div>
                <div style="font-size: 34px; font-weight: 800; letter-spacing: -0.02em; color: white; line-height: 1;">100%</div>
                <div style="font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: .06em; margin-top: 6px; opacity: .95;">Cabai Asli Murni</div>
                <div style="font-size: 11px; opacity: .75; margin-top: 2px;">Tanpa Pewarna Sintetis</div>
            </div>
            <div>
                <div style="font-size: 34px; font-weight: 800; letter-spacing: -0.02em; color: #fbbf24; line-height: 1;">10.000+</div>
                <div style="font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: .06em; margin-top: 6px; opacity: .95;">Mitra &amp; Agen Kuliner</div>
                <div style="font-size: 11px; opacity: .75; margin-top: 2px;">Tersebar di Nusantara</div>
            </div>
            <div>
                <div style="font-size: 34px; font-weight: 800; letter-spacing: -0.02em; color: white; line-height: 1;">BPOM &amp; HALAL</div>
                <div style="font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: .06em; margin-top: 6px; opacity: .95;">Standar Higienis CPPOB</div>
                <div style="font-size: 11px; opacity: .75; margin-top: 2px;">Aman &amp; Terpercaya</div>
            </div>
        </div>

    </div>
</section>

{{-- ============================================================
     DISTRIBUTION NETWORK & INTERACTIVE BRANCH MAPS SECTION
     Desain Elegan, Bersih, Modern & Responsif ala Brand Premium
     ============================================================ --}}
@php
    $branchesList = !empty($branches) ? $branches : (new \App\Services\PacificV4Service())->getFallbackCabang();
@endphp

<!-- Leaflet.js Interactive Map Assets -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
<style>
    /* Styling Peta & Marker Cabang Pacific */
    .branch-pin-marker {
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }
    .branch-pin-bubble {
        width: 36px;
        height: 36px;
        border-radius: 50% 50% 50% 0;
        background: linear-gradient(135deg, #e4001c 0%, #b90017 100%);
        transform: rotate(-45deg);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 14px rgba(228, 0, 28, 0.4);
        border: 2px solid white;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
    }
    .branch-pin-bubble.is-pusat {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-color: #fbbf24;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.4);
    }
    .branch-pin-bubble:hover, .branch-pin-bubble.is-active {
        transform: rotate(-45deg) scale(1.18);
        box-shadow: 0 8px 22px rgba(228, 0, 28, 0.55);
        z-index: 999;
    }
    .branch-pin-icon {
        transform: rotate(45deg);
        color: white;
        font-size: 15px;
        line-height: 1;
    }
    .branch-pin-pulse {
        position: absolute;
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: rgba(228, 0, 28, 0.25);
        top: -3px;
        left: -3px;
        animation: pinHalo 2.2s ease-out infinite;
        pointer-events: none;
    }
    .branch-pin-bubble.is-pusat + .branch-pin-pulse {
        background: rgba(251, 191, 36, 0.3);
    }
    @keyframes pinHalo {
        0% { transform: scale(0.7); opacity: 1; }
        100% { transform: scale(1.6); opacity: 0; }
    }

    /* Soft Tile Filter for Map Elegance */
    #pacific-branches-map .leaflet-tile-pane {
        filter: saturate(0.88) contrast(1.02) brightness(1.01);
    }

    /* Custom Leaflet Popup */
    .leaflet-popup-content-wrapper {
        border-radius: 18px !important;
        box-shadow: 0 16px 36px rgba(0, 0, 0, 0.14) !important;
        border: 1px solid #f1f5f9 !important;
        padding: 2px !important;
    }
    .leaflet-popup-content {
        margin: 12px 14px !important;
        font-family: 'Plus Jakarta Sans', sans-serif !important;
        line-height: 1.45 !important;
    }
    .leaflet-popup-tip {
        background: white !important;
        box-shadow: 0 6px 12px rgba(0,0,0,0.08) !important;
    }

    /* Scrollbar Halus untuk List Cabang */
    .branch-scroll-list::-webkit-scrollbar {
        width: 5px;
    }
    .branch-scroll-list::-webkit-scrollbar-track {
        background: #f8fafc;
        border-radius: 10px;
    }
    .branch-scroll-list::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }
    .branch-scroll-list::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    /* ===== BRANCH CARD REFINED (CLEAN & LUXURY DIRECTORY STYLE) ===== */
    .branch-card-item {
        background: #ffffff;
        border: 1.5px solid #edf2f7;
        border-radius: 16px;
        padding: 13px 15px;
        cursor: pointer;
        transition: all 0.22s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }
    .branch-card-item:hover {
        background: #fafafa;
        border-color: #cbd5e1;
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.04);
    }
    .branch-card-item.is-selected {
        background: #fffafa;
        border-color: #fca5a5;
        border-left: 4.5px solid #e4001c;
        box-shadow: 0 8px 22px rgba(228, 0, 28, 0.09);
        transform: translateY(-1px);
    }
    .branch-card-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
    }
    .branch-title-wrap {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        flex: 1;
        min-width: 0;
    }
    .branch-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        margin-top: 5px;
        flex-shrink: 0;
        transition: all 0.2s ease;
    }
    .dot-cabang {
        background: #e4001c;
        box-shadow: 0 0 0 3px rgba(228, 0, 28, 0.15);
    }
    .dot-pusat {
        background: #d97706;
        box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.18);
    }
    .branch-card-item.is-selected .dot-cabang {
        box-shadow: 0 0 0 4.5px rgba(228, 0, 28, 0.22);
    }
    .branch-name {
        font-size: 13.5px;
        font-weight: 750;
        color: #0f172a;
        line-height: 1.25;
        margin: 0;
        letter-spacing: -0.01em;
        transition: color 0.15s ease;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .branch-card-item.is-selected .branch-name {
        color: #e4001c;
    }
    .branch-meta {
        font-size: 11px;
        font-weight: 550;
        color: #64748b;
        margin-top: 3px;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .branch-meta-bullet {
        color: #cbd5e1;
        font-size: 10px;
    }
    .branch-status-text {
        color: #059669;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
    }
    .branch-badge {
        font-size: 9.5px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 999px;
        letter-spacing: 0.02em;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .badge-cabang {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
    }
    .badge-pusat {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }
    .branch-address-wrap {
        display: flex;
        align-items: flex-start;
        gap: 7px;
        margin: 8px 0 10px;
        padding-left: 20px;
    }
    .branch-pin-icon-sm {
        color: #94a3b8;
        font-size: 13px;
        margin-top: 2px;
        flex-shrink: 0;
    }
    .branch-address-text {
        font-size: 11.5px;
        color: #64748b;
        line-height: 1.5;
        margin: 0;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .branch-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 9px;
        border-top: 1px dashed #e2e8f0;
        padding-left: 20px;
    }
    .branch-card-item.is-selected .branch-card-footer {
        border-top-color: #fecaca;
    }
    .branch-contact {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 11px;
        font-weight: 600;
        color: #475569;
    }
    .branch-contact i {
        color: #059669;
        font-size: 13px;
    }
    .branch-actions {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .branch-btn-wa {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: #ecfdf5;
        color: #059669;
        border: 1px solid #a7f3d0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        text-decoration: none;
        transition: all 0.18s ease;
    }
    .branch-btn-wa:hover {
        background: #059669;
        color: white;
        transform: scale(1.08);
    }
    .branch-btn-direction {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 10.5px;
        font-weight: 700;
        color: #e4001c;
        background: #fff1f2;
        border: 1px solid #fecdd3;
        padding: 3.5px 10px;
        border-radius: 999px;
        text-decoration: none;
        transition: all 0.18s ease;
    }
    .branch-btn-direction:hover {
        background: #e4001c;
        color: white;
        border-color: #e4001c;
        box-shadow: 0 2px 8px rgba(228, 0, 28, 0.25);
        transform: translateY(-1px);
    }

    /* Segmented Tab Button */
    .segment-tab-btn {
        padding: 7px 18px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
        border: none;
        white-space: nowrap;
    }

    @media (max-width: 1024px) {
        .branch-grid-wrap {
            grid-template-columns: 1fr !important;
        }
        .branch-map-container {
            height: 380px !important;
            order: 1;
        }
        .branch-sidebar-container {
            order: 2;
            height: auto !important;
            max-height: 520px;
        }
    }
</style>

<span id="promo-section" style="position:relative;top:-80px;"></span>
<section id="lokasi-section" style="background: linear-gradient(180deg, #fff9f6 0%, #ffffff 40%, #fff9f6 100%); padding: 75px 0 90px; position: relative;"
         x-data="branchLocatorApp()" x-init="init()">
    <div style="max-width: 1280px; margin: 0 auto; padding: 0 32px;">

        {{-- ===== HEADER SECTION ===== --}}
        <div style="text-align: center; max-width: 800px; margin: 0 auto 36px; font-family: 'Plus Jakarta Sans', sans-serif;">
            <div style="display: inline-flex; align-items: center; gap: 8px; background: #fff1f2; border: 1.5px solid #ffe4e6; padding: 6px 18px; border-radius: 999px; margin-bottom: 12px; box-shadow: 0 2px 6px rgba(228,0,28,0.05);">
                <i class="ti ti-map-pin-filled" style="font-size: 14px; color: #e4001c;"></i>
                <span style="font-size: 11px; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; color: #e4001c;">
                    Jaringan Mitra Distribusi Resmi
                </span>
            </div>

            <h2 style="font-size: clamp(26px, 3.2vw, 36px); font-weight: 800; color: #0f172a; line-height: 1.25; letter-spacing: -0.02em; margin: 0 0 12px;">
                Mitra Distribusi Resmi <span style="color: #e4001c;">Di Kota Anda</span>
            </h2>

            <p style="font-size: 14.5px; color: #64748b; line-height: 1.6; margin: 0; font-weight: 450;">
                Didukung oleh jaringan mitra distribusi resmi terpadu di seluruh pulau Jawa untuk memastikan ketersediaan produk <strong>Cap SWAN</strong> &amp; <strong>AIDA</strong> selalu terjaga di setiap wilayah.
            </p>
        </div>

        {{-- ===== FILTER REGIONAL & LIVE SEARCH BAR (ELEGAN & MODERN) ===== --}}
        <div style="background: white; border-radius: 20px; padding: 14px 18px; box-shadow: 0 4px 20px rgba(0,0,0,0.04); border: 1px solid #e2e8f0; margin-bottom: 24px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px;">
            
            {{-- Segmented Filter Tabs --}}
            <div style="display: inline-flex; align-items: center; gap: 4px; background: #f1f5f9; padding: 4px; border-radius: 999px; flex-wrap: wrap;">
                <button type="button" @click="setRegion('all')"
                        :style="activeRegion === 'all' 
                            ? 'background:#e4001c;color:white;box-shadow:0 2px 8px rgba(228,0,28,0.3);' 
                            : 'background:transparent;color:#475569;'"
                        class="segment-tab-btn">
                    <span>Semua Wilayah (<span x-text="branches.length"></span>)</span>
                </button>

                <button type="button" @click="setRegion('Jawa Barat')"
                        :style="activeRegion === 'Jawa Barat' 
                            ? 'background:#e4001c;color:white;box-shadow:0 2px 8px rgba(228,0,28,0.3);' 
                            : 'background:transparent;color:#475569;'"
                        class="segment-tab-btn">
                    Jawa Barat &amp; Banten
                </button>

                <button type="button" @click="setRegion('Jawa Tengah')"
                        :style="activeRegion === 'Jawa Tengah' 
                            ? 'background:#e4001c;color:white;box-shadow:0 2px 8px rgba(228,0,28,0.3);' 
                            : 'background:transparent;color:#475569;'"
                        class="segment-tab-btn">
                    Jawa Tengah &amp; DIY
                </button>

                <button type="button" @click="setRegion('Jawa Timur')"
                        :style="activeRegion === 'Jawa Timur' 
                            ? 'background:#e4001c;color:white;box-shadow:0 2px 8px rgba(228,0,28,0.3);' 
                            : 'background:transparent;color:#475569;'"
                        class="segment-tab-btn">
                    Jawa Timur
                </button>
            </div>

            {{-- Live Search Input --}}
            <div style="position: relative; min-width: 240px; flex-grow: 1; max-width: 340px;">
                <div style="position: absolute; inset-block: 0; left: 14px; display: flex; align-items: center; pointer-events: none; color: #94a3b8;">
                    <i class="ti ti-search" style="font-size: 15px;"></i>
                </div>
                <input type="text" x-model="searchQuery" @input="filterBranches()"
                       placeholder="Cari kota, cabang, atau alamat..."
                       placeholder="Cari nama PT, kota, atau alamat..."
                       style="width: 100%; padding: 8px 14px 8px 38px; border-radius: 999px; border: 1.5px solid #e2e8f0; font-size: 13px; color: #1e293b; outline: none; background: #f8fafc; transition: all .2s;"
                       onfocus="this.style.borderColor='#e4001c';this.style.background='white';this.style.boxShadow='0 0 0 3px rgba(228,0,28,0.1)'"
                       onblur="this.style.borderColor='#e2e8f0';this.style.background='#f8fafc';this.style.boxShadow='none'">
                <button type="button" x-show="searchQuery" @click="searchQuery = ''; filterBranches()"
                        style="position: absolute; inset-block: 0; right: 12px; display: flex; align-items: center; color: #94a3b8; background: none; border: none; cursor: pointer; font-size: 14px;">
                       style="position: absolute; inset-block: 0; right: 12px; display: flex; align-items: center; color: #94a3b8; background: none; border: none; cursor: pointer; font-size: 14px;">
                    <i class="ti ti-x"></i>
                </button>
            </div>

        </div>

        {{-- ===== MAIN GRID: INTERACTIVE MAP & BRANCH LIST ===== --}}
        <div class="branch-grid-wrap" style="display: grid; grid-template-columns: 0.9fr 1.35fr; gap: 24px; align-items: stretch;">

            {{-- ---- SISI KIRI: LIST KARTU CABANG (SCROLLABLE & ELEGANT) ---- --}}
            {{-- ---- SISI KIRI: LIST KARTU MITRA (SCROLLABLE & ELEGANT) ---- --}}
            <div class="branch-sidebar-container" style="background: white; border-radius: 22px; padding: 18px 18px 16px; box-shadow: 0 4px 24px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; display: flex; flex-direction: column; height: 580px;">
                
                {{-- Header List & Counter --}}
                <div style="display: flex; align-items: center; justify-content: space-between; padding-bottom: 12px; border-bottom: 1px solid #f1f5f9; margin-bottom: 12px;">
                    <div style="display: flex; align-items: center; gap: 9px;">
                        <div style="width: 32px; height: 32px; border-radius: 10px; background: #fff1f2; color: #e4001c; display: flex; align-items: center; justify-content: center; font-size: 15px;">
                            <i class="ti ti-building-warehouse"></i>
                        </div>
                        <div>
                            <div style="font-size: 13.5px; font-weight: 800; color: #0f172a; line-height: 1.2;">Daftar Mitra Distribusi</div>
                            <div style="font-size: 11px; color: #64748b; margin-top: 2px;">
                                Menampilkan <strong style="color: #e4001c;" x-text="filteredBranches.length"></strong> mitra distribusi aktif
                            </div>
                        </div>
                    </div>
                    <button type="button" @click="resetMap()" 
                            style="font-size: 11px; font-weight: 700; color: #64748b; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 999px; padding: 5px 12px; cursor: pointer; transition: all .2s; display: inline-flex; align-items: center; gap: 5px;"
                            onmouseover="this.style.color='#e4001c';this.style.borderColor='#fecaca';this.style.background='#fff1f2'" 
                            onmouseout="this.style.color='#64748b';this.style.borderColor='#e2e8f0';this.style.background='#f8fafc'">
                        <i class="ti ti-refresh"></i>
                        <span>Reset Peta</span>
                    </button>
                </div>

                {{-- Scrollable Cards List (Clean, Modern Directory Style) --}}
                <div class="branch-scroll-list" style="overflow-y: auto; flex: 1; padding-right: 6px; display: flex; flex-direction: column; gap: 10px;">
                    
                    <template x-for="branch in filteredBranches" :key="branch.kode_cabang">
                        <div class="branch-card-item"
                             :id="'card-' + branch.kode_cabang"
                             @click="selectBranch(branch)"
                             :class="{ 'is-selected': selectedBranch && selectedBranch.kode_cabang === branch.kode_cabang }">
                            
                            {{-- Header Kartu: Status Dot + Nama PT Mitra + Badge --}}
                            <div class="branch-card-header">
                                <div class="branch-title-wrap">
                                    <span class="branch-dot" :class="branch.kode_cabang === 'PST' ? 'dot-pusat' : 'dot-cabang'"></span>
                                    <div style="min-width: 0; flex: 1;">
                                        <h4 class="branch-name" x-text="getBranchTitle(branch)" :title="getBranchTitle(branch)"></h4>
                                        <div class="branch-meta">
                                            <span x-text="branch.kota ? (branch.kota + ' • ' + (branch.wilayah || 'Jawa')) : (branch.wilayah || 'Jawa Barat')"></span>
                                            <span class="branch-meta-bullet">•</span>
                                            <span class="branch-status-text">
                                                <span style="display: inline-block; width: 6px; height: 6px; border-radius: 50%; background: #10b981; margin-right: 3px;"></span>Distribusi Aktif
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <span class="branch-badge"
                                      :class="branch.kode_cabang === 'PST' ? 'badge-pusat' : 'badge-cabang'"
                                      x-text="branch.kode_cabang === 'PST' ? '★ Kantor Pusat' : 'Mitra Distribusi'"></span>
                            </div>

                            {{-- Alamat (2 Baris Rapi, Overflow Ellipsis) --}}
                            <div class="branch-address-wrap">
                                <i class="ti ti-map-pin branch-pin-icon-sm"></i>
                                <p class="branch-address-text" x-text="branch.alamat_cabang" :title="branch.alamat_cabang"></p>
                            </div>

                            {{-- Footer: Nomor Telepon & Tombol Aksi Terpadu --}}
                            <div class="branch-card-footer">
                                <div class="branch-contact">
                                    <i class="ti ti-phone-call"></i>
                                    <span x-text="formatPhone(branch.telepon_cabang)"></span>
                                </div>

                                <div class="branch-actions">
                                    {{-- Quick WhatsApp --}}
                                    <a :href="'https://wa.me/' + (branch.wa_cabang || '6281288990011') + '?text=Halo%20Pacific,%20saya%20ingin%20info%20mitra%20' + encodeURIComponent(getBranchTitle(branch))"
                                       target="_blank"
                                       @click.stop
                                       class="branch-btn-wa"
                                       title="Chat WhatsApp">
                                        <i class="ti ti-brand-whatsapp"></i>
                                    </a>

                                    {{-- Direction to Google Maps --}}
                                    <a :href="'https://www.google.com/maps/dir/?api=1&destination=' + branch.lat + ',' + branch.lng"
                                       target="_blank"
                                       @click.stop
                                       class="branch-btn-direction"
                                       title="Buka Rute Google Maps">
                                        <i class="ti ti-location-filled"></i>
                                        <span>Rute</span>
                                        <i class="ti ti-arrow-up-right" style="font-size: 10px; opacity: .8;"></i>
                                    </a>
                                </div>
                            </div>

                        </div>
                    </template>

                    {{-- Empty State jika pencarian tidak ditemukan --}}
                    <div x-show="filteredBranches.length === 0" style="text-align: center; padding: 40px 20px; color: #94a3b8;">
                        <i class="ti ti-map-pin-off" style="font-size: 34px; color: #cbd5e1; display: block; margin-bottom: 8px;"></i>
                        <div style="font-size: 13.5px; font-weight: 700; color: #64748b;">Mitra Distribusi Tidak Ditemukan</div>
                        <p style="font-size: 11.5px; margin-top: 4px;">Coba gunakan kata kunci nama PT, kota lain, atau reset filter regional.</p>
                        <button type="button" @click="resetSearch()" style="margin-top: 10px; font-size: 11px; font-weight: 700; color: #e4001c; background: #fee2e2; border: none; border-radius: 999px; padding: 5px 14px; cursor: pointer;">
                            Tampilkan Semua Mitra
                        </button>
                    </div>

                </div>

            </div>

            {{-- ---- SISI KANAN: INTERACTIVE LEAFLET MAP ---- --}}
            <div class="branch-map-container" style="position: relative; border-radius: 22px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; height: 580px; background: #f8fafc;">
                
                {{-- Leaflet Map Canvas --}}
                <div id="pacific-branches-map" style="width: 100%; height: 100%; z-index: 1;"></div>

                {{-- Floating Map Legend (Kiri Bawah Peta - Glassmorphism) --}}
                <div style="position: absolute; bottom: 16px; left: 16px; z-index: 10; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(8px); border-radius: 999px; padding: 8px 16px; box-shadow: 0 4px 16px rgba(0,0,0,0.1); border: 1px solid rgba(255,255,255,0.8); display: flex; align-items: center; gap: 14px; pointer-events: auto;">
                    <div style="display: flex; align-items: center; gap: 6px; font-size: 11px; font-weight: 700; color: #1e293b;">
                        <span style="display: inline-block; width: 11px; height: 11px; border-radius: 50%; background: #0f172a; border: 2px solid #fbbf24;"></span>
                        <span>Kantor Pusat</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 6px; font-size: 11px; font-weight: 700; color: #1e293b;">
                        <span style="display: inline-block; width: 11px; height: 11px; border-radius: 50%; background: #e4001c;"></span>
                        <span>Mitra Distribusi</span>
                    </div>
                </div>

            </div>

        </div>

        {{-- ===== QUICK TRUST METRICS STRIP (4 HIGHLIGHT ELEGAN) ===== --}}
        <div style="margin-top: 32px; display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 16px;">
            <div style="background: white; border-radius: 16px; padding: 16px 20px; border: 1px solid #e2e8f0; box-shadow: 0 2px 8px rgba(0,0,0,0.02); display: flex; align-items: center; gap: 12px;">
                <div style="width: 40px; height: 40px; border-radius: 10px; background: #fee2e2; color: #e4001c; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0;">
                    <i class="ti ti-building-warehouse"></i>
                </div>
                <div>
                    <div style="font-size: 13.5px; font-weight: 800; color: #0f172a;">16+ Mitra Distribusi &amp; Hub</div>
                    <div style="font-size: 11px; color: #64748b;">Tersebar dari Banten hingga Jawa Timur</div>
                </div>
            </div>

            <div style="background: white; border-radius: 16px; padding: 16px 20px; border: 1px solid #e2e8f0; box-shadow: 0 2px 8px rgba(0,0,0,0.02); display: flex; align-items: center; gap: 12px;">
                <div style="width: 40px; height: 40px; border-radius: 10px; background: #fef3c7; color: #d97706; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0;">
                    <i class="ti ti-truck-delivery"></i>
                </div>
                <div>
                    <div style="font-size: 13.5px; font-weight: 800; color: #0f172a;">Pengiriman Cepat Terjadwal</div>
                    <div style="font-size: 11px; color: #64748b;">Armada logistik distribusi terpadu</div>
                </div>
            </div>

            <div style="background: white; border-radius: 16px; padding: 16px 20px; border: 1px solid #e2e8f0; box-shadow: 0 2px 8px rgba(0,0,0,0.02); display: flex; align-items: center; gap: 12px;">
                <div style="width: 40px; height: 40px; border-radius: 10px; background: #ecfdf5; color: #059669; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0;">
                    <i class="ti ti-shield-check"></i>
                </div>
                <div>
                    <div style="font-size: 13.5px; font-weight: 800; color: #0f172a;">Jaminan Pasokan Resmi</div>
                    <div style="font-size: 11px; color: #64748b;">Produk asli langsung dari pabrik pusat</div>
                </div>
            </div>

            <div style="background: white; border-radius: 16px; padding: 16px 20px; border: 1px solid #e2e8f0; box-shadow: 0 2px 8px rgba(0,0,0,0.02); display: flex; align-items: center; gap: 12px;">
                <div style="width: 40px; height: 40px; border-radius: 10px; background: #f3e8ff; color: #7e22ce; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0;">
                    <i class="ti ti-headset"></i>
                </div>
                <div>
                    <div style="font-size: 13.5px; font-weight: 800; color: #0f172a;">Pusat Kemitraan &amp; Agen</div>
                    <div style="font-size: 11px; color: #64748b;">Hubungi WhatsApp 0812-8899-0011</div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Leaflet.js Library & Interactive Branch Script -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
    function branchLocatorApp() {
        return {
            branches: @json($branchesList),
            filteredBranches: [],
            activeRegion: 'all',
            searchQuery: '',
            selectedBranch: null,
            map: null,
            markersLayer: null,
            markersMap: {},

            init() {
                this.filteredBranches = this.branches;
                this.$nextTick(() => {
                    this.initLeafletMap();
                });
            },

            getBranchTitle(branch) {
                if (!branch) return '';
                if (branch.nama_pt && branch.nama_pt.trim() !== '') {
                    return branch.nama_pt.trim();
                }
                if (branch.kode_cabang === 'PST') {
                    return 'Kantor Pusat & Pabrik';
                    return 'PT Makmur Permata';
                }
                let name = branch.nama_cabang || branch.kota || '';
                name = name.trim();
                let cleanName = name.replace(/^cabang\s+/i, '');
                cleanName = cleanName.toLowerCase().replace(/\b\w/g, l => l.toUpperCase());
                return 'Cabang ' + cleanName;
                return name.trim();
            },

            formatPhone(val) {
                if (!val || val === '0' || val === '00' || val.trim().length < 5) {
                    return '0812-8899-0011 (Hotline)';
                }
                return val;
            },

            initLeafletMap() {
                const mapEl = document.getElementById('pacific-branches-map');
                if (!mapEl) return;

                // Titik tengah pulau Jawa (koordinat default)
                const defaultCenter = [-7.15, 109.85];
                const defaultZoom = 7;

                this.map = L.map('pacific-branches-map', {
                    center: defaultCenter,
                    zoom: defaultZoom,
                    minZoom: 6,
                    maxZoom: 18,
                    scrollWheelZoom: false, // Aman: tidak mengganggu scroll halaman
                    attributionControl: false
                });

                // Basemap OpenStreetMap Resmi (100% Gratis, Open-Source & Tanpa API Key Apapun)
                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                }).addTo(this.map);

                this.markersLayer = L.layerGroup().addTo(this.map);
                this.renderMarkers();
            },

            renderMarkers() {
                if (!this.map || !this.markersLayer) return;
                this.markersLayer.clearLayers();
                this.markersMap = {};

                const bounds = [];

                this.filteredBranches.forEach(branch => {
                    if (!branch.lat || !branch.lng) return;

                    const isPusat = branch.kode_cabang === 'PST';
                    const title = this.getBranchTitle(branch);
                    const iconHtml = `
                        <div class="branch-pin-marker">
                            <div class="branch-pin-pulse"></div>
                            <div class="branch-pin-bubble ${isPusat ? 'is-pusat' : ''}" id="pin-${branch.kode_cabang}">
                                <i class="ti ${isPusat ? 'ti-star-filled' : 'ti-building'} branch-pin-icon"></i>
                            </div>
                        </div>
                    `;

                    const customIcon = L.divIcon({
                        className: 'pacific-custom-marker',
                        html: iconHtml,
                        iconSize: [36, 36],
                        iconAnchor: [18, 36],
                        popupAnchor: [0, -34]
                    });

                    const marker = L.marker([branch.lat, branch.lng], { icon: customIcon });

                    const displayTelp = this.formatPhone(branch.telepon_cabang);
                    const waNumber = branch.wa_cabang || '6281288990011';

                    // Popup Content yang Rapi, Bersih & Elegan
                    const popupHtml = `
                        <div style="font-family:'Plus Jakarta Sans',sans-serif;min-width:240px;max-width:280px;padding:2px;">
                            <div style="display:flex;align-items:center;justify-content:space-between;gap:6px;margin-bottom:8px;">
                                <span style="font-size:9.5px;font-weight:800;letter-spacing:0.04em;text-transform:uppercase;padding:2.5px 8px;border-radius:999px;${isPusat ? 'background:#fef3c7;color:#92400e;border:1px solid #fde68a;' : 'background:#fee2e2;color:#e4001c;border:1px solid #fecdd3;'}">
                                    ${isPusat ? '★ KANTOR PUSAT & PABRIK' : (branch.tipe || 'CABANG RESMI')}
                                    ${isPusat ? '★ KANTOR PUSAT & PABRIK' : (branch.tipe || 'MITRA DISTRIBUSI RESMI')}
                                </span>
                                <span style="font-size:10px;font-weight:600;color:#10b981;display:flex;align-items:center;gap:3px;">
                                    <span style="display:inline-block;width:6px;height:6px;border-radius:50%;background:#10b981;"></span> Aktif
                                </span>
                            </div>
                            <h4 style="font-size:14px;font-weight:800;color:#0f172a;margin:0 0 5px 0;line-height:1.25;">
                                ${title}
                            </h4>
                            <p style="font-size:11.5px;color:#64748b;margin:0 0 10px 0;line-height:1.45;">
                                ${branch.alamat_cabang}
                            </p>
                            <div style="font-size:11px;color:#334155;font-weight:600;margin-bottom:10px;display:flex;align-items:center;gap:5px;">
                                <i class="ti ti-phone-call" style="color:#059669;font-size:12px;"></i>
                                <span>${displayTelp}</span>
                            </div>
                            <div style="display:flex;gap:6px;border-top:1px solid #f1f5f9;padding-top:8px;">
                                <a href="https://www.google.com/maps/dir/?api=1&destination=${branch.lat},${branch.lng}" target="_blank"
                                   style="flex:1;text-align:center;padding:7px 12px;background:#e4001c;color:white;font-size:11px;font-weight:700;border-radius:999px;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;gap:4px;box-shadow:0 2px 8px rgba(228,0,28,0.25);">
                                    <i class="ti ti-location-filled"></i> Petunjuk Arah
                                </a>
                                <a href="https://wa.me/${waNumber}?text=Halo%20Admin%20${encodeURIComponent(title)},%20saya%20ingin%20info%20produk" target="_blank"
                                   style="padding:7px 10px;background:#ecfdf5;color:#059669;border-radius:999px;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;border:1px solid #a7f3d0;" title="WhatsApp">
                                    <i class="ti ti-brand-whatsapp" style="font-size:14px;"></i>
                                </a>
                            </div>
                        </div>
                    `;

                    marker.bindPopup(popupHtml);
                    marker.bindTooltip(title, { direction: 'top', offset: [0, -32] });

                    marker.on('click', () => {
                        this.selectedBranch = branch;
                        // Scroll card ke view jika terlihat
                        const cardEl = document.getElementById('card-' + branch.kode_cabang);
                        if (cardEl) {
                            cardEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                        }
                    });

                    marker.addTo(this.markersLayer);
                    this.markersMap[branch.kode_cabang] = marker;
                    bounds.push([branch.lat, branch.lng]);
                });

                // Auto-fit view ke seluruh cabang yang aktif
                if (bounds.length > 0 && this.map) {
                    this.map.fitBounds(bounds, { padding: [40, 40], maxZoom: 13 });
                }
            },

            selectBranch(branch) {
                this.selectedBranch = branch;
                if (!this.map || !branch.lat || !branch.lng) return;

                // Animasi terbang mulus ke titik koordinat cabang
                this.map.flyTo([branch.lat, branch.lng], 14, {
                    animate: true,
                    duration: 1.2
                });

                // Buka popup pada marker terkait
                const marker = this.markersMap[branch.kode_cabang];
                if (marker) {
                    setTimeout(() => {
                        marker.openPopup();
                    }, 500);
                }
            },

            setRegion(region) {
                this.activeRegion = region;
                this.filterBranches();
            },

            filterBranches() {
                let list = this.branches;

                // Filter Regional
                if (this.activeRegion !== 'all') {
                    list = list.filter(b => (b.wilayah && b.wilayah.toLowerCase().includes(this.activeRegion.toLowerCase())));
                }

                // Filter Search Query
                if (this.searchQuery.trim() !== '') {
                    const q = this.searchQuery.toLowerCase().trim();
                    list = list.filter(b => 
                        (b.nama_pt && b.nama_pt.toLowerCase().includes(q)) ||
                        (b.nama_cabang && b.nama_cabang.toLowerCase().includes(q)) ||
                        (b.kota && b.kota.toLowerCase().includes(q)) ||
                        (b.alamat_cabang && b.alamat_cabang.toLowerCase().includes(q)) ||
                        (b.kode_cabang && b.kode_cabang.toLowerCase().includes(q))
                    );
                }

                this.filteredBranches = list;
                this.renderMarkers();
            },

            resetMap() {
                this.activeRegion = 'all';
                this.searchQuery = '';
                this.selectedBranch = null;
                this.filteredBranches = this.branches;
                this.renderMarkers();

                if (this.map) {
                    this.map.closePopup();
                    const allBounds = this.branches.map(b => [b.lat, b.lng]);
                    if (allBounds.length > 0) {
                        this.map.fitBounds(allBounds, { padding: [35, 35] });
                    }
                }
            },

            resetSearch() {
                this.resetMap();
            }
        };
    }
</script>

{{-- ============================================================
     CSS ANIMASI TAMBAHAN
     ============================================================ --}}
<style>
/* Partikel Percikan Bara Api Alami (Natural Rising Embers) */
.fire-ember {
    position: absolute;
    border-radius: 50%;
    background: #fff8bc;
    box-shadow: 0 0 8px #ff8800, 0 0 16px #ff2200;
    pointer-events: none;
    opacity: 0;
}
.ember-1 { width: 3.5px; height: 3.5px; animation: emberNatural 3.6s ease-in infinite; }
.ember-2 { width: 4.5px; height: 4.5px; animation: emberNatural 4.2s ease-in infinite 0.7s; }
.ember-3 { width: 2.5px; height: 2.5px; animation: emberNatural 4.8s ease-in infinite 1.4s; }
.ember-4 { width: 4.0px; height: 4.0px; animation: emberNatural 3.9s ease-in infinite 2.1s; }
.ember-5 { width: 3.0px; height: 3.0px; animation: emberNatural 4.5s ease-in infinite 1.1s; }
.ember-6 { width: 5.0px; height: 5.0px; animation: emberNatural 5.0s ease-in infinite 2.8s; }
.ember-7 { width: 2.5px; height: 2.5px; animation: emberNatural 3.8s ease-in infinite 1.8s; }
.ember-8 { width: 4.0px; height: 4.0px; animation: emberNatural 4.4s ease-in infinite 3.2s; }

@keyframes emberNatural {
    0% {
        opacity: 0;
        transform: translateY(0) translateX(0) scale(0.6);
    }
    20% {
        opacity: 0.95;
    }
    60% {
        opacity: 0.8;
        transform: translateY(-110px) translateX(14px) scale(1.1);
    }
    100% {
        opacity: 0;
        transform: translateY(-230px) translateX(-12px) scale(0.2);
    }
}

/* Denyut Inti Panas Api & Dasar Bara */
@keyframes fireHeartbeat {
    0%, 100% { transform: scale(0.95); opacity: 0.85; }
    50% { transform: scale(1.08); opacity: 1; }
}

@keyframes fireGlowPulse {
    0%, 100% { transform: scaleX(0.94) scaleY(0.92); opacity: 0.75; }
    50% { transform: scaleX(1.06) scaleY(1.1); opacity: 0.95; }
}

/* Floating Elements Alami (Cinematic Food Commercial Motion) */
@keyframes floatProduct {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-8px) rotate(0.3deg); }
}
@keyframes floatBadge {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-6px) rotate(-1deg); }
}
@keyframes floatPill {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-6px); }
}
@keyframes chiliFloatNatural1 {
    0%, 100% { transform: translateY(0px) rotate(-15deg); }
    50% { transform: translateY(-10px) rotate(-12deg); }
}
@keyframes chiliFloatNatural2 {
    0%, 100% { transform: translateY(0px) rotate(20deg); }
    50% { transform: translateY(-12px) rotate(16deg); }
}
@keyframes chiliFloatNatural3 {
    0%, 100% { transform: translateY(0px) rotate(-12deg); }
    50% { transform: translateY(-8px) rotate(-9deg); }
}
@keyframes floatPin {
    0%, 100% { transform: translate(-50%, -100%); }
    50% { transform: translate(-50%, -115%); }
}

/* Asap Uap Panas Mengepul Naik di Atas */
.smoke-puff {
    position: absolute;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(255,255,255,0.4) 0%, rgba(255,255,255,0.18) 45%, transparent 75%);
    filter: blur(20px);
    pointer-events: none;
    opacity: 0;
    mix-blend-mode: screen;
}
.smoke-1 { width: 140px; height: 140px; left: 34%; bottom: 20px; animation: smokeRise 5.2s ease-in-out infinite; }
.smoke-2 { width: 180px; height: 180px; left: 46%; bottom: 10px; animation: smokeRise 6.0s ease-in-out infinite 1.2s; }
.smoke-3 { width: 120px; height: 120px; left: 24%; bottom: 30px; animation: smokeRise 4.6s ease-in-out infinite 2.2s; }
.smoke-4 { width: 160px; height: 160px; left: 56%; bottom: 25px; animation: smokeRise 5.5s ease-in-out infinite 0.8s; }
.smoke-5 { width: 130px; height: 130px; left: 40%; bottom: 35px; animation: smokeRise 6.3s ease-in-out infinite 3.0s; }

@keyframes smokeRise {
    0% {
        opacity: 0;
        transform: translateY(20px) scale(0.6) rotate(0deg);
    }
    30% {
        opacity: 0.55;
    }
    70% {
        opacity: 0.35;
        transform: translateY(-80px) scale(1.3) rotate(15deg);
    }
    100% {
        opacity: 0;
        transform: translateY(-160px) scale(1.9) rotate(35deg);
    }
}

/* Brand Ambassador Keyframe Animations & Responsive Rules */
@keyframes floatBadge1 {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-7px); }
}
@keyframes floatBadge2 {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(7px); }
}
@keyframes spinRings {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}
@media (max-width: 992px) {
    .hero-grid {
        grid-template-columns: 1fr !important;
        gap: 28px !important;
        text-align: center;
    }
    .hero-grid > div {
        min-width: 0 !important;
        max-width: 100% !important;
    }
    .hero-grid p {
        margin-left: auto;
        margin-right: auto;
    }
    .hero-grid > div:first-child > div {
        justify-content: center;
    }
    .hero-product-img {
        width: 100% !important;
        max-width: 340px !important;
        margin: 0 auto !important;
    }
    #smoke-container {
        width: 100% !important;
        max-width: 320px !important;
    }
    #lottie-fire-front {
        width: 100% !important;
        max-width: 300px !important;
    }
    .ambassador-grid {
        grid-template-columns: 1fr !important;
        gap: 40px !important;
    }
    .ambassador-metrics {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 20px !important;
        padding: 24px 20px !important;
    }
}
@media (max-width: 768px) {
    .hero-container {
        min-height: auto !important;
        padding-top: 84px !important;
        padding-bottom: 54px !important;
    }
    .hero-inner {
        padding: 0 18px !important;
    }
    .hero-pill-left {
        left: 2px !important;
        top: 105px !important;
        padding: 6px 11px !important;
    }
    .hero-pill-left span:last-child {
        font-size: 10.5px !important;
    }
    .hero-pill-right {
        right: 2px !important;
        top: 145px !important;
        padding: 6px 11px !important;
    }
    .hero-pill-right span:last-child {
        font-size: 10px !important;
    }
    .hero-heritage-seal {
        width: 90px !important;
        height: 90px !important;
        top: -6px !important;
        right: 6px !important;
    }
    .hero-heritage-seal span:nth-child(2) {
        font-size: 16px !important;
    }
    .menu-section-inner {
        padding: 0 14px !important;
    }
    .menu-card-wrap {
        padding: 24px 34px !important;
        border-radius: 18px !important;
    }
    .swiper-btn-prev {
        left: -26px !important;
        width: 28px !important;
        height: 28px !important;
    }
    .swiper-btn-next {
        right: -26px !important;
        width: 28px !important;
        height: 28px !important;
    }
    .branch-list-panel {
        height: 440px !important;
        padding: 14px !important;
        border-radius: 16px !important;
    }
    .branch-map-container {
        height: 360px !important;
        border-radius: 16px !important;
    }
}
@media (max-width: 640px) {
    .ambassador-metrics {
        grid-template-columns: 1fr !important;
        padding: 20px 16px !important;
        margin-top: 32px !important;
    }
}
</style>


@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Swiper Slider Kategori Menu
    if (window.Swiper) {
        new window.Swiper('.menu-swiper', {
            modules: [window.SwiperModules.Navigation],
            slidesPerView: 'auto',
            spaceBetween: 0,
            grabCursor: true,
            navigation: {
                nextEl: '.swiper-btn-next',
                prevEl: '.swiper-btn-prev',
            },
        });
    }

    // 2. Lottie Realistis: Kobaran Api Nyata Pilihan User (fire_loop)
    // Tinggi diatur proporsional agar TIDAK melebihi tinggi produk
    if (window.lottie) {
        const fireConfigs = [
            { id: 'lottie-fire-back', path: '{{ asset("lottie/fire-loop.json") }}' },
            { id: 'lottie-fire-back-left', path: '{{ asset("lottie/fire-loop.json") }}' },
            { id: 'lottie-fire-back-right', path: '{{ asset("lottie/fire-loop.json") }}' },
            { id: 'lottie-fire-front-inner', path: '{{ asset("lottie/fire-loop.json") }}' },
        ];

        fireConfigs.forEach(function (cfg) {
            const el = document.getElementById(cfg.id);
            if (el) {
                window.lottie.loadAnimation({
                    container: el,
                    renderer: 'svg',
                    loop: true,
                    autoplay: true,
                    path: cfg.path
                });
            }
        });
    }

    // 3. Interaksi Klik Slide Produk Menu
    const productSlides = document.querySelectorAll('.product-menu-slide');
    productSlides.forEach(slide => {
        slide.addEventListener('click', function () {
            productSlides.forEach(s => {
                const circle = s.querySelector('.product-thumb-circle');
                const title = s.querySelector('.product-menu-title');
                if (circle) circle.style.outline = 'none';
                if (title) {
                    title.style.color = '#4b5563';
                    title.style.borderBottom = 'none';
                }
            });
            const activeCircle = this.querySelector('.product-thumb-circle');
            const activeTitle = this.querySelector('.product-menu-title');
            if (activeCircle) {
                activeCircle.style.outline = '3px solid #e4001c';
                activeCircle.style.outlineOffset = '3px';
            }
            if (activeTitle) {
                activeTitle.style.color = '#e4001c';
                activeTitle.style.borderBottom = '2.5px solid #e4001c';
                activeTitle.style.paddingBottom = '2px';
            }
        });
    });
});
</script>
@endpush
