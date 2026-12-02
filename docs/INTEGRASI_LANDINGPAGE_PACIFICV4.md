# Panduan Integrasi `landingpage` dengan `pacificv4`

Dokumen ini menjelaskan konfigurasi `.env` dan endpoint API untuk menghubungkan **`landingpage`** (katalog produk, daftar cabang/mitra, dan form pengaduan `/komplain`) dengan **`pacificv4`**.

---

## 1. Konfigurasi `.env` di `pacificv4`

Tambahkan variabel berikut di file `.env` **`pacificv4`**:

```env
# Secret untuk menerima form pengaduan (/komplain) dari landingpage
# Wajib sama dengan PACIFIC_WEBHOOK_SECRET di landingpage/.env
WA_WEBHOOK_SECRET=token_secret_pacific_wa_cs_2026
```

*(Opsional jika `pacificv4` juga memakai `aidabot` sebagai WA Gateway):*
```env
WA_GATEWAY_URL=http://127.0.0.1:3000
WA_GATEWAY_API_KEY=ISI_KEY_RAHASIA_YANG_KUAT
WA_GATEWAY_SENDER=628xxxxxxxxxx
```

Setelah edit `.env` di `pacificv4`, jalankan:
```bash
php artisan config:clear
```

---

## 2. Konfigurasi `.env` di `landingpage`

Tambahkan/sesuaikan variabel berikut di file `.env` **`landingpage`**:

```env
# URL API pacificv4 (lokal vs hosting)
PACIFIC_API_URL=https://app.portalmp.com/api
PACIFIC_API_TOKEN=
PACIFIC_WEBHOOK_SECRET=token_secret_pacific_wa_cs_2026

# URL Aida Bot untuk widget Live Chat kanan bawah
AIDA_BOT_URL=http://127.0.0.1:3000
```

> **Catatan:**
> - Di lokal, `PACIFIC_API_URL` bisa diisi `http://pacificv4.test/api` atau `http://127.0.0.1:8000/api`.
> - `PACIFIC_WEBHOOK_SECRET` **wajib sama persis** dengan `WA_WEBHOOK_SECRET` di `pacificv4/.env`.

Setelah edit `.env` di `landingpage`, jalankan:
```bash
php artisan config:clear
```

---

## 3. Daftar Endpoint API di `pacificv4`

1. **`GET /api/landingpage/products`** (`LandingPageApiController@products`)
   - Mengambil seluruh produk aktif (`status_aktif_produk = '1'`) dari tabel `produk`.
   - Dipakai oleh section **MENUS** di `landing` (desktop) dan `landing_mobile` (mobile).
2. **`GET /api/landingpage/cabang`** (`LandingPageApiController@cabang`)
   - Mengambil seluruh cabang/mitra aktif (`status_aktif_cabang = '1'`) dari tabel `cabang` beserta koordinat peta.
   - Dipakai oleh section **Mitra Distribusi & Peta Interaktif**.
3. **`POST /api/wa-complain/store`** (`WaComplainController@store`)
   - Diproteksi middleware `webhook.token` (`ValidateWebhookToken.php`), yang memvalidasi header `X-Webhook-Token` terhadap `WA_WEBHOOK_SECRET` di `pacificv4/.env`.
   - Dipakai oleh halaman **`/komplain`** di `landingpage`.

---

## 4. Cara Uji Cepat (via `curl`)

```bash
# 1. Cek produk aktif
curl https://app.portalmp.com/api/landingpage/products

# 2. Cek cabang aktif
curl https://app.portalmp.com/api/landingpage/cabang
```

Jika keduanya mengembalikan `"success": true` beserta daftar data, maka `landingpage` akan otomatis menampilkan data live dari `pacificv4` (tanpa memakai data fallback).
