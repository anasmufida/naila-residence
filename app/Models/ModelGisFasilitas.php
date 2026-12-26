<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelGisFasilitas extends Model
{
    protected $table         = 'gis_fasilitas';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['kategori_id', 'nama', 'alamat', 'latitude', 'longitude', 'jarak_m', 'deskripsi', 'sumber'];

    public function kategori(): array
    {
        return $this->db->table('gis_kategori_fasilitas')->select('id, nama, slug, ikon, warna')
            ->orderBy('urutan')->get()->getResultArray();
    }

    /** Seluruh fasilitas beserta kategorinya, dari yang terdekat. */
    public function daftar(): array
    {
        return array_map(static function (array $f): array {
            foreach (['latitude', 'longitude', 'jarak_m'] as $k) {
                $f[$k] = (float) $f[$k];
            }
            $f['id']          = (int) $f['id'];
            $f['kategori_id'] = (int) $f['kategori_id'];

            return $f;
        }, $this->select('gis_fasilitas.*, k.nama AS kategori, k.slug AS kategori_slug, k.ikon, k.warna')
            ->join('gis_kategori_fasilitas k', 'k.id = gis_fasilitas.kategori_id')
            ->orderBy('jarak_m')->orderBy('gis_fasilitas.id')->findAll());
    }
}
