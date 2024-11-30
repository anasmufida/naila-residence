<?php

namespace App\Controllers\Admin;

use App\Models\ModelCta;
use App\Models\ModelContact;
use App\Controllers\BaseController;

class Footer extends BaseController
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
            'title' => 'Edit Menu Price',
            'menu_active' => 'price',
        ];
        return view('backend/footer/v_admin_footer',$data);
    }
}
