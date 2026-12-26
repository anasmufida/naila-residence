<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\Geometri;
use App\Models\ModelAuth;
use App\Models\ModelGisFasilitas;
use App\Models\ModelGisJalan;
use App\Models\ModelGisKavling;
use App\Models\ModelGisPengaturan;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;

class Gis extends BaseController
{
    /** Batas atas radius fasilitas yang boleh diatur admin. */
    private const RADIUS_TERBESAR = 10000;

    private const PESAN = [
        'required'              => '{field} wajib diisi.',
        'max_length'            => '{field} maksimal {param} karakter.',
        'decimal'               => '{field} harus berupa angka.',
        'is_natural'            => '{field} harus berupa bilangan bulat.',
        'greater_than'          => '{field} harus lebih dari {param}.',
        'greater_than_equal_to' => '{field} minimal {param}.',
        'less_than_equal_to'    => '{field} maksimal {param}.',
        'in_list'               => '{field} tidak dikenal.',
        'is_unique'             => '{field} sudah digunakan.',
        'is_not_unique'         => '{field} tidak dikenal.',
        'regex_match'           => 'Format {field} tidak sesuai.',
        'valid_url_strict'      => '{field} harus berupa tautan https yang sah.',
    ];

    private ModelGisPengaturan $pengaturan;
    private ModelGisKavling $kavling;
    private ModelGisJalan $jalan;
    private ModelGisFasilitas $fasilitas;

    public function __construct()
    {
        $this->pengaturan = new ModelGisPengaturan();
        $this->kavling    = new ModelGisKavling();
        $this->jalan      = new ModelGisJalan();
        $this->fasilitas  = new ModelGisFasilitas();
    }

    // ------------------------------------------------------------------ halaman

    public function index()
    {
        return $this->halaman('v_gis_kelola', 'Kelola peta', [
            'status' => ModelGisKavling::STATUS,
            'kategori' => $this->fasilitas->kategori(),
            'blok'   => array_column($this->kavling->select('blok')->distinct()->orderBy('blok')->findAll(), 'blok'),
        ]);
    }

    public function denah()
    {
        return $this->halaman('v_gis_denah', 'Tambah denah', [
            'status' => ModelGisKavling::STATUS,
            'jenis'  => ModelGisJalan::JENIS,
        ]);
    }

    public function daftarFasilitas()
    {
        return $this->halaman('v_gis_fasilitas', 'Fasilitas terdekat', ['kategori' => $this->fasilitas->kategori()]);
    }

    public function formFasilitas($id = null)
    {
        $data = $id === null ? null : $this->fasilitas->find((int) $id);
        if ($id !== null && $data === null) {
            throw PageNotFoundException::forPageNotFound('Fasilitas tidak ditemukan');
        }

        return $this->halaman('v_gis_fasilitas_form', $id === null ? 'Tambah fasilitas' : 'Edit fasilitas', [
            'kategori'  => $this->fasilitas->kategori(),
            'fasilitas' => $data,
        ]);
    }

    public function lokasi()
    {
        return $this->halaman('v_gis_lokasi', 'Pengaturan lokasi', ['radiusTerbesar' => self::RADIUS_TERBESAR]);
    }

    private function halaman(string $view, string $judul, array $data): string
    {
        return view('backend/gis/' . $view, $data + [
            'title'      => $judul,
            'data_admin' => (new ModelAuth())->dataAdmin(),
            'pengaturan' => $this->pengaturan->ambil(),
        ]);
    }

    // --------------------------------------------------------------------- data

    public function data()
    {
        return $this->response->setJSON([
            'csrf'       => csrf_hash(),
            'pengaturan' => $this->pengaturan->ambil(),
            'status'     => ModelGisKavling::STATUS,
            'kavling'    => $this->kavling->daftar(),
            'jalan'      => $this->jalan->daftar(),
            'fasilitas'  => $this->fasilitas->daftar(),
        ]);
    }

    // --------------------------------------------------------- kavling dan jalan

    public function simpanKavling($id = null)
    {
        $id = (int) $id;

        return $this->simpanPolygon($this->kavling, 'Kavling', $id, [
            'kode'          => ['Kode kavling', "required|max_length[20]|regex_match[/^[A-Z0-9][A-Z0-9 ._-]*$/]|is_unique[gis_kavling.kode,id,{$id}]"],
            'label'         => ['Label peta', 'required|max_length[50]'],
            'blok'          => ['Nama blok', 'required|max_length[20]'],
            'tipe'          => ['Tipe rumah', 'permit_empty|max_length[50]'],
            'luas_tanah'    => ['Luas tanah', 'permit_empty|decimal|greater_than_equal_to[0]|less_than_equal_to[1000000]'],
            'luas_bangunan' => ['Luas bangunan', 'permit_empty|decimal|greater_than_equal_to[0]|less_than_equal_to[1000000]'],
            'kamar_tidur'   => ['Jumlah kamar tidur', 'permit_empty|is_natural|less_than_equal_to[50]'],
            'kamar_mandi'   => ['Jumlah kamar mandi', 'permit_empty|is_natural|less_than_equal_to[50]'],
            'harga_cash'    => ['Harga cash', 'permit_empty|is_natural|less_than_equal_to[1000000000000]'],
            'harga_kredit'  => ['Harga kredit', 'permit_empty|is_natural|less_than_equal_to[1000000000000]'],
            'status'        => ['Status rumah', 'required|in_list[' . implode(',', array_keys(ModelGisKavling::STATUS)) . ']'],
            'warna'         => ['Warna poligon', 'required|regex_match[/^#[0-9a-fA-F]{6}$/]'],
            'deskripsi'     => ['Deskripsi', 'permit_empty|max_length[2000]'],
            'data_contoh'   => ['Penanda data contoh', 'permit_empty|in_list[0,1]'],
        ], ['kode' => strtoupper($this->teks('kode'))]);
    }

    public function simpanJalan($id = null)
    {
        $id = (int) $id;

        return $this->simpanPolygon($this->jalan, 'Jalan', $id, [
            'nama'        => ['Nama jalan', "required|max_length[100]|is_unique[gis_jalan.nama,id,{$id}]"],
            'label'       => ['Label peta', 'required|max_length[50]'],
            'jenis'       => ['Jenis jalan', 'required|in_list[' . implode(',', ModelGisJalan::JENIS) . ']'],
            'lebar'       => ['Lebar jalan', 'required|decimal|greater_than[0]|less_than_equal_to[100]'],
            'warna'       => ['Warna poligon', 'required|regex_match[/^#[0-9a-fA-F]{6}$/]'],
            'deskripsi'   => ['Deskripsi', 'permit_empty|max_length[2000]'],
            'data_contoh' => ['Penanda data contoh', 'permit_empty|in_list[0,1]'],
        ]);
    }

    public function hapusKavling($id)
    {
        return $this->hapus($this->kavling, 'Kavling', (int) $id);
    }

    public function hapusJalan($id)
    {
        return $this->hapus($this->jalan, 'Jalan', (int) $id);
    }

    public function ubahStatus($id)
    {
        $status = $this->teks('status');
        if (! isset(ModelGisKavling::STATUS[$status])) {
            return $this->gagal('Status rumah tidak dikenal.');
        }
        $kavling = $this->kavling->find((int) $id);
        if ($kavling === null) {
            return $this->gagal('Kavling tidak ditemukan.', [], 404);
        }
        $this->kavling->update($kavling['id'], ['status' => $status]);

        return $this->berhasil("Status {$kavling['label']} diubah menjadi " . ModelGisKavling::STATUS[$status] . '.');
    }

    /**
     * Alur simpan bersama untuk polygon kavling dan jalan.
     *
     * @param ModelGisJalan|ModelGisKavling $model
     */
    private function simpanPolygon($model, string $nama, int $id, array $aturan, array $ganti = [])
    {
        $data = $this->validasi($aturan, $ganti);
        if ($data instanceof ResponseInterface) {
            return $data;
        }
        $data['data_contoh'] = (int) $data['data_contoh'];

        $titik = Geometri::dariGeoJson($this->teks('geometry'));
        $salah = $titik === null ? 'Koordinat poligon tidak lengkap atau formatnya salah.' : Geometri::periksa($titik);
        if ($salah !== null) {
            return $this->gagal($salah, ['geometry' => $salah]);
        }
        $data['geometry'] = Geometri::keGeoJson($titik);

        $db = db_connect();
        $db->transException(true)->transStart();
        // Kunci bersama: dua admin tidak bisa menyimpan area yang sama bersamaan.
        $this->pengaturan->ambil(true);

        if ($id > 0 && $model->find($id) === null) {
            $db->transRollback();

            return $this->gagal("{$nama} tidak ditemukan.", [], 404);
        }
        $salah = $this->cariTumpangTindih($model, $id, $titik);
        if ($salah !== null) {
            $db->transRollback();

            return $this->gagal($salah, ['geometry' => $salah]);
        }
        if ($id > 0) {
            $model->update($id, $data);
        } else {
            $id = (int) $model->insert($data);
        }
        $db->transComplete();

        return $this->berhasil("{$nama} {$data['label']} berhasil disimpan.", ['id' => $id]);
    }

    /** Kavling tidak boleh menindih kavling atau jalan; jalan tidak boleh menindih kavling. */
    private function cariTumpangTindih($model, int $id, array $titik): ?string
    {
        $kavlingBaru = $model === $this->kavling;
        $lawan       = [['Kavling', $this->kavling->findAll(), $kavlingBaru]];
        if ($kavlingBaru) {
            $lawan[] = ['Jalan', $this->jalan->findAll(), false];
        }
        foreach ($lawan as [$jenis, $daftar, $sejenis]) {
            foreach ($daftar as $baris) {
                if ($sejenis && (int) $baris['id'] === $id) {
                    continue;
                }
                if (Geometri::tumpangTindih($titik, Geometri::dariGeoJson($baris['geometry']))) {
                    return "Poligon menindih {$jenis} {$baris['label']}. Batas boleh berhimpit, tetapi areanya tidak boleh tumpang tindih.";
                }
            }
        }

        return null;
    }

    // ---------------------------------------------------------------- fasilitas

    public function simpanFasilitas($id = null)
    {
        $id   = (int) $id;
        $data = $this->validasi([
            'nama'        => ['Nama fasilitas', 'required|max_length[150]'],
            'kategori_id' => ['Kategori', 'required|is_natural|is_not_unique[gis_kategori_fasilitas.id]'],
            'alamat'      => ['Alamat', 'permit_empty|max_length[255]'],
            'latitude'    => ['Latitude', 'required|decimal|greater_than_equal_to[-90]|less_than_equal_to[90]'],
            'longitude'   => ['Longitude', 'required|decimal|greater_than_equal_to[-180]|less_than_equal_to[180]'],
            'deskripsi'   => ['Deskripsi', 'permit_empty|max_length[2000]'],
        ]);
        if ($data instanceof ResponseInterface) {
            return $data;
        }
        $data['latitude']  = round((float) $data['latitude'], 9);
        $data['longitude'] = round((float) $data['longitude'], 9);

        $db = db_connect();
        $db->transException(true)->transStart();
        $pusat = $this->pengaturan->ambil(true);
        $lama  = $id > 0 ? $this->fasilitas->find($id) : null;
        if ($id > 0 && $lama === null) {
            $db->transRollback();

            return $this->gagal('Fasilitas tidak ditemukan.', [], 404);
        }

        // Jarak selalu dihitung ulang di server; nilai dari browser tidak dipakai.
        $jarak = Geometri::haversine($pusat['latitude'], $pusat['longitude'], $data['latitude'], $data['longitude']);
        if (! Geometri::dalamRadius($jarak, $pusat['radius_maks_m'])) {
            $db->transRollback();
            $pesan = 'Lokasi fasilitas melebihi radius maksimal ' . $this->labelRadius($pusat['radius_maks_m']) . '.';

            return $this->gagal($pesan, ['latitude' => $pesan], 422, ['jarak_m' => $jarak]);
        }
        $kembar = $this->fasilitas->where([
            'nama' => $data['nama'], 'latitude' => $data['latitude'], 'longitude' => $data['longitude'], 'id !=' => $id,
        ])->countAllResults();
        if ($kembar > 0) {
            $db->transRollback();

            return $this->gagal('Fasilitas dengan nama dan titik yang sama sudah ada.', ['nama' => 'Fasilitas ini sudah ada.']);
        }

        $data['jarak_m'] = round($jarak, 3);
        // Sumber peta publik hanya berlaku selama titiknya belum diubah admin.
        if ($lama === null || abs($lama['latitude'] - $data['latitude']) > 1e-9 || abs($lama['longitude'] - $data['longitude']) > 1e-9) {
            $data['sumber'] = 'Input admin';
        }
        if ($lama !== null) {
            $this->fasilitas->update($id, $data);
        } else {
            $id = (int) $this->fasilitas->insert($data);
        }
        $db->transComplete();

        return $this->berhasil("{$data['nama']} berhasil disimpan.", ['id' => $id, 'jarak_m' => $jarak]);
    }

    public function hapusFasilitas($id)
    {
        return $this->hapus($this->fasilitas, 'Fasilitas', (int) $id);
    }

    // --------------------------------------------------------------- pengaturan

    public function simpanLokasi()
    {
        $data = $this->validasi([
            'nama'            => ['Nama lokasi', 'required|max_length[100]'],
            'alamat'          => ['Alamat', 'permit_empty|max_length[255]'],
            'latitude'        => ['Latitude', 'required|decimal|greater_than_equal_to[-90]|less_than_equal_to[90]'],
            'longitude'       => ['Longitude', 'required|decimal|greater_than_equal_to[-180]|less_than_equal_to[180]'],
            'google_maps_url' => ['Tautan Google Maps', 'permit_empty|max_length[255]|valid_url_strict[https]'],
            'zoom_awal'       => ['Zoom awal', 'required|is_natural|greater_than_equal_to[12]|less_than_equal_to[22]'],
            'radius_maks_m'   => ['Radius maksimal', 'required|is_natural|greater_than_equal_to[100]|less_than_equal_to[' . self::RADIUS_TERBESAR . ']'],
        ]);
        if ($data instanceof ResponseInterface) {
            return $data;
        }
        $data['latitude']  = round((float) $data['latitude'], 9);
        $data['longitude'] = round((float) $data['longitude'], 9);

        $db = db_connect();
        $db->transException(true)->transStart();
        $this->pengaturan->ambil(true);

        $di_luar = [];
        foreach ($this->fasilitas->findAll() as $f) {
            $jarak = Geometri::haversine($data['latitude'], $data['longitude'], (float) $f['latitude'], (float) $f['longitude']);
            if (! Geometri::dalamRadius($jarak, (float) $data['radius_maks_m'])) {
                $di_luar[] = $f['nama'];

                continue;
            }
            $this->fasilitas->update($f['id'], ['jarak_m' => round($jarak, 3)]);
        }
        if ($di_luar !== []) {
            $db->transRollback();
            $contoh = implode(', ', array_slice($di_luar, 0, 3)) . (count($di_luar) > 3 ? ', dan lainnya' : '');

            return $this->gagal(count($di_luar) . " fasilitas akan berada di luar radius: {$contoh}. Hapus atau pindahkan dahulu.");
        }
        $this->pengaturan->update(1, $data);
        $db->transComplete();

        return $this->berhasil('Pengaturan lokasi berhasil disimpan. Jarak fasilitas telah dihitung ulang.');
    }

    // -------------------------------------------------------------------- bantuan

    /** @return array|ResponseInterface data bersih (kosong menjadi null) atau respons kesalahan */
    private function validasi(array $aturan, array $ganti = [])
    {
        $data = [];
        $set  = [];
        foreach ($aturan as $kolom => [$label, $rules]) {
            $data[$kolom] = $ganti[$kolom] ?? $this->teks($kolom);
            $set[$kolom]  = ['label' => $label, 'rules' => $rules, 'errors' => self::PESAN];
        }
        $validasi = service('validation')->reset()->setRules($set);
        if (! $validasi->run($data)) {
            $salah = $validasi->getErrors();

            return $this->gagal(reset($salah), $salah);
        }

        return array_map(static fn ($v) => $v === '' ? null : $v, $data);
    }

    private function teks(string $kolom): string
    {
        $nilai = $this->request->getPost($kolom);

        return is_string($nilai) ? trim($nilai) : '';
    }

    private function labelRadius(int $meter): string
    {
        return str_replace('.', ',', (string) ($meter / 1000)) . ' km';
    }

    private function hapus($model, string $nama, int $id): ResponseInterface
    {
        $baris = $model->find($id);
        if ($baris === null) {
            return $this->gagal("{$nama} tidak ditemukan.", [], 404);
        }
        $model->delete($id);

        return $this->berhasil("{$nama} " . ($baris['label'] ?? $baris['nama']) . ' berhasil dihapus.');
    }

    private function berhasil(string $pesan, array $lain = []): ResponseInterface
    {
        return $this->response->setJSON(['success' => true, 'message' => $pesan, 'csrf' => csrf_hash()] + $lain);
    }

    private function gagal(string $pesan, array $salah = [], int $kode = 422, array $lain = []): ResponseInterface
    {
        return $this->response->setStatusCode($kode)
            ->setJSON(['success' => false, 'message' => $pesan, 'errors' => (object) $salah, 'csrf' => csrf_hash()] + $lain);
    }
}
