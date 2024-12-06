<?php

namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\ModelAuth;
class Profile extends BaseController
{
    protected $modelAuth;
    public function __construct() {
        $this->modelAuth = new ModelAuth();
    }
    public function index()
    {
        $data = [
            'title' => 'Akun',
            'menu_active' => 'profile',
            'sub_menu_active' => 'sub_profile',
            'data_admin' => $this->modelAuth->dataAdmin(),
        ];
        return view('backend/profile/v_admin_profile',$data);
    }
}
