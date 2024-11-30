<?php

namespace App\Controllers\Admin;

use App\Models\ModelCta;
use App\Models\ModelContact;
use App\Controllers\BaseController;

class Contact extends BaseController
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
            'title' => 'Edit Menu Footer',
            'menu_active' => 'footer',
        ];
        return view('backend/contact/v_admin_contact',$data);
    }
}

