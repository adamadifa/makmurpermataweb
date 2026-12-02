@extends('layouts.app')

@section('title', 'Layanan Pengaduan Pelanggan - Makmur Permata')

@section('content')
    <style>
        /* Custom Styling for Complaint Form & Inside Icons */
        .form-label-clean {
            display: block;
            font-size: 13.5px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }

        .form-input-box {
            display: flex;
            align-items: center;
            background: #ffffff;
            border: 1px solid #d6d3d1;
            border-radius: 12px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
            width: 100%;
            overflow: hidden;
        }

        .form-input-box:focus-within {
            border-color: #e4002b !important;
            box-shadow: 0 0 0 3px rgba(228, 0, 43, 0.12) !important;
        }

        .form-input-box-textarea {
            align-items: flex-start;
        }

        .form-input-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            padding-left: 14px;
            padding-right: 4px;
            color: #78716c;
            font-size: 18px;
            flex-shrink: 0;
            line-height: 1;
        }

        .form-input-icon-top {
            padding-top: 13px;
        }

        .form-input-control {
            flex: 1;
            width: 100%;
            min-width: 0;
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            background: transparent !important;
            padding: 12px 14px 12px 8px;
            font-size: 14px;
            line-height: 1.5;
            color: #1c1917;
            font-family: inherit;
        }

        .form-input-control::placeholder {
            color: #a8a29e;
            font-size: 13.5px;
        }

        .form-select-control {
            appearance: none;
            -webkit-appearance: none;
            cursor: pointer;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2378716c'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important;
            background-position: right 14px center !important;
            background-size: 16px !important;
            padding-right: 36px !important;
        }

        .form-textarea-control {
            resize: vertical;
            min-height: 95px;
        }

        .upload-dropzone {
            cursor: pointer;
            display: block;
            border: 2px dashed #d6d3d1;
            border-radius: 16px;
            padding: 22px 16px;
            text-align: center;
            background: #fafaf9;
            transition: all 0.2s ease;
        }

        .upload-dropzone:hover {
            border-color: #e4002b;
            background: #fff5f5;
        }

        .upload-icon-circle {
            width: 44px;
            height: 44px;
            margin: 0 auto 10px;
            border-radius: 50%;
            background: #fee2e2;
            color: #e4002b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .upload-title {
            font-size: 13px;
            font-weight: 700;
            color: #e4002b;
        }

        .upload-subtitle {
            font-size: 11px;
            color: #a8a29e;
            margin-top: 4px;
        }

        .upload-badge {
            margin-top: 10px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            font-size: 12px;
            padding: 6px 14px;
            border-radius: 999px;
            font-weight: 600;
        }

        .upload-badge-remove {
            background: none;
            border: none;
            color: #9ca3af;
            font-size: 16px;
            cursor: pointer;
            font-weight: bold;
            line-height: 1;
            padding: 0 2px;
        }

        .upload-badge-remove:hover {
            color: #ef4444;
        }

        /* Mobile Form Optimizations */
        @media (max-width: 640px) {
            .form-card {
                padding: 20px 16px !important;
                border-radius: 18px !important;
            }

            .form-input-control {
                padding: 11px 12px 11px 6px;
                font-size: 13.5px;
            }

            .form-input-icon {
                padding-left: 12px;
                font-size: 17px;
            }
        }
    </style>

    <div class="bg-gradient-to-b from-[#e4002b]/10 via-[#fdf8f5] to-[#fdf8f5] py-6 sm:py-10 lg:py-14 min-h-screen">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Breadcrumb Nav -->
            <div class="mb-4 sm:mb-6">
                <a href="{{ route('home') }}"
                    class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full bg-white/80 border border-stone-200 text-xs font-semibold text-stone-600 hover:text-[#e4002b] transition">
                    <i class="ti ti-arrow-left"></i> Kembali ke Beranda
                </a>
            </div>

            <!-- Header Info -->
            <div class="text-center mb-6 sm:mb-10">
                <span
                    class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-[#e4002b] mb-2 sm:mb-3">
                    <i class="ti ti-headset"></i> Customer Care &amp; Quality Control
                </span>
                <h1 class="font-display text-2xl sm:text-3xl lg:text-4xl font-extrabold text-stone-900 tracking-tight">
                    Formulir Pengaduan Pelanggan
                </h1>
                <p class="mt-1.5 sm:mt-2 text-xs sm:text-sm text-stone-600 max-w-lg mx-auto leading-relaxed">
                    Sampaikan kritik, keluhan produk, atau kendala pesanan Anda. Tim kami akan segera menindaklanjuti
                    laporan Anda.
                </p>
            </div>

            <!-- Flash Messages -->
            @if(session('success'))
                <div
                    class="mb-5 sm:mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl p-4 sm:p-5 flex items-start gap-3 sm:gap-4 shadow-sm">
                    <div
                        class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                        <i class="ti ti-check text-base"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm">Laporan Berhasil Diterima</h4>
                        <p class="text-xs text-emerald-700 mt-1 leading-relaxed">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div
                    class="mb-5 sm:mb-6 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl p-4 sm:p-5 flex items-start gap-3 sm:gap-4 shadow-sm">
                    <div
                        class="w-8 h-8 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center shrink-0 mt-0.5">
                        <i class="ti ti-x text-base"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm">Gagal Mengirim</h4>
                        <p class="text-xs text-rose-700 mt-1 leading-relaxed">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 sm:mb-6 bg-amber-50 border border-amber-200 text-amber-900 rounded-2xl p-4 text-xs">
                    <div class="font-bold mb-1 flex items-center gap-1.5">
                        <i class="ti ti-alert-triangle text-amber-600"></i>
                        <span>Periksa kembali data Anda:</span>
                    </div>
                    <ul class="list-disc list-inside space-y-1 text-amber-800 ml-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Card Form (Mobile First & Desktop Perfect) -->
            <div class="form-card bg-white rounded-3xl shadow-xl border border-stone-200/80 p-6 sm:p-8 lg:p-10"
                x-data="{ submitting: false, fileName: '' }">
                <form action="{{ route('komplain.store') }}" method="POST" enctype="multipart/form-data"
                    @submit="submitting = true">
                    @csrf

                    <div class="space-y-4 sm:space-y-5">

                        <!-- Nama Lengkap / Nama Toko -->
                        <div>
                            <label for="nama" class="form-label-clean">
                                Nama Lengkap / Nama Toko <span class="text-red-500">*</span>
                            </label>
                            <div class="form-input-box">
                                <div class="form-input-icon">
                                    <i class="ti ti-user"></i>
                                </div>
                                <input type="text" name="nama" id="nama"
                                    value="{{ old('nama', request('nama', request('name'))) }}" required
                                    class="form-input-control" placeholder="Contoh: Toko Berkah / Budi Santoso">
                            </div>
                        </div>

                        <!-- Nomor WhatsApp / HP Aktif -->
                        <div>
                            <label for="no_hp" class="form-label-clean">
                                Nomor WhatsApp / HP Aktif <span class="text-red-500">*</span>
                            </label>
                            <div class="form-input-box">
                                <div class="form-input-icon text-emerald-600">
                                    <i class="ti ti-brand-whatsapp text-lg"></i>
                                </div>
                                <input type="tel" name="no_hp" id="no_hp"
                                    value="{{ old('no_hp', request('wa', request('no_hp', request('phone')))) }}" required
                                    class="form-input-control" placeholder="0812xxxxxxxx / 628xxxx">
                            </div>
                            <span class="text-[11px] text-stone-500 mt-1 block">
                                Tim CS kami akan menghubungi Anda via WhatsApp ini untuk konfirmasi penyelesaian.
                            </span>
                        </div>

                        <!-- Grid: Cabang & Email -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Cabang / Wilayah -->
                            <div>
                                <label for="cabang" class="form-label-clean">
                                    Cabang / Wilayah
                                </label>
                                <div class="form-input-box">
                                    <div class="form-input-icon">
                                        <i class="ti ti-building-store"></i>
                                    </div>
                                    <input type="text" name="cabang" id="cabang"
                                        value="{{ old('cabang', request('cabang', request('outlet'))) }}"
                                        class="form-input-control" placeholder="Contoh: Bandung / Tasikmalaya">
                                </div>
                            </div>

                            <!-- Alamat Email (Opsional) -->
                            <div>
                                <label for="email" class="form-label-clean">
                                    Alamat Email (Opsional)
                                </label>
                                <div class="form-input-box">
                                    <div class="form-input-icon">
                                        <i class="ti ti-mail"></i>
                                    </div>
                                    <input type="email" name="email" id="email" value="{{ old('email', request('email')) }}"
                                        class="form-input-control" placeholder="email@anda.com">
                                </div>
                            </div>
                        </div>

                        <!-- Grid: Kategori Masalah & No. Faktur / Struk -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Kategori Masalah -->
                            <div>
                                <label for="kategori" class="form-label-clean">
                                    Kategori Masalah <span class="text-red-500">*</span>
                                </label>
                                @php
                                    $selectedKategori = old('kategori', request('kategori'));
                                @endphp
                                <div class="form-input-box">
                                    <div class="form-input-icon">
                                        <i class="ti ti-category"></i>
                                    </div>
                                    <select name="kategori" id="kategori" required
                                        class="form-input-control form-select-control">
                                        <option value="" disabled {{ empty($selectedKategori) ? 'selected' : '' }}>-- Pilih
                                            Kategori Masalah --</option>
                                        <option value="kualitas_makanan" {{ $selectedKategori == 'kualitas_makanan' ? 'selected' : '' }}>Kualitas Produk / Barang Rusak</option>
                                        <option value="pesanan_kurang" {{ $selectedKategori == 'pesanan_kurang' ? 'selected' : '' }}>Item Pesanan Tidak Sesuai / Kurang</option>
                                        <option value="pelayanan_outlet" {{ $selectedKategori == 'pelayanan_outlet' ? 'selected' : '' }}>Pelayanan Staf / Salesman</option>
                                        <option value="pembayaran" {{ $selectedKategori == 'pembayaran' ? 'selected' : '' }}>
                                            Kendala Kasir &amp; Faktur</option>
                                        <option value="kebersihan" {{ $selectedKategori == 'kebersihan' ? 'selected' : '' }}>
                                            Kemasan / Segel Bocor</option>
                                        <option value="lainnya" {{ $selectedKategori == 'lainnya' ? 'selected' : '' }}>
                                            Lain-lain / Pertanyaan Umum</option>
                                    </select>
                                </div>
                            </div>

                            <!-- No. Faktur / Struk -->
                            <div>
                                <label for="no_transaksi" class="form-label-clean">
                                    No. Faktur / Struk (Jika Ada)
                                </label>
                                <div class="form-input-box">
                                    <div class="form-input-icon">
                                        <i class="ti ti-receipt"></i>
                                    </div>
                                    <input type="text" name="no_transaksi" id="no_transaksi"
                                        value="{{ old('no_transaksi', request('no_transaksi', request('order_id', request('trx')))) }}"
                                        class="form-input-control" placeholder="Contoh: FAK-8821 / SJ-1102">
                                </div>
                            </div>
                        </div>

                        <!-- Rincian / Kronologi Keluhan -->
                        <div>
                            <label for="pesan" class="form-label-clean">
                                Rincian / Kronologi Keluhan <span class="text-red-500">*</span>
                            </label>
                            <div class="form-input-box form-input-box-textarea">
                                <div class="form-input-icon form-input-icon-top">
                                    <i class="ti ti-message-report"></i>
                                </div>
                                <textarea name="pesan" id="pesan" rows="4" required
                                    class="form-input-control form-textarea-control"
                                    placeholder="Jelaskan secara singkat kendala yang Anda alami (contoh: kondisi barang saat diterima, selisih jumlah barang, dsb)...">{{ old('pesan', request('pesan', request('message', request('keluhan')))) }}</textarea>
                            </div>
                        </div>

                        <!-- Foto Bukti / Struk (Opsional) -->
                        <div>
                            <label class="form-label-clean">
                                Foto Bukti / Struk (Opsional, JPG/PNG)
                            </label>

                            <!-- Input File Asli Tersembunyi (100% hidden agar tidak muncul default browser 'Choose file') -->
                            <input id="lampiran" name="lampiran" type="file" accept="image/*,.pdf"
                                style="display: none !important;"
                                @change="if ($event.target.files.length) { fileName = $event.target.files[0].name; } else { fileName = ''; }">

                            <label for="lampiran" class="upload-dropzone">
                                <div class="upload-icon-circle">
                                    <i class="ti ti-camera-plus"></i>
                                </div>
                                <div class="upload-title">
                                    Ketuk untuk Ambil Foto atau Pilih Berkas
                                </div>
                                <p class="upload-subtitle">
                                    Format JPG, PNG, atau PDF (Maksimal 5MB)
                                </p>

                                <!-- Indikator File yang Dipilih -->
                                <div x-show="fileName" x-cloak class="upload-badge">
                                    <i class="ti ti-check text-emerald-600"></i>
                                    <span x-text="fileName"></span>
                                    <button type="button" class="upload-badge-remove"
                                        @click.stop.prevent="fileName = ''; document.getElementById('lampiran').value = ''">×</button>
                                </div>
                            </label>
                        </div>

                        <!-- Tombol Submit -->
                        <div class="pt-2 sm:pt-4">
                            <button type="submit" :disabled="submitting"
                                class="w-full py-3.5 sm:py-4 px-6 rounded-2xl bg-[#e4002b] hover:bg-red-700 active:bg-red-800 text-white font-bold text-sm shadow-xl hover:shadow-2xl active:scale-[0.99] transition duration-200 flex items-center justify-center gap-2 disabled:opacity-50 cursor-pointer">
                                <span x-show="!submitting" class="inline-flex items-center gap-2">
                                    <i class="ti ti-send text-base"></i>
                                    <span>Kirim Laporan Pengaduan</span>
                                </span>
                                <span x-show="submitting" class="inline-flex items-center gap-2" x-cloak>
                                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                        </path>
                                    </svg>
                                    <span>Sedang Mengirim ke Sistem...</span>
                                </span>
                            </button>
                        </div>

                        <!-- Privacy Reassurance -->
                        <div class="text-center pt-1">
                            <p class="text-[11px] text-stone-400 inline-flex items-center justify-center gap-1.5">
                                <i class="ti ti-shield-check text-emerald-600 text-sm"></i>
                                <span>Data Anda dienkripsi secara aman dan langsung diteruskan ke tim penanganan
                                    pusat.</span>
                            </p>
                        </div>

                    </div>
                </form>
            </div>

            <!-- Bantuan Cepat WhatsApp -->
            <div class="mt-6 text-center">
                <span class="text-xs text-stone-500">Butuh konfirmasi cepat?</span>
                <div class="mt-1.5">
                    <a href="https://wa.me/6281288990011?text=Halo%20Admin%20Pacific,%20saya%20ingin%20menanyakan%20status%20pengaduan"
                        target="_blank"
                        class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3.5 py-1.5 rounded-full hover:bg-emerald-100 transition active:scale-95">
                        <i class="ti ti-brand-whatsapp text-sm"></i>
                        <span>Hubungi CS via WhatsApp</span>
                    </a>
                </div>
            </div>

        </div>
    </div>
@endsection