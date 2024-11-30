<?php

namespace App\Controllers\Admin;

use App\Models\ModelCta;
use App\Models\ModelContact;
use App\Controllers\BaseController;

class Admin extends BaseController
{
    protected $modelCta;
    protected $modelContact;
    public function __construct() {
        $this->modelCta = new ModelCta();
        $this->modelContact = new ModelContact();
    }
    public function index()
    {
        $data = [
            'title' => 'Dashboard',
            'menu_active' => 'dashboard',
        ];
        return view('backend/v_admin_dashboard',$data);
    } 
}
