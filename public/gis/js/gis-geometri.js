/*
 * Perhitungan geometri Peta GIS. Setara dengan app/Libraries/Geometri.php.
 * Titik selalu [latitude, longitude]; GeoJSON memakai [longitude, latitude].
 */
(function (root) {
  'use strict';

  const R = 6371008.8;
  const TOLERANSI_JARAK = 0.001;
  const TOLERANSI_IRISAN = 0.1;
  const MAKS_TITIK = 500;
  const rad = d => d * Math.PI / 180;

  function haversine(lat1, lng1, lat2, lng2) {
    const a = Math.sin(rad(lat2 - lat1) / 2) ** 2
      + Math.cos(rad(lat1)) * Math.cos(rad(lat2)) * Math.sin(rad(lng2 - lng1) / 2) ** 2;
    return 2 * R * Math.asin(Math.min(1, Math.sqrt(a)));
  }

  const dalamRadius = (jarak, radius) => jarak <= radius + TOLERANSI_JARAK;

  function formatJarak(m) {
    return Math.round(m) < 1000
      ? Math.round(m) + ' m'
      : (m / 1000).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' km';
  }

  const keMeter = (titik, acuan) => {
    const kx = rad(1) * R * Math.cos(rad(acuan[0]));
    const ky = rad(1) * R;
    return titik.map(t => [(t[1] - acuan[1]) * kx, (t[0] - acuan[0]) * ky]);
  };

  function luasBertanda(xy) {
    return xy.reduce((s, [x1, y1], i) => {
      const [x2, y2] = xy[(i + 1) % xy.length];
      return s + x1 * y2 - x2 * y1;
    }, 0) / 2;
  }

  const silang = (a, b, c) => (b[0] - a[0]) * (c[1] - a[1]) - (b[1] - a[1]) * (c[0] - a[0]);

  function ruasBersentuhan(a, b, c, d) {
    const tanda = v => (Math.abs(v) < 1e-9 ? 0 : Math.sign(v));
    const pada = (p, q, r) => [0, 1].every(k =>
      r[k] >= Math.min(p[k], q[k]) - 1e-9 && r[k] <= Math.max(p[k], q[k]) + 1e-9);
    const s1 = tanda(silang(a, b, c)), s2 = tanda(silang(a, b, d));
    const s3 = tanda(silang(c, d, a)), s4 = tanda(silang(c, d, b));
    return (s1 * s2 < 0 && s3 * s4 < 0)
      || (s1 === 0 && pada(a, b, c)) || (s2 === 0 && pada(a, b, d))
      || (s3 === 0 && pada(c, d, a)) || (s4 === 0 && pada(c, d, b));
  }

  function berpotonganSendiri(xy) {
    const n = xy.length;
    for (let i = 0; i < n; i++) {
      const a = xy[i], b = xy[(i + 1) % n], c = xy[(i + 2) % n];
      const dot = (a[0] - b[0]) * (c[0] - b[0]) + (a[1] - b[1]) * (c[1] - b[1]);
      if (n > 3 && dot > 0 && Math.abs(silang(a, b, c)) < 1e-9) return true;
      for (let j = i + 2; j < n; j++) {
        if (i === 0 && j === n - 1) continue;
        if (ruasBersentuhan(a, b, xy[j], xy[(j + 1) % n])) return true;
      }
    }
    return false;
  }

  /** Pesan kesalahan, atau null jika polygon sah. */
  function periksa(titik) {
    if (titik.length > MAKS_TITIK) return `Poligon maksimal ${MAKS_TITIK} titik.`;
    const unik = new Map();
    for (let i = 0; i < titik.length; i++) {
      const [lat, lng] = titik[i], no = i + 1;
      if (!Number.isFinite(lat) || lat < -90 || lat > 90) return `Latitude titik ${no} harus antara -90 dan 90.`;
      if (!Number.isFinite(lng) || lng < -180 || lng > 180) return `Longitude titik ${no} harus antara -180 dan 180.`;
      const kunci = lat.toFixed(9) + ',' + lng.toFixed(9);
      if (unik.has(kunci)) return `Titik ${no} sama dengan titik ${unik.get(kunci)}. Hapus titik duplikat.`;
      unik.set(kunci, no);
    }
    if (titik.length < 3) return 'Poligon membutuhkan minimal tiga titik berbeda.';
    const xy = keMeter(titik, titik[0]);
    if (berpotonganSendiri(xy)) return 'Garis poligon saling berpotongan. Periksa urutan titik.';
    if (Math.abs(luasBertanda(xy)) < 0.01) return 'Luas poligon tidak boleh nol.';
    return null;
  }

  const luas = titik => (titik.length < 3 ? 0 : Math.abs(luasBertanda(keMeter(titik, titik[0]))));

  const keliling = titik => titik.reduce((s, a, i) => {
    const b = titik[(i + 1) % titik.length];
    return s + haversine(a[0], a[1], b[0], b[1]);
  }, 0);

  function kipas(xy) {
    const hasil = [];
    for (let i = 1; i < xy.length - 1; i++) {
      const s = silang(xy[0], xy[i], xy[i + 1]);
      if (s > 0) hasil.push([1, [xy[0], xy[i], xy[i + 1]]]);
      else if (s < 0) hasil.push([-1, [xy[0], xy[i + 1], xy[i]]]);
    }
    return hasil;
  }

  function irisanCembung(subjek, pemotong) {
    for (let i = 0; i < 3 && subjek.length; i++) {
      const a = pemotong[i], b = pemotong[(i + 1) % 3], hasil = [];
      subjek.forEach((p, k) => {
        const q = subjek[(k + 1) % subjek.length];
        const sp = silang(a, b, p), sq = silang(a, b, q);
        if (sp >= 0) hasil.push(p);
        if ((sp > 0 && sq < 0) || (sp < 0 && sq > 0)) {
          const t = sp / (sp - sq);
          hasil.push([p[0] + t * (q[0] - p[0]), p[1] + t * (q[1] - p[1])]);
        }
      });
      subjek = hasil;
    }
    return subjek.length < 3 ? 0 : Math.abs(luasBertanda(subjek));
  }

  /** Luas irisan dua polygon sederhana dalam m² (lihat penjelasan di Geometri.php). */
  function luasIrisan(a, b) {
    const pa = keMeter(a, a[0]), pb = keMeter(b, a[0]);
    for (const k of [0, 1]) {
      const va = pa.map(p => p[k]), vb = pb.map(p => p[k]);
      if (Math.max(...va) <= Math.min(...vb) || Math.max(...vb) <= Math.min(...va)) return 0;
    }
    let total = 0;
    const kb = kipas(pb);
    kipas(pa).forEach(([sa, ta]) => kb.forEach(([sb, tb]) => { total += sa * sb * irisanCembung(ta, tb); }));
    return Math.abs(total);
  }

  const tumpangTindih = (a, b) => luasIrisan(a, b) > TOLERANSI_IRISAN;

  /** GeoJSON [lng, lat] tertutup menjadi titik [lat, lng] tanpa titik penutup. */
  function dariGeoJson(g) {
    const titik = g.coordinates[0].map(([lng, lat]) => [lat, lng]);
    const a = titik[0], z = titik[titik.length - 1];
    if (titik.length > 1 && a[0] === z[0] && a[1] === z[1]) titik.pop();
    return titik;
  }

  function keGeoJson(titik) {
    const cincin = titik.map(([lat, lng]) => [lng, lat]);
    return { type: 'Polygon', coordinates: [cincin.concat([cincin[0].slice()])] };
  }

  const Geometri = {
    haversine, dalamRadius, formatJarak, periksa, luas, keliling,
    luasIrisan, tumpangTindih, dariGeoJson, keGeoJson,
  };
  if (typeof module !== 'undefined' && module.exports) module.exports = Geometri;
  else root.Geometri = Geometri;
})(this);
