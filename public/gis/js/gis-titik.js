/* Pemilih satu titik di peta: form fasilitas dan pengaturan lokasi. */
(async function () {
  'use strict';
  const { $, esc } = Gis;
  const form = $('#formFasilitas') || $('#formLokasi');
  const lokasi = form.id === 'formLokasi';
  let data;
  try { data = await Gis.ambilData(); } catch (e) { return Gis.gagal(e.message); }

  const awal = data.pengaturan, titikAwal = [awal.latitude, awal.longitude];
  const isi = form.elements, simpan = $('[type=submit]', form), kotak = $('#statusJarak');
  const { peta } = Gis.buatPeta('peta', { pusat: titikAwal, zoom: lokasi ? awal.zoom_awal : 14, dasar: lokasi ? 'satelit' : 'jalan', saatReset: tampilSemua });
  const ikon = luar => L.divIcon({ className: `gis-pin${luar ? ' luar' : ''}`, html: '<span></span>', iconSize: [28, 28], iconAnchor: [14, 34] });
  const pin = L.marker(titikAwal, { draggable: true, icon: ikon(false), zIndexOffset: 900, pmIgnore: true, title: 'Geser untuk memindahkan titik' });
  const lingkaran = L.circle(titikAwal, { radius: awal.radius_maks_m, color: '#d1a04b', weight: 2, dashArray: '7 7', fillColor: '#d1a04b', fillOpacity: 0.05, interactive: false }).addTo(peta);
  const garis = L.polyline([titikAwal, titikAwal], { color: '#17785f', weight: 3, dashArray: '6 7', interactive: false });
  if (!lokasi) {
    Gis.penandaPusat(awal).addTo(peta);
    garis.addTo(peta).bindTooltip('', { permanent: true, direction: 'center', className: 'gis-jarak' });
  } else {
    [...data.jalan.map(j => [j, Gis.gayaJalan(j)]), ...data.kavling.map(k => [k, Gis.gayaKavling(k)])]
      .forEach(([d, g]) => Gis.buatPoligon(d, { ...g, interactive: false }).addTo(peta));
  }

  function tampilSemua() {
    if (lokasi) peta.setView(pin.getLatLng(), awal.zoom_awal);
    else if (peta.hasLayer(pin)) peta.fitBounds([titikAwal, pin.getLatLng()], { padding: [60, 60], maxZoom: 17 });
    else peta.fitBounds(lingkaran.getBounds());
  }

  /** [lat, lng] dari input, atau null jika belum lengkap atau di luar rentang. */
  function baca() {
    const n = ['latitude', 'longitude'].map(k => {
      const v = isi[k].value.trim().replace(',', '.');
      return /^-?\d+(\.\d+)?$/.test(v) ? Number(v) : NaN;
    });
    return Math.abs(n[0]) <= 90 && Math.abs(n[1]) <= 180 ? n : null;
  }
  const radius = () => (lokasi ? Number(isi.radius_maks_m.value) : awal.radius_maks_m);
  const labelRadius = m => `${(m / 1000).toLocaleString('id-ID')} km`;

  function segarkan() {
    const t = baca();
    simpan.disabled = true;
    kotak.className = 'gis-jarak-kotak';
    if (!t) {
      pin.remove();
      garis.setLatLngs([titikAwal, titikAwal]);
      garis.closeTooltip();
      kotak.innerHTML = '<strong>Titik belum lengkap</strong>Klik peta atau isi latitude dan longitude yang benar.';
      return;
    }
    pin.setLatLng(t).addTo(peta);
    let baik;
    if (lokasi) {
      const luar = data.fasilitas.filter(f => !Geometri.dalamRadius(Geometri.haversine(t[0], t[1], f.latitude, f.longitude), radius()));
      lingkaran.setLatLng(t);
      if (radius() > 0) lingkaran.setRadius(radius());
      baik = luar.length === 0 && radius() >= 100 && radius() <= Number(isi.radius_maks_m.max);
      kotak.innerHTML = luar.length
        ? `<strong>${luar.length} fasilitas di luar radius</strong>${luar.slice(0, 3).map(f => esc(f.nama)).join(', ')}${luar.length > 3 ? ', dan lainnya' : ''}. Hapus atau pindahkan dahulu.`
        : (baik ? `<strong>Semua fasilitas dalam radius ${labelRadius(radius())}</strong>${data.fasilitas.length} fasilitas akan dihitung ulang jaraknya.` : `<strong>Radius belum sesuai</strong>Isi antara 100 dan ${isi.radius_maks_m.max} meter.`);
    } else {
      const jarak = Geometri.haversine(titikAwal[0], titikAwal[1], t[0], t[1]);
      baik = Geometri.dalamRadius(jarak, radius());
      const teks = Geometri.formatJarak(jarak);
      kotak.innerHTML = baik
        ? `<strong>${teks} · Dalam radius</strong>Lokasi berada dalam radius ${labelRadius(radius())}.`
        : `<strong>${teks} · Di luar radius</strong>Lokasi fasilitas melebihi radius maksimal ${labelRadius(radius())}. Geser pin ${Geometri.formatJarak(Math.max(1, jarak - radius()))} lebih dekat.`;
      garis.setLatLngs([titikAwal, t]).setStyle({ color: baik ? '#17785f' : '#b3261e' });
      garis.setTooltipContent(teks).openTooltip(L.latLngBounds([titikAwal, t]).getCenter());
      garis.getTooltip().getElement()?.classList.toggle('luar', !baik);
    }
    pin.setIcon(ikon(!baik));
    kotak.classList.add(baik ? 'baik' : 'buruk');
    simpan.disabled = !baik;
  }
  function taruh(ll) {
    isi.latitude.value = ll.lat.toFixed(8);
    isi.longitude.value = ll.lng.toFixed(8);
    segarkan();
  }
  peta.on('click', e => taruh(e.latlng.wrap()));
  // Ikon hanya diganti setelah pin dilepas supaya proses geser tidak terputus.
  pin.on('drag', () => { const l = pin.getLatLng().wrap(); isi.latitude.value = l.lat.toFixed(8); isi.longitude.value = l.lng.toFixed(8); });
  pin.on('dragend', () => taruh(pin.getLatLng().wrap()));
  ['latitude', 'longitude', 'radius_maks_m'].forEach(k => isi[k]?.addEventListener('input', segarkan));
  isi.latitude.addEventListener('paste', e => {
    const angka = (e.clipboardData.getData('text').match(/-?\d+\.\d+/g) || []);
    if (angka.length !== 2) return;
    e.preventDefault();
    [isi.latitude.value, isi.longitude.value] = angka;
    segarkan();
    tampilSemua();
  });

  form.addEventListener('submit', async e => {
    e.preventDefault();
    Gis.tampilSalah(form, {});
    const kirim = Object.fromEntries(new FormData(form));
    [kirim.latitude, kirim.longitude] = baca().map(String);
    simpan.disabled = true;
    try {
      const id = Number(form.dataset.id || 0);
      const hasil = await Gis.kirim(lokasi ? 'lokasi/simpan' : `fasilitas/simpan${id ? '/' + id : ''}`, kirim);
      await window.Swal.fire({ icon: 'success', title: 'Berhasil disimpan', text: hasil.message, confirmButtonColor: '#1b3c35' });
      window.location.href = lokasi ? window.location.href : `${Gis.konfig.admin}/fasilitas`;
    } catch (g) {
      Gis.tampilSalah(form, g.errors || {});
      simpan.disabled = false;
      Gis.gagal(g.message);
    }
  });

  segarkan();
  tampilSemua();
})();
