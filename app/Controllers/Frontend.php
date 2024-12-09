<?php

namespace App\Controllers;
use App\Models\ModelHome;
use App\Models\ModelCta;
use App\Models\ModelContact;
use App\Models\ModelPrice;
use App\Models\ModelFooter;
use App\Controllers\BaseController;

class Frontend extends BaseController
{
    protected $modelHome;
    protected $modelCta;
    protected $modelContact;
    protected $modelPrice;
    protected $modelFooter;
    public function __construct() {
        $this->modelHome = new ModelHome();
        $this->modelCta = new ModelCta();
        $this->modelContact = new ModelContact();
        $this->modelPrice = new ModelPrice();
        $this->modelFooter = new ModelFooter();
    }
    public function index()
    {
        $data = [
            'page'  => 'v_home',
            'data_slider'  => $this->modelHome->dataSliderHome(),
            'data_galeri'  => $this->modelHome->dataGaleriHome(),
            'data_tentang'  => $this->modelHome->dataTentangKami(),
            'data_cta'  => $this->modelCta->findAll(),
            'data_footer'  => $this->modelFooter->dataFooter(),
            'data_contact'  => $this->modelContact->dataContact()
        ];
        return view('web_naila_residence',$data);
    }    
    public function about()
    {
        $data = [
            'page'  => 'v_about',
            'data_cta'  => $this->modelCta->findAll(),
            'data_footer'  => $this->modelFooter->dataFooter()
        ];
        return view('web_naila_residence' , $data);
    }    
    public function feature()
    {
        $data = [
            'page'  => 'v_feature',
            'data_cta'  => $this->modelCta->findAll(),
            'data_footer'  => $this->modelFooter->dataFooter()
        ];
        return view('web_naila_residence' ,$data);
    }    
    public function threeSixtyView()
    {
        $data = [
            'page'  => 'v_360',
            'data_cta'  => $this->modelCta->findAll(),
            'data_footer'  => $this->modelFooter->dataFooter()
        ];   
        return view('web_naila_residence',$data);
    }    
    public function price()
    {
        $data = [
            'page'  => 'v_price',
            'data_price_image'  => $this->modelPrice->dataPriceImage(),
            'data_card_one'  => $this->modelPrice->dataCardOne(),
            'data_card_two'  => $this->modelPrice->dataCardTwo(),
            'data_footer'  => $this->modelFooter->dataFooter(),
            'data_cta'  => $this->modelCta->findAll()
        ];
        return view('web_naila_residence' ,$data);
    }    
    public function KPR()
    {
        $data = [
            'page'  => 'v_kpr',
            'data_cta'  => $this->modelCta->findAll(),
            'data_footer'  => $this->modelFooter->dataFooter()
        ];
        return view('web_naila_residence' , $data);
    }    
    public function contact()
    {
        $data = [
            'page'  => 'v_contact',
            'data_contact'  => $this->modelContact->dataContact(),
            'data_cta'  => $this->modelCta->findAll(),
            'data_footer'  => $this->modelFooter->dataFooter()
        ];
        return view('web_naila_residence' , $data);
    }
}
