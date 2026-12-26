<?php

namespace App\Models;

use App\Libraries\Geometri;
use CodeIgniter\Model;

class ModelGisJalan extends Model
{
    public const JENIS = ['Jalan utama', 'Jalan lingkungan', 'Gang', 'Jalan setapak'];

    protected $table         = 'gis_jalan';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['nama', 'label', 'jenis', 'lebar', 'warna', 'deskripsi', 'geometry', 'data_contoh'];

    public function daftar(): array
    {
        return array_map(static function (array $j): array {
            $j['id']           = (int) $j['id'];
            $j['lebar']        = (float) $j['lebar'];
            $j['data_contoh']  = (bool) $j['data_contoh'];
            $j['luas_polygon'] = round(Geometri::luas(Geometri::dariGeoJson($j['geometry'])), 2);
            $j['geometry']     = json_decode($j['geometry'], true);

            return $j;
        }, $this->orderBy('nama')->findAll());
    }
}
