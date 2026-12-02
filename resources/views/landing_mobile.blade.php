@extends('layouts.app')

@section('title', 'Cap SWAN & AIDA — Ekstra Pedas & Cabe Bubuk Alami')

@section('content')
@php
    $branchesList = !empty($branches) ? $branches : (new \App\Services\PacificV4Service())->getFallbackCabang();
@endphp

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />

<style>
    .m-wrap {
        width: 100%;
        max-width: 100%;
        overflow-x: hidden;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .m-container {
        width: 100%;
        padding: 0 16px;
        margin: 0 auto;
    }
    /* Mobile Hero */
    .m-hero {
        background: radial-gradient(ellipse at 50% 65%, #ff2638 0%, #e4001c 45%, #b80016 88%, #9b0012 100%);
        padding: 84px 16px 52px;
        position: relative;
        overflow: hidden;
        text-align: center;
        color: #fff;
    }
    .m-hero-ring-1 {
        position: absolute;
        right: -90px;
        top: -90px;
        width: 280px;
        height: 280px;
        border-radius: 50%;
        border: 34px solid rgba(255,255,255,0.06);
        pointer-events: none;
    }
    .m-hero-ring-2 {
        position: absolute;
        left: -70px;
        bottom: -70px;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        border: 28px solid rgba(255,255,255,0.05);
        pointer-events: none;
    }
    .m-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255,255,255,0.16);
        border: 1px solid rgba(255,255,255,0.28);
        padding: 5px 14px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #fef08a;
        margin-bottom: 14px;
    }
    .m-hero-title {
        font-family: 'Oswald', sans-serif;
        font-size: 2.75rem;
        font-weight: 900;
        line-height: 0.96;
        text-transform: uppercase;
        letter-spacing: 0.02em;
        margin: 0;
        text-shadow: 0 4px 18px rgba(0,0,0,0.28);
    }
    .m-hero-desc {
        margin: 14px auto 0;
        font-size: 13px;
        line-height: 1.65;
        color: rgba(255,255,255,0.92);
        max-width: 340px;
    }
    .m-hero-actions {
        margin-top: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .m-btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 22px;
        border: 2px solid #fff;
        border-radius: 999px;
        color: #fff;
        font-weight: 800;
        font-size: 11.5px;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        text-decoration: none;
        box-shadow: 0 6px 18px rgba(0,0,0,0.2);
    }
    .m-btn-ghost {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 11px 16px;
        border-radius: 999px;
        background: rgba(0,0,0,0.2);
        color: #fff;
        font-weight: 700;
        font-size: 11.5px;
        text-decoration: none;
    }
    .m-hero-visual {
        position: relative;
        margin: 26px auto 0;
        max-width: 300px;
    }
    .m-hero-glow {
        position: absolute;
        inset: 12% 10%;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255,215,0,0.55) 0%, rgba(255,100,0,0.25) 50%, transparent 75%);
        filter: blur(22px);
        pointer-events: none;
    }
    .m-hero-img {
        width: 100%;
        height: auto;
        display: block;
        position: relative;
        z-index: 2;
        filter: drop-shadow(0 16px 24px rgba(0,0,0,0.45));
    }
    .m-hero-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #fff;
        color: #c4001d;
        padding: 6px 12px;
        border-radius: 999px;
        font-family: 'Oswald', sans-serif;
        font-size: 11px;
        font-weight: 900;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        box-shadow: 0 8px 20px rgba(0,0,0,0.22);
        margin-top: 8px;
    }

    /* Menu Products Horizontal Scroll */
    .m-menu-section {
        position: relative;
        z-index: 20;
        margin-top: -26px;
        padding: 0 12px;
    }
    .m-menu-card {
        background: #fff;
        border-radius: 20px;
        border: 1px solid #f3ece5;
        box-shadow: 0 10px 28px rgba(0,0,0,0.08);
        padding: 26px 12px 18px;
        position: relative;
    }
    .m-menus-pill {
        position: absolute;
        top: -14px;
        left: 50%;
        transform: translateX(-50%);
        background: #f59e0b;
        color: #1a1a1a;
        font-weight: 800;
        font-size: 10.5px;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        padding: 5px 20px;
        border-radius: 999px;
        box-shadow: 0 4px 12px rgba(245,158,11,0.35);
        white-space: nowrap;
    }
    .m-menu-scroll {
        display: flex;
        gap: 12px;
        overflow-x: auto;
        padding: 6px 4px 4px;
        scroll-snap-type: x mandatory;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
    }
    .m-menu-scroll::-webkit-scrollbar { display: none; }
    .m-menu-item {
        flex: 0 0 108px;
        scroll-snap-align: start;
        text-align: center;
    }
    .m-menu-thumb {
        width: 82px;
        height: 82px;
        border-radius: 50%;
        margin: 0 auto 8px;
        background: #fff5f5;
        border: 2px solid #fecaca;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 8px;
        overflow: hidden;
    }
    .m-menu-thumb img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }
    .m-menu-name {
        font-size: 11px;
        font-weight: 800;
        color: #111827;
        line-height: 1.25;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .m-menu-sub {
        font-size: 10px;
        color: #6b7280;
        margin-top: 2px;
    }

    /* Section Title */
    .m-sec-head {
        text-align: center;
        margin-bottom: 20px;
    }
    .m-sec-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #fff1f2;
        border: 1px solid #ffe4e6;
        color: #e4001c;
        padding: 5px 14px;
        border-radius: 999px;
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        margin-bottom: 8px;
    }
    .m-sec-title {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.25;
        margin: 0;
    }
    .m-sec-desc {
        font-size: 12.5px;
        color: #64748b;
        line-height: 1.55;
        margin: 6px 0 0;
    }

    /* Ambassador & Advantages */
    .m-ambassador-section {
        padding: 42px 16px 36px;
        background: #fff8f5;
    }
    .m-ambassador-card {
        background: linear-gradient(135deg, #fff1f2 0%, #ffffff 100%);
        border: 1px solid #ffe4e6;
        border-radius: 20px;
        padding: 18px 16px 0;
        text-align: center;
        overflow: hidden;
        margin-bottom: 20px;
    }
    .m-ambassador-card img {
        width: 100%;
        max-width: 240px;
        height: auto;
        display: block;
        margin: 10px auto 0;
    }
    .m-adv-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 10px;
    }
    .m-adv-item {
        background: #fff;
        border: 1px solid #f1f5f9;
        border-radius: 14px;
        padding: 13px 14px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.03);
    }
    .m-adv-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #fff1f2;
        color: #e4001c;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }
    .m-metrics-grid {
        margin-top: 20px;
        background: linear-gradient(135deg, #e4001c 0%, #b90017 100%);
        border-radius: 18px;
        padding: 18px 14px;
        color: #fff;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
        text-align: center;
    }

    /* Branches & Map */
    .m-branch-section {
        padding: 36px 16px 50px;
        background: #ffffff;
    }
    .m-search-box {
        position: relative;
        margin-bottom: 10px;
    }
    .m-search-input {
        width: 100%;
        height: 40px;
        padding: 0 14px 0 38px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        font-size: 12.5px;
        color: #0f172a;
        outline: none;
    }
    .m-filter-scroll {
        display: flex;
        gap: 6px;
        overflow-x: auto;
        padding-bottom: 8px;
        margin-bottom: 12px;
        scrollbar-width: none;
    }
    .m-filter-scroll::-webkit-scrollbar { display: none; }
    .m-filter-pill {
        white-space: nowrap;
        font-size: 11px;
        font-weight: 700;
        padding: 6px 12px;
        border-radius: 999px;
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #475569;
        cursor: pointer;
    }
    .m-filter-pill.active {
        background: #e4001c;
        color: #fff;
        border-color: #e4001c;
    }
    .m-map-box {
        width: 100%;
        height: 250px;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        margin-bottom: 14px;
        position: relative;
        z-index: 1;
    }
    .m-branch-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
        max-height: 430px;
        overflow-y: auto;
    }
    .m-branch-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 12px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.02);
    }
    .m-branch-card.is-selected {
        border-color: #e4001c;
        background: #fffafa;
    }

    /* Efek Asap & Percikan Bara Api Mobile */
    .m-smoke-puff {
        position: absolute;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255,255,255,0.42) 0%, rgba(255,255,255,0.18) 45%, transparent 75%);
        filter: blur(16px);
        pointer-events: none;
        opacity: 0;
        mix-blend-mode: screen;
    }
    .m-smoke-1 { width: 100px; height: 100px; left: 26%; bottom: 10px; animation: mSmokeRise 5.0s ease-in-out infinite; }
    .m-smoke-2 { width: 130px; height: 130px; left: 42%; bottom: 5px; animation: mSmokeRise 5.8s ease-in-out infinite 1.1s; }
    .m-smoke-3 { width: 90px; height: 90px; left: 16%; bottom: 15px; animation: mSmokeRise 4.5s ease-in-out infinite 2.0s; }
    .m-smoke-4 { width: 115px; height: 115px; left: 54%; bottom: 12px; animation: mSmokeRise 5.4s ease-in-out infinite 0.7s; }
    @keyframes mSmokeRise {
        0% { opacity: 0; transform: translateY(15px) scale(0.6); }
        30% { opacity: 0.55; }
        70% { opacity: 0.32; transform: translateY(-65px) scale(1.25); }
        100% { opacity: 0; transform: translateY(-130px) scale(1.7); }
    }
    .m-fire-ember {
        position: absolute;
        border-radius: 50%;
        background: #fff8bc;
        box-shadow: 0 0 8px #ff8800, 0 0 14px #ff2200;
        pointer-events: none;
        opacity: 0;
    }
    .m-ember-1 { width: 3.5px; height: 3.5px; left: 24%; bottom: 55px; animation: mEmberRise 3.5s ease-in infinite; }
    .m-ember-2 { width: 4px; height: 4px; left: 44%; bottom: 45px; animation: mEmberRise 4.1s ease-in infinite 0.7s; }
    .m-ember-3 { width: 3px; height: 3px; left: 62%; bottom: 52px; animation: mEmberRise 4.6s ease-in infinite 1.3s; }
    .m-ember-4 { width: 4px; height: 4px; left: 34%; bottom: 65px; animation: mEmberRise 3.8s ease-in infinite 2.0s; }
    .m-ember-5 { width: 3px; height: 3px; left: 72%; bottom: 60px; animation: mEmberRise 4.3s ease-in infinite 1.0s; }
    @keyframes mEmberRise {
        0% { opacity: 0; transform: translateY(0) translateX(0) scale(0.6); }
        20% { opacity: 0.95; }
        60% { opacity: 0.8; transform: translateY(-85px) translateX(10px) scale(1.1); }
        100% { opacity: 0; transform: translateY(-170px) translateX(-8px) scale(0.2); }
    }
</style>

<div class="m-wrap">
    {{-- 1. HERO MOBILE --}}
    <section class="m-hero">
        <div class="m-hero-ring-1"></div>
        <div class="m-hero-ring-2"></div>

        <div style="position:relative;z-index:10;">
            <div class="m-hero-badge">★ Sejak 1968 • Resep Asli</div>
            <h1 class="m-hero-title">
                PEDASNYA<br>
                <span style="color:#fbbf24;">ALAMI</span>
            </h1>
            <p class="m-hero-desc">
                Sensasi pedas legendaris Saus Cabe <strong>Cap SWAN</strong> Ekstra Pedas dan Cabe Bubuk <strong>AIDA</strong> Pedas Alami untuk setiap sajian.
            </p>

            <div class="m-hero-actions">
                <a href="#menu-section" class="m-btn-primary">
                    <span>ORDER NOW</span>
                    <svg style="width:14px;height:14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7-7 7M3 12h18"/></svg>
                </a>
                <a href="{{ route('komplain.index') }}" class="m-btn-ghost">
                    <i class="ti ti-headset"></i>
                    <span>Pengaduan</span>
                </a>
            </div>

            <div class="m-hero-visual">
                <div class="m-hero-glow"></div>

                {{-- Efek Asap Uap Panas --}}
                <div style="position:absolute;top:-50px;left:50%;transform:translateX(-50%);width:100%;height:170px;pointer-events:none;z-index:4;">
                    <div class="m-smoke-puff m-smoke-1"></div>
                    <div class="m-smoke-puff m-smoke-2"></div>
                    <div class="m-smoke-puff m-smoke-3"></div>
                    <div class="m-smoke-puff m-smoke-4"></div>
                </div>

                {{-- Efek Percikan Bara Api --}}
                <div style="position:absolute;inset:0;pointer-events:none;z-index:5;">
                    <div class="m-fire-ember m-ember-1"></div>
                    <div class="m-fire-ember m-ember-2"></div>
                    <div class="m-fire-ember m-ember-3"></div>
                    <div class="m-fire-ember m-ember-4"></div>
                    <div class="m-fire-ember m-ember-5"></div>
                </div>

                {{-- Lottie Fire Effect (Belakang Produk) --}}
                <div id="m-lottie-fire-back-left" style="position:absolute;bottom:28px;left:0;width:140px;height:120px;pointer-events:none;z-index:1;opacity:0.88;filter:drop-shadow(0 0 12px rgba(255,80,0,0.7));"></div>
                <div id="m-lottie-fire-back" style="position:absolute;bottom:24px;left:50%;transform:translateX(-50%);width:240px;height:185px;pointer-events:none;z-index:1;opacity:0.95;filter:drop-shadow(0 0 18px rgba(255,90,0,0.85));"></div>
                <div id="m-lottie-fire-back-right" style="position:absolute;bottom:28px;right:0;width:140px;height:120px;pointer-events:none;z-index:1;opacity:0.88;filter:drop-shadow(0 0 12px rgba(255,80,0,0.7));"></div>

                <img src="{{ asset('images/hero-products-clean.png') }}" alt="Cap SWAN & AIDA" class="m-hero-img">

                {{-- Lottie Fire Effect (Depan Bawah Produk) --}}
                <div id="m-lottie-fire-front" style="position:absolute;bottom:22px;left:50%;transform:translateX(-50%);width:240px;height:44px;pointer-events:none;z-index:3;overflow:hidden;opacity:0.85;mix-blend-mode:screen;filter:drop-shadow(0 0 10px rgba(255,120,0,0.8));"></div>

                <div class="m-hero-pill" style="position:relative;z-index:4;">
                    <span style="width:7px;height:7px;border-radius:50%;background:#e4001c;display:inline-block;"></span>
                    <span>Isi 10% Lebih Banyak</span>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. MENU PRODUK (TOUCH HORIZONTAL SCROLL) --}}
    <section id="menu-section" class="m-menu-section">
        <div class="m-menu-card">
            <span class="m-menus-pill">MENUS</span>
            <div class="m-menu-scroll">
                @foreach($products as $prod)
                    <div class="m-menu-item">
                        <div class="m-menu-thumb">
                            <img src="{{ !empty($prod['foto_url']) ? $prod['foto_url'] : asset('images/products/' . ($prod['image'] ?? 'swan-pouch.png')) }}"
                                 alt="{{ $prod['nama_produk'] ?? 'Produk' }}">
                        </div>
                        <div class="m-menu-name">{{ $prod['nama_produk'] ?? '-' }}</div>
                        @if(!empty($prod['isi_pcs_dus']))
                            <div class="m-menu-sub">{{ $prod['isi_pcs_dus'] }} pcs/dus</div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. BRAND AMBASSADOR & KEUNGGULAN --}}
    <section id="keunggulan-section" class="m-ambassador-section">
        <div class="m-sec-head">
            <span class="m-sec-pill"><i class="ti ti-award"></i> Kualitas Terpercaya</span>
            <h2 class="m-sec-title">Pilihan Utama <span style="color:#e4001c;">Kuliner Nusantara</span></h2>
            <p class="m-sec-desc">Dipercaya pelaku usaha kuliner &amp; rumah tangga sejak 1968 dengan cita rasa pedas konsisten.</p>
        </div>

        <div class="m-ambassador-card">
            <span style="display:inline-block;background:#e4001c;color:#fff;font-size:10px;font-weight:800;padding:4px 12px;border-radius:999px;text-transform:uppercase;letter-spacing:.06em;">
                Brand Ambassador • Chef Wita
            </span>
            <img src="{{ asset('images/ambassador-wita-smooth.png') }}" alt="Chef Wita Brand Ambassador">
        </div>

        <div class="m-adv-grid">
            <div class="m-adv-item">
                <div class="m-adv-icon"><i class="ti ti-flame"></i></div>
                <div>
                    <div style="font-size:13px;font-weight:800;color:#0f172a;">100% Cabai Asli Pilihan</div>
                    <div style="font-size:11.5px;color:#64748b;margin-top:2px;">Diolah dari cabai segar berkualitas tanpa pewarna buatan.</div>
                </div>
            </div>
            <div class="m-adv-item">
                <div class="m-adv-icon"><i class="ti ti-certificate"></i></div>
                <div>
                    <div style="font-size:13px;font-weight:800;color:#0f172a;">Halal &amp; Higienis</div>
                    <div style="font-size:11.5px;color:#64748b;margin-top:2px;">Standar produksi modern bersertifikasi Halal &amp; keamanan pangan.</div>
                </div>
            </div>
            <div class="m-adv-item">
                <div class="m-adv-icon"><i class="ti ti-package"></i></div>
                <div>
                    <div style="font-size:13px;font-weight:800;color:#0f172a;">Kemasan Lengkap</div>
                    <div style="font-size:11.5px;color:#64748b;margin-top:2px;">Tersedia sachet, renceng, botol, bantal hingga bal untuk usaha.</div>
                </div>
            </div>
            <div class="m-adv-item">
                <div class="m-adv-icon"><i class="ti ti-truck-delivery"></i></div>
                <div>
                    <div style="font-size:13px;font-weight:800;color:#0f172a;">Distribusi Luas</div>
                    <div style="font-size:11.5px;color:#64748b;margin-top:2px;">Didukung jaringan mitra distribusi resmi di seluruh Pulau Jawa.</div>
                </div>
            </div>
        </div>

        <div class="m-metrics-grid">
            <div>
                <div style="font-size:24px;font-weight:800;color:#fbbf24;">1968</div>
                <div style="font-size:10.5px;font-weight:700;text-transform:uppercase;">Tahun Berdiri</div>
            </div>
            <div>
                <div style="font-size:24px;font-weight:800;">100%</div>
                <div style="font-size:10.5px;font-weight:700;text-transform:uppercase;">Cabai Asli</div>
            </div>
            <div>
                <div style="font-size:24px;font-weight:800;color:#fbbf24;">10.000+</div>
                <div style="font-size:10.5px;font-weight:700;text-transform:uppercase;">Mitra Kuliner</div>
            </div>
            <div>
                <div style="font-size:24px;font-weight:800;">15+</div>
                <div style="font-size:10.5px;font-weight:700;text-transform:uppercase;">Mitra &amp; Hub</div>
            </div>
        </div>
    </section>

    {{-- 4. JARINGAN MITRA DISTRIBUSI & PETA --}}
    <section id="lokasi-section" class="m-branch-section" x-data="mobileBranchApp()">
        <div class="m-sec-head">
            <span class="m-sec-pill"><i class="ti ti-map-pin-filled"></i> Jaringan Mitra Distribusi</span>
            <h2 class="m-sec-title">Mitra Resmi <span style="color:#e4001c;">Di Kota Anda</span></h2>
            <p class="m-sec-desc">Menampilkan <strong style="color:#e4001c;" x-text="filteredBranches.length"></strong> mitra distribusi aktif.</p>
        </div>

        <div class="m-search-box">
            <i class="ti ti-search" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:15px;"></i>
            <input type="text" x-model.debounce.200ms="searchQuery" @input="filterBranches()"
                placeholder="Cari kota atau nama PT mitra..." class="m-search-input">
        </div>

        <div class="m-filter-scroll">
            <button type="button" class="m-filter-pill" :class="{ 'active': activeRegion === 'all' }" @click="setRegion('all')">Semua</button>
            <button type="button" class="m-filter-pill" :class="{ 'active': activeRegion === 'R01' }" @click="setRegion('R01')">Jawa Barat</button>
            <button type="button" class="m-filter-pill" :class="{ 'active': activeRegion === 'R02' }" @click="setRegion('R02')">Jabodetabek &amp; Banten</button>
            <button type="button" class="m-filter-pill" :class="{ 'active': activeRegion === 'R03' }" @click="setRegion('R03')">Jateng &amp; Jatim</button>
        </div>

        <div class="m-map-box">
            <div id="mobile-branches-map" style="width:100%;height:100%;"></div>
        </div>

        <div class="m-branch-list">
            <template x-for="branch in filteredBranches" :key="branch.kode_cabang">
                <div class="m-branch-card"
                     :class="{ 'is-selected': selectedBranch && selectedBranch.kode_cabang === branch.kode_cabang }"
                     @click="selectBranch(branch)">
                    <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:8px;">
                        <div style="min-width:0;flex:1;">
                            <div style="font-size:12.5px;font-weight:800;color:#0f172a;line-height:1.3;" x-text="getBranchTitle(branch)"></div>
                            <div style="font-size:10.5px;color:#64748b;margin-top:2px;" x-text="branch.kota || branch.nama_cabang"></div>
                        </div>
                        <span style="font-size:9.5px;font-weight:800;padding:3px 8px;border-radius:999px;white-space:nowrap;"
                              :style="branch.kode_cabang === 'PST' ? 'background:#fef3c7;color:#b45309;' : 'background:#fff1f2;color:#e4001c;'"
                              x-text="branch.kode_cabang === 'PST' ? 'Kantor Pusat' : 'Mitra Resmi'"></span>
                    </div>
                    <p style="font-size:11px;color:#475569;line-height:1.45;margin:6px 0 8px;" x-text="branch.alamat_cabang"></p>
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;border-top:1px solid #f1f5f9;padding-top:8px;">
                        <span style="font-size:11px;font-weight:700;color:#0f172a;" x-text="formatPhone(branch.telepon_cabang)"></span>
                        <div style="display:flex;align-items:center;gap:6px;">
                            <a :href="'https://wa.me/' + (branch.wa_cabang || '6281288990011') + '?text=Halo%20Pacific,%20info%20mitra%20' + encodeURIComponent(getBranchTitle(branch))"
                               target="_blank" @click.stop
                               style="width:28px;height:28px;border-radius:8px;background:#ecfdf5;color:#10b981;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;">
                                <i class="ti ti-brand-whatsapp"></i>
                            </a>
                            <a :href="'https://www.google.com/maps/dir/?api=1&destination=' + branch.lat + ',' + branch.lng"
                               target="_blank" @click.stop
                               style="padding:5px 10px;border-radius:8px;background:#fff1f2;color:#e4001c;font-size:10.5px;font-weight:800;text-decoration:none;display:inline-flex;align-items:center;gap:4px;">
                                <i class="ti ti-location-filled"></i> Rute
                            </a>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </section>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
function mobileBranchApp() {
    return {
        branches: @json($branchesList),
        filteredBranches: [],
        activeRegion: 'all',
        searchQuery: '',
        selectedBranch: null,
        map: null,
        markersLayer: null,

        init() {
            this.filteredBranches = this.branches;
            this.$nextTick(() => this.initMap());
        },
        getBranchTitle(branch) {
            if (!branch) return '';
            if (branch.nama_pt && branch.nama_pt.trim() !== '') return branch.nama_pt.trim();
            return branch.kode_cabang === 'PST' ? 'Kantor Pusat & Pabrik' : ('Cabang ' + (branch.nama_cabang || ''));
        },
        formatPhone(val) {
            if (!val || val === '0' || val === '00' || val.trim().length < 5) return '0812-8899-0011';
            return val;
        },
        setRegion(region) {
            this.activeRegion = region;
            this.filterBranches();
        },
        filterBranches() {
            const q = this.searchQuery.trim().toLowerCase();
            this.filteredBranches = this.branches.filter(b => {
                const regionMatch = this.activeRegion === 'all' || b.kode_regional === this.activeRegion;
                const text = [b.nama_pt, b.nama_cabang, b.kota, b.alamat_cabang].join(' ').toLowerCase();
                return regionMatch && (!q || text.includes(q));
            });
            this.renderMarkers();
        },
        initMap() {
            const el = document.getElementById('mobile-branches-map');
            if (!el || typeof L === 'undefined') return;
            this.map = L.map(el, { center: [-7.15, 109.85], zoom: 6, attributionControl: false });
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 18 }).addTo(this.map);
            this.markersLayer = L.layerGroup().addTo(this.map);
            this.renderMarkers();
        },
        renderMarkers() {
            if (!this.map || !this.markersLayer) return;
            this.markersLayer.clearLayers();
            const bounds = [];
            this.filteredBranches.forEach(b => {
                if (!b.lat || !b.lng) return;
                const m = L.circleMarker([b.lat, b.lng], {
                    radius: b.kode_cabang === 'PST' ? 8 : 6,
                    color: '#fff',
                    weight: 2,
                    fillColor: b.kode_cabang === 'PST' ? '#0f172a' : '#e4001c',
                    fillOpacity: 1
                }).bindPopup('<strong>' + this.getBranchTitle(b) + '</strong><br><small>' + (b.alamat_cabang || '') + '</small>');
                m.addTo(this.markersLayer);
                bounds.push([b.lat, b.lng]);
            });
            if (bounds.length) this.map.fitBounds(bounds, { padding: [20, 20] });
        },
        selectBranch(branch) {
            this.selectedBranch = branch;
            if (this.map && branch.lat && branch.lng) {
                this.map.setView([branch.lat, branch.lng], 13);
            }
        }
    };
}
</script>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.lottie) {
        const fireIds = ['m-lottie-fire-back', 'm-lottie-fire-back-left', 'm-lottie-fire-back-right', 'm-lottie-fire-front'];
        fireIds.forEach(function (id) {
            const el = document.getElementById(id);
            if (el) {
                window.lottie.loadAnimation({
                    container: el,
                    renderer: 'svg',
                    loop: true,
                    autoplay: true,
                    path: '{{ asset("lottie/fire-loop.json") }}'
                });
            }
        });
    }
});
</script>
@endpush
@endsection
