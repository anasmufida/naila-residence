<?php

namespace App\Controllers\Admin;

use App\Models\ModelCta;
use App\Models\ModelContact;
use App\Controllers\BaseController;

class Cta extends BaseController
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
            'title' => 'Edit Menu Call To Action',
            'menu_active' => 'cta',
        ];
        return view('backend/cta/v_admin_cta',$data);
    }
}
