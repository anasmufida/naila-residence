<div class="hero page-inner overlay" style="background-image: url('<?= base_url('web_naila_residence') ?>/images/tes.jpg')">
  <div class="container">
    <div class="row justify-content-center align-items-center">
      <div class="col-lg-9 text-center mt-5">
        <h1 class="heading" data-aos="fade-up" style="color: #d1a04b;">Peta Naila Residence</h1>
        <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="200">
          <ol class="breadcrumb text-center justify-content-center">
            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
            <li class="breadcrumb-item active text-white-50" aria-current="page">Peta GIS</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>

<section class="gis gis-bagian" id="petaGis">
  <div class="container">
    <div class="gis-kepala">
      <div>
        <h2 id="judulPeta">Denah perumahan</h2>
        <p><?= esc($pengaturan['alamat']) ?></p>
      </div>
      <div class="gis-tab" role="tablist" aria-label="Tampilan peta">
        <button type="button" role="tab" data-mode="denah" aria-selected="true">Denah Perumahan</button>
        <button type="button" role="tab" data-mode="sekitar" aria-selected="false">Peta Sekitar</button>
      </div>
    </div>

    <form class="gis-saring" id="saringKavling" data-hanya="denah">
      <label class="gis-cari"><i class="fas fa-search" aria-hidden="true"></i>
        <input type="search" id="cariKavling" list="daftarKode" placeholder="Cari kode kavling, mis. A6" aria-label="Cari kode kavling" autocomplete="off">
      </label>
      <datalist id="daftarKode"></datalist>
      <select id="saringBlok" aria-label="Filter blok">
        <option value="">Semua blok</option>
        <?php foreach ($blok as $b): ?><option value="<?= esc($b, 'attr') ?>">Blok <?= esc($b) ?></option><?php endforeach; ?>
      </select>
      <select id="saringStatus" aria-label="Filter status">
        <option value="">Semua status</option>
        <?php foreach ($status as $kunci => $nama): ?><option value="<?= $kunci ?>"><?= $nama ?></option><?php endforeach; ?>
      </select>
      <output id="hasilSaring" aria-live="polite"></output>
    </form>

    <div class="gis-isi">
      <div class="gis-peta" id="peta" aria-label="Peta interaktif Naila Residence"></div>
      <aside class="gis-panel" id="panel" aria-live="polite"></aside>
    </div>

    <div class="gis-legenda">
      <div id="legenda"></div>
      <a href="<?= esc($pengaturan['google_maps_url'] ?: 'https://www.google.com/maps/search/?api=1&query=' . $pengaturan['latitude'] . ',' . $pengaturan['longitude'], 'attr') ?>" target="_blank" rel="noopener">Buka lokasi di Google Maps <i class="fas fa-external-link-alt" aria-hidden="true"></i></a>
    </div>
    <p class="gis-catatan" id="catatanContoh" hidden>Batas kavling dan jalan masih data contoh berdasarkan denah, bukan hasil pengukuran lapangan.</p>
  </div>
</section>

<section class="gis gis-bagian gis-abu" id="fasilitas">
  <div class="container">
    <div class="gis-kepala">
      <div>
        <h2>Fasilitas terdekat</h2>
        <p>Jarak garis lurus dari <?= esc($pengaturan['nama']) ?> dalam radius <?= str_replace('.', ',', (string) ($pengaturan['radius_maks_m'] / 1000)) ?> km, diurutkan dari yang terdekat.</p>
      </div>
      <div class="gis-saring">
        <label class="gis-cari"><i class="fas fa-search" aria-hidden="true"></i>
          <input type="search" id="cariFasilitas" placeholder="Cari fasilitas" aria-label="Cari fasilitas">
        </label>
        <select id="saringKategori" aria-label="Filter kategori fasilitas">
          <option value="">Semua kategori</option>
          <?php foreach ($kategori as $k): ?><option value="<?= (int) $k['id'] ?>"><?= esc($k['nama']) ?></option><?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="gis-daftar" id="daftarFasilitas"></div>
    <button type="button" class="gis-tombol gis-lainnya" id="tampilSemua" hidden></button>
  </div>
</section>
