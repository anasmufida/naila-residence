<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelFooter extends Model
{
    protected $table            = 'footer';
    protected $primaryKey       = 'id_footer';
    protected $allowedFields    = ['alamat','no_telp1','no_telp2','visi_misi','link_ig','link_tiktok','link_yt','link_fb'];

    public function dataFooter(){
        return $this->db->table('footer')
              ->where('id_footer', 1)->get()->getRowArray();                          
    }
    public function updateDataFooter($data){
         $this->db->table('footer')
               ->where('id_footer', 1)
               ->update($data);
    } 
}
