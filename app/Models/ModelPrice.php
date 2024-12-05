<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelPrice extends Model
{
    public function dataPriceImage(){
        return $this->db->table('price_image')
              ->where('id_price_image', 1)->get()->getRowArray();                          
    }
    public function updatePriceImage($data){
         $this->db->table('price_image')
               ->where('id_price_image', 1)
               ->update($data);
    } 
    //galeri home   
    public function dataGaleriHome(){
        return $this->db->table('galeri_home')
              ->where('id_galeri', 1)->get()->getRowArray();                          
    }
    public function updateDataGaleriHome($data){
         $this->db->table('galeri_home')
               ->where('id_galeri', 1)
               ->update($data);
    } 
    //tentang kami   
    public function dataTentangKami(){
        return $this->db->table('tentangkami_home')
              ->where('id_tentang_kami', 1)->get()->getRowArray();                          
    }
    public function updateDataTentangKami($data){
         $this->db->table('tentangkami_home')
               ->where('id_tentang_kami', 1)
               ->update($data);
    }

}

