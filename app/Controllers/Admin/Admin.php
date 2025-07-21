<?php

namespace App\Controllers\Admin;

use App\Models\ModelBookingTour;
use App\Models\ModelContact;
use App\Models\ModelAuth;
use App\Controllers\BaseController;

class Admin extends BaseController
{
    protected $modelContact;
    protected $modelAuth;
    protected $modelBookingTour;
    public function __construct() {
        $this->modelContact = new ModelContact();
        $this->modelAuth = new ModelAuth();
        $this->modelBookingTour = new ModelBookingTour();
    }
    public function index()
    {
        $data = [
            'title' => 'Dashboard',
            'data_admin' => $this->modelAuth->dataAdmin(),
            'bookings' => $this->modelBookingTour->orderBy('created_at', 'DESC')->findAll()
        ];
        return view('backend/v_admin_dashboard',$data);
    } 
}
