<?= $this->extend('backend/v_template_backend') ?>
<?= $this->section('styles') ?><?= view('backend/gis/v_gis_gaya') ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="gis-admin">
    <?= view('backend/gis/v_gis_kepala', ['title' => $title, 'aksi' => '']) ?>

    <div class="gis-editor" id="editor">
        <div class="gis-kartu">
            <div class="gis-kartu-kepala">
                <h2 id="judulEditor">Gambar kavling</h2>
                <div class="gis-tab" role="tablist" aria-label="Jenis poligon">
                    <button type="button" role="tab" data-jenis="kavling" aria-selected="true"><i class="fas fa-draw-polygon" aria-hidden="true"></i> Kavling</button>
                    <button type="button" role="tab" data-jenis="jalan" aria-selected="false"><i class="fas fa-road" aria-hidden="true"></i> Jalan</button>
                </div>
            </div>
            <div class="gis-alat-editor" role="toolbar" aria-label="Alat poligon">
                <button type="button" class="gis-tombol" data-alat="gambar" aria-pressed="false"><i class="fas fa-draw-polygon" aria-hidden="true"></i> <span>Gambar poligon</span></button>
                <button type="button" class="gis-tombol" data-alat="tutup"><i class="fas fa-check" aria-hidden="true"></i> Tutup poligon</button>
                <button type="button" class="gis-tombol" data-alat="hapus"><i class="fas fa-trash-alt" aria-hidden="true"></i> Hapus titik</button>
                <button type="button" class="gis-tombol" data-alat="urung"><i class="fas fa-undo" aria-hidden="true"></i> Urungkan</button>
                <button type="button" class="gis-tombol" data-alat="ulang"><i class="fas fa-redo" aria-hidden="true"></i> Ulangi</button>
                <button type="button" class="gis-tombol" data-alat="reset"><i class="fas fa-times" aria-hidden="true"></i> Reset poligon</button>
            </div>
            <div class="gis-peta" id="peta"></div>
            <p class="gis-petunjuk" id="petunjuk" aria-live="polite"></p>
            <p class="gis-petunjuk">Koordinat dalam derajat desimal (WGS 84). Periksa batas di lapangan sebelum menyimpan.</p>
        </div>

        <div class="gis-kartu gis-formulir">
            <h2 id="judulForm">Poligon baru</h2>
            <form data-form="kavling" novalidate>
                <div class="gis-kolom">
                    <label>Kode kavling<input name="kode" maxlength="20" placeholder="A7" autocomplete="off"></label>
                    <label>Label peta<input name="label" maxlength="50" autocomplete="off"></label>
                    <label>Nama blok<input name="blok" maxlength="20" placeholder="A" autocomplete="off"></label>
                    <label>Tipe rumah<input name="tipe" maxlength="50" autocomplete="off"></label>
                    <label class="lebar">Status rumah
                        <select name="status"><?php foreach ($status as $kunci => $nama): ?><option value="<?= $kunci ?>"><?= $nama ?></option><?php endforeach; ?></select></label>
                    <label>Luas tanah (m²)<input name="luas_tanah" type="number" min="0" step="0.01"></label>
                    <label>Luas bangunan (m²)<input name="luas_bangunan" type="number" min="0" step="0.01"></label>
                    <label>Kamar tidur<input name="kamar_tidur" type="number" min="0" max="50"></label>
                    <label>Kamar mandi<input name="kamar_mandi" type="number" min="0" max="50"></label>
                    <label>Harga cash (Rp)<input name="harga_cash" type="number" min="0"></label>
                    <label>Harga kredit (Rp)<input name="harga_kredit" type="number" min="0"></label>
                    <label class="lebar">Warna garis tepi<input name="warna" type="color" value="#6bfac3"></label>
                    <label class="lebar">Deskripsi<textarea name="deskripsi" rows="2" maxlength="2000"></textarea></label>
                    <label class="lebar gis-centang"><input name="data_contoh" type="checkbox" value="1"> Batas masih contoh, belum diukur di lapangan</label>
                </div>
            </form>
            <form data-form="jalan" novalidate hidden>
                <div class="gis-kolom">
                    <label class="lebar">Nama jalan<input name="nama" maxlength="100" autocomplete="off"></label>
                    <label>Label peta<input name="label" maxlength="50" autocomplete="off"></label>
                    <label>Lebar (m)<input name="lebar" type="number" min="0.1" max="100" step="0.01" value="3.5"></label>
                    <label class="lebar">Jenis jalan
                        <select name="jenis"><?php foreach ($jenis as $j): ?><option <?= $j === 'Jalan lingkungan' ? 'selected' : '' ?>><?= esc($j) ?></option><?php endforeach; ?></select></label>
                    <label class="lebar">Warna area jalan<input name="warna" type="color" value="#62736f"></label>
                    <label class="lebar">Deskripsi<textarea name="deskripsi" rows="2" maxlength="2000"></textarea></label>
                    <label class="lebar gis-centang"><input name="data_contoh" type="checkbox" value="1"> Batas masih contoh, belum diukur di lapangan</label>
                </div>
            </form>

            <div class="gis-koordinat">
                <div class="gis-koordinat-kepala"><h3>Koordinat sudut</h3><span id="jumlahTitik">0 titik</span></div>
                <table>
                    <thead><tr><th>No.</th><th>Latitude</th><th>Longitude</th><th>Aksi</th></tr></thead>
                    <tbody id="tabelTitik"></tbody>
                </table>
                <button type="button" class="gis-tombol" data-alat="tambah"><i class="fas fa-plus" aria-hidden="true"></i> Tambah titik</button>
                <p class="gis-petunjuk">Bisa tempel banyak koordinat sekaligus, satu pasang latitude dan longitude per baris.</p>
                <dl><div><dt>Luas</dt><dd id="luasPoligon">-</dd></div><div><dt>Keliling</dt><dd id="kelilingPoligon">-</dd></div></dl>
                <p class="gis-pesan" id="pesanPoligon" role="status"></p>
            </div>
            <div class="gis-simpan">
                <button type="button" class="gis-tombol" data-alat="batal">Batal</button>
                <button type="button" class="gis-tombol utama" data-alat="simpan"><i class="fas fa-save" aria-hidden="true"></i> Simpan poligon</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?><?= view('gis/v_skrip', ['skrip' => ['gis-editor.js'], 'geoman' => true]) ?><?= $this->endSection() ?>
