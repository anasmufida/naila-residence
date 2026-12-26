/* Halaman admin Kelola Peta dan daftar Fasilitas Terdekat. */
(async function () {
  'use strict';
  const { $, $$, esc, angka, rupiah } = Gis;
  const admin = Gis.konfig.admin;
  let data;
  try { data = await Gis.ambilData(); } catch (e) { return Gis.gagal(e.message); }

  const pusat = data.pengaturan, titikPusat = [pusat.latitude, pusat.longitude];
  const sekitar = $('#peta').dataset.awal === 'sekitar';
  const { peta, pilihDasar, kontrolLayer } = Gis.buatPeta('peta', {
    pusat: titikPusat, zoom: pusat.zoom_awal, dasar: sekitar ? 'jalan' : 'satelit', saatReset: () => (sekitar ? lihatSekitar() : lihatDenah()),
  });
  const layer = { kavling: L.layerGroup(), jalan: L.layerGroup(), label: L.layerGroup(), fasilitas: L.layerGroup() };
  [['kavling', 'Kavling'], ['jalan', 'Jalan'], ['label', 'Label'], ['fasilitas', 'Fasilitas']].forEach(([k, n]) => {
    layer[k].addTo(peta);
    kontrolLayer.addOverlay(layer[k], n);
  });
  Gis.penandaPusat(pusat).addTo(peta).bindTooltip(esc(pusat.nama));
  L.circle(titikPusat, { radius: pusat.radius_maks_m, color: '#d1a04b', weight: 2, dashArray: '7 7', fill: false, interactive: false }).addTo(peta);

  const bentuk = {};
  function gambarPeta() {
    Object.values(layer).forEach(l => l.clearLayers());
    const pasang = (jenis, d, gaya, teks, kelas, isi) => {
      const p = Gis.buatPoligon(d, gaya).addTo(layer[jenis]);
      p.bindPopup(`<div class="gis-popup"><strong>${esc(d.nama || 'Kavling ' + d.label)}</strong>${isi}<a href="${admin}/denah?jenis=${jenis}&id=${d.id}"><i class="fas fa-edit" aria-hidden="true"></i> Edit poligon</a></div>`);
      p.on({ mouseover: () => p.setStyle({ weight: 4 }), mouseout: () => p.setStyle(gaya) });
      layer.label.addLayer(Gis.buatLabel(p, teks, kelas));
      bentuk[`${jenis}-${d.id}`] = p;
    };
    data.jalan.forEach(j => pasang('jalan', j, Gis.gayaJalan(j), j.label, 'gis-label-jalan', `<span>${esc(j.jenis)}, lebar ${angka(j.lebar, 2)} m</span>`));
    data.kavling.forEach(k => pasang('kavling', k, Gis.gayaKavling(k), k.label, '', `<span>${Gis.STATUS[k.status].nama} &middot; ${rupiah(k.harga_cash)}</span>`));
    data.fasilitas.forEach(f => {
      bentuk[`fasilitas-${f.id}`] = Gis.penandaFasilitas(f).bindPopup(Gis.popupFasilitas(pusat, f)).addTo(layer.fasilitas);
    });
  }
  function lihatDenah() {
    pilihDasar('satelit');
    const b = Gis.batas([...data.kavling, ...data.jalan]);
    if (b.isValid()) peta.fitBounds(b, { padding: [24, 24] }); else peta.setView(titikPusat, pusat.zoom_awal);
  }
  function lihatSekitar() {
    pilihDasar('jalan');
    peta.fitBounds(L.latLngBounds([titikPusat, ...data.fasilitas.map(f => [f.latitude, f.longitude])]), { padding: [30, 30], maxZoom: 16 });
  }
  $('#lihatDenah')?.addEventListener('click', lihatDenah);
  $('#lihatSekitar')?.addEventListener('click', lihatSekitar);

  // ----------------------------------------------------------------------- tabel
  const aksi = (jenis, d, edit) => `<div class="gis-baris-aksi">
    <button type="button" data-aksi="lihat" data-jenis="${jenis}" data-id="${d.id}" title="Lihat di peta" aria-label="Lihat ${esc(d.label || d.nama)} di peta"><i class="fas fa-crosshairs"></i></button>
    <a href="${edit}" title="Edit" aria-label="Edit ${esc(d.label || d.nama)}"><i class="fas fa-edit"></i></a>
    <button type="button" class="hapus" data-aksi="hapus" data-jenis="${jenis}" data-id="${d.id}" title="Hapus" aria-label="Hapus ${esc(d.label || d.nama)}"><i class="fas fa-trash-alt"></i></button></div>`;
  const nilai = s => ($(s)?.value || '').trim().toLowerCase();
  const memuat = (kata, ...isi) => !kata || isi.join(' ').toLowerCase().includes(kata);

  const TABEL = {
    kavling: {
      nama: 'Kavling', saring: ['#cariKavling', '#saringBlok', '#saringStatus'], kosong: 'Tidak ada kavling yang cocok.',
      cocok: k => memuat(nilai('#cariKavling'), k.kode, k.label, k.tipe, k.deskripsi) && (!nilai('#saringBlok') || k.blok.toLowerCase() === nilai('#saringBlok')) && (!nilai('#saringStatus') || k.status === nilai('#saringStatus')),
      baris: k => `<tr><td>${esc(k.kode)}${k.data_contoh ? '<small>Batas contoh</small>' : ''}</td><td>${esc(k.blok)}</td><td>${esc(k.tipe || '-')}</td><td>${rupiah(k.harga_cash)}</td><td>${angka(k.luas_polygon, 2)} m²</td>
        <td><select data-status="${k.id}" aria-label="Status ${esc(k.kode)}">${Object.entries(Gis.STATUS).map(([s, v]) => `<option value="${s}" ${s === k.status ? 'selected' : ''}>${v.nama}</option>`).join('')}</select></td>
        <td>${aksi('kavling', k, `${admin}/denah?jenis=kavling&id=${k.id}`)}</td></tr>`,
    },
    jalan: {
      nama: 'Jalan', saring: ['#cariJalan'], kosong: 'Tidak ada jalan yang cocok.',
      cocok: j => memuat(nilai('#cariJalan'), j.nama, j.label, j.jenis),
      baris: j => `<tr><td>${esc(j.nama)}${j.data_contoh ? '<small>Batas contoh</small>' : ''}</td><td>${esc(j.jenis)}</td><td>${angka(j.lebar, 2)} m</td><td>${angka(j.luas_polygon, 2)} m²</td><td>${aksi('jalan', j, `${admin}/denah?jenis=jalan&id=${j.id}`)}</td></tr>`,
    },
    fasilitas: {
      nama: 'Fasilitas', saring: ['#cariFasilitas', '#saringKategori'], kosong: 'Tidak ada fasilitas yang cocok.',
      cocok: f => memuat(nilai('#cariFasilitas'), f.nama, f.kategori, f.alamat || '') && (!nilai('#saringKategori') || String(f.kategori_id) === nilai('#saringKategori')),
      baris: f => `<tr><td>${esc(f.nama)}<small>${esc(f.alamat || '')}</small></td><td>${esc(f.kategori)}</td><td class="text-nowrap">${Geometri.formatJarak(f.jarak_m)}</td><td class="text-nowrap">${Geometri.dalamRadius(f.jarak_m, pusat.radius_maks_m) ? 'Dalam radius' : 'Di luar radius'}</td><td>${aksi('fasilitas', f, `${admin}/fasilitas/edit/${f.id}`)}</td></tr>`,
    },
  };
  Object.entries(TABEL).forEach(([jenis, t]) => {
    const akhiran = jenis[0].toUpperCase() + jenis.slice(1), badan = $('#badan' + akhiran);
    if (!badan) return;
    t.tabel = Gis.buatTabel({ badan, navigasi: $('#halaman' + akhiran), baris: t.baris, kosong: t.kosong });
    t.saring.forEach(s => $(s).addEventListener('input', () => t.tabel.isi(data[jenis].filter(t.cocok), true)));
  });

  function gambarSemua() {
    gambarPeta();
    Object.entries(TABEL).forEach(([jenis, t]) => t.tabel?.isi(data[jenis].filter(t.cocok)));
    const jumlah = { kavling: data.kavling.length, jalan: data.jalan.length, fasilitas: data.fasilitas.length };
    data.kavling.forEach(k => { jumlah[k.status] = (jumlah[k.status] || 0) + 1; });
    $$('[data-angka]').forEach(el => { el.textContent = jumlah[el.dataset.angka] || 0; });
  }
  async function muatUlang() {
    data = await Gis.ambilData();
    gambarSemua();
  }

  $('.gis-admin').addEventListener('click', async e => {
    const b = e.target.closest('[data-aksi]');
    if (!b) return;
    const { aksi: a, jenis, id } = b.dataset, d = data[jenis].find(x => x.id === Number(id));
    if (a === 'lihat') {
      const l = bentuk[`${jenis}-${id}`];
      if (jenis === 'fasilitas') { pilihDasar('jalan'); peta.setView(l.getLatLng(), 17); } else { pilihDasar('satelit'); peta.fitBounds(l.getBounds(), { maxZoom: 21, padding: [40, 40] }); }
      l.openPopup();
      $('#peta').scrollIntoView({ behavior: 'smooth', block: 'center' });
      return;
    }
    const nama = `${TABEL[jenis].nama} ${d.label || d.nama}`;
    if (!await Gis.konfirmasi(`Hapus ${nama}?`, 'Data yang dihapus tidak dapat dikembalikan.', 'Hapus')) return;
    b.disabled = true;
    try {
      Gis.sukses((await Gis.kirim(`${jenis}/hapus/${id}`)).message);
      await muatUlang();
    } catch (g) { b.disabled = false; Gis.gagal(g.message); }
  });
  $('.gis-admin').addEventListener('change', async e => {
    const s = e.target.closest('[data-status]');
    if (!s) return;
    s.disabled = true;
    try {
      Gis.sukses((await Gis.kirim(`kavling/status/${s.dataset.status}`, { status: s.value })).message);
      await muatUlang();
    } catch (g) { gambarSemua(); Gis.gagal(g.message); }
  });

  if ($('#legenda')) {
    $('#legenda').innerHTML = [...Object.values(Gis.STATUS), { nama: 'Jalan', warna: '#62736f' }]
      .map(s => `<span><i class="gis-kunci" style="background:${s.warna}"></i>${s.nama}</span>`).join('');
  }
  gambarSemua();
  if (sekitar) lihatSekitar(); else lihatDenah();
})();
