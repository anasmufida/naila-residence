/* Fungsi bersama Peta GIS: konfigurasi, permintaan data, peta dasar, dan layer. */
window.Gis = (function () {
  'use strict';

  const konfig = JSON.parse(document.getElementById('gis-konfig').textContent);
  let csrf = konfig.csrf;

  const STATUS = {
    tersedia: { nama: 'Tersedia', warna: '#1f9d63' },
    dipesan: { nama: 'Dipesan', warna: '#e6a117' },
    terjual: { nama: 'Terjual', warna: '#cc3f3a' },
    belum_diisi: { nama: 'Belum diisi', warna: '#8593a0' },
  };

  const $ = (s, induk) => (induk || document).querySelector(s);
  const $$ = (s, induk) => Array.from((induk || document).querySelectorAll(s));
  const esc = v => String(v ?? '').replace(/[&<>"']/g, c => `&#${c.charCodeAt(0)};`);
  const angka = (v, desimal = 0) => Number(v).toLocaleString('id-ID', { maximumFractionDigits: desimal });
  const rupiah = v => (v ? 'Rp' + angka(v) : '-');
  const warnaAman = (w, cadangan) => (/^#[0-9a-f]{6}$/i.test(w || '') ? w : cadangan);
  const ikonAman = i => (/^fa-[a-z0-9-]+$/.test(i || '') ? i : 'fa-map-marker-alt');

  // ------------------------------------------------------------ permintaan data

  async function bacaJson(respons) {
    if (respons.redirected && /\/auth\/login/.test(respons.url)) {
      window.location.href = respons.url;
      throw new Error('Sesi berakhir. Silakan masuk kembali.');
    }
    try {
      return await respons.json();
    } catch (e) {
      throw new Error('Server tidak dapat memproses permintaan. Coba lagi.');
    }
  }

  async function ambilData() {
    let respons;
    try {
      respons = await fetch(konfig.data, { headers: { Accept: 'application/json' }, cache: 'no-store' });
    } catch (e) {
      throw new Error('Tidak dapat terhubung ke server.');
    }
    if (!respons.ok) throw new Error('Data peta tidak dapat dimuat.');
    const data = await bacaJson(respons);
    if (data.csrf) csrf = data.csrf;
    return data;
  }

  /** POST ke endpoint admin. Token CSRF diperbarui dan diulang sekali jika kedaluwarsa. */
  async function kirim(jalur, isi = {}, ulang = true) {
    let respons;
    try {
      respons = await fetch(`${konfig.admin}/${jalur}`, {
        method: 'POST',
        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrf },
        body: new URLSearchParams(isi),
      });
    } catch (e) {
      throw new Error('Tidak dapat terhubung ke server.');
    }
    if (respons.status === 403 && ulang) {
      await ambilData();
      return kirim(jalur, isi, false);
    }
    const hasil = await bacaJson(respons);
    if (hasil.csrf) csrf = hasil.csrf;
    if (!hasil.success) {
      const galat = new Error(respons.status === 403 ? 'Token keamanan kedaluwarsa. Muat ulang halaman.' : (hasil.message || 'Permintaan gagal.'));
      galat.errors = hasil.errors || {};
      throw galat;
    }
    return hasil;
  }

  // ----------------------------------------------------------------- notifikasi

  function sukses(pesan) {
    window.Notiflix.Notify.success(esc(pesan), { position: 'right-top', timeout: 4000, clickToClose: true, width: '300px', success: { background: '#1b3c35' } });
  }

  const gagal = pesan => window.Swal.fire({ icon: 'error', title: 'Belum berhasil', text: pesan, confirmButtonColor: '#1b3c35' });

  async function konfirmasi(judul, teks, tombol) {
    const hasil = await window.Swal.fire({
      icon: 'warning', title: judul, text: teks, showCancelButton: true,
      confirmButtonText: tombol, cancelButtonText: 'Batal',
      confirmButtonColor: '#b3261e', cancelButtonColor: '#607080',
    });
    return hasil.isConfirmed;
  }

  /** Menandai kolom yang salah pada form sesuai pesan dari server. */
  function tampilSalah(form, salah) {
    $$('.gis-salah', form).forEach(el => el.remove());
    $$('.salah', form).forEach(el => { el.classList.remove('salah'); el.removeAttribute('aria-invalid'); });
    Object.entries(salah).forEach(([nama, pesan]) => {
      const el = form.elements[nama];
      if (!el) return;
      el.classList.add('salah');
      el.setAttribute('aria-invalid', 'true');
      el.insertAdjacentHTML('afterend', `<span class="gis-salah">${esc(pesan)}</span>`);
    });
    $('.salah', form)?.focus();
  }

  // ----------------------------------------------------------------- peta dasar

  /** Peta dengan basemap satelit dan jalan, tombol posisi awal, serta layar penuh. */
  function buatPeta(elemen, { pusat, zoom = 19, dasar = 'satelit', saatReset } = {}) {
    const peta = L.map(elemen, { maxZoom: 22, zoomSnap: 0.5, zoomControl: false }).setView(pusat, zoom);
    const satelit = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
      maxNativeZoom: 19, maxZoom: 22,
      attribution: 'Citra &copy; Esri, Maxar, Earthstar Geographics, GIS User Community',
    });
    const jalan = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxNativeZoom: 19, maxZoom: 22,
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>',
    });
    const pilihDasar = nama => {
      const [pakai, lepas] = nama === 'satelit' ? [satelit, jalan] : [jalan, satelit];
      if (peta.hasLayer(lepas)) peta.removeLayer(lepas);
      if (!peta.hasLayer(pakai)) peta.addLayer(pakai);
    };
    pilihDasar(dasar);
    const kontrolLayer = L.control.layers({ Satelit: satelit, 'Peta jalan': jalan }, {}, { position: 'topright' }).addTo(peta);
    L.control.zoom({ position: 'topleft', zoomInTitle: 'Perbesar', zoomOutTitle: 'Perkecil' }).addTo(peta);
    L.control.scale({ imperial: false, position: 'bottomleft' }).addTo(peta);
    peta.attributionControl.setPrefix('<a href="https://leafletjs.com" target="_blank" rel="noopener">Leaflet</a>');

    const wadah = peta.getContainer();
    const TombolAlat = L.Control.extend({
      options: { position: 'topleft' },
      onAdd() {
        const kotak = L.DomUtil.create('div', 'leaflet-bar gis-alat');
        const tambah = (ikon, judul, aksi) => {
          const b = L.DomUtil.create('button', '', kotak);
          b.type = 'button';
          b.title = judul;
          b.setAttribute('aria-label', judul);
          b.innerHTML = `<i class="fas ${ikon}" aria-hidden="true"></i>`;
          b.addEventListener('click', aksi);
        };
        tambah('fa-crosshairs', 'Kembali ke posisi awal', () => (saatReset ? saatReset() : peta.setView(pusat, zoom)));
        tambah('fa-expand', 'Layar penuh', () => layarPenuh(wadah));
        L.DomEvent.disableClickPropagation(kotak);
        return kotak;
      },
    });
    new TombolAlat().addTo(peta);

    // Label disembunyikan saat peta terlalu jauh agar tidak bertumpuk.
    const aturZoom = () => wadah.classList.toggle('gis-jauh', peta.getZoom() < 18.5);
    peta.on('zoomend', aturZoom);
    aturZoom();

    // Area terakhir yang dipaskan dipasang ulang saat ukuran peta berubah
    // (mobile, layar penuh), selama pengguna belum menggeser peta sendiri.
    let area = null;
    const { fitBounds, setView } = peta;
    peta.setView = (...a) => { area = null; return setView.apply(peta, a); };
    peta.fitBounds = (...a) => { fitBounds.apply(peta, a); area = a; return peta; };
    peta.on('dragstart', () => { area = null; });
    new ResizeObserver(() => {
      peta.invalidateSize({ pan: false });
      if (area) peta.fitBounds(area[0], { ...area[1], animate: false });
    }).observe(wadah);
    return { peta, pilihDasar, kontrolLayer };
  }

  function layarPenuh(elemen) {
    if (document.fullscreenElement) return document.exitFullscreen();
    if (elemen.requestFullscreen) return elemen.requestFullscreen();
    // Safari iPhone tidak mendukung Fullscreen API untuk elemen biasa.
    return elemen.classList.toggle('gis-penuh');
  }

  // ---------------------------------------------------------------------- layer

  const gayaKavling = (k, aktif) => ({
    color: aktif ? '#ffffff' : warnaAman(k.warna, '#6bfac3'),
    weight: aktif ? 4 : 2,
    fillColor: aktif ? '#1b3c35' : (STATUS[k.status] || STATUS.belum_diisi).warna,
    fillOpacity: aktif ? 0.6 : 0.42,
  });

  const gayaJalan = j => ({
    color: '#ffffff', weight: 1.5, fillColor: warnaAman(j.warna, '#62736f'), fillOpacity: 0.62,
  });

  const buatPoligon = (data, gaya) => L.polygon(Geometri.dariGeoJson(data.geometry), gaya);

  /** Sudut putar label (derajat) supaya sejajar dengan sisi terpanjang jalan. */
  function sudutSisi(poligon) {
    const t = poligon.getLatLngs()[0].map(l => L.CRS.EPSG3857.project(l));
    const [a, b] = t.map((p, i) => [p, t[(i + 1) % t.length]]).sort((x, y) => y[0].distanceTo(y[1]) - x[0].distanceTo(x[1]))[0];
    const d = Math.atan2(-(b.y - a.y), b.x - a.x) * 180 / Math.PI;
    return d > 90 ? d - 180 : (d <= -90 ? d + 180 : d);
  }

  function buatLabel(poligon, teks, kelas) {
    const putar = kelas === 'gis-label-jalan' ? ` style="transform:translate(-50%,-50%) rotate(${sudutSisi(poligon).toFixed(1)}deg)"` : '';
    return L.marker(poligon.getBounds().getCenter(), {
      interactive: false, keyboard: false, pmIgnore: true, snapIgnore: true,
      icon: L.divIcon({ className: `gis-label ${kelas || ''}`, html: `<span${putar}>${esc(teks)}</span>`, iconSize: [0, 0] }),
    });
  }

  const penandaPusat = p => L.marker([p.latitude, p.longitude], {
    pmIgnore: true, snapIgnore: true, title: p.nama, alt: p.nama, zIndexOffset: 500,
    icon: L.divIcon({ className: 'gis-pusat', html: '<span></span>', iconSize: [22, 22] }),
  });

  const penandaFasilitas = f => L.marker([f.latitude, f.longitude], {
    pmIgnore: true, snapIgnore: true, title: f.nama, alt: f.nama,
    icon: L.divIcon({
      className: 'gis-titik',
      html: `<span style="background:${warnaAman(f.warna, '#475569')}"><i class="fas ${ikonAman(f.ikon)}" aria-hidden="true"></i></span>`,
      iconSize: [32, 32],
    }),
  });

  const tautanTitik = (lat, lng) => `https://www.google.com/maps/search/?api=1&query=${lat},${lng}`;
  const tautanRute = (p, f) => `https://www.google.com/maps/dir/?api=1&origin=${p.latitude},${p.longitude}&destination=${f.latitude},${f.longitude}`;
  const tautanPusat = p => (/^https:\/\//.test(p.google_maps_url || '') ? p.google_maps_url : tautanTitik(p.latitude, p.longitude));

  const popupFasilitas = (p, f) => `
    <div class="gis-popup"><strong>${esc(f.nama)}</strong>
    <span><i class="fas ${ikonAman(f.ikon)}" aria-hidden="true"></i> ${esc(f.kategori)}</span>
    ${f.alamat ? `<span>${esc(f.alamat)}</span>` : ''}
    ${f.deskripsi ? `<span>${esc(f.deskripsi)}</span>` : ''}
    <b>${Geometri.formatJarak(f.jarak_m)} dari ${esc(p.nama)}</b>
    ${f.sumber ? `<small>Sumber titik: ${esc(f.sumber)}</small>` : ''}
    <a href="${esc(tautanRute(p, f))}" target="_blank" rel="noopener"><i class="fas fa-directions" aria-hidden="true"></i> Buka rute Google Maps</a></div>`;

  const batas = daftar => {
    const b = L.latLngBounds([]);
    daftar.forEach(d => b.extend(L.latLngBounds(Geometri.dariGeoJson(d.geometry))));
    return b;
  };

  // ----------------------------------------------------------------------- tabel

  /** Tabel dengan pagination sisi klien. baris(d) mengembalikan HTML <tr> yang sudah di-escape. */
  function buatTabel({ badan, navigasi, baris, kosong, perHalaman = 8 }) {
    let data = [], halaman = 1;
    function tampil() {
      const total = Math.max(1, Math.ceil(data.length / perHalaman));
      halaman = Math.min(halaman, total);
      const awal = (halaman - 1) * perHalaman;
      badan.innerHTML = data.slice(awal, awal + perHalaman).map(baris).join('')
        || `<tr><td colspan="20" class="text-center text-muted py-4">${esc(kosong)}</td></tr>`;
      navigasi.innerHTML = `<span>${data.length ? `${awal + 1}-${Math.min(awal + perHalaman, data.length)} dari ${data.length} data` : '0 data'}</span>
        <div><button type="button" class="gis-tombol" data-hal="-1" ${halaman === 1 ? 'disabled' : ''}>Sebelumnya</button>
        <b>${halaman} / ${total}</b>
        <button type="button" class="gis-tombol" data-hal="1" ${halaman === total ? 'disabled' : ''}>Berikutnya</button></div>`;
    }
    navigasi.addEventListener('click', e => {
      const b = e.target.closest('[data-hal]');
      if (b) { halaman += Number(b.dataset.hal); tampil(); }
    });
    return { isi(d, keAwal) { data = d; if (keAwal) halaman = 1; tampil(); } };
  }

  return {
    konfig, STATUS, $, $$, esc, angka, rupiah, warnaAman, ikonAman, ambilData, kirim, sukses, gagal, konfirmasi, tampilSalah,
    buatPeta, gayaKavling, gayaJalan, buatPoligon, buatLabel, penandaPusat, penandaFasilitas,
    popupFasilitas, tautanPusat, tautanTitik, tautanRute, batas, buatTabel,
  };
})();
