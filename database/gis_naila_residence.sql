-- Peta GIS Naila Residence: struktur dan data awal.
-- Impor lewat phpMyAdmin ke database web_naila_residence. Tabel dan baris yang
-- sudah ada tidak ditimpa. Batas kavling dan jalan adalah data contoh, bukan
-- hasil pengukuran lapangan.


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE IF NOT EXISTS `gis_settings` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `latitude` decimal(12,9) NOT NULL,
  `longitude` decimal(12,9) NOT NULL,
  `google_maps_url` varchar(255) DEFAULT NULL,
  `zoom_awal` tinyint(3) unsigned NOT NULL DEFAULT 20,
  `radius_maks_m` int(11) unsigned NOT NULL DEFAULT 10000,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
INSERT IGNORE INTO `gis_settings` (`id`, `nama`, `alamat`, `latitude`, `longitude`, `google_maps_url`, `zoom_awal`, `radius_maks_m`, `created_at`, `updated_at`) VALUES (1,'Naila Residence','Jl. Ringin Sari, Kubu Raya, Kalimantan Barat',-0.123156600,109.393883300,'https://maps.app.goo.gl/LHvxzPv6DK8PzGob8',20,10000,'2026-12-27 03:55:27','2026-12-27 03:55:27');
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE IF NOT EXISTS `gis_kavling` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(20) NOT NULL,
  `label` varchar(50) NOT NULL,
  `blok` varchar(20) NOT NULL,
  `tipe` varchar(50) DEFAULT NULL,
  `luas_tanah` decimal(10,2) DEFAULT NULL,
  `luas_bangunan` decimal(10,2) DEFAULT NULL,
  `kamar_tidur` tinyint(3) unsigned DEFAULT NULL,
  `kamar_mandi` tinyint(3) unsigned DEFAULT NULL,
  `harga_cash` bigint(20) unsigned DEFAULT NULL,
  `harga_kredit` bigint(20) unsigned DEFAULT NULL,
  `status` enum('tersedia','dipesan','terjual','belum_diisi') NOT NULL DEFAULT 'belum_diisi',
  `deskripsi` text DEFAULT NULL,
  `warna` char(7) NOT NULL DEFAULT '#6bfac3',
  `geometry` longtext NOT NULL,
  `data_contoh` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_gis_kavling_kode` (`kode`),
  KEY `idx_gis_kavling_blok_status` (`blok`,`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
INSERT IGNORE INTO `gis_kavling` (`id`, `kode`, `label`, `blok`, `tipe`, `luas_tanah`, `luas_bangunan`, `kamar_tidur`, `kamar_mandi`, `harga_cash`, `harga_kredit`, `status`, `deskripsi`, `warna`, `geometry`, `data_contoh`, `created_at`, `updated_at`) VALUES (1,'A1','A1','A','65',165.00,65.00,2,2,505000000,525000000,'tersedia','Bagian depan komplek','#6bfac3','{\"type\":\"Polygon\",\"coordinates\":[[[109.3937485,-0.12337231],[109.39371006,-0.12320582],[109.39378892,-0.12318762],[109.39382736,-0.12335411],[109.3937485,-0.12337231]]]}',1,'2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_kavling` (`id`, `kode`, `label`, `blok`, `tipe`, `luas_tanah`, `luas_bangunan`, `kamar_tidur`, `kamar_mandi`, `harga_cash`, `harga_kredit`, `status`, `deskripsi`, `warna`, `geometry`, `data_contoh`, `created_at`, `updated_at`) VALUES (2,'A2','A2','A','65',165.00,65.00,2,2,505000000,525000000,'tersedia','Bagian depan komplek','#6bfac3','{\"type\":\"Polygon\",\"coordinates\":[[[109.39382736,-0.12335411],[109.39378892,-0.12318762],[109.39386779,-0.12316941],[109.39390623,-0.1233359],[109.39382736,-0.12335411]]]}',1,'2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_kavling` (`id`, `kode`, `label`, `blok`, `tipe`, `luas_tanah`, `luas_bangunan`, `kamar_tidur`, `kamar_mandi`, `harga_cash`, `harga_kredit`, `status`, `deskripsi`, `warna`, `geometry`, `data_contoh`, `created_at`, `updated_at`) VALUES (3,'A3','A3','A','65',165.00,65.00,2,2,475000000,485000000,'tersedia','Bagian dalam komplek','#6bfac3','{\"type\":\"Polygon\",\"coordinates\":[[[109.3937667,-0.12345118],[109.3937485,-0.12337231],[109.39390623,-0.1233359],[109.39392443,-0.12341476],[109.3937667,-0.12345118]]]}',1,'2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_kavling` (`id`, `kode`, `label`, `blok`, `tipe`, `luas_tanah`, `luas_bangunan`, `kamar_tidur`, `kamar_mandi`, `harga_cash`, `harga_kredit`, `status`, `deskripsi`, `warna`, `geometry`, `data_contoh`, `created_at`, `updated_at`) VALUES (4,'A4','A4','A','65',165.00,65.00,2,2,475000000,485000000,'tersedia','Bagian dalam komplek','#6bfac3','{\"type\":\"Polygon\",\"coordinates\":[[[109.39378491,-0.12353004],[109.3937667,-0.12345118],[109.39392443,-0.12341476],[109.39394264,-0.12349363],[109.39378491,-0.12353004]]]}',1,'2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_kavling` (`id`, `kode`, `label`, `blok`, `tipe`, `luas_tanah`, `luas_bangunan`, `kamar_tidur`, `kamar_mandi`, `harga_cash`, `harga_kredit`, `status`, `deskripsi`, `warna`, `geometry`, `data_contoh`, `created_at`, `updated_at`) VALUES (5,'A5','A5','A','65',165.00,65.00,2,2,475000000,485000000,'tersedia','Bagian dalam komplek','#6bfac3','{\"type\":\"Polygon\",\"coordinates\":[[[109.39380312,-0.12360891],[109.39378491,-0.12353004],[109.39394264,-0.12349363],[109.39396085,-0.12357249],[109.39380312,-0.12360891]]]}',1,'2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_kavling` (`id`, `kode`, `label`, `blok`, `tipe`, `luas_tanah`, `luas_bangunan`, `kamar_tidur`, `kamar_mandi`, `harga_cash`, `harga_kredit`, `status`, `deskripsi`, `warna`, `geometry`, `data_contoh`, `created_at`, `updated_at`) VALUES (6,'A6','A6','A','65',165.00,65.00,2,2,475000000,485000000,'tersedia','Bagian dalam komplek','#6bfac3','{\"type\":\"Polygon\",\"coordinates\":[[[109.39382133,-0.12368777],[109.39380312,-0.12360891],[109.39396085,-0.12357249],[109.39397905,-0.12365136],[109.39382133,-0.12368777]]]}',1,'2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_kavling` (`id`, `kode`, `label`, `blok`, `tipe`, `luas_tanah`, `luas_bangunan`, `kamar_tidur`, `kamar_mandi`, `harga_cash`, `harga_kredit`, `status`, `deskripsi`, `warna`, `geometry`, `data_contoh`, `created_at`, `updated_at`) VALUES (7,'B1','B1','B','65',165.00,65.00,2,2,505000000,525000000,'tersedia','Bagian depan komplek','#ffd375','{\"type\":\"Polygon\",\"coordinates\":[[[109.39409901,-0.12329139],[109.39406057,-0.1231249],[109.3939817,-0.12314311],[109.39402014,-0.1233096],[109.39409901,-0.12329139]]]}',1,'2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_kavling` (`id`, `kode`, `label`, `blok`, `tipe`, `luas_tanah`, `luas_bangunan`, `kamar_tidur`, `kamar_mandi`, `harga_cash`, `harga_kredit`, `status`, `deskripsi`, `warna`, `geometry`, `data_contoh`, `created_at`, `updated_at`) VALUES (8,'B2','B2','B','65',165.00,65.00,2,2,505000000,525000000,'tersedia','Bagian depan komplek','#ffd375','{\"type\":\"Polygon\",\"coordinates\":[[[109.39402014,-0.1233096],[109.3939817,-0.12314311],[109.39390284,-0.12316132],[109.39394128,-0.12332781],[109.39402014,-0.1233096]]]}',1,'2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_kavling` (`id`, `kode`, `label`, `blok`, `tipe`, `luas_tanah`, `luas_bangunan`, `kamar_tidur`, `kamar_mandi`, `harga_cash`, `harga_kredit`, `status`, `deskripsi`, `warna`, `geometry`, `data_contoh`, `created_at`, `updated_at`) VALUES (9,'B3','B3','B','65',165.00,65.00,2,2,475000000,485000000,'tersedia','Bagian dalam komplek','#ffd375','{\"type\":\"Polygon\",\"coordinates\":[[[109.39411721,-0.12337026],[109.39409901,-0.12329139],[109.39394128,-0.12332781],[109.39395948,-0.12340667],[109.39411721,-0.12337026]]]}',1,'2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_kavling` (`id`, `kode`, `label`, `blok`, `tipe`, `luas_tanah`, `luas_bangunan`, `kamar_tidur`, `kamar_mandi`, `harga_cash`, `harga_kredit`, `status`, `deskripsi`, `warna`, `geometry`, `data_contoh`, `created_at`, `updated_at`) VALUES (10,'B4','B4','B','65',165.00,65.00,2,2,475000000,485000000,'tersedia','Bagian dalam komplek','#ffd375','{\"type\":\"Polygon\",\"coordinates\":[[[109.39413542,-0.12344912],[109.39411721,-0.12337026],[109.39395948,-0.12340667],[109.39397769,-0.12348554],[109.39413542,-0.12344912]]]}',1,'2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_kavling` (`id`, `kode`, `label`, `blok`, `tipe`, `luas_tanah`, `luas_bangunan`, `kamar_tidur`, `kamar_mandi`, `harga_cash`, `harga_kredit`, `status`, `deskripsi`, `warna`, `geometry`, `data_contoh`, `created_at`, `updated_at`) VALUES (11,'B5','B5','B','65',165.00,65.00,2,2,475000000,485000000,'tersedia','Bagian dalam komplek','#ffd375','{\"type\":\"Polygon\",\"coordinates\":[[[109.39415363,-0.12352799],[109.39413542,-0.12344912],[109.39397769,-0.12348554],[109.3939959,-0.1235644],[109.39415363,-0.12352799]]]}',1,'2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_kavling` (`id`, `kode`, `label`, `blok`, `tipe`, `luas_tanah`, `luas_bangunan`, `kamar_tidur`, `kamar_mandi`, `harga_cash`, `harga_kredit`, `status`, `deskripsi`, `warna`, `geometry`, `data_contoh`, `created_at`, `updated_at`) VALUES (12,'B6','B6','B','65',165.00,65.00,2,2,475000000,485000000,'tersedia','Bagian dalam komplek','#ffd375','{\"type\":\"Polygon\",\"coordinates\":[[[109.39417183,-0.12360685],[109.39415363,-0.12352799],[109.3939959,-0.1235644],[109.39401411,-0.12364327],[109.39417183,-0.12360685]]]}',1,'2026-12-27 03:55:27','2026-12-27 03:55:27');
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE IF NOT EXISTS `gis_jalan` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `label` varchar(50) NOT NULL,
  `jenis` varchar(50) NOT NULL,
  `lebar` decimal(6,2) NOT NULL DEFAULT 3.50,
  `warna` char(7) NOT NULL DEFAULT '#62736f',
  `deskripsi` text DEFAULT NULL,
  `geometry` longtext NOT NULL,
  `data_contoh` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_gis_jalan_nama` (`nama`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
INSERT IGNORE INTO `gis_jalan` (`id`, `nama`, `label`, `jenis`, `lebar`, `warna`, `deskripsi`, `geometry`, `data_contoh`, `created_at`, `updated_at`) VALUES (1,'Jalan Kompleks Naila Residence','Jalan kompleks','Jalan lingkungan',3.50,'#62736f','Jalan utama kompleks dari gerbang di Gg. Ringinsari.','{\"type\":\"Polygon\",\"coordinates\":[[[109.39398125,-0.12365085],[109.39386796,-0.12316014],[109.39389863,-0.12315306],[109.39401192,-0.12364377],[109.39398125,-0.12365085]]]}',1,'2026-12-27 03:55:27','2026-12-27 03:55:27');
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE IF NOT EXISTS `gis_kategori_fasilitas` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(50) NOT NULL,
  `slug` varchar(50) NOT NULL,
  `ikon` varchar(50) NOT NULL,
  `warna` char(7) NOT NULL,
  `urutan` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_gis_kategori_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
INSERT IGNORE INTO `gis_kategori_fasilitas` (`id`, `nama`, `slug`, `ikon`, `warna`, `urutan`, `created_at`, `updated_at`) VALUES (1,'Pendidikan','pendidikan','fa-school','#2563a8',1,'2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_kategori_fasilitas` (`id`, `nama`, `slug`, `ikon`, `warna`, `urutan`, `created_at`, `updated_at`) VALUES (2,'Rumah Sakit','rumah-sakit','fa-hospital','#b3261e',2,'2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_kategori_fasilitas` (`id`, `nama`, `slug`, `ikon`, `warna`, `urutan`, `created_at`, `updated_at`) VALUES (3,'Puskesmas','puskesmas','fa-hand-holding-medical','#c2410c',3,'2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_kategori_fasilitas` (`id`, `nama`, `slug`, `ikon`, `warna`, `urutan`, `created_at`, `updated_at`) VALUES (4,'Klinik','klinik','fa-clinic-medical','#be3a6b',4,'2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_kategori_fasilitas` (`id`, `nama`, `slug`, `ikon`, `warna`, `urutan`, `created_at`, `updated_at`) VALUES (5,'Apotek','apotek','fa-pills','#0f766e',5,'2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_kategori_fasilitas` (`id`, `nama`, `slug`, `ikon`, `warna`, `urutan`, `created_at`, `updated_at`) VALUES (6,'Tempat Ibadah','tempat-ibadah','fa-place-of-worship','#4d7c0f',6,'2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_kategori_fasilitas` (`id`, `nama`, `slug`, `ikon`, `warna`, `urutan`, `created_at`, `updated_at`) VALUES (7,'Minimarket','minimarket','fa-store','#a3650b',7,'2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_kategori_fasilitas` (`id`, `nama`, `slug`, `ikon`, `warna`, `urutan`, `created_at`, `updated_at`) VALUES (8,'Pasar','pasar','fa-shopping-basket','#92400e',8,'2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_kategori_fasilitas` (`id`, `nama`, `slug`, `ikon`, `warna`, `urutan`, `created_at`, `updated_at`) VALUES (9,'Perbankan','perbankan','fa-university','#1e3a8a',9,'2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_kategori_fasilitas` (`id`, `nama`, `slug`, `ikon`, `warna`, `urutan`, `created_at`, `updated_at`) VALUES (10,'SPBU','spbu','fa-gas-pump','#7c2d12',10,'2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_kategori_fasilitas` (`id`, `nama`, `slug`, `ikon`, `warna`, `urutan`, `created_at`, `updated_at`) VALUES (11,'Kuliner','kuliner','fa-utensils','#9d174d',11,'2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_kategori_fasilitas` (`id`, `nama`, `slug`, `ikon`, `warna`, `urutan`, `created_at`, `updated_at`) VALUES (12,'Transportasi','transportasi','fa-plane','#0369a1',12,'2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_kategori_fasilitas` (`id`, `nama`, `slug`, `ikon`, `warna`, `urutan`, `created_at`, `updated_at`) VALUES (13,'Fasilitas Lainnya','lainnya','fa-map-marker-alt','#475569',13,'2026-12-27 03:55:27','2026-12-27 03:55:27');
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE IF NOT EXISTS `gis_fasilitas` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `kategori_id` int(11) unsigned NOT NULL,
  `nama` varchar(150) NOT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `latitude` decimal(12,9) NOT NULL,
  `longitude` decimal(12,9) NOT NULL,
  `jarak_m` decimal(10,3) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `sumber` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_gis_fasilitas_titik` (`nama`,`latitude`,`longitude`),
  KEY `idx_gis_fasilitas_kategori` (`kategori_id`),
  KEY `idx_gis_fasilitas_jarak` (`jarak_m`),
  CONSTRAINT `fk_gis_fasilitas_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `gis_kategori_fasilitas` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (1,7,'Alfamart Ringinsari','Gg. Ringinsari, Desa Limbung, Kec. Sungai Raya, Kubu Raya',-0.122118500,109.398330700,507.821,NULL,'Google Maps','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (2,7,'Alfamart Parit Bugis','Gg. Kartini, Desa Teluk Kapuas, Kec. Sungai Raya, Kubu Raya',-0.108856000,109.389913000,1650.303,NULL,'Google Maps','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (3,7,'Alfamart Adisucipto Km 17','Gg. Aneka, Desa Limbung, Kec. Sungai Raya, Kubu Raya',-0.143074300,109.410668100,2896.291,NULL,'Google Maps','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (4,7,'Indomaret Fresh Arteri Supadio','Jl. Ahmad Yani 2, Desa Limbung, Kec. Sungai Raya, Kubu Raya',-0.109173200,109.389940800,1615.503,NULL,'Google Maps','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (5,7,'Indomaret Adisucipto','Kec. Sungai Raya, Kubu Raya',-0.095725600,109.395699100,3056.868,NULL,'Google Maps','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (6,7,'Indomaret Point Bandara Supadio','Desa Limbung, Kec. Sungai Raya, Kubu Raya',-0.146600700,109.404552100,2864.107,NULL,'Google Maps','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (7,3,'Puskesmas Sungai Durian','Jl. Adisucipto Km 16,1, Desa Limbung, Kec. Sungai Raya, Kubu Raya',-0.139709100,109.410020800,2570.514,NULL,'Google Maps','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (8,3,'Puskesmas Sungai Raya Dalam','Jl. Arteri Supadio, Desa Sungai Raya, Kec. Sungai Raya, Kubu Raya',-0.071987800,109.362722300,6661.737,NULL,'Google Maps','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (9,12,'Bandar Udara Internasional Supadio','Desa Limbung, Kec. Sungai Raya, Kubu Raya',-0.147603800,109.405288700,2999.688,NULL,'Google Maps','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (10,12,'Terminal Bus Sudarso','Jl. Adi Sucipto, Kec. Sungai Raya, Kubu Raya',-0.060806400,109.366124100,7589.110,NULL,'OpenStreetMap','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (11,10,'SPBU Pertamina Ringinsari','Jl. Ahmad Yani 2, Desa Limbung, Kec. Sungai Raya, Kubu Raya',-0.121573300,109.397986500,489.044,NULL,'Google Maps','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (12,10,'SPBU Pertamina Arang Limbung','Gg. Sabar, Desa Arang Limbung, Kec. Sungai Raya, Kubu Raya',-0.121882800,109.409596700,1752.980,NULL,'Google Maps','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (13,10,'SPBU Pertamina 64.783.14','Kec. Sungai Raya, Kubu Raya',-0.073995900,109.371375000,6012.145,NULL,'Google Maps','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (14,4,'Klinik dan Apotek Farma Plus','Jl. Ahmad Yani 2, Desa Limbung, Kec. Sungai Raya, Kubu Raya',-0.118653900,109.394597400,506.935,NULL,'Google Maps','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (15,4,'Klinik Pratama Anugrah Natisa','Gg. Mandiri 1, Desa Teluk Kapuas, Kec. Sungai Raya, Kubu Raya',-0.104415400,109.398467100,2145.355,NULL,'Google Maps','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (16,4,'Klinik Pratama Sumarlan','Kec. Sungai Raya, Kubu Raya',-0.084197200,109.377554300,4697.213,NULL,'Google Maps','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (17,5,'Apotek Dunia Sehat Ayani','Jl. Ahmad Yani 2, Desa Limbung, Kec. Sungai Raya, Kubu Raya',-0.108501700,109.389691500,1694.903,NULL,'Google Maps','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (18,5,'Apotek Seraya','Desa Arang Limbung, Kec. Sungai Raya, Kubu Raya',-0.109387300,109.400249900,1686.823,NULL,'Google Maps','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (19,5,'Apotek Arlim Medika','Jl. Adisucipto, Desa Arang Limbung, Kec. Sungai Raya, Kubu Raya',-0.112457600,109.409076000,2066.212,NULL,'Google Maps','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (20,2,'Rumah Sakit TK II Kartika Husada','Kec. Sungai Raya, Kubu Raya',-0.070425400,109.377027600,6155.723,NULL,'OpenStreetMap','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (21,2,'RSIA Anugrah','Kec. Sungai Raya, Kubu Raya',-0.067327000,109.363019000,7093.467,NULL,'Google Maps','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (22,2,'RSUD dr. Soedarso','Jl. Dokter Sudarso, Kel. Bangka Belitung Laut, Kec. Pontianak Tenggara, Kota Pontianak',-0.061577000,109.364627000,7580.843,NULL,'Google Maps','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (23,6,'Surau Nurul Iman','Desa Limbung, Kec. Sungai Raya, Kubu Raya',-0.115175100,109.395081900,897.455,NULL,'OpenStreetMap','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (24,6,'Masjid Al Isra','Jl. Ahmad Yani 2, Desa Limbung, Kec. Sungai Raya, Kubu Raya',-0.127817500,109.403718500,1210.213,NULL,'OpenStreetMap','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (25,6,'Surau Nur Ikhlas','Jl. Wonodadi 2, Kec. Sungai Raya, Kubu Raya',-0.128709000,109.379119900,1753.875,NULL,'OpenStreetMap','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (26,6,'Wihara Purva Vaidurya','Jl. Ahmad Yani 2, Desa Limbung, Kec. Sungai Raya, Kubu Raya',-0.131473200,109.405908600,1625.781,NULL,'OpenStreetMap','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (27,6,'Gereja Katolik St. Agustinus','Kec. Sungai Raya, Kubu Raya',-0.089454200,109.391035300,3760.898,NULL,'OpenStreetMap','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (28,1,'SD Negeri 58 Sungai Raya','Gg. Keluarga, Desa Teluk Kapuas, Kec. Sungai Raya, Kubu Raya',-0.109555900,109.395281400,1520.300,NULL,'OpenStreetMap','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (29,1,'SD Negeri 59 Sungai Raya','Gg. Wisuda 1, Desa Teluk Kapuas, Kec. Sungai Raya, Kubu Raya',-0.104890000,109.396797000,2056.833,NULL,'OpenStreetMap','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (30,1,'SMP / SMA Adisucipto','Jl. Adisucipto, Desa Teluk Kapuas, Kec. Sungai Raya, Kubu Raya',-0.104517100,109.396530700,2093.422,NULL,'OpenStreetMap','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (31,1,'SMP Negeri 1 Sungai Raya','Desa Arang Limbung, Kec. Sungai Raya, Kubu Raya',-0.104367100,109.409755000,2734.936,NULL,'OpenStreetMap','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (32,1,'SMA Negeri 1 Sungai Raya','Jl. Duta Rajawali, Kec. Sungai Raya, Kubu Raya',-0.075820600,109.375701800,5638.438,NULL,'OpenStreetMap','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (33,9,'Bank Mandiri','Gg. Ringinsari, Desa Limbung, Kec. Sungai Raya, Kubu Raya',-0.122062400,109.398238800,499.358,NULL,'Google Maps','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (34,9,'Bank BRI Unit Arteri','Jl. Ahmad Yani 2, Kec. Sungai Raya, Kubu Raya',-0.087136600,109.369308600,4848.608,NULL,'Google Maps','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (35,9,'Bank Syariah Indonesia','Jl. Ahmad Yani 2, Kec. Sungai Raya, Kubu Raya',-0.086236300,109.369486600,4920.688,NULL,'Google Maps','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (36,8,'Pasar Bahagia Kuala Dua','Kec. Sungai Raya, Kubu Raya',-0.150550500,109.417306300,4007.745,NULL,'Google Maps','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (37,8,'Pasar Pagi Nurul Huda','Kec. Sungai Raya, Kubu Raya',-0.081193800,109.379159400,4944.956,NULL,'Google Maps','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (38,11,'RM Family Saiyo 2','Jl. Angkasa Pura 2, Desa Limbung, Kec. Sungai Raya, Kubu Raya',-0.129210200,109.392885900,682.206,NULL,'OpenStreetMap','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (39,11,'Limboeng Coffee','Jl. Adisucipto, Desa Arang Limbung, Kec. Sungai Raya, Kubu Raya',-0.133115400,109.410487400,2152.917,NULL,'OpenStreetMap','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (40,11,'Rumah Makan Simpang Ampek','Jl. Adisucipto, Desa Limbung, Kec. Sungai Raya, Kubu Raya',-0.142725300,109.410678600,2867.485,NULL,'OpenStreetMap','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (41,13,'Transmart Kubu Raya','Kec. Sungai Raya, Kubu Raya',-0.077642400,109.367813500,5832.365,NULL,'OpenStreetMap','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (42,13,'Gaia Bumi Raya City','Jl. Arteri Supadio, Kec. Sungai Raya, Kubu Raya',-0.077878300,109.367578100,5822.723,NULL,'OpenStreetMap','2026-12-27 03:55:27','2026-12-27 03:55:27');
INSERT IGNORE INTO `gis_fasilitas` (`id`, `kategori_id`, `nama`, `alamat`, `latitude`, `longitude`, `jarak_m`, `deskripsi`, `sumber`, `created_at`, `updated_at`) VALUES (43,13,'Polda Kalimantan Barat','Kec. Sungai Raya, Kubu Raya',-0.068740300,109.361554600,7038.109,NULL,'OpenStreetMap','2026-12-27 03:55:27','2026-12-27 03:55:27');
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

