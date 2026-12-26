<?php
/**
 * Memuat konfigurasi dan skrip Peta GIS.
 *
 * @var list<string> $skrip  berkas halaman di public/gis/js
 * @var bool         $geoman muat editor Leaflet-Geoman
 */
$berkas = array_merge(['gis-geometri.js', 'gis-inti.js'], $skrip);
?>
<script type="application/json" id="gis-konfig"><?= json_encode([
    'data'  => base_url($geoman ? 'admin/gis/data' : 'peta-gis/data'),
    'admin' => $geoman ? base_url('admin/gis') : null,
    'csrf'  => $geoman ? csrf_hash() : null,
], JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<script src="<?= base_url('gis/vendor/leaflet/leaflet.js') ?>"></script>
<?php if ($geoman): ?>
<script src="<?= base_url('gis/vendor/geoman/leaflet-geoman.min.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php endif; ?>
<?php foreach ($berkas as $b): ?>
<script src="<?= base_url('gis/js/' . $b) ?>?v=<?= filemtime(FCPATH . 'gis/js/' . $b) ?>"></script>
<?php endforeach; ?>
