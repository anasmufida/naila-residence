<?php

namespace App\Controllers\Admin;

use App\Models\ModelCta;
use App\Models\ModelContact;
use App\Controllers\BaseController;

class Price extends BaseController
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
        return view('backend/price/v_admin_price',$data);
    }
}
