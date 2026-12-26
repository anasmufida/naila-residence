<?php

namespace App\Models;

use App\Libraries\Geometri;
use CodeIgniter\Model;

class ModelGisKavling extends Model
{
    public const STATUS = [
        'tersedia'    => 'Tersedia',
        'dipesan'     => 'Dipesan',
        'terjual'     => 'Terjual',
        'belum_diisi' => 'Belum diisi',
    ];

    protected $table         = 'gis_kavling';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'kode', 'label', 'blok', 'tipe', 'luas_tanah', 'luas_bangunan', 'kamar_tidur', 'kamar_mandi',
        'harga_cash', 'harga_kredit', 'status', 'deskripsi', 'warna', 'geometry', 'data_contoh',
    ];

    public function daftar(): array
    {
        return array_map(static function (array $k): array {
            foreach (['luas_tanah', 'luas_bangunan'] as $f) {
                $k[$f] = $k[$f] === null ? null : (float) $k[$f];
            }
            foreach (['id', 'kamar_tidur', 'kamar_mandi', 'harga_cash', 'harga_kredit'] as $f) {
                $k[$f] = $k[$f] === null ? null : (int) $k[$f];
            }
            $k['data_contoh']  = (bool) $k['data_contoh'];
            $k['luas_polygon'] = round(Geometri::luas(Geometri::dariGeoJson($k['geometry'])), 2);
            $k['geometry']     = json_decode($k['geometry'], true);

            return $k;
        }, $this->orderBy('blok')->orderBy('kode')->findAll());
    }
}
