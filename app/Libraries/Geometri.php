<?php

namespace App\Libraries;

/**
 * Perhitungan geometri untuk Peta GIS.
 *
 * Titik selalu berbentuk [latitude, longitude]. Urutan GeoJSON
 * [longitude, latitude] hanya dipakai di keGeoJson() dan dariGeoJson().
 * Versi JavaScript yang setara ada di public/gis/js/gis-geometri.js.
 */
class Geometri
{
    public const RADIUS_BUMI = 6371008.8;

    /** Toleransi presisi penyimpanan koordinat (1 mm), bukan kelonggaran aturan radius. */
    public const TOLERANSI_JARAK = 0.001;

    /** Irisan di bawah nilai ini (m²) dianggap batas bersama akibat pembulatan koordinat. */
    public const TOLERANSI_IRISAN = 0.1;

    public const MAKS_TITIK = 500;

    public static function haversine(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $a = sin(deg2rad($lat2 - $lat1) / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin(deg2rad($lng2 - $lng1) / 2) ** 2;

        return 2 * self::RADIUS_BUMI * asin(min(1, sqrt($a)));
    }

    public static function dalamRadius(float $jarak, float $radius): bool
    {
        return $jarak <= $radius + self::TOLERANSI_JARAK;
    }

    public static function formatJarak(float $meter): string
    {
        return round($meter) < 1000
            ? round($meter) . ' m'
            : number_format($meter / 1000, 2, ',', '.') . ' km';
    }

    /** Titik [lat, lng] menjadi GeoJSON Polygon tertutup. */
    public static function keGeoJson(array $titik): string
    {
        $cincin   = array_map(static fn ($t) => [round($t[1], 9), round($t[0], 9)], $titik);
        $cincin[] = $cincin[0];

        // serialize_precision = -1 menghasilkan desimal terpendek yang tepat.
        return json_encode(['type' => 'Polygon', 'coordinates' => [$cincin]], JSON_THROW_ON_ERROR);
    }

    /**
     * GeoJSON Polygon menjadi titik [lat, lng] tanpa titik penutup.
     * Mengembalikan null jika strukturnya bukan Polygon satu cincin.
     */
    public static function dariGeoJson($geojson): ?array
    {
        if (is_string($geojson)) {
            $geojson = json_decode($geojson, true);
        }
        $cincin = $geojson['coordinates'][0] ?? null;
        if (! is_array($geojson) || ($geojson['type'] ?? null) !== 'Polygon'
            || count($geojson['coordinates']) !== 1 || ! is_array($cincin)) {
            return null;
        }

        $titik = [];
        foreach ($cincin as $posisi) {
            if (! is_array($posisi) || count($posisi) < 2
                || ! is_numeric($posisi[0] ?? null) || ! is_numeric($posisi[1] ?? null)) {
                return null;
            }
            $titik[] = [round((float) $posisi[1], 9), round((float) $posisi[0], 9)];
        }
        if (count($titik) > 1 && $titik[0] === $titik[count($titik) - 1]) {
            array_pop($titik);
        }

        return $titik;
    }

    /** Memeriksa satu polygon. Mengembalikan pesan kesalahan, atau null jika sah. */
    public static function periksa(array $titik): ?string
    {
        if (count($titik) > self::MAKS_TITIK) {
            return 'Poligon maksimal ' . self::MAKS_TITIK . ' titik.';
        }
        $unik = [];
        foreach ($titik as $i => [$lat, $lng]) {
            $no = $i + 1;
            if (! is_finite($lat) || $lat < -90 || $lat > 90) {
                return "Latitude titik {$no} harus antara -90 dan 90.";
            }
            if (! is_finite($lng) || $lng < -180 || $lng > 180) {
                return "Longitude titik {$no} harus antara -180 dan 180.";
            }
            $kunci = sprintf('%.9f,%.9f', $lat, $lng);
            if (isset($unik[$kunci])) {
                return "Titik {$no} sama dengan titik {$unik[$kunci]}. Hapus titik duplikat.";
            }
            $unik[$kunci] = $no;
        }
        if (count($titik) < 3) {
            return 'Poligon membutuhkan minimal tiga titik berbeda.';
        }

        $xy = self::keMeter($titik, $titik[0]);
        if (self::berpotonganSendiri($xy)) {
            return 'Garis poligon saling berpotongan. Periksa urutan titik.';
        }
        if (abs(self::luasBertanda($xy)) < 0.01) {
            return 'Luas poligon tidak boleh nol.';
        }

        return null;
    }

    public static function luas(array $titik): float
    {
        return count($titik) < 3 ? 0.0 : abs(self::luasBertanda(self::keMeter($titik, $titik[0])));
    }

    public static function keliling(array $titik): float
    {
        $total = 0.0;
        $n     = count($titik);
        for ($i = 0; $i < $n; $i++) {
            $b = $titik[($i + 1) % $n];
            $total += self::haversine($titik[$i][0], $titik[$i][1], $b[0], $b[1]);
        }

        return $total;
    }

    public static function tumpangTindih(array $a, array $b): bool
    {
        return self::luasIrisan($a, $b) > self::TOLERANSI_IRISAN;
    }

    /**
     * Luas irisan dua polygon sederhana (boleh cekung) dalam m².
     *
     * Setiap polygon diurai menjadi kipas segitiga bertanda dari titik
     * pertamanya, sehingga irisan = jumlah irisan segitiga dikali tandanya.
     */
    public static function luasIrisan(array $a, array $b): float
    {
        $pa = self::keMeter($a, $a[0]);
        $pb = self::keMeter($b, $a[0]);
        foreach ([0, 1] as $k) {
            if (max(array_column($pa, $k)) <= min(array_column($pb, $k))
                || max(array_column($pb, $k)) <= min(array_column($pa, $k))) {
                return 0.0;
            }
        }

        $total = 0.0;
        foreach (self::kipas($pa) as [$sa, $ta]) {
            foreach (self::kipas($pb) as [$sb, $tb]) {
                $total += $sa * $sb * self::irisanCembung($ta, $tb);
            }
        }

        return abs($total);
    }

    private static function keMeter(array $titik, array $acuan): array
    {
        $kx = deg2rad(1) * self::RADIUS_BUMI * cos(deg2rad($acuan[0]));
        $ky = deg2rad(1) * self::RADIUS_BUMI;

        return array_map(static fn ($t) => [($t[1] - $acuan[1]) * $kx, ($t[0] - $acuan[0]) * $ky], $titik);
    }

    private static function luasBertanda(array $xy): float
    {
        $jumlah = 0.0;
        $n      = count($xy);
        for ($i = 0; $i < $n; $i++) {
            [$x1, $y1] = $xy[$i];
            [$x2, $y2] = $xy[($i + 1) % $n];
            $jumlah += $x1 * $y2 - $x2 * $y1;
        }

        return $jumlah / 2;
    }

    private static function silang(array $a, array $b, array $c): float
    {
        return ($b[0] - $a[0]) * ($c[1] - $a[1]) - ($b[1] - $a[1]) * ($c[0] - $a[0]);
    }

    private static function berpotonganSendiri(array $xy): bool
    {
        $n = count($xy);
        for ($i = 0; $i < $n; $i++) {
            $a = $xy[$i];
            $b = $xy[($i + 1) % $n];

            // Sisi berikutnya tidak boleh berbalik menindih sisi ini.
            $c = $xy[($i + 2) % $n];
            $titikKali = ($a[0] - $b[0]) * ($c[0] - $b[0]) + ($a[1] - $b[1]) * ($c[1] - $b[1]);
            if ($n > 3 && $titikKali > 0 && abs(self::silang($a, $b, $c)) < 1e-9) {
                return true;
            }
            for ($j = $i + 2; $j < $n; $j++) {
                if ($i === 0 && $j === $n - 1) {
                    continue;
                }
                if (self::ruasBersentuhan($a, $b, $xy[$j], $xy[($j + 1) % $n])) {
                    return true;
                }
            }
        }

        return false;
    }

    private static function ruasBersentuhan(array $a, array $b, array $c, array $d): bool
    {
        $tanda = static fn (float $v): int => abs($v) < 1e-9 ? 0 : ($v > 0 ? 1 : -1);
        $pada  = static fn (array $p, array $q, array $r): bool => $r[0] >= min($p[0], $q[0]) - 1e-9 && $r[0] <= max($p[0], $q[0]) + 1e-9
            && $r[1] >= min($p[1], $q[1]) - 1e-9 && $r[1] <= max($p[1], $q[1]) + 1e-9;
        $s1 = $tanda(self::silang($a, $b, $c));
        $s2 = $tanda(self::silang($a, $b, $d));
        $s3 = $tanda(self::silang($c, $d, $a));
        $s4 = $tanda(self::silang($c, $d, $b));

        return ($s1 * $s2 < 0 && $s3 * $s4 < 0)
            || ($s1 === 0 && $pada($a, $b, $c)) || ($s2 === 0 && $pada($a, $b, $d))
            || ($s3 === 0 && $pada($c, $d, $a)) || ($s4 === 0 && $pada($c, $d, $b));
    }

    /** @return list<array{int, array}> tanda dan segitiga berlawanan arah jarum jam */
    private static function kipas(array $xy): array
    {
        $hasil = [];
        for ($i = 1, $n = count($xy); $i < $n - 1; $i++) {
            $s = self::silang($xy[0], $xy[$i], $xy[$i + 1]);
            if ($s > 0) {
                $hasil[] = [1, [$xy[0], $xy[$i], $xy[$i + 1]]];
            } elseif ($s < 0) {
                $hasil[] = [-1, [$xy[0], $xy[$i + 1], $xy[$i]]];
            }
        }

        return $hasil;
    }

    /** Luas irisan dua segitiga dengan pemotongan Sutherland-Hodgman. */
    private static function irisanCembung(array $subjek, array $pemotong): float
    {
        for ($i = 0; $i < 3 && $subjek !== []; $i++) {
            $a     = $pemotong[$i];
            $b     = $pemotong[($i + 1) % 3];
            $hasil = [];
            foreach ($subjek as $k => $p) {
                $q  = $subjek[($k + 1) % count($subjek)];
                $sp = self::silang($a, $b, $p);
                $sq = self::silang($a, $b, $q);
                if ($sp >= 0) {
                    $hasil[] = $p;
                }
                if (($sp > 0 && $sq < 0) || ($sp < 0 && $sq > 0)) {
                    $t       = $sp / ($sp - $sq);
                    $hasil[] = [$p[0] + $t * ($q[0] - $p[0]), $p[1] + $t * ($q[1] - $p[1])];
                }
            }
            $subjek = $hasil;
        }

        return count($subjek) < 3 ? 0.0 : abs(self::luasBertanda($subjek));
    }
}
