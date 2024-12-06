<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelAuth extends Model
{  
    public function LoginAdmin($username, $password){
         return $this->db->table('user')
                ->where([
                    'username' => $username,
                    'password' => $password
                ])->get()->getRowArray();    
    }
    public function dataAdmin(){
        return $this->db->table('user')
              ->where('id_user' , session()->get('id_user'))
              ->get()->getRowArray();                          
    }
}
