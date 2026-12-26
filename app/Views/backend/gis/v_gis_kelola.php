<?= $this->extend('backend/v_template_backend') ?>
<?= $this->section('styles') ?><?= view('backend/gis/v_gis_gaya') ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="gis-admin">
    <?= view('backend/gis/v_gis_kepala', ['title' => $title, 'aksi' => '']) ?>

    <div class="gis-angka" id="ringkasan">
        <?php foreach (['kavling' => 'Total kavling', 'tersedia' => 'Tersedia', 'dipesan' => 'Dipesan', 'terjual' => 'Terjual', 'jalan' => 'Total jalan', 'fasilitas' => 'Total fasilitas'] as $kunci => $nama): ?>
        <div><strong data-angka="<?= $kunci ?>">-</strong><span><?= $nama ?></span></div>
        <?php endforeach; ?>
    </div>

    <div class="gis-kartu">
        <div class="gis-kartu-kepala">
            <h2>Denah perumahan</h2>
            <div class="gis-saring">
                <button type="button" class="gis-tombol" id="lihatDenah"><i class="fas fa-crosshairs" aria-hidden="true"></i> Lihat denah</button>
                <button type="button" class="gis-tombol" id="lihatSekitar"><i class="fas fa-map-marker-alt" aria-hidden="true"></i> Lihat sekitar</button>
                <a class="gis-tombol utama" href="<?= base_url('admin/gis/denah') ?>"><i class="fas fa-plus" aria-hidden="true"></i> Tambah denah</a>
            </div>
        </div>
        <div class="gis-peta" id="peta"></div>
        <div class="gis-legenda"><div id="legenda"></div></div>
    </div>

    <div class="gis-kartu">
        <div class="gis-kartu-kepala">
            <h2>Data kavling</h2>
            <div class="gis-saring">
                <label class="gis-cari"><i class="fas fa-search" aria-hidden="true"></i><input type="search" id="cariKavling" placeholder="Cari kavling" aria-label="Cari kavling"></label>
                <select id="saringBlok" aria-label="Filter blok">
                    <option value="">Semua blok</option>
                    <?php foreach ($blok as $b): ?><option value="<?= esc($b, 'attr') ?>">Blok <?= esc($b) ?></option><?php endforeach; ?>
                </select>
                <select id="saringStatus" aria-label="Filter status">
                    <option value="">Semua status</option>
                    <?php foreach ($status as $kunci => $nama): ?><option value="<?= $kunci ?>"><?= $nama ?></option><?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="table-responsive">
            <table class="gis-tabel">
                <thead><tr><th>Kode</th><th>Blok</th><th>Tipe</th><th>Harga cash</th><th>Luas poligon</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody id="badanKavling"></tbody>
            </table>
        </div>
        <div class="gis-halaman" id="halamanKavling"></div>
    </div>

    <div class="gis-kartu">
        <div class="gis-kartu-kepala">
            <h2>Data jalan</h2>
            <div class="gis-saring">
                <label class="gis-cari"><i class="fas fa-search" aria-hidden="true"></i><input type="search" id="cariJalan" placeholder="Cari jalan" aria-label="Cari jalan"></label>
                <a class="gis-tombol utama" href="<?= base_url('admin/gis/denah?jenis=jalan') ?>"><i class="fas fa-road" aria-hidden="true"></i> Tambah jalan</a>
            </div>
        </div>
        <div class="table-responsive">
            <table class="gis-tabel">
                <thead><tr><th>Nama jalan</th><th>Jenis</th><th>Lebar</th><th>Luas poligon</th><th>Aksi</th></tr></thead>
                <tbody id="badanJalan"></tbody>
            </table>
        </div>
        <div class="gis-halaman" id="halamanJalan"></div>
    </div>

    <?= view('backend/gis/v_gis_tabel_fasilitas', ['kategori' => $kategori]) ?>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?><?= view('gis/v_skrip', ['skrip' => ['gis-kelola.js'], 'geoman' => true]) ?><?= $this->endSection() ?>
