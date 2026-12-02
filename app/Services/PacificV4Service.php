<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PacificV4Service
{
    protected string $baseUrl;
    protected ?string $token;
    protected ?string $webhookSecret;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.pacific.url', ''), '/');
        $this->token = config('services.pacific.token');
        $this->webhookSecret = config('services.pacific.webhook_secret');
    }

    /**
     * Ambil daftar produk aktif dari PacificV4 API
     *
     * @return array
     */
    public function getProducts(): array
    {
        try {
            $client = Http::timeout(5)->withoutVerifying();

            if ($this->token) {
                $client = $client->withToken($this->token);
            }

            $response = $client->get("{$this->baseUrl}/landingpage/products");

            if ($response->successful() && $response->json('success')) {
                return $response->json('data') ?? [];
            }

            Log::warning('PacificV4 getProducts unsuccessful: ' . $response->body());
            return $this->getFallbackProducts();
        } catch (\Exception $e) {
            Log::error('PacificV4 getProducts failed: ' . $e->getMessage());
            return $this->getFallbackProducts();
        }
    }

    /**
     * Ambil daftar cabang aktif dari PacificV4 API
     *
     * @return array
     */
    public function getCabang(): array
    {
        try {
            $client = Http::timeout(5)->withoutVerifying();

            if ($this->token) {
                $client = $client->withToken($this->token);
            }

            $response = $client->get("{$this->baseUrl}/landingpage/cabang");

            if ($response->successful() && $response->json('success')) {
                $data = $response->json('data') ?? [];
                if (!empty($data)) {
                    return $data;
                }
            }

            return $this->getFallbackCabang();
        } catch (\Exception $e) {
            Log::warning('PacificV4 getCabang failed: ' . $e->getMessage());
            return $this->getFallbackCabang();
        }
    }

    /**
     * Fallback data cabang resmi Pacific / Makmur Permata dengan koordinat presisi
     * Fallback data mitra distribusi resmi Pacific / Makmur Permata dengan koordinat presisi
     */
    public function getFallbackCabang(): array
    {
        return [
            [
                'kode_cabang'    => 'PST',
                'nama_cabang'    => 'Kantor Pusat & Pabrik Utama',
                'nama_cabang'    => 'PT Makmur Permata',
                'nama_pt'        => 'PT Makmur Permata',
                'kota'           => 'Tasikmalaya',
                'wilayah'        => 'Jawa Barat',
                'alamat_cabang'  => 'Jl. Perintis Kemerdekaan No. 160, Karsamenak, Kawalu, Kota Tasikmalaya, Jawa Barat 46182',
                'telepon_cabang' => '(0265) 331821',
                'wa_cabang'      => '6281288990011',
                'lat'            => -7.3582,
                'lng'            => 108.2144,
                'tipe'           => 'Kantor Pusat & Pabrik',
                'jam_operasional'=> 'Senin - Sabtu: 08.00 - 17.00 WIB',
            ],
            [
                'kode_cabang'    => 'TSM',
                'nama_cabang'    => 'Cabang Tasikmalaya',
                'nama_cabang'    => 'PT. CAHAYA RIANG GALUNGGUNG',
                'nama_pt'        => 'PT. CAHAYA RIANG GALUNGGUNG',
                'kota'           => 'Tasikmalaya',
                'wilayah'        => 'Jawa Barat',
                'alamat_cabang'  => 'Jl. SL Tobing No. 99, Mangkubumi, Kota Tasikmalaya, Jawa Barat',
                'telepon_cabang' => '(0265) 345890',
                'wa_cabang'      => '6281288990011',
                'lat'            => -7.3391,
                'lng'            => 108.2045,
                'tipe'           => 'Gudang & Distribusi',
                'tipe'           => 'Mitra Distribusi Resmi',
                'jam_operasional'=> 'Senin - Sabtu: 08.00 - 17.00 WIB',
            ],
            [
                'kode_cabang'    => 'BDG',
                'nama_cabang'    => 'Cabang Bandung',
                'nama_cabang'    => 'PT. INTIRASA PANGAN PERSADA',
                'nama_pt'        => 'PT. INTIRASA PANGAN PERSADA',
                'kota'           => 'Bandung',
                'wilayah'        => 'Jawa Barat',
                'alamat_cabang'  => 'Kawasan Pergudangan Soekarno Hatta No. 438, Batununggal, Kota Bandung, Jawa Barat',
                'telepon_cabang' => '(022) 7564882',
                'wa_cabang'      => '6281288990011',
                'lat'            => -6.9482,
                'lng'            => 107.6186,
                'tipe'           => 'Cabang Distribusi',
                'tipe'           => 'Mitra Distribusi Resmi',
                'jam_operasional'=> 'Senin - Sabtu: 08.00 - 17.00 WIB',
            ],
            [
                'kode_cabang'    => 'BGR',
                'nama_cabang'    => 'Cabang Bogor',
                'nama_cabang'    => 'PT. ASIA BOGOR DISTRIBUSI',
                'nama_pt'        => 'PT. ASIA BOGOR DISTRIBUSI',
                'kota'           => 'Bogor',
                'wilayah'        => 'Jawa Barat',
                'alamat_cabang'  => 'Jl. Raya Kedung Halang No. 88, Bogor Utara, Kota Bogor, Jawa Barat',
                'telepon_cabang' => '(0251) 8345221',
                'wa_cabang'      => '6281288990011',
                'lat'            => -6.5598,
                'lng'            => 106.7925,
                'tipe'           => 'Cabang Distribusi',
                'tipe'           => 'Mitra Distribusi Resmi',
                'jam_operasional'=> 'Senin - Sabtu: 08.00 - 17.00 WIB',
            ],
            [
                'kode_cabang'    => 'SKB',
                'nama_cabang'    => 'Cabang Sukabumi',
                'nama_cabang'    => 'PT. RASA UTAMA GEMILANG',
                'nama_pt'        => 'PT. RASA UTAMA GEMILANG',
                'kota'           => 'Sukabumi',
                'wilayah'        => 'Jawa Barat',
                'alamat_cabang'  => 'Jl. Pelabuhan II No. 145, Cikondang, Citamiang, Kota Sukabumi, Jawa Barat',
                'telepon_cabang' => '(0266) 223419',
                'wa_cabang'      => '6281288990011',
                'lat'            => -6.9277,
                'lng'            => 106.9299,
                'tipe'           => 'Cabang Distribusi',
                'tipe'           => 'Mitra Distribusi Resmi',
                'jam_operasional'=> 'Senin - Sabtu: 08.00 - 17.00 WIB',
            ],
            [
                'kode_cabang'    => 'GRT',
                'nama_cabang'    => 'Cabang Garut',
                'nama_cabang'    => 'PT. GARUT CAHAYA PERKASA',
                'nama_pt'        => 'PT. GARUT CAHAYA PERKASA',
                'kota'           => 'Garut',
                'wilayah'        => 'Jawa Barat',
                'alamat_cabang'  => 'Jl. Patriot No. 12, Tarogong Kidul, Kabupaten Garut, Jawa Barat',
                'telepon_cabang' => '(0262) 238910',
                'wa_cabang'      => '6281288990011',
                'lat'            => -7.2278,
                'lng'            => 107.9087,
                'tipe'           => 'Cabang Distribusi',
                'tipe'           => 'Mitra Distribusi Resmi',
                'jam_operasional'=> 'Senin - Sabtu: 08.00 - 17.00 WIB',
            ],
            [
                'kode_cabang'    => 'CRB',
                'nama_cabang'    => 'Cabang Cirebon',
                'nama_cabang'    => 'PT. SUBUR MAKMUR ALAMI',
                'nama_pt'        => 'PT. SUBUR MAKMUR ALAMI',
                'kota'           => 'Cirebon',
                'wilayah'        => 'Jawa Barat',
                'alamat_cabang'  => 'Jl. Brigjen Dharsono By Pass No. 78, Sunyaragi, Kesambi, Kota Cirebon, Jawa Barat',
                'telepon_cabang' => '(0231) 487211',
                'wa_cabang'      => '6281288990011',
                'lat'            => -6.7320,
                'lng'            => 108.5523,
                'tipe'           => 'Cabang Distribusi',
                'tipe'           => 'Mitra Distribusi Resmi',
                'jam_operasional'=> 'Senin - Sabtu: 08.00 - 17.00 WIB',
            ],
            [
                'kode_cabang'    => 'PWK',
                'nama_cabang'    => 'Cabang Purwakarta',
                'nama_cabang'    => 'PT. INTIRASA ALAMI SEJAHTERA',
                'nama_pt'        => 'PT. INTIRASA ALAMI SEJAHTERA',
                'kota'           => 'Purwakarta',
                'wilayah'        => 'Jawa Barat',
                'alamat_cabang'  => 'Jl. Raya Sadang-Subang No. 45, Campaka, Kabupaten Purwakarta, Jawa Barat',
                'telepon_cabang' => '(0264) 8223190',
                'wa_cabang'      => '6281288990011',
                'lat'            => -6.5385,
                'lng'            => 107.4447,
                'tipe'           => 'Cabang Distribusi',
                'tipe'           => 'Mitra Distribusi Resmi',
                'jam_operasional'=> 'Senin - Sabtu: 08.00 - 17.00 WIB',
            ],
            [
                'kode_cabang'    => 'BKI',
                'nama_cabang'    => 'Cabang Bekasi',
                'nama_cabang'    => 'PT. SUBUR MAKMUR UTAMA',
                'nama_pt'        => 'PT. SUBUR MAKMUR UTAMA',
                'kota'           => 'Bekasi',
                'wilayah'        => 'DKI Jakarta & Sekitarnya',
                'alamat_cabang'  => 'Kawasan Niaga Kalimalang, Jl. KH. Noer Ali No. 28, Bekasi Barat, Kota Bekasi',
                'telepon_cabang' => '(021) 88965412',
                'wa_cabang'      => '6281288990011',
                'lat'            => -6.2383,
                'lng'            => 106.9756,
                'tipe'           => 'Cabang Distribusi',
                'tipe'           => 'Mitra Distribusi Resmi',
                'jam_operasional'=> 'Senin - Sabtu: 08.00 - 17.00 WIB',
            ],
            [
                'kode_cabang'    => 'TGR',
                'nama_cabang'    => 'Cabang Tangerang',
                'nama_cabang'    => 'PT. MAKMUR ANUGRAH DISTRIBUSINDO',
                'nama_pt'        => 'PT. MAKMUR ANUGRAH DISTRIBUSINDO',
                'kota'           => 'Tangerang',
                'wilayah'        => 'Banten',
                'alamat_cabang'  => 'Jl. Daan Mogot KM 19 No. 55, Batuceper, Kota Tangerang, Banten',
                'telepon_cabang' => '(021) 55789123',
                'wa_cabang'      => '6281288990011',
                'lat'            => -6.1783,
                'lng'            => 106.6319,
                'tipe'           => 'Cabang Distribusi',
                'tipe'           => 'Mitra Distribusi Resmi',
                'jam_operasional'=> 'Senin - Sabtu: 08.00 - 17.00 WIB',
            ],
            [
                'kode_cabang'    => 'BTN',
                'nama_cabang'    => 'Cabang Serang Banten',
                'nama_cabang'    => 'PT. BANTEN MAJU JAYA',
                'nama_pt'        => 'PT. BANTEN MAJU JAYA',
                'kota'           => 'Serang',
                'wilayah'        => 'Banten',
                'alamat_cabang'  => 'Jl. Raya Jakarta - Serang KM 4, Kalodran, Walantaka, Kota Serang, Banten',
                'telepon_cabang' => '(0254) 281902',
                'wa_cabang'      => '6281288990011',
                'lat'            => -6.1104,
                'lng'            => 106.1608,
                'tipe'           => 'Cabang Distribusi',
                'tipe'           => 'Mitra Distribusi Resmi',
                'jam_operasional'=> 'Senin - Sabtu: 08.00 - 17.00 WIB',
            ],
            [
                'kode_cabang'    => 'PWT',
                'nama_cabang'    => 'Cabang Purwokerto',
                'nama_cabang'    => 'PT. CAKRAWALA PANGAN DISTRIBUSI',
                'nama_pt'        => 'PT. CAKRAWALA PANGAN DISTRIBUSI',
                'kota'           => 'Purwokerto',
                'wilayah'        => 'Jawa Tengah',
                'alamat_cabang'  => 'Jl. Gerilya No. 89, Karangklesem, Purwokerto Selatan, Kabupaten Banyumas, Jawa Tengah',
                'telepon_cabang' => '(0281) 635890',
                'wa_cabang'      => '6281288990011',
                'lat'            => -7.4243,
                'lng'            => 109.2391,
                'tipe'           => 'Cabang Distribusi',
                'tipe'           => 'Mitra Distribusi Resmi',
                'jam_operasional'=> 'Senin - Sabtu: 08.00 - 17.00 WIB',
            ],
            [
                'kode_cabang'    => 'TGL',
                'nama_cabang'    => 'Cabang Tegal',
                'nama_cabang'    => 'PT. SUBUR MAKMUR ALAMI',
                'nama_pt'        => 'PT. SUBUR MAKMUR ALAMI',
                'kota'           => 'Tegal',
                'wilayah'        => 'Jawa Tengah',
                'alamat_cabang'  => 'Jl. Kolonel Sugiono No. 112, Kemandungan, Kota Tegal, Jawa Tengah',
                'telepon_cabang' => '(0283) 351290',
                'wa_cabang'      => '6281288990011',
                'lat'            => -6.8694,
                'lng'            => 109.1402,
                'tipe'           => 'Cabang Distribusi',
                'tipe'           => 'Mitra Distribusi Resmi',
                'jam_operasional'=> 'Senin - Sabtu: 08.00 - 17.00 WIB',
            ],
            [
                'kode_cabang'    => 'SMR',
                'nama_cabang'    => 'Cabang Semarang',
                'nama_cabang'    => 'PT. PANGAN SEMARANG SEJAHTERA',
                'nama_pt'        => 'PT. PANGAN SEMARANG SEJAHTERA',
                'kota'           => 'Semarang',
                'wilayah'        => 'Jawa Tengah',
                'alamat_cabang'  => 'Kawasan Industri Candi Blok C No. 8, Ngaliyan, Kota Semarang, Jawa Tengah',
                'telepon_cabang' => '(024) 7619820',
                'wa_cabang'      => '6281288990011',
                'lat'            => -6.9667,
                'lng'            => 110.4167,
                'tipe'           => 'Cabang Distribusi',
                'tipe'           => 'Mitra Distribusi Resmi',
                'jam_operasional'=> 'Senin - Sabtu: 08.00 - 17.00 WIB',
            ],
            [
                'kode_cabang'    => 'KLT',
                'nama_cabang'    => 'Cabang Klaten & Solo',
                'nama_cabang'    => 'PT. INTI SARI CAPSAICINDO',
                'nama_pt'        => 'PT. INTI SARI CAPSAICINDO',
                'kota'           => 'Klaten',
                'wilayah'        => 'Jawa Tengah',
                'alamat_cabang'  => 'Jl. Raya Yogya-Solo KM 12, Delanggu, Kabupaten Klaten, Jawa Tengah',
                'telepon_cabang' => '(0272) 321890',
                'wa_cabang'      => '6281288990011',
                'lat'            => -7.7056,
                'lng'            => 110.6067,
                'tipe'           => 'Cabang Distribusi',
                'tipe'           => 'Mitra Distribusi Resmi',
                'jam_operasional'=> 'Senin - Sabtu: 08.00 - 17.00 WIB',
            ],
            [
                'kode_cabang'    => 'SBY',
                'nama_cabang'    => 'Cabang Surabaya',
                'nama_cabang'    => 'PT. LANGGENG KARYA ABHINAYA',
                'nama_pt'        => 'PT. LANGGENG KARYA ABHINAYA',
                'kota'           => 'Surabaya',
                'wilayah'        => 'Jawa Timur',
                'alamat_cabang'  => 'Kompleks Pergudangan Margomulyo Indah Blok B-15, Kota Surabaya, Jawa Timur',
                'telepon_cabang' => '(031) 7498120',
                'wa_cabang'      => '6281288990011',
                'lat'            => -7.2575,
                'lng'            => 112.7521,
                'tipe'           => 'Cabang Distribusi',
                'tipe'           => 'Mitra Distribusi Resmi',
                'jam_operasional'=> 'Senin - Sabtu: 08.00 - 17.00 WIB',
            ],
            [
                'kode_cabang'    => 'MLG',
                'nama_cabang'    => 'Cabang Malang',
                'nama_cabang'    => 'PT. INTIRASA ALAMI SEJAHTERA',
                'nama_pt'        => 'PT. INTIRASA ALAMI SEJAHTERA',
                'kota'           => 'Malang',
                'wilayah'        => 'Jawa Timur',
                'alamat_cabang'  => 'Jl. Raya Kebonagung No. 77, Pakisaji, Kabupaten Malang, Jawa Timur',
                'telepon_cabang' => '(0341) 801923',
                'wa_cabang'      => '6281288990011',
                'lat'            => -7.9666,
                'lng'            => 112.6326,
                'tipe'           => 'Cabang Distribusi',
                'tipe'           => 'Mitra Distribusi Resmi',
                'jam_operasional'=> 'Senin - Sabtu: 08.00 - 17.00 WIB',
            ],
        ];
    }

    /**
     * Fallback produk jika server PacificV4 tidak dapat dihubungi
     */
    protected function getFallbackProducts(): array
    {
        return [
            [
                'kode_produk' => 'P1000',
                'nama_produk' => 'PREMIUM POUCH 1000 GR',
                'short_name' => 'Premium Pouch 1000 Gr',
                'kategori' => 'SWAN',
                'jenis_produk' => 'SAUS PREMIUM',
                'satuan' => 'DUS',
                'isi_dus' => '12 Pcs/Dus',
                'type' => 'Standing Pouch',
                'image' => 'swan-pouch.png',
                'harga_dus' => 94595,
                'harga_pcs' => 0,
            ],
            [
                'kode_produk' => 'AB',
                'nama_produk' => 'AIDA BESAR 500 GR',
                'short_name' => 'Aida Besar 500 Gr',
                'kategori' => 'AIDA',
                'jenis_produk' => 'CABE GILING',
                'satuan' => 'DUS',
                'isi_dus' => '30 Pcs/Dus',
                'type' => 'Cabe Bubuk Alami',
                'image' => 'aida-pouch.png',
                'harga_dus' => 798490,
                'harga_pcs' => 0,
            ],
            [
                'kode_produk' => 'PP500',
                'nama_produk' => 'PREMIUM POUCH 500 GR',
                'short_name' => 'Premium Pouch 500 Gr',
                'kategori' => 'SWAN',
                'jenis_produk' => 'SAUS PREMIUM',
                'satuan' => 'DUS',
                'isi_dus' => '12 Pcs/Dus',
                'type' => 'Standing Pouch',
                'image' => 'swan-pouch.png',
                'harga_dus' => 63000,
                'harga_pcs' => 5250,
            ],
            [
                'kode_produk' => 'AR',
                'nama_produk' => 'AIDA RENTENG 25 GR',
                'short_name' => 'Aida Renteng 25 Gr',
                'kategori' => 'AIDA',
                'jenis_produk' => 'CABE GILING',
                'satuan' => 'DUS',
                'isi_dus' => '240 Pcs/Dus',
                'type' => 'Cabe Bubuk Alami',
                'image' => 'aida-pouch.png',
                'harga_dus' => 394570,
                'harga_pcs' => 0,
            ],
            [
                'kode_produk' => 'DEP',
                'nama_produk' => 'SAUS EXTRA PEDAS',
                'short_name' => 'Saus Extra Pedas',
                'kategori' => 'SWAN',
                'jenis_produk' => 'SAOS BAWANG',
                'satuan' => 'DUS',
                'isi_dus' => '20 Pcs/Dus',
                'type' => 'Kemasan Sachet',
                'image' => 'swan-sachet.png',
                'harga_dus' => 41563,
                'harga_pcs' => 0,
            ],
            [
                'kode_produk' => 'SP8',
                'nama_produk' => 'SAUS STICK PREMIUM',
                'short_name' => 'Saus Stick Premium',
                'kategori' => 'SWAN',
                'jenis_produk' => 'SAUS PREMIUM',
                'satuan' => 'DUS',
                'isi_dus' => '480 Pcs/Dus',
                'type' => 'Kemasan Sachet',
                'image' => 'swan-sachet.png',
                'harga_dus' => 53813,
                'harga_pcs' => 0,
            ],
        ];
    }

    /**
     * Kirim data komplain ke PacificV4 via API (/api/wa-complain/store)
     * Data langsung masuk ke dashboard /wa-komplain di PacificV4
     *
     * @param array $data
     * @param \Illuminate\Http\UploadedFile|null $lampiran
     * @return array
     */
    public function kirimKomplain(array $data, $lampiran = null): array
    {
        try {
            // Format kategori label yang ramah
            $kategoriLabel = match ($data['kategori'] ?? '') {
                'kualitas_makanan' => 'Kualitas Produk & Makanan',
                'pelayanan_outlet' => 'Pelayanan Staf Outlet',
                'pesanan_kurang' => 'Pesanan Kurang / Salah Item',
                'kebersihan' => 'Kebersihan & Higienitas',
                'pembayaran' => 'Kendala Pembayaran / Kasir',
                default => ucwords(str_replace('_', ' ', $data['kategori'] ?? 'Keluhan Umum')),
            };

            // Bersihkan nomor WhatsApp (standardisasi ke format 628xxx atau 08xxx)
            $waNumber = preg_replace('/[^0-9]/', '', $data['no_hp'] ?? '');
            if (str_starts_with($waNumber, '0')) {
                $waNumber = '62' . substr($waNumber, 1);
            }

            // Simpan lampiran bukti jika ada
            $lampiranUrl = null;
            if ($lampiran) {
                try {
                    $ext = $lampiran->getClientOriginalExtension();
                    $filename = 'bukti_' . time() . '_' . uniqid() . '.' . $ext;
                    $uploadPath = public_path('uploads/komplain');
                    if (!file_exists($uploadPath)) {
                        mkdir($uploadPath, 0755, true);
                    }
                    $lampiran->move($uploadPath, $filename);
                    $lampiranUrl = asset('uploads/komplain/' . $filename);
                } catch (\Exception $uploadEx) {
                    Log::warning('Gagal memindahkan file lampiran: ' . $uploadEx->getMessage());
                }
            }

            // Susun detail isi komplain
            $isiKomplain = $data['pesan'] ?? '';
            $extraInfo = [];
            if (!empty($data['email'])) {
                $extraInfo[] = "Email: " . $data['email'];
            }
            if (!empty($data['cabang'])) {
                $extraInfo[] = "Cabang / Outlet: " . $data['cabang'];
            }
            if (!empty($data['no_transaksi'])) {
                $extraInfo[] = "No. Transaksi / Struk: " . $data['no_transaksi'];
            }
            if (!empty($lampiranUrl)) {
                $extraInfo[] = "Bukti Foto / Lampiran: " . $lampiranUrl;
            }

            if (!empty($extraInfo)) {
                $isiKomplain .= "\n\n--- [Informasi Tambahan Pengaduan Web] ---\n" . implode("\n", $extraInfo);
            }

            // Susun payload yang diterima oleh Api\WaComplainController@store
            $payload = [
                'wa_number' => $waNumber,
                'nama_pelanggan' => $data['nama'],
                'isi_komplain' => $isiKomplain,
                'kategori_ai' => $kategoriLabel,
                'ringkasan_ai' => "Laporan pengaduan masuk via Formulir Web Landing Page Makmur Permata. Kategori: {$kategoriLabel}." . (!empty($data['no_transaksi']) ? " Ref Struk: {$data['no_transaksi']}." : ""),
                'chat_history' => [
                    [
                        'fromMe' => false,
                        'message' => $data['pesan'],
                        'time' => now()->format('Y-m-d H:i:s'),
                    ],
                    [
                        'fromMe' => true,
                        'message' => "Terima kasih atas laporan Anda. Formulir komplain telah diterima oleh sistem dan sedang ditindaklanjuti oleh tim Customer Care PT Makmur Permata.",
                        'time' => now()->format('Y-m-d H:i:s'),
                    ],
                ],
            ];

            // Tembak API PacificV4 ke endpoint /api/wa-complain/store dengan header X-Webhook-Token
            $client = Http::timeout(15)
                ->withoutVerifying()
                ->withHeaders([
                    'X-Webhook-Token' => $this->webhookSecret,
                    'Accept' => 'application/json',
                ]);

            if ($this->token) {
                $client = $client->withToken($this->token);
            }

            $response = $client->post("{$this->baseUrl}/wa-complain/store", $payload);

            if ($response->successful() && $response->json('success')) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                    'message' => $response->json('message') ?? 'Komplain berhasil dicatat ke sistem PacificV4.',
                ];
            }

            Log::error('PacificV4 wa-complain/store API Error: ' . $response->body());
            return [
                'success' => false,
                'message' => $response->json('message') ?? 'Gagal memproses komplain di sistem pusat.',
                'status' => $response->status(),
            ];
        } catch (\Exception $e) {
            Log::error('PacificV4 Connection Failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Tidak dapat terhubung ke server pusat (' . $e->getMessage() . ').',
            ];
        }
    }
}

