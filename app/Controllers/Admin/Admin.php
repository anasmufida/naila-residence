<?php

namespace App\Controllers\Admin;

use App\Models\ModelContact;
use App\Models\ModelAuth;
use App\Controllers\BaseController;

class Admin extends BaseController
{
    protected $modelContact;
    protected $modelAuth;
    public function __construct() {
        $this->modelContact = new ModelContact();
        $this->modelAuth = new ModelAuth();
    }
    public function index()
    {
        $data = [
            'title' => 'Dashboard',
            'menu_active' => 'dashboard',
            'sub_menu_active' => 'sub_dashboard',
            'data_admin' => $this->modelAuth->dataAdmin(),
        ];
        return view('backend/v_admin_dashboard',$data);
    } 
}
