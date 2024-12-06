<?php

namespace App\Controllers;
use App\Models\ModelCta;
use App\Models\ModelContact;
use App\Models\ModelHome;
use App\Models\ModelPrice;
use App\Controllers\BaseController;

class Frontend extends BaseController
{
    protected $modelCta;
    protected $modelContact;
    protected $modelHome;
    protected $modelPrice;
    public function __construct() {
        $this->modelCta = new ModelCta();
        $this->modelContact = new ModelContact();
        $this->modelHome = new ModelHome();
        $this->modelPrice = new ModelPrice();
    }
    public function index()
    {
        $data = [
            'menu_active' => 'home',
            'page'  => 'v_home',
            'data_cta'  => $this->modelCta->findAll(),
            'data_slider'  => $this->modelHome->dataSliderHome(),
        ];
        return view('web_naila_residence',$data);
    }    
    public function about()
    {
        $data = [
            'menu_active' => 'about',
            'page'  => 'v_about',
            'data_cta'  => $this->modelCta->findAll(),
        ];
        return view('web_naila_residence' , $data);
    }    
    public function feature()
    {
        $data = [
            'menu_active' => 'feature',
            'page'  => 'v_feature',
            'data_cta'  => $this->modelCta->findAll(),
        ];
        return view('web_naila_residence' ,$data);
    }    
    public function threeSixtyView()
    {
        $data = [
            'menu_active' => '360_view',
            'page'  => 'v_360',
            'data_cta'  => $this->modelCta->findAll(),
        ];   
        return view('web_naila_residence',$data);
    }    
    public function price()
    {
        $data = [
            'menu_active' => 'price',
            'page'  => 'v_price',
            'data_cta'  => $this->modelCta->findAll(),
            'data_price_image'  => $this->modelPrice->dataPriceImage(),
            'data_card_one'  => $this->modelPrice->dataCardOne(),
            'data_card_two'  => $this->modelPrice->dataCardTwo(),
        ];
        return view('web_naila_residence' ,$data);
    }    
    public function KPR()
    {
        $data = [
            'menu_active' => 'kpr',
            'page'  => 'v_kpr',
            'data_cta'  => $this->modelCta->findAll(),
        ];
        return view('web_naila_residence' , $data);
    }    
    public function contact()
    {
        $data = [
            'menu_active' => 'contact',
            'page'  => 'v_contact',
            'data_cta'  => $this->modelCta->findAll(),
            'data_contact'  => $this->modelContact->dataContact(),
        ];
        return view('web_naila_residence' , $data);
    }
}
