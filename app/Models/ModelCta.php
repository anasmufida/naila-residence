<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelCta extends Model
{
    protected $table            = 'cta';
    protected $primaryKey       = 'id_cta';
    protected $allowedFields    = ['nama','no_telp'];
}
