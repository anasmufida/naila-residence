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
            'menu_active' => 'home',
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
            'menu_active' => 'about',
            'page'  => 'v_about',
            'data_cta'  => $this->modelCta->findAll(),
            'data_footer'  => $this->modelFooter->dataFooter()
        ];
        return view('web_naila_residence' , $data);
    }    
    public function feature()
    {
        $data = [
            'menu_active' => 'feature',
            'page'  => 'v_feature',
            'data_cta'  => $this->modelCta->findAll(),
            'data_footer'  => $this->modelFooter->dataFooter()
        ];
        return view('web_naila_residence' ,$data);
    }    
    public function threeSixtyView()
    {
        $data = [
            'menu_active' => '360_view',
            'page'  => 'v_360',
            'data_cta'  => $this->modelCta->findAll(),
            'data_footer'  => $this->modelFooter->dataFooter()
        ];   
        return view('web_naila_residence',$data);
    }    
    public function price()
    {
        $data = [
            'menu_active' => 'price',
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
            'menu_active' => 'kpr',
            'page'  => 'v_kpr',
            'data_cta'  => $this->modelCta->findAll(),
            'data_footer'  => $this->modelFooter->dataFooter()
        ];
        return view('web_naila_residence' , $data);
    }    
    public function contact()
    {
        $data = [
            'menu_active' => 'contact',
            'page'  => 'v_contact',
            'data_contact'  => $this->modelContact->dataContact(),
            'data_cta'  => $this->modelCta->findAll(),
            'data_footer'  => $this->modelFooter->dataFooter()
        ];
        return view('web_naila_residence' , $data);
    }
}
