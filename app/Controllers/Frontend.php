<?php

namespace App\Controllers;

class Frontend extends BaseController
{
    public function index()
    {
        $data = [
            'menu_active' => 'home',
            'page'  => 'v_home',
        ];
        return view('web_naila_residence',$data);
    }    
    public function about()
    {
        $data = [
            'menu_active' => 'about',
            'page'  => 'v_about',
        ];
        return view('web_naila_residence' , $data);
    }    
    public function feature()
    {
        $data = [
            'menu_active' => 'feature',
            'page'  => 'v_feature',
        ];
        return view('web_naila_residence' ,$data);
    }    
    public function threeSixtyView()
    {
        $data = [
            'menu_active' => '360_view',
            'page'  => 'v_360',
        ];   
        return view('web_naila_residence',$data);
    }    
    public function price()
    {
        $data = [
            'menu_active' => 'price',
            'page'  => 'v_price',
        ];
        return view('web_naila_residence' ,$data);
    }    
    public function KPR()
    {
        $data = [
            'menu_active' => 'kpr',
            'page'  => 'v_kpr',
        ];
        return view('web_naila_residence' , $data);
    }    
    public function contact()
    {
        $data = [
            'menu_active' => 'contact',
            'page'  => 'v_contact',
        ];
        return view('web_naila_residence' , $data);
    }
}
