/* Halaman publik /peta-gis. */
(async function () {
  'use strict';
  const { $, $$, esc, angka, rupiah } = Gis;
  const RINGKAS = 8;
  const panel = $('#panel');

  let data;
  try {
    data = await Gis.ambilData();
  } catch (e) {
    $('#peta').innerHTML = `<p class="gis-galat">${esc(e.message)} Muat ulang halaman untuk mencoba lagi.</p>`;
    return;
  }

  const { pengaturan: pusat, kavling, jalan, fasilitas } = data;
  const titikPusat = [pusat.latitude, pusat.longitude];
  let mode = 'denah', terpilih = null, semua = false;

  const { peta, pilihDasar, kontrolLayer } = Gis.buatPeta('peta', { pusat: titikPusat, zoom: pusat.zoom_awal, saatReset: posisiAwal });

  // --------------------------------------------------------------------- layer
  const layer = {
    kavling: L.layerGroup(), jalan: L.layerGroup(), label: L.layerGroup(),
    fasilitas: L.layerGroup(), pusat: L.layerGroup([Gis.penandaPusat(pusat)
      .bindPopup(`<div class="gis-popup"><strong>${esc(pusat.nama)}</strong><span>${esc(pusat.alamat)}</span><span>${pusat.latitude}, ${pusat.longitude}</span><a href="${esc(Gis.tautanPusat(pusat))}" target="_blank" rel="noopener"><i class="fas fa-map-marked-alt" aria-hidden="true"></i> Buka Google Maps</a></div>`)]),
  };
  const garis = L.layerGroup().addTo(peta);
  [['kavling', 'Kavling'], ['jalan', 'Jalan kompleks'], ['label', 'Label'], ['pusat', 'Lokasi perumahan'], ['fasilitas', 'Fasilitas terdekat']]
    .forEach(([k, nama]) => kontrolLayer.addOverlay(layer[k], nama));

  const bentuk = new Map();
  kavling.forEach(k => {
    const poligon = Gis.buatPoligon(k, Gis.gayaKavling(k));
    const label = Gis.buatLabel(poligon, k.label, `gis-label-${k.status}`);
    poligon.on({
      mouseover: () => { if (terpilih !== k.id) poligon.setStyle({ weight: 4, fillOpacity: 0.65 }); },
      mouseout: () => { if (terpilih !== k.id) poligon.setStyle(Gis.gayaKavling(k)); },
      click: () => pilihKavling(k),
    });
    bentuk.set(k.id, { poligon, label });
  });
  jalan.forEach(j => {
    const poligon = Gis.buatPoligon(j, Gis.gayaJalan(j));
    poligon.bindPopup(`<div class="gis-popup"><strong>${esc(j.nama)}</strong><span>${esc(j.jenis)}, lebar ${angka(j.lebar, 2)} m</span>${j.deskripsi ? `<span>${esc(j.deskripsi)}</span>` : ''}</div>`);
    layer.jalan.addLayer(poligon);
    layer.label.addLayer(Gis.buatLabel(poligon, `${j.label} · ${angka(j.lebar, 2)} m`, 'gis-label-jalan'));
  });
  const titikFasilitas = new Map(fasilitas.map(f => [f.id,
    Gis.penandaFasilitas(f).bindPopup(Gis.popupFasilitas(pusat, f)).on('click', () => pilihFasilitas(f, false))]));

  function posisiAwal() {
    peta.closePopup();
    const b = mode === 'denah' ? Gis.batas([...kavling, ...jalan]) : L.latLngBounds([titikPusat, ...fasilitas.map(f => [f.latitude, f.longitude])]);
    if (b.isValid() && !b.getNorthEast().equals(b.getSouthWest())) peta.fitBounds(b, { padding: [24, 24] });
    else peta.setView(titikPusat, mode === 'denah' ? pusat.zoom_awal : 14);
  }

  // ------------------------------------------------------------- kavling dan panel
  const cocok = k => (!$('#saringBlok').value || k.blok === $('#saringBlok').value)
    && (!$('#saringStatus').value || k.status === $('#saringStatus').value);

  function saringKavling() {
    let jumlah = 0;
    kavling.forEach(k => {
      const { poligon, label } = bentuk.get(k.id), tampil = cocok(k);
      layer.kavling[tampil ? 'addLayer' : 'removeLayer'](poligon);
      layer.label[tampil ? 'addLayer' : 'removeLayer'](label);
      if (tampil) jumlah++;
      else if (terpilih === k.id) pilihKavling(null);
    });
    $('#hasilSaring').textContent = `${jumlah} dari ${kavling.length} kavling`;
  }

  function pilihKavling(k) {
    const lama = kavling.find(x => x.id === terpilih);
    if (lama) {
      bentuk.get(lama.id).poligon.setStyle(Gis.gayaKavling(lama));
      bentuk.get(lama.id).label.getElement()?.classList.remove('aktif');
    }
    terpilih = k ? k.id : null;
    if (k) {
      bentuk.get(k.id).poligon.setStyle(Gis.gayaKavling(k, true)).bringToFront();
      bentuk.get(k.id).label.getElement()?.classList.add('aktif');
    }
    gambarPanel();
  }

  const baris = (nama, nilai) => `<div><dt>${nama}</dt><dd>${nilai}</dd></div>`;
  const ada = (v, akhiran) => (v === null || v === '' ? '-' : angka(v, 2) + akhiran);

  function gambarPanel() {
    const k = kavling.find(x => x.id === terpilih);
    panel.classList.toggle('terbuka', !!k && mode === 'denah');
    panel.dataset.mode = mode;
    if (mode === 'sekitar') {
      panel.innerHTML = `<h3>Sekitar perumahan</h3><p>Jarak garis lurus dari ${esc(pusat.nama)}</p><hr><div class="gis-ringkas">
        ${fasilitas.slice(0, 12).map((f, i) => `<button type="button" data-fasilitas="${f.id}"><i>${i + 1}</i><span><b>${esc(f.nama)}</b><small>${esc(f.kategori)}</small></span><strong>${Geometri.formatJarak(f.jarak_m)}</strong></button>`).join('') || '<p>Belum ada data fasilitas.</p>'}</div>`;
      return;
    }
    if (!k) {
      const hitung = Object.keys(Gis.STATUS).map(s => baris(`<i class="gis-kunci" style="background:${Gis.STATUS[s].warna}"></i>${Gis.STATUS[s].nama}`, kavling.filter(x => x.status === s).length + ' kavling')).join('');
      panel.innerHTML = `<h3>Pilih kavling</h3><p>Klik salah satu petak pada peta untuk melihat detail rumah.</p><hr><dl>${hitung}</dl>`;
      return;
    }
    const st = Gis.STATUS[k.status];
    const titik = Geometri.dariGeoJson(k.geometry);
    panel.innerHTML = `
      <div class="gis-panel-kepala"><h3>Kavling ${esc(k.label)}</h3><span class="gis-lencana">Blok ${esc(k.blok)}</span>
        <button type="button" class="gis-tutup" data-tutup aria-label="Tutup detail kavling"><i class="fas fa-times" aria-hidden="true"></i></button></div>
      <p>${[k.tipe && `Rumah tipe ${esc(k.tipe)}`, k.deskripsi && esc(k.deskripsi)].filter(Boolean).join(' &middot; ') || 'Detail rumah belum diisi'}</p><hr>
      <dl>${baris('Status', `<span class="gis-status" style="--w:${st.warna}">${st.nama}</span>`)}
        ${baris('Harga cash', rupiah(k.harga_cash))}${baris('Harga kredit', rupiah(k.harga_kredit))}
        ${baris('Luas tanah', ada(k.luas_tanah, ' m²'))}${baris('Luas bangunan', ada(k.luas_bangunan, ' m²'))}
        ${baris('Kamar tidur', ada(k.kamar_tidur, ' kamar'))}${baris('Kamar mandi', ada(k.kamar_mandi, ' kamar'))}</dl>
      <details class="gis-sudut" open><summary><b>Titik sudut</b><small>${k.data_contoh ? 'Contoh · ' : ''}WGS 84</small></summary>
        <ol>${titik.map(([a, b]) => `<li><span>${a.toFixed(7)}</span><span>${b.toFixed(7)}</span></li>`).join('')}</ol></details>
      <a class="gis-utama" href="${esc(Gis.tautanPusat(pusat))}" target="_blank" rel="noopener">Buka Google Maps <i class="fas fa-map-marked-alt" aria-hidden="true"></i></a>`;
  }

  panel.addEventListener('click', e => {
    if (e.target.closest('[data-tutup]')) pilihKavling(null);
    const b = e.target.closest('[data-fasilitas]');
    if (b) pilihFasilitas(fasilitas.find(f => f.id === Number(b.dataset.fasilitas)));
  });

  $('#daftarKode').innerHTML = kavling.map(k => `<option value="${esc(k.kode)}">`).join('');
  function cariKavling(tegas) {
    const kata = $('#cariKavling').value.trim().toUpperCase();
    if (!kata) return;
    const k = kavling.find(x => x.kode.toUpperCase() === kata);
    if (!k) {
      if (tegas || !kavling.some(x => x.kode.toUpperCase().startsWith(kata))) $('#hasilSaring').textContent = `Kavling ${kata} tidak ditemukan`;
      return;
    }
    if (!cocok(k)) { $('#saringBlok').value = ''; $('#saringStatus').value = ''; }
    saringKavling();
    pilihKavling(k);
    peta.fitBounds(bentuk.get(k.id).poligon.getBounds(), { maxZoom: 21, padding: [60, 60] });
  }
  $('#cariKavling').addEventListener('input', () => { saringKavling(); cariKavling(false); });
  $('#saringKavling').addEventListener('submit', e => { e.preventDefault(); cariKavling(true); });
  ['#saringBlok', '#saringStatus'].forEach(s => $(s).addEventListener('change', saringKavling));

  // ------------------------------------------------------------------- fasilitas
  function tampilFasilitas() {
    const kata = $('#cariFasilitas').value.trim().toLowerCase(), kat = Number($('#saringKategori').value);
    const hasil = fasilitas.filter(f => (!kat || f.kategori_id === kat)
      && (!kata || `${f.nama} ${f.kategori} ${f.alamat || ''}`.toLowerCase().includes(kata)));
    layer.fasilitas.clearLayers();
    hasil.forEach(f => layer.fasilitas.addLayer(titikFasilitas.get(f.id)));
    const potong = semua ? hasil : hasil.slice(0, RINGKAS);
    $('#daftarFasilitas').innerHTML = potong.map((f, i) => `
      <button type="button" data-fasilitas="${f.id}"><i>${i + 1}</i>
        <span><b>${esc(f.nama)}</b><small><i class="fas ${Gis.ikonAman(f.ikon)}" aria-hidden="true"></i> ${esc(f.kategori)}${f.alamat ? ` · ${esc(f.alamat)}` : ''}</small></span>
        <strong>${Geometri.formatJarak(f.jarak_m)}</strong><em>Lihat di peta <i class="fas fa-arrow-right" aria-hidden="true"></i></em></button>`).join('')
      || '<p>Tidak ada fasilitas yang cocok dengan pencarian.</p>';
    const tombol = $('#tampilSemua');
    tombol.hidden = hasil.length <= RINGKAS;
    tombol.textContent = semua ? 'Tampilkan lebih sedikit' : `Tampilkan semua ${hasil.length} fasilitas`;
  }
  $('#cariFasilitas').addEventListener('input', tampilFasilitas);
  $('#saringKategori').addEventListener('change', tampilFasilitas);
  $('#tampilSemua').addEventListener('click', () => { semua = !semua; tampilFasilitas(); });
  $('#daftarFasilitas').addEventListener('click', e => {
    const b = e.target.closest('[data-fasilitas]');
    if (b) pilihFasilitas(fasilitas.find(f => f.id === Number(b.dataset.fasilitas)));
  });

  function pilihFasilitas(f, pindah = true) {
    if (mode !== 'sekitar') gantiMode('sekitar', false);
    if (!peta.hasLayer(layer.fasilitas)) peta.addLayer(layer.fasilitas);
    const penanda = titikFasilitas.get(f.id), titik = [f.latitude, f.longitude];
    if (!layer.fasilitas.hasLayer(penanda)) layer.fasilitas.addLayer(penanda);
    garis.clearLayers();
    L.polyline([titikPusat, titik], { color: '#1b3c35', weight: 3, dashArray: '6 7', interactive: false })
      .bindTooltip(Geometri.formatJarak(f.jarak_m), { permanent: true, direction: 'center', className: 'gis-jarak' }).addTo(garis);
    if (pindah) {
      peta.fitBounds([titikPusat, titik], { padding: [70, 70], maxZoom: 18, animate: false });
      const atas = $('#petaGis .gis-isi').getBoundingClientRect().top;
      if (atas < 0 || atas > window.innerHeight * 0.4) window.scrollBy({ top: atas - 130, behavior: 'smooth' });
    }
    penanda.openPopup();
  }

  // ------------------------------------------------------------------------ mode
  function gantiMode(baru, atur = true) {
    mode = baru;
    const denah = mode === 'denah';
    $$('[data-mode][role=tab]').forEach(b => b.setAttribute('aria-selected', String(b.dataset.mode === mode)));
    $('#judulPeta').textContent = denah ? 'Denah perumahan' : 'Peta sekitar';
    $$('[data-hanya]').forEach(el => { el.hidden = el.dataset.hanya !== mode; });
    garis.clearLayers();
    pilihDasar(denah ? 'satelit' : 'jalan');
    ['kavling', 'jalan', 'label', 'pusat'].forEach(k => peta.addLayer(layer[k]));
    peta[denah ? 'removeLayer' : 'addLayer'](layer.fasilitas);
    gambarPanel();
    if (atur) posisiAwal();
  }
  $$('[data-mode][role=tab]').forEach(b => b.addEventListener('click', () => gantiMode(b.dataset.mode)));

  const kunci = (w, n, garisTepi) => `<span><i class="gis-kunci" style="background:${w}${garisTepi ? `;box-shadow:inset 0 0 0 3px ${garisTepi}` : ''}"></i>${esc(n)}</span>`;
  const blok = new Map(kavling.map(k => [k.blok, Gis.warnaAman(k.warna, '#6bfac3')]));
  $('#legenda').innerHTML = Object.values(Gis.STATUS).map(s => kunci(s.warna, s.nama)).join('')
    + kunci('#1b3c35', 'Kavling dipilih') + kunci('#62736f', 'Jalan')
    + [...blok].map(([b, w]) => kunci('#ffffff', `Tepi Blok ${b}`, w)).join('');
  $('#catatanContoh').hidden = ![...kavling, ...jalan].some(d => d.data_contoh);

  saringKavling();
  tampilFasilitas();
  gantiMode('denah');
})();
