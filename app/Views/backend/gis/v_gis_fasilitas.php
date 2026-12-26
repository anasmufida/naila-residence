<?= $this->extend('backend/v_template_backend') ?>
<?= $this->section('styles') ?><?= view('backend/gis/v_gis_gaya') ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="gis-admin">
    <?= view('backend/gis/v_gis_kepala', ['title' => $title, 'aksi' => '']) ?>
    <div class="gis-kartu">
        <div class="gis-kartu-kepala"><h2>Sebaran fasilitas</h2></div>
        <div class="gis-peta" id="peta" data-awal="sekitar"></div>
    </div>
    <?= view('backend/gis/v_gis_tabel_fasilitas', ['kategori' => $kategori]) ?>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?><?= view('gis/v_skrip', ['skrip' => ['gis-kelola.js'], 'geoman' => true]) ?><?= $this->endSection() ?>
