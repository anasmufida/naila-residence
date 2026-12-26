<?php

use App\Libraries\Geometri;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class GeometriTest extends CIUnitTestCase
{
    private const KOTAK = [[-0.1230, 109.3930], [-0.1229, 109.3930], [-0.1229, 109.3931], [-0.1230, 109.3931]];

    public function testGeoJsonMenukarUrutanDanMenutupPolygon(): void
    {
        $json = json_decode(Geometri::keGeoJson(self::KOTAK), true);

        $this->assertSame([109.3930, -0.1230], $json['coordinates'][0][0]);
        $this->assertSame($json['coordinates'][0][0], end($json['coordinates'][0]));
        $this->assertSame(self::KOTAK, Geometri::dariGeoJson(json_encode($json)));
    }

    public function testPolygonTidakSahDitolak(): void
    {
        [$a, $b, $c, $d] = self::KOTAK;

        $this->assertNull(Geometri::periksa(self::KOTAK));
        $this->assertNotNull(Geometri::periksa([$a, $b]));
        $this->assertNotNull(Geometri::periksa([$a, $b, $c, $b]));
        $this->assertNotNull(Geometri::periksa([$a, $c, $b, $d]));
        $this->assertNotNull(Geometri::periksa([[-91.0, 109.0], $b, $c]));
    }

    public function testBatasBerhimpitBukanTumpangTindih(): void
    {
        $geser = static fn (float $d) => array_map(static fn ($t) => [$t[0], $t[1] + $d], self::KOTAK);

        $this->assertFalse(Geometri::tumpangTindih(self::KOTAK, $geser(0.0001)));
        $this->assertTrue(Geometri::tumpangTindih(self::KOTAK, $geser(0.00005)));
    }

    public function testRadiusMemakaiJarakTanpaPembulatan(): void
    {
        $this->assertTrue(Geometri::dalamRadius(10000.0, 10000));
        $this->assertFalse(Geometri::dalamRadius(10000.4, 10000));
        $this->assertSame('250 m', Geometri::formatJarak(250.2));
        $this->assertSame('1,25 km', Geometri::formatJarak(1250));
    }
}
