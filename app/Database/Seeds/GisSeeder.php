<?php

namespace App\Database\Seeds;

use App\Libraries\Geometri;
use CodeIgniter\Database\Seeder;

/**
 * Data awal Peta GIS. Aman dijalankan berulang: hanya baris yang belum ada
 * yang ditambahkan, sehingga perubahan admin tidak tertimpa.
 */
class GisSeeder extends Seeder
{
    /** Pin perumahan: mulut jalan kompleks di Gg. Ringinsari. */
    private const PUSAT = [-0.1231566, 109.3938833];

    /** Titik acuan penempatan denah (listing Google Maps). */
    private const ACUAN = [-0.123409, 109.3935816];

    /** Arah gerbang terhadap utara (derajat), mengikuti denah pada desain. */
    private const ARAH_GERBANG = -13.0;

    /**
     * Geseran denah dari titik acuan (meter) ke arah gerbang dan ke kanan. Titik Google
     * Maps berada di atas rumah warga; lahan kosongnya di sisi timurnya.
     */
    private const GESER_DEPAN = 1.3;
    private const GESER_KANAN = 39.0;

    /** nama, slug, ikon Font Awesome, warna */
    private const KATEGORI = [
        ['Pendidikan', 'pendidikan', 'fa-school', '#2563a8'],
        ['Rumah Sakit', 'rumah-sakit', 'fa-hospital', '#b3261e'],
        ['Puskesmas', 'puskesmas', 'fa-hand-holding-medical', '#c2410c'],
        ['Klinik', 'klinik', 'fa-clinic-medical', '#be3a6b'],
        ['Apotek', 'apotek', 'fa-pills', '#0f766e'],
        ['Tempat Ibadah', 'tempat-ibadah', 'fa-place-of-worship', '#4d7c0f'],
        ['Minimarket', 'minimarket', 'fa-store', '#a3650b'],
        ['Pasar', 'pasar', 'fa-shopping-basket', '#92400e'],
        ['Perbankan', 'perbankan', 'fa-university', '#1e3a8a'],
        ['SPBU', 'spbu', 'fa-gas-pump', '#7c2d12'],
        ['Kuliner', 'kuliner', 'fa-utensils', '#9d174d'],
        ['Transportasi', 'transportasi', 'fa-plane', '#0369a1'],
        ['Fasilitas Lainnya', 'lainnya', 'fa-map-marker-alt', '#475569'],
    ];

    /**
     * nama, slug kategori, latitude, longitude, alamat, sumber koordinat.
     * Koordinat dan alamat diambil dari peta publik pada 27 Desember 2026.
     */
    private const FASILITAS = [
        ['Alfamart Ringinsari', 'minimarket', -0.1221185, 109.3983307, 'Gg. Ringinsari, Desa Limbung, Kec. Sungai Raya, Kubu Raya', 'Google Maps'],
        ['Alfamart Parit Bugis', 'minimarket', -0.108856, 109.389913, 'Gg. Kartini, Desa Teluk Kapuas, Kec. Sungai Raya, Kubu Raya', 'Google Maps'],
        ['Alfamart Adisucipto Km 17', 'minimarket', -0.1430743, 109.4106681, 'Gg. Aneka, Desa Limbung, Kec. Sungai Raya, Kubu Raya', 'Google Maps'],
        ['Indomaret Fresh Arteri Supadio', 'minimarket', -0.1091732, 109.3899408, 'Jl. Ahmad Yani 2, Desa Limbung, Kec. Sungai Raya, Kubu Raya', 'Google Maps'],
        ['Indomaret Adisucipto', 'minimarket', -0.0957256, 109.3956991, 'Kec. Sungai Raya, Kubu Raya', 'Google Maps'],
        ['Indomaret Point Bandara Supadio', 'minimarket', -0.1466007, 109.4045521, 'Desa Limbung, Kec. Sungai Raya, Kubu Raya', 'Google Maps'],
        ['Puskesmas Sungai Durian', 'puskesmas', -0.1397091, 109.4100208, 'Jl. Adisucipto Km 16,1, Desa Limbung, Kec. Sungai Raya, Kubu Raya', 'Google Maps'],
        ['Puskesmas Sungai Raya Dalam', 'puskesmas', -0.0719878, 109.3627223, 'Jl. Arteri Supadio, Desa Sungai Raya, Kec. Sungai Raya, Kubu Raya', 'Google Maps'],
        ['Bandar Udara Internasional Supadio', 'transportasi', -0.1476038, 109.4052887, 'Desa Limbung, Kec. Sungai Raya, Kubu Raya', 'Google Maps'],
        ['Terminal Bus Sudarso', 'transportasi', -0.0608064, 109.3661241, 'Jl. Adi Sucipto, Kec. Sungai Raya, Kubu Raya', 'OpenStreetMap'],
        ['SPBU Pertamina Ringinsari', 'spbu', -0.1215733, 109.3979865, 'Jl. Ahmad Yani 2, Desa Limbung, Kec. Sungai Raya, Kubu Raya', 'Google Maps'],
        ['SPBU Pertamina Arang Limbung', 'spbu', -0.1218828, 109.4095967, 'Gg. Sabar, Desa Arang Limbung, Kec. Sungai Raya, Kubu Raya', 'Google Maps'],
        ['SPBU Pertamina 64.783.14', 'spbu', -0.0739959, 109.371375, 'Kec. Sungai Raya, Kubu Raya', 'Google Maps'],
        ['Klinik dan Apotek Farma Plus', 'klinik', -0.1186539, 109.3945974, 'Jl. Ahmad Yani 2, Desa Limbung, Kec. Sungai Raya, Kubu Raya', 'Google Maps'],
        ['Klinik Pratama Anugrah Natisa', 'klinik', -0.1044154, 109.3984671, 'Gg. Mandiri 1, Desa Teluk Kapuas, Kec. Sungai Raya, Kubu Raya', 'Google Maps'],
        ['Klinik Pratama Sumarlan', 'klinik', -0.0841972, 109.3775543, 'Kec. Sungai Raya, Kubu Raya', 'Google Maps'],
        ['Apotek Dunia Sehat Ayani', 'apotek', -0.1085017, 109.3896915, 'Jl. Ahmad Yani 2, Desa Limbung, Kec. Sungai Raya, Kubu Raya', 'Google Maps'],
        ['Apotek Seraya', 'apotek', -0.1093873, 109.4002499, 'Desa Arang Limbung, Kec. Sungai Raya, Kubu Raya', 'Google Maps'],
        ['Apotek Arlim Medika', 'apotek', -0.1124576, 109.409076, 'Jl. Adisucipto, Desa Arang Limbung, Kec. Sungai Raya, Kubu Raya', 'Google Maps'],
        ['Rumah Sakit TK II Kartika Husada', 'rumah-sakit', -0.0704254, 109.3770276, 'Kec. Sungai Raya, Kubu Raya', 'OpenStreetMap'],
        ['RSIA Anugrah', 'rumah-sakit', -0.067327, 109.363019, 'Kec. Sungai Raya, Kubu Raya', 'Google Maps'],
        ['RSUD dr. Soedarso', 'rumah-sakit', -0.061577, 109.364627, 'Jl. Dokter Sudarso, Kel. Bangka Belitung Laut, Kec. Pontianak Tenggara, Kota Pontianak', 'Google Maps'],
        ['Surau Nurul Iman', 'tempat-ibadah', -0.1151751, 109.3950819, 'Desa Limbung, Kec. Sungai Raya, Kubu Raya', 'OpenStreetMap'],
        ['Masjid Al Isra', 'tempat-ibadah', -0.1278175, 109.4037185, 'Jl. Ahmad Yani 2, Desa Limbung, Kec. Sungai Raya, Kubu Raya', 'OpenStreetMap'],
        ['Surau Nur Ikhlas', 'tempat-ibadah', -0.128709, 109.3791199, 'Jl. Wonodadi 2, Kec. Sungai Raya, Kubu Raya', 'OpenStreetMap'],
        ['Wihara Purva Vaidurya', 'tempat-ibadah', -0.1314732, 109.4059086, 'Jl. Ahmad Yani 2, Desa Limbung, Kec. Sungai Raya, Kubu Raya', 'OpenStreetMap'],
        ['Gereja Katolik St. Agustinus', 'tempat-ibadah', -0.0894542, 109.3910353, 'Kec. Sungai Raya, Kubu Raya', 'OpenStreetMap'],
        ['SD Negeri 58 Sungai Raya', 'pendidikan', -0.1095559, 109.3952814, 'Gg. Keluarga, Desa Teluk Kapuas, Kec. Sungai Raya, Kubu Raya', 'OpenStreetMap'],
        ['SD Negeri 59 Sungai Raya', 'pendidikan', -0.10489, 109.396797, 'Gg. Wisuda 1, Desa Teluk Kapuas, Kec. Sungai Raya, Kubu Raya', 'OpenStreetMap'],
        ['SMP / SMA Adisucipto', 'pendidikan', -0.1045171, 109.3965307, 'Jl. Adisucipto, Desa Teluk Kapuas, Kec. Sungai Raya, Kubu Raya', 'OpenStreetMap'],
        ['SMP Negeri 1 Sungai Raya', 'pendidikan', -0.1043671, 109.409755, 'Desa Arang Limbung, Kec. Sungai Raya, Kubu Raya', 'OpenStreetMap'],
        ['SMA Negeri 1 Sungai Raya', 'pendidikan', -0.0758206, 109.3757018, 'Jl. Duta Rajawali, Kec. Sungai Raya, Kubu Raya', 'OpenStreetMap'],
        ['Bank Mandiri', 'perbankan', -0.1220624, 109.3982388, 'Gg. Ringinsari, Desa Limbung, Kec. Sungai Raya, Kubu Raya', 'Google Maps'],
        ['Bank BRI Unit Arteri', 'perbankan', -0.0871366, 109.3693086, 'Jl. Ahmad Yani 2, Kec. Sungai Raya, Kubu Raya', 'Google Maps'],
        ['Bank Syariah Indonesia', 'perbankan', -0.0862363, 109.3694866, 'Jl. Ahmad Yani 2, Kec. Sungai Raya, Kubu Raya', 'Google Maps'],
        ['Pasar Bahagia Kuala Dua', 'pasar', -0.1505505, 109.4173063, 'Kec. Sungai Raya, Kubu Raya', 'Google Maps'],
        ['Pasar Pagi Nurul Huda', 'pasar', -0.0811938, 109.3791594, 'Kec. Sungai Raya, Kubu Raya', 'Google Maps'],
        ['RM Family Saiyo 2', 'kuliner', -0.1292102, 109.3928859, 'Jl. Angkasa Pura 2, Desa Limbung, Kec. Sungai Raya, Kubu Raya', 'OpenStreetMap'],
        ['Limboeng Coffee', 'kuliner', -0.1331154, 109.4104874, 'Jl. Adisucipto, Desa Arang Limbung, Kec. Sungai Raya, Kubu Raya', 'OpenStreetMap'],
        ['Rumah Makan Simpang Ampek', 'kuliner', -0.1427253, 109.4106786, 'Jl. Adisucipto, Desa Limbung, Kec. Sungai Raya, Kubu Raya', 'OpenStreetMap'],
        ['Transmart Kubu Raya', 'lainnya', -0.0776424, 109.3678135, 'Kec. Sungai Raya, Kubu Raya', 'OpenStreetMap'],
        ['Gaia Bumi Raya City', 'lainnya', -0.0778783, 109.3675781, 'Jl. Arteri Supadio, Kec. Sungai Raya, Kubu Raya', 'OpenStreetMap'],
        ['Polda Kalimantan Barat', 'lainnya', -0.0687403, 109.3615546, 'Kec. Sungai Raya, Kubu Raya', 'OpenStreetMap'],
    ];

    public function run()
    {
        $this->db->transException(true)->transStart();
        $this->pengaturan();
        $this->kavling();
        $this->jalan();
        $this->kategori();
        $this->fasilitas();
        $this->db->transComplete();
    }

    private function tambah(string $tabel, array $kunci, array $data): void
    {
        if ($this->db->table($tabel)->where($kunci)->countAllResults() === 0) {
            $waktu = date('Y-m-d H:i:s');
            $this->db->table($tabel)->insert($kunci + $data + ['created_at' => $waktu, 'updated_at' => $waktu]);
        }
    }

    private function pengaturan(): void
    {
        $this->tambah('gis_settings', ['id' => 1], [
            'nama'            => 'Naila Residence',
            'alamat'          => 'Jl. Ringin Sari, Kubu Raya, Kalimantan Barat',
            'latitude'        => self::PUSAT[0],
            'longitude'       => self::PUSAT[1],
            'google_maps_url' => 'https://maps.app.goo.gl/LHvxzPv6DK8PzGob8',
            'zoom_awal'       => 20,
            'radius_maks_m'   => 10000,
        ]);
    }

    /**
     * Mengubah posisi pada denah (meter) menjadi [lat, lng].
     * $depan: jarak ke arah gerbang; $kanan: jarak dari as jalan ke sisi Blok B.
     */
    private function titik(float $depan, float $kanan): array
    {
        $depan += self::GESER_DEPAN;
        $kanan += self::GESER_KANAN;
        $sudut = deg2rad(self::ARAH_GERBANG);
        $utara = $depan * cos($sudut) - $kanan * sin($sudut);
        $timur = $depan * sin($sudut) + $kanan * cos($sudut);
        $meter = deg2rad(1) * Geometri::RADIUS_BUMI;

        return [
            round(self::ACUAN[0] + $utara / $meter, 8),
            round(self::ACUAN[1] + $timur / ($meter * cos(deg2rad(self::ACUAN[0]))), 8),
        ];
    }

    private function kotak(float $d1, float $d2, float $k1, float $k2): string
    {
        return Geometri::keGeoJson([
            $this->titik($d1, $k1), $this->titik($d2, $k1), $this->titik($d2, $k2), $this->titik($d1, $k2),
        ]);
    }

    /**
     * Susunan dan ukuran mengikuti images/Kpr1.jpg: kavling dalam 9 x 18 m,
     * kavling depan 19 x 9 m, koridor jalan 4 m. Batasnya simulasi, bukan
     * hasil pengukuran lapangan.
     */
    private function kavling(): void
    {
        $muka = 17.5;
        foreach (['A' => [-1, '#6bfac3'], 'B' => [1, '#ffd375']] as $blok => [$sisi, $warna]) {
            for ($no = 1; $no <= 6; $no++) {
                $depan = $no <= 2;
                if ($depan) {
                    // Nomor 1 di sisi luar, nomor 2 di samping jalan kompleks.
                    [$k1, $k2] = $no === 1 ? [20, 11] : [11, 2];
                    $geometry  = $this->kotak($muka - 19, $muka, $sisi * $k1, $sisi * $k2);
                } else {
                    $ujung    = $muka - 19 - ($no - 3) * 9;
                    $geometry = $this->kotak($ujung - 9, $ujung, $sisi * 20, $sisi * 2);
                }
                $this->tambah('gis_kavling', ['kode' => $blok . $no], [
                    'label'         => $blok . $no,
                    'blok'          => $blok,
                    'tipe'          => '65',
                    'luas_tanah'    => 165,
                    'luas_bangunan' => 65,
                    'kamar_tidur'   => 2,
                    'kamar_mandi'   => 2,
                    'harga_cash'    => $depan ? 505000000 : 475000000,
                    'harga_kredit'  => $depan ? 525000000 : 485000000,
                    'status'        => 'tersedia',
                    'deskripsi'     => $depan ? 'Bagian depan komplek' : 'Bagian dalam komplek',
                    'warna'         => $warna,
                    'geometry'      => $geometry,
                    'data_contoh'   => 1,
                ]);
            }
        }
    }

    private function jalan(): void
    {
        $this->tambah('gis_jalan', ['nama' => 'Jalan Kompleks Naila Residence'], [
            'label'       => 'Jalan kompleks',
            'jenis'       => 'Jalan lingkungan',
            'lebar'       => 3.5,
            'warna'       => '#62736f',
            'deskripsi'   => 'Jalan utama kompleks dari gerbang di Gg. Ringinsari.',
            'geometry'    => $this->kotak(-37.5, 18.5, -1.75, 1.75),
            'data_contoh' => 1,
        ]);
    }

    private function kategori(): void
    {
        foreach (self::KATEGORI as $i => [$nama, $slug, $ikon, $warna]) {
            $this->tambah('gis_kategori_fasilitas', ['slug' => $slug], [
                'nama' => $nama, 'ikon' => $ikon, 'warna' => $warna, 'urutan' => $i + 1,
            ]);
        }
    }

    private function fasilitas(): void
    {
        $kategori = array_column($this->db->table('gis_kategori_fasilitas')->get()->getResultArray(), 'id', 'slug');
        $pusat    = $this->db->table('gis_settings')->where('id', 1)->get()->getRowArray();

        foreach (self::FASILITAS as [$nama, $slug, $lat, $lng, $alamat, $sumber]) {
            $jarak = Geometri::haversine((float) $pusat['latitude'], (float) $pusat['longitude'], $lat, $lng);
            if (! Geometri::dalamRadius($jarak, (float) $pusat['radius_maks_m'])) {
                continue;
            }
            $this->tambah('gis_fasilitas', ['nama' => $nama, 'latitude' => $lat, 'longitude' => $lng], [
                'kategori_id' => $kategori[$slug],
                'alamat'      => $alamat,
                'jarak_m'     => round($jarak, 3),
                'sumber'      => $sumber,
            ]);
        }
    }
}
