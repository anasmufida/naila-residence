<div class="gis-kartu">
    <div class="gis-kartu-kepala">
        <h2>Fasilitas terdekat</h2>
        <div class="gis-saring">
            <label class="gis-cari"><i class="fas fa-search" aria-hidden="true"></i><input type="search" id="cariFasilitas" placeholder="Cari fasilitas" aria-label="Cari fasilitas"></label>
            <select id="saringKategori" aria-label="Filter kategori">
                <option value="">Semua kategori</option>
                <?php foreach ($kategori as $k): ?><option value="<?= (int) $k['id'] ?>"><?= esc($k['nama']) ?></option><?php endforeach; ?>
            </select>
            <a class="gis-tombol utama" href="<?= base_url('admin/gis/fasilitas/tambah') ?>"><i class="fas fa-plus" aria-hidden="true"></i> Tambah fasilitas</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="gis-tabel">
            <thead><tr><th>Nama</th><th>Kategori</th><th>Jarak</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody id="badanFasilitas"></tbody>
        </table>
    </div>
    <div class="gis-halaman" id="halamanFasilitas"></div>
</div>
