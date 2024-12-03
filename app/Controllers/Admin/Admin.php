<?php

namespace App\Controllers\Admin;

use App\Models\ModelContact;
use App\Controllers\BaseController;

class Admin extends BaseController
{
    protected $modelContact;
    public function __construct() {
        $this->modelContact = new ModelContact();
    }
    public function index()
    {
        $data = [
            'title' => 'Dashboard',
            'menu_active' => 'dashboard',
            'sub_menu_active' => 'sub_dashboard',
        ];
        return view('backend/v_admin_dashboard',$data);
    } 
}
