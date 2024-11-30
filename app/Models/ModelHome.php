<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelHome extends Model
{
    public function dataSliderHome(){
        return $this->db->table('slider_home')
              ->where('id_slider', 1)->get()->getRowArray();                          
    }
    public function updateSliderHome($data){
         $this->db->table('slider_home')
               ->where('id_slider', 1)
               ->update($data);
    }

}

