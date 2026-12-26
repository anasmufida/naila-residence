# Panduan Peta GIS Naila Residence

## Pemasangan

Pilih salah satu cara:

1. **Migration dan seeder**

   ```bash
   php spark migrate
   php spark db:seed GisSeeder
   ```

2. **phpMyAdmin**: pilih database `web_naila_residence`, buka tab Import, lalu pilih `database/gis_naila_residence.sql`.

Keduanya aman dijalankan ulang: tabel dan data yang sudah ada tidak ditimpa. Peta memerlukan koneksi internet untuk citra Esri dan OpenStreetMap.

## Halaman publik: `/peta-gis`

- **Denah Perumahan**: klik kavling untuk melihat detail. Filter berdasarkan blok atau status, atau cari kode kavling.
- **Peta Sekitar**: klik fasilitas untuk melihat garis jarak dan tautan rute Google Maps.
- Tombol lapisan di kanan atas peta mengganti satelit/peta jalan serta menampilkan atau menyembunyikan layer.

## Halaman admin: menu Peta GIS

| Menu | Kegunaan |
| --- | --- |
| Kelola Peta | Ringkasan, peta, tabel kavling, jalan, dan fasilitas; ubah status; hapus |
| Tambah Denah | Gambar atau edit poligon kavling dan jalan |
| Fasilitas Terdekat | Tambah, edit, dan hapus fasilitas |
| Pengaturan Lokasi | Titik pusat, tautan Google Maps, zoom awal, dan radius maksimal |

### Menggambar poligon

1. Buka **Tambah Denah**, lalu pilih tab **Kavling** atau **Jalan**.
2. Tekan **Gambar poligon** dan klik setiap sudut secara berurutan. Jumlah titik bebas, minimal 3.
3. Klik titik pertama atau tekan **Tutup poligon**.
4. Geser titik untuk memperbaiki bentuk. Klik tanda **+** di tengah sisi untuk menyisipkan titik.
5. Isi form, lalu tekan **Simpan poligon**.

Koordinat juga dapat diketik di tabel. Untuk menempel banyak titik, tekan **Tambah titik**, klik salah satu kolomnya, lalu tempel satu pasang per baris:

```text
-0.1233703, 109.3941172
-0.1232914, 109.3940990
-0.1233278, 109.3939413
```

Untuk mengedit poligon lama, klik poligonnya di editor atau tekan ikon edit di Kelola Peta.

### Aturan yang diperiksa

- Minimal 3 titik berbeda, koordinat dalam rentang, garis tidak bersilangan, dan luas tidak nol.
- Kode kavling dan nama jalan harus unik.
- Kavling tidak boleh menindih kavling atau jalan lain. Batas yang berhimpit diperbolehkan.
- Fasilitas harus berada dalam radius maksimal (10 km). Server menghitung ulang jarak dengan rumus Haversine tanpa pembulatan.

## Tentang data awal

- **Batas kavling dan jalan adalah data contoh.** Bentuknya mengikuti denah proyek dan diletakkan di lahan kosong sebelah timur titik Google Maps berdasarkan citra satelit, bukan hasil pengukuran lapangan. Setelah diukur, perbaiki koordinatnya lalu hapus centang "Batas masih contoh".
- Semua kavling awalnya berstatus Tersedia. Ubah sesuai penjualan sebenarnya.
- Titik fasilitas berasal dari Google Maps dan [OpenStreetMap](https://www.openstreetmap.org/copyright), diambil 27 Desember 2026. Sumber tiap titik tersimpan di kolom `sumber`.
- Jarak yang ditampilkan adalah garis lurus, bukan jarak tempuh.

## Berkas utama

| Bagian | Lokasi |
| --- | --- |
| Controller | `app/Controllers/PetaGis.php`, `app/Controllers/Admin/Gis.php` |
| Perhitungan geometri | `app/Libraries/Geometri.php`, `public/gis/js/gis-geometri.js` |
| Model | `app/Models/ModelGis*.php` |
| Tampilan | `app/Views/v_peta_gis.php`, `app/Views/backend/gis/` |
| Editor poligon | `public/gis/js/gis-editor.js` |
| Migration dan seeder | `app/Database/Migrations/2026-12-27-000001_CreateGisTables.php`, `app/Database/Seeds/GisSeeder.php` |
| Tes | `tests/unit/GeometriTest.php` |

Koordinat disimpan sebagai GeoJSON Polygon tertutup dengan urutan `[longitude, latitude]`; Leaflet memakai `[latitude, longitude]`. Konversinya hanya dilakukan di berkas perhitungan geometri.
