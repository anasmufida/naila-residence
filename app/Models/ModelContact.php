<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelContact extends Model
{
    protected $table            = 'contact_us';
    protected $primaryKey       = 'id_contact';
    protected $allowedFields    = ['alamat','jam_buka','jam_tutup','email','no_telp_1','no_telp_2','link_maps'];
}
