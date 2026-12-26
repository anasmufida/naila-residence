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
         return $this->db->table('slider_home')
               ->where('id_slider', 1)
               ->update($data);
    } 
    //galeri home   
    public function dataGaleriHome(){
        return $this->db->table('galeri_home')
              ->where('id_galeri', 1)->get()->getRowArray();                          
    }
    public function updateDataGaleriHome($data){
         return $this->db->table('galeri_home')
               ->where('id_galeri', 1)
               ->update($data);
    } 
    //tentang kami   
    public function dataTentangKami(){
        return $this->db->table('tentangkami_home')
              ->where('id_tentang_kami', 1)->get()->getRowArray();                          
    }
    public function updateDataTentangKami($data){
         return $this->db->table('tentangkami_home')
               ->where('id_tentang_kami', 1)
               ->update($data);
    }

}

