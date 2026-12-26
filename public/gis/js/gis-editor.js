/*
 * Editor poligon bersama untuk kavling dan jalan (Leaflet-Geoman).
 * Satu keadaan {titik, tutup} menjadi sumber peta dan tabel koordinat.
 */
(async function () {
  'use strict';
  const { $, $$, esc, angka } = Gis;
  let data;
  try { data = await Gis.ambilData(); } catch (e) { return Gis.gagal(e.message); }

  const pusat = data.pengaturan;
  const { peta } = Gis.buatPeta('peta', { pusat: [pusat.latitude, pusat.longitude], zoom: pusat.zoom_awal, saatReset: posisiAwal });
  const latar = L.layerGroup().addTo(peta), pratinjau = L.layerGroup().addTo(peta), titikPeta = L.layerGroup().addTo(peta);
  const TEKS = { kavling: 'kavling', jalan: 'jalan' };

  let jenis = 'kavling', id = 0;
  let keadaan = { titik: [], tutup: false };
  let urung = [], ulang = [], aktif = -1, menggambar = false, tersimpan = '', sedangKirim = false;

  const form = () => $(`[data-form=${jenis}]`);
  const tombol = n => $(`[data-alat=${n}]`);
  const salin = () => JSON.stringify(keadaan);
  const isiForm = () => {
    const f = form(), o = Object.fromEntries(new FormData(f));
    o.data_contoh = f.elements.data_contoh.checked ? '1' : '0';
    return o;
  };
  const sidik = () => salin() + JSON.stringify(isiForm());
  const berubah = () => sidik() !== tersimpan;

  // ------------------------------------------------------------ keadaan poligon
  const kosong = t => t.lat === '' && t.lng === '';
  const bacaAngka = v => (/^-?\d+(\.\d+)?$/.test(v) ? Number(v) : NaN);
  const angkaTitik = t => [bacaAngka(t.lat), bacaAngka(t.lng)];
  const sah = t => { const [a, b] = angkaTitik(t); return Math.abs(a) <= 90 && Math.abs(b) <= 180; };
  const titikSah = () => keadaan.titik.filter(sah).map(angkaTitik);
  const dariLatLng = l => ({ lat: l.lat.toFixed(8), lng: l.lng.toFixed(8) });

  function catat(sebelum) {
    urung.push(sebelum ?? salin());
    if (urung.length > 200) urung.shift();
    ulang = [];
  }
  /** Menjalankan satu perubahan yang dapat diurungkan. */
  function ubah(aksi) {
    catat();
    aksi();
    if (keadaan.titik.length < 3) keadaan.tutup = false;
    aktif = Math.min(aktif, keadaan.titik.length - 1);
    gambar();
  }
  function mundur(dari, ke) {
    if (!dari.length) return;
    ke.push(salin());
    keadaan = JSON.parse(dari.pop());
    aktif = Math.min(aktif, keadaan.titik.length - 1);
    if (keadaan.tutup) modeGambar(false);
    gambar();
  }

  function tambahDariPeta(latlng) {
    const pertama = keadaan.titik.find(sah), akhir = [...keadaan.titik].reverse().find(sah);
    const jarak = t => peta.latLngToContainerPoint(angkaTitik(t)).distanceTo(peta.latLngToContainerPoint(latlng));
    if (pertama && titikSah().length >= 3 && jarak(pertama) < 16) return tutup();
    if (akhir && jarak(akhir) < 5) return undefined;
    return ubah(() => {
      const i = keadaan.titik.findIndex(kosong);
      if (i >= 0) keadaan.titik[i] = dariLatLng(latlng); else keadaan.titik.push(dariLatLng(latlng));
      aktif = i >= 0 ? i : keadaan.titik.length - 1;
    });
  }
  function tutup() {
    if (keadaan.tutup || titikSah().length < 3) return;
    modeGambar(false);
    ubah(() => { keadaan.titik = keadaan.titik.filter(t => !kosong(t)); keadaan.tutup = true; });
  }
  function sisip(i, titik) {
    ubah(() => { keadaan.titik.splice(i, 0, titik); aktif = i; });
  }
  function hapus(i) {
    if (i < 0) return;
    ubah(() => { keadaan.titik.splice(i, 1); aktif = Math.min(i, keadaan.titik.length - 1); });
  }

  // ------------------------------------------------------------- menggambar peta
  const ikonTitik = (no, kelas = '') => L.divIcon({ className: `gis-dot ${kelas}`, html: `<span>${no}</span>`, iconSize: [26, 26] });

  function modeGambar(nyala) {
    menggambar = nyala;
    if (nyala) aturAlatGambar(); else peta.pm.disableDraw();
    const b = tombol('gambar');
    b.setAttribute('aria-pressed', String(nyala));
    $('span', b).textContent = nyala ? 'Selesai menggambar' : 'Gambar poligon';
  }
  function aturAlatGambar() {
    peta.pm.enableDraw('Marker', {
      continueDrawing: true, snappable: true, snapDistance: 14, tooltips: false,
      markerStyle: { icon: ikonTitik(nomorBerikut(), 'bantu'), interactive: false },
    });
    // Geoman menaruh titik bantu di tengah peta; tampilkan setelah kursor bergerak.
    const bantu = peta.pm.Draw.Marker._hintMarker;
    if (bantu) {
      bantu.setOpacity(0);
      peta.once('mousemove', () => bantu.setOpacity(1));
    }
  }
  function nomorBerikut() {
    const i = keadaan.titik.findIndex(kosong);
    return (i >= 0 ? i : keadaan.titik.length) + 1;
  }
  peta.on('pm:create', e => { e.layer.remove(); tambahDariPeta(e.layer.getLatLng()); });

  function gambarPratinjau() {
    pratinjau.clearLayers();
    const t = titikSah(), opsi = { pmIgnore: true, snapIgnore: true, interactive: false };
    if (keadaan.tutup) {
      const buruk = !!periksaSemua();
      L.polygon(t, { ...opsi, color: buruk ? '#ff5a4f' : '#ffe07a', weight: 3, fillColor: buruk ? '#ff5a4f' : '#ffe07a', fillOpacity: 0.35 }).addTo(pratinjau);
    } else if (t.length > 1) {
      L.polyline(t, { ...opsi, color: '#ffe07a', weight: 3 }).addTo(pratinjau);
      if (t.length > 2) L.polyline([t[t.length - 1], t[0]], { ...opsi, color: '#ffe07a', weight: 2, dashArray: '5 7' }).addTo(pratinjau);
    }
  }

  function gambarTitik() {
    titikPeta.clearLayers();
    const pertama = keadaan.titik.findIndex(sah);
    keadaan.titik.forEach((t, i) => {
      if (!sah(t)) return;
      const kelas = [i === aktif && 'aktif', i === pertama && 'pertama', !keadaan.tutup && titikSah().length >= 3 && 'buka'].filter(Boolean).join(' ');
      const m = L.marker(angkaTitik(t), { icon: ikonTitik(i + 1, kelas), snapIgnore: true, zIndexOffset: 1000, title: `Titik ${i + 1}` }).addTo(titikPeta);
      m.pm.enable({ draggable: true, snappable: true, snapDistance: 14, preventMarkerRemoval: true });
      let sebelum = null;
      const ikuti = () => {
        keadaan.titik[i] = dariLatLng(m.getLatLng());
        const b = $(`#tabelTitik tr[data-i="${i}"]`);
        $('[data-k=lat]', b).value = keadaan.titik[i].lat;
        $('[data-k=lng]', b).value = keadaan.titik[i].lng;
        gambarPratinjau();
        gambarInfo();
      };
      m.on('pm:dragstart', () => { sebelum = salin(); aktif = i; });
      m.on('pm:drag', ikuti);
      m.on('pm:dragend', () => { ikuti(); catat(sebelum); gambar(); });
      m.on('click', () => {
        if (i === pertama && !keadaan.tutup && titikSah().length >= 3) return tutup();
        aktif = i;
        return gambar();
      });
    });
    // Tanda plus di tengah sisi untuk menyisipkan titik.
    if (menggambar) return;
    keadaan.titik.forEach((t, i) => {
      const j = (i + 1) % keadaan.titik.length, u = keadaan.titik[j];
      if ((j === 0 && !keadaan.tutup) || !sah(t) || !sah(u) || keadaan.titik.length < 2) return;
      const a = angkaTitik(t), b = angkaTitik(u);
      if (peta.latLngToContainerPoint(a).distanceTo(peta.latLngToContainerPoint(b)) < 60) return;
      L.marker([(a[0] + b[0]) / 2, (a[1] + b[1]) / 2], {
        pmIgnore: true, snapIgnore: true, title: `Sisipkan titik di antara ${i + 1} dan ${j + 1}`,
        icon: L.divIcon({ className: 'gis-sisip', html: '<span>+</span>', iconSize: [18, 18] }),
      }).on('click', e => sisip(i + 1, dariLatLng(e.target.getLatLng()))).addTo(titikPeta);
    });
  }
  peta.on('zoomend', gambarTitik);

  function gambarLatar() {
    latar.clearLayers();
    const pasang = (j, d, gaya, kelas) => {
      if (j === jenis && d.id === id) return;
      const p = Gis.buatPoligon(d, { ...gaya, fillOpacity: 0.3 }).addTo(latar);
      p.on('click', async () => { if (!menggambar && await bolehTinggal()) buka(j, d.id); });
      Gis.buatLabel(p, d.label, kelas).addTo(latar);
    };
    data.jalan.forEach(d => pasang('jalan', d, Gis.gayaJalan(d), 'gis-label-jalan'));
    data.kavling.forEach(d => pasang('kavling', d, Gis.gayaKavling(d), ''));
  }

  // --------------------------------------------------------------- tabel dan info
  function gambarTabel() {
    $('#tabelTitik').innerHTML = keadaan.titik.map((t, i) => `
      <tr data-i="${i}" class="${i === aktif ? 'aktif' : ''}"><td><b>${i + 1}</b></td>
      <td><input data-k="lat" inputmode="decimal" autocomplete="off" aria-label="Latitude titik ${i + 1}" value="${esc(t.lat)}"></td>
      <td><input data-k="lng" inputmode="decimal" autocomplete="off" aria-label="Longitude titik ${i + 1}" value="${esc(t.lng)}"></td>
      <td><button type="button" data-sisip title="Sisipkan titik setelah ini" aria-label="Sisipkan titik setelah titik ${i + 1}"><i class="fas fa-plus"></i></button><button type="button" class="hapus" data-hapus title="Hapus titik" aria-label="Hapus titik ${i + 1}"><i class="fas fa-trash-alt"></i></button></td></tr>`).join('')
      || '<tr><td colspan="4" class="text-center py-3">Belum ada titik.</td></tr>';
    tandaiInput();
  }
  function tandaiInput() {
    $$('#tabelTitik tr[data-i]').forEach(tr => {
      const t = keadaan.titik[tr.dataset.i];
      if (!t) return;
      [['lat', 90], ['lng', 180]].forEach(([k, maks]) => $(`[data-k=${k}]`, tr).classList.toggle('salah', t[k] !== '' && !(Math.abs(bacaAngka(t[k])) <= maks)));
    });
  }

  /** Pesan kesalahan poligon tertutup, atau null jika siap disimpan. */
  function periksaSemua() {
    const i = keadaan.titik.findIndex(t => t.lat === '' || t.lng === '');
    if (i >= 0) return `Koordinat titik ${i + 1} belum lengkap.`;
    const titik = keadaan.titik.map(angkaTitik), salah = Geometri.periksa(titik);
    if (salah) return salah;
    const lawan = [...data.kavling.filter(k => jenis !== 'kavling' || k.id !== id).map(k => ['Kavling', k]),
      ...(jenis === 'kavling' ? data.jalan.map(j => ['Jalan', j]) : [])]
      .find(([, d]) => Geometri.tumpangTindih(titik, Geometri.dariGeoJson(d.geometry)));
    return lawan ? `Poligon menindih ${lawan[0]} ${lawan[1].label}. Geser titik sampai areanya tidak bertumpuk.` : null;
  }

  function gambarInfo() {
    const n = keadaan.titik.length, t = titikSah();
    $('#jumlahTitik').textContent = `${n} titik`;
    const lengkap = t.length === n && n >= 3;
    $('#luasPoligon').textContent = lengkap ? `${angka(Geometri.luas(t), 2)} m²` : '-';
    $('#kelilingPoligon').textContent = lengkap ? `${angka(Geometri.keliling(t), 2)} m` : '-';

    const pesan = $('#pesanPoligon');
    const salah = keadaan.tutup ? periksaSemua() : null;
    pesan.className = 'gis-pesan' + (keadaan.tutup ? (salah ? ' buruk' : ' baik') : '');
    if (salah) pesan.textContent = salah;
    else if (keadaan.tutup) pesan.textContent = 'Titik terakhir terhubung ke titik pertama. Poligon siap disimpan.';
    else if (t.length < 3) pesan.textContent = t.length ? `Tambahkan ${3 - t.length} titik lagi untuk membentuk bidang.` : 'Minimal 3 titik.';
    else pesan.textContent = 'Tutup bidang sebelum menyimpan.';

    $('#petunjuk').textContent = menggambar
      ? `Klik sudut ${TEKS[jenis]} secara berurutan. Pilih titik pertama untuk menutup poligon.`
      : (keadaan.tutup ? 'Geser titik untuk mengubah bentuk, atau klik tanda + di tengah sisi untuk menyisipkan titik.' : 'Tekan Gambar poligon lalu klik peta, atau masukkan koordinat berurutan di tabel.');
    tombol('tutup').disabled = keadaan.tutup || t.length < 3;
    tombol('hapus').disabled = tombol('reset').disabled = n === 0;
    tombol('urung').disabled = !urung.length;
    tombol('ulang').disabled = !ulang.length;
    tombol('simpan').disabled = sedangKirim || !keadaan.tutup || !!salah;
  }

  function gambar() {
    gambarPratinjau();
    gambarTitik();
    gambarTabel();
    gambarInfo();
    if (menggambar) aturAlatGambar();
  }

  // ----------------------------------------------------------- masukan dari tabel
  /** Pasangan [lat, lng] dari teks tempelan; satu pasang per baris atau berderet. */
  function uraikan(teks) {
    const pasangan = [];
    teks.split(/[\r\n]+/).forEach(b => {
      const n = b.match(/-?\d+(?:\.\d+)?/g) || [];
      // Angka ganjil berarti baris diawali nomor urut.
      for (let i = n.length % 2; i + 1 < n.length; i += 2) {
        // Longitude Indonesia selalu di atas 90, jadi urutan terbalik dapat dikenali.
        pasangan.push(Math.abs(n[i]) > 90 && Math.abs(n[i + 1]) <= 90 ? { lat: n[i + 1], lng: n[i] } : { lat: n[i], lng: n[i + 1] });
      }
    });
    return pasangan;
  }
  const tabel = $('#tabelTitik');
  let kolomDiketik = null; // satu sesi mengetik di satu kolom = satu langkah urungkan
  tabel.addEventListener('focusin', e => {
    const tr = e.target.closest('tr[data-i]');
    if (!tr || !e.target.matches('input')) return;
    aktif = Number(tr.dataset.i);
    $$('tr', tabel).forEach(x => x.classList.toggle('aktif', x === tr));
    gambarTitik();
  });
  tabel.addEventListener('input', e => {
    const i = Number(e.target.closest('tr').dataset.i);
    if (kolomDiketik !== e.target) { catat(); kolomDiketik = e.target; }
    keadaan.titik[i][e.target.dataset.k] = e.target.value.trim().replace(',', '.');
    gambarPratinjau();
    gambarTitik();
    tandaiInput();
    gambarInfo();
  });
  tabel.addEventListener('focusout', () => { kolomDiketik = null; });
  tabel.addEventListener('paste', e => {
    const daftar = uraikan(e.clipboardData.getData('text'));
    if (!daftar.length) return;
    e.preventDefault();
    const i = Number(e.target.closest('tr').dataset.i);
    ubah(() => {
      keadaan.titik.splice(i, kosong(keadaan.titik[i]) || daftar.length === 1 ? 1 : 0, ...daftar);
      aktif = i + daftar.length - 1;
    });
    posisiAwal();
  });
  tabel.addEventListener('click', e => {
    const i = Number(e.target.closest('tr')?.dataset.i);
    if (e.target.closest('[data-hapus]')) hapus(i);
    else if (e.target.closest('[data-sisip]')) { sisip(i + 1, { lat: '', lng: '' }); fokus(i + 1); }
  });
  const fokus = i => $(`tr[data-i="${i}"] input`, tabel)?.focus();

  // ------------------------------------------------------------- buka dan simpan
  async function bolehTinggal() {
    return !berubah() || Gis.konfirmasi('Tinggalkan perubahan?', 'Poligon yang belum disimpan akan hilang.', 'Tinggalkan');
  }

  function posisiAwal() {
    const t = titikSah();
    const b = t.length ? L.latLngBounds(t) : Gis.batas([...data.kavling, ...data.jalan]);
    if (b.isValid()) peta.fitBounds(b, { padding: [t.length ? 90 : 24, t.length ? 90 : 24], maxZoom: 21 });
    else peta.setView([pusat.latitude, pusat.longitude], pusat.zoom_awal);
  }

  /** Memuat data lama (idBaru > 0) atau menyiapkan poligon baru. */
  function buka(jenisBaru, idBaru = 0) {
    const d = data[jenisBaru].find(x => x.id === idBaru);
    jenis = jenisBaru;
    id = d ? d.id : 0;
    modeGambar(false);
    $$('[data-form]').forEach(f => { f.hidden = f.dataset.form !== jenis; });
    $$('[data-jenis]').forEach(b => b.setAttribute('aria-selected', String(b.dataset.jenis === jenis)));
    const f = form();
    f.reset();
    Gis.tampilSalah(f, {});
    if (d) {
      Array.from(f.elements).forEach(el => { if (el.type === 'checkbox') el.checked = !!d[el.name]; else if (el.name) el.value = d[el.name] ?? ''; });
    }
    keadaan = d
      ? { titik: Geometri.dariGeoJson(d.geometry).map(([a, b]) => ({ lat: a.toFixed(8), lng: b.toFixed(8) })), tutup: true }
      : { titik: [], tutup: false };
    urung = []; ulang = []; aktif = -1;
    $('#judulEditor').textContent = d ? 'Editor poligon' : `Gambar ${TEKS[jenis]}`;
    $('#judulForm').textContent = d ? `Poligon ${TEKS[jenis]} ${d.label}` : `Poligon ${TEKS[jenis]} baru`;
    history.replaceState(null, '', `${Gis.konfig.admin}/denah?jenis=${jenis}${id ? `&id=${id}` : ''}`);
    gambarLatar();
    gambar();
    posisiAwal();
    tersimpan = sidik();
  }

  async function simpan() {
    const f = form();
    Gis.tampilSalah(f, {});
    sedangKirim = true;
    gambarInfo();
    try {
      const hasil = await Gis.kirim(`${jenis}/simpan${id ? '/' + id : ''}`, {
        ...isiForm(), geometry: JSON.stringify(Geometri.keGeoJson(keadaan.titik.map(angkaTitik))),
      });
      tersimpan = sidik();
      const pilihan = await window.Swal.fire({
        icon: 'success', title: 'Berhasil disimpan', text: hasil.message, showCancelButton: true,
        confirmButtonText: 'Ke Kelola peta', cancelButtonText: `Tambah ${TEKS[jenis]} lagi`,
        confirmButtonColor: '#1b3c35', cancelButtonColor: '#607080',
      });
      if (pilihan.isConfirmed) { window.location.href = Gis.konfig.admin; return; }
      data = await Gis.ambilData();
      sedangKirim = false;
      buka(jenis);
    } catch (g) {
      sedangKirim = false;
      gambarInfo();
      Gis.tampilSalah(f, g.errors || {});
      Gis.gagal(g.message);
    }
  }

  const ALAT = {
    gambar() {
      if (!menggambar && keadaan.tutup) ubah(() => { keadaan.tutup = false; });
      modeGambar(!menggambar);
      gambar();
    },
    tutup,
    hapus: () => hapus(aktif >= 0 ? aktif : keadaan.titik.length - 1),
    urung: () => mundur(urung, ulang),
    ulang: () => mundur(ulang, urung),
    reset: () => ubah(() => { keadaan = { titik: [], tutup: false }; }),
    tambah() { sisip(keadaan.titik.length, { lat: '', lng: '' }); fokus(keadaan.titik.length - 1); },
    simpan,
    async batal() { if (await bolehTinggal()) { tersimpan = sidik(); window.location.href = Gis.konfig.admin; } },
  };
  Object.entries(ALAT).forEach(([n, aksi]) => tombol(n).addEventListener('click', () => aksi()));
  $$('[data-jenis]').forEach(b => b.addEventListener('click', async () => {
    if (b.dataset.jenis !== jenis && await bolehTinggal()) buka(b.dataset.jenis);
  }));
  $$('[data-form]').forEach(f => f.addEventListener('submit', e => e.preventDefault()));
  // Label mengikuti kode selama belum diubah sendiri.
  const kv = $('[data-form=kavling]').elements;
  let kodeLama = '';
  kv.kode.addEventListener('focus', () => { kodeLama = kv.kode.value; });
  kv.kode.addEventListener('input', () => {
    if (kv.label.value === kodeLama) kv.label.value = kv.kode.value.toUpperCase();
    kodeLama = kv.kode.value.toUpperCase();
  });
  window.addEventListener('beforeunload', e => { if (berubah()) e.preventDefault(); });

  const url = new URLSearchParams(window.location.search);
  const jenisAwal = url.get('jenis') === 'jalan' ? 'jalan' : 'kavling';
  const idAwal = Number(url.get('id')) || 0;
  buka(jenisAwal, idAwal);
  if (idAwal && !id) Gis.gagal('Poligon yang diminta tidak ditemukan. Anda dapat membuat poligon baru.');
})();
