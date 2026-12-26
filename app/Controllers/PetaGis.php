<?php

namespace App\Controllers;

use App\Models\ModelCta;
use App\Models\ModelFooter;
use App\Models\ModelGisFasilitas;
use App\Models\ModelGisJalan;
use App\Models\ModelGisKavling;
use App\Models\ModelGisPengaturan;

class PetaGis extends BaseController
{
    public function index()
    {
        $modelFasilitas = new ModelGisFasilitas();

        return view('web_naila_residence', [
            'page'        => 'v_peta_gis',
            'pengaturan'  => (new ModelGisPengaturan())->ambil(),
            'kategori'    => $modelFasilitas->kategori(),
            'status'      => ModelGisKavling::STATUS,
            'blok'        => array_column((new ModelGisKavling())->select('blok')->distinct()->orderBy('blok')->findAll(), 'blok'),
            'data_cta'    => (new ModelCta())->findAll(),
            'data_footer' => (new ModelFooter())->dataFooter(),
        ]);
    }

    /** Data peta publik dalam JSON; geometry berupa GeoJSON Polygon. */
    public function data()
    {
        return $this->response->setJSON([
            'pengaturan' => (new ModelGisPengaturan())->ambil(),
            'status'     => ModelGisKavling::STATUS,
            'kavling'    => (new ModelGisKavling())->daftar(),
            'jalan'      => (new ModelGisJalan())->daftar(),
            'fasilitas'  => (new ModelGisFasilitas())->daftar(),
        ]);
    }
}
