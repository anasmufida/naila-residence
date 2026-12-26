<?= $this->extend('backend/v_template_backend') ?>
<?= $this->section('styles') ?><?= view('backend/gis/v_gis_gaya') ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="gis-admin">
    <?= view('backend/gis/v_gis_kepala', ['title' => $title, 'aksi' => '']) ?>
    <div class="gis-editor">
        <div class="gis-kartu">
            <div class="gis-kartu-kepala"><h2>Titik pusat perumahan</h2></div>
            <div class="gis-peta" id="peta"></div>
            <p class="gis-petunjuk">Klik peta atau geser pin untuk mengubah titik pusat. Jarak semua fasilitas dihitung ulang saat disimpan.</p>
        </div>
        <form class="gis-kartu gis-formulir" id="formLokasi" novalidate>
            <h2>Data lokasi</h2>
            <div class="gis-kolom">
                <label class="lebar">Nama lokasi<input name="nama" maxlength="100" value="<?= esc($pengaturan['nama'], 'attr') ?>"></label>
                <label class="lebar">Alamat<textarea name="alamat" rows="2" maxlength="255"><?= esc($pengaturan['alamat']) ?></textarea></label>
                <label>Latitude<input name="latitude" inputmode="decimal" value="<?= $pengaturan['latitude'] ?>"></label>
                <label>Longitude<input name="longitude" inputmode="decimal" value="<?= $pengaturan['longitude'] ?>"></label>
                <label class="lebar">Tautan Google Maps<input name="google_maps_url" type="url" maxlength="255" value="<?= esc($pengaturan['google_maps_url'], 'attr') ?>"></label>
                <label>Zoom awal<input name="zoom_awal" type="number" min="12" max="22" value="<?= $pengaturan['zoom_awal'] ?>"></label>
                <label>Radius maksimal (m)<input name="radius_maks_m" type="number" min="100" max="<?= $radiusTerbesar ?>" value="<?= $pengaturan['radius_maks_m'] ?>"></label>
            </div>
            <div class="gis-jarak-kotak" id="statusJarak" role="status"></div>
            <div class="gis-simpan">
                <a class="gis-tombol" href="<?= base_url('admin/gis') ?>">Batal</a>
                <button type="submit" disabled class="gis-tombol utama"><i class="fas fa-save" aria-hidden="true"></i> Simpan pengaturan</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?><?= view('gis/v_skrip', ['skrip' => ['gis-titik.js'], 'geoman' => true]) ?><?= $this->endSection() ?>
