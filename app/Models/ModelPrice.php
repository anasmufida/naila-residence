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
         return $this->db->table('price_image')
               ->where('id_price_image', 1)
               ->update($data);
    }
     
    //card 1  
    public function dataCardOne(){
        return $this->db->table('price_card')
              ->where('id_price_card', 1)->get()->getRowArray();                          
    }
    public function updateDataCardOne($data){
         $this->db->table('price_card')
               ->where('id_price_card', 1)
               ->update($data);
    }

    //card 2   
    public function dataCardTwo(){
        return $this->db->table('price_card')
              ->where('id_price_card', 2)->get()->getRowArray();                          
    }
    public function updateDataCardTwo($data){
         $this->db->table('price_card')
               ->where('id_price_card', 2)
               ->update($data);
    }

}

