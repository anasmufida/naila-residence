<?php /** @var string $title  @var string $aksi  tombol tambahan (HTML tepercaya dari view) */ ?>
<div class="gis-judul">
    <div>
        <nav aria-label="Lokasi halaman">Dashboard <span>/</span> Peta GIS <span>/</span> <?= esc($title) ?></nav>
        <h1><?= esc($title) ?></h1>
    </div>
    <div class="gis-aksi">
        <?= $aksi ?? '' ?>
        <a class="gis-tombol" href="<?= base_url('peta-gis') ?>" target="_blank" rel="noopener"><i class="fas fa-external-link-alt" aria-hidden="true"></i> Lihat peta publik</a>
    </div>
</div>
