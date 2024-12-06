<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelContact extends Model
{
    protected $table            = 'contact_us';
    protected $primaryKey       = 'id_contact';
    protected $allowedFields    = ['alamat','jam_buka','jam_tutup','email','nama_admin1','no_telp_1','nama_admin2','no_telp_2','link_maps'];

    public function dataContact(){
        return $this->db->table('contact_us')
              ->where('id_contact', 1)->get()->getRowArray();                          
    }
    public function updateDataContact($data){
         $this->db->table('contact_us')
               ->where('id_contact', 1)
               ->update($data);
    } 
}
