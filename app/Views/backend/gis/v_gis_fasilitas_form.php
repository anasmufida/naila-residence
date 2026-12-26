<?php $f = $fasilitas ?? []; ?>
<?= $this->extend('backend/v_template_backend') ?>
<?= $this->section('styles') ?><?= view('backend/gis/v_gis_gaya') ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="gis-admin">
    <?= view('backend/gis/v_gis_kepala', ['title' => $title, 'aksi' => '']) ?>
    <div class="gis-editor">
        <div class="gis-kartu">
            <div class="gis-kartu-kepala"><h2>Pilih titik di peta</h2></div>
            <div class="gis-peta" id="peta"></div>
            <p class="gis-petunjuk">Klik peta atau geser pin ke lokasi fasilitas. Lingkaran menunjukkan radius maksimal.</p>
        </div>
        <form class="gis-kartu gis-formulir" id="formFasilitas" data-id="<?= (int) ($f['id'] ?? 0) ?>" novalidate>
            <h2>Data fasilitas</h2>
            <div class="gis-kolom">
                <label class="lebar">Nama fasilitas<input name="nama" maxlength="150" value="<?= esc($f['nama'] ?? '', 'attr') ?>" autocomplete="off"></label>
                <label class="lebar">Kategori
                    <select name="kategori_id"><option value="">Pilih kategori</option>
                    <?php foreach ($kategori as $k): ?><option value="<?= (int) $k['id'] ?>" <?= (int) ($f['kategori_id'] ?? 0) === (int) $k['id'] ? 'selected' : '' ?>><?= esc($k['nama']) ?></option><?php endforeach; ?></select></label>
                <label class="lebar">Alamat<textarea name="alamat" rows="2" maxlength="255"><?= esc($f['alamat'] ?? '') ?></textarea></label>
                <label>Latitude<input name="latitude" inputmode="decimal" value="<?= isset($f['latitude']) ? (float) $f['latitude'] : '' ?>" autocomplete="off"></label>
                <label>Longitude<input name="longitude" inputmode="decimal" value="<?= isset($f['longitude']) ? (float) $f['longitude'] : '' ?>" autocomplete="off"></label>
                <label class="lebar">Deskripsi<textarea name="deskripsi" rows="2" maxlength="2000"><?= esc($f['deskripsi'] ?? '') ?></textarea></label>
            </div>
            <div class="gis-jarak-kotak" id="statusJarak" role="status"></div>
            <div class="gis-simpan">
                <a class="gis-tombol" href="<?= base_url('admin/gis/fasilitas') ?>">Batal</a>
                <button type="submit" disabled class="gis-tombol utama"><i class="fas fa-save" aria-hidden="true"></i> Simpan fasilitas</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?><?= view('gis/v_skrip', ['skrip' => ['gis-titik.js'], 'geoman' => true]) ?><?= $this->endSection() ?>
