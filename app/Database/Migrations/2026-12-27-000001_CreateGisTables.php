<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tabel fitur Peta GIS. Hanya menambah tabel baru; tabel lama tidak disentuh.
 */
class CreateGisTables extends Migration
{
    public function up()
    {
        $waktu = [
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ];
        $id = ['id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true]];
        // DECIMAL(12,9) menyimpan derajat dengan ketelitian sekitar 0,1 mm.
        $titik = [
            'latitude'  => ['type' => 'DECIMAL', 'constraint' => '12,9'],
            'longitude' => ['type' => 'DECIMAL', 'constraint' => '12,9'],
        ];

        $this->forge->addField($id + [
            'nama'            => ['type' => 'VARCHAR', 'constraint' => 100],
            'alamat'          => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ] + $titik + [
            'google_maps_url' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'zoom_awal'       => ['type' => 'TINYINT', 'constraint' => 3, 'unsigned' => true, 'default' => 20],
            'radius_maks_m'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 10000],
        ] + $waktu);
        $this->forge->addKey('id', true);
        $this->forge->createTable('gis_settings', true);

        $this->forge->addField($id + [
            'kode'          => ['type' => 'VARCHAR', 'constraint' => 20],
            'label'         => ['type' => 'VARCHAR', 'constraint' => 50],
            'blok'          => ['type' => 'VARCHAR', 'constraint' => 20],
            'tipe'          => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'luas_tanah'    => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => true],
            'luas_bangunan' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => true],
            'kamar_tidur'   => ['type' => 'TINYINT', 'constraint' => 3, 'unsigned' => true, 'null' => true],
            'kamar_mandi'   => ['type' => 'TINYINT', 'constraint' => 3, 'unsigned' => true, 'null' => true],
            'harga_cash'    => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'null' => true],
            'harga_kredit'  => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'null' => true],
            'status'        => ['type' => 'ENUM', 'constraint' => ['tersedia', 'dipesan', 'terjual', 'belum_diisi'], 'default' => 'belum_diisi'],
            'deskripsi'     => ['type' => 'TEXT', 'null' => true],
            'warna'         => ['type' => 'CHAR', 'constraint' => 7, 'default' => '#6bfac3'],
            // GeoJSON Polygon. LONGTEXT agar sama di MySQL dan MariaDB.
            'geometry'      => ['type' => 'LONGTEXT'],
            'data_contoh'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
        ] + $waktu);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('kode', 'uq_gis_kavling_kode');
        $this->forge->addKey(['blok', 'status'], false, false, 'idx_gis_kavling_blok_status');
        $this->forge->createTable('gis_kavling', true);

        $this->forge->addField($id + [
            'nama'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'label'       => ['type' => 'VARCHAR', 'constraint' => 50],
            'jenis'       => ['type' => 'VARCHAR', 'constraint' => 50],
            'lebar'       => ['type' => 'DECIMAL', 'constraint' => '6,2', 'default' => 3.5],
            'warna'       => ['type' => 'CHAR', 'constraint' => 7, 'default' => '#62736f'],
            'deskripsi'   => ['type' => 'TEXT', 'null' => true],
            'geometry'    => ['type' => 'LONGTEXT'],
            'data_contoh' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
        ] + $waktu);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('nama', 'uq_gis_jalan_nama');
        $this->forge->createTable('gis_jalan', true);

        $this->forge->addField($id + [
            'nama'   => ['type' => 'VARCHAR', 'constraint' => 50],
            'slug'   => ['type' => 'VARCHAR', 'constraint' => 50],
            'ikon'   => ['type' => 'VARCHAR', 'constraint' => 50],
            'warna'  => ['type' => 'CHAR', 'constraint' => 7],
            'urutan' => ['type' => 'TINYINT', 'constraint' => 3, 'unsigned' => true, 'default' => 0],
        ] + $waktu);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug', 'uq_gis_kategori_slug');
        $this->forge->createTable('gis_kategori_fasilitas', true);

        $this->forge->addField($id + [
            'kategori_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'nama'        => ['type' => 'VARCHAR', 'constraint' => 150],
            'alamat'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ] + $titik + [
            'jarak_m'     => ['type' => 'DECIMAL', 'constraint' => '10,3'],
            'deskripsi'   => ['type' => 'TEXT', 'null' => true],
            'sumber'      => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
        ] + $waktu);
        $this->forge->addKey('id', true);
        $this->forge->addKey('kategori_id', false, false, 'idx_gis_fasilitas_kategori');
        $this->forge->addKey('jarak_m', false, false, 'idx_gis_fasilitas_jarak');
        $this->forge->addUniqueKey(['nama', 'latitude', 'longitude'], 'uq_gis_fasilitas_titik');
        $this->forge->addForeignKey('kategori_id', 'gis_kategori_fasilitas', 'id', 'CASCADE', 'RESTRICT', 'fk_gis_fasilitas_kategori');
        $this->forge->createTable('gis_fasilitas', true);
    }

    public function down()
    {
        foreach (['gis_fasilitas', 'gis_kategori_fasilitas', 'gis_jalan', 'gis_kavling', 'gis_settings'] as $tabel) {
            $this->forge->dropTable($tabel, true);
        }
    }
}
