<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelGisPengaturan extends Model
{
    protected $table         = 'gis_settings';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['nama', 'alamat', 'latitude', 'longitude', 'google_maps_url', 'zoom_awal', 'radius_maks_m'];

    /** Baris pengaturan tunggal. $kunci mengunci baris agar penyimpanan geometri berurutan. */
    public function ambil(bool $kunci = false): array
    {
        if ($kunci && $this->db->DBDriver === 'MySQLi') {
            $this->db->query('SELECT id FROM gis_settings WHERE id = 1 FOR UPDATE');
        }
        $data = $this->find(1);
        if ($data === null) {
            throw new \RuntimeException('Pengaturan GIS belum ada. Jalankan: php spark db:seed GisSeeder');
        }

        return [
            'id'            => 1,
            'latitude'      => (float) $data['latitude'],
            'longitude'     => (float) $data['longitude'],
            'zoom_awal'     => (int) $data['zoom_awal'],
            'radius_maks_m' => (int) $data['radius_maks_m'],
        ] + $data;
    }
}
