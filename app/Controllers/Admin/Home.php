<?php

namespace App\Controllers\Admin;

use App\Models\ModelHome;
use App\Controllers\BaseController;

class Home extends BaseController
{
    protected $modelHome;
    public function __construct() {
        $this->modelHome = new ModelHome();
    }
    public function index()
    {
        $data = [
            'title' => 'Edit Slider Image Home',
            'menu_active' => 'home',
            'subs_menu' => 'slider_home',
            'data_slider' => $this->modelHome->dataSliderHome(),
        ];
        return view('backend/home/v_slider_home',$data);
    }
}
