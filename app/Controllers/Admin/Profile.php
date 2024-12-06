<?php

namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\ModelAuth;
class Profile extends BaseController
{
    protected $modelAuth;
    public function __construct() {
        $this->modelAuth = new ModelAuth();
    }
    public function index()
    {
        $data = [
            'title' => 'Akun',
            'menu_active' => 'profile',
            'sub_menu_active' => 'sub_profile',
            'data_admin' => $this->modelAuth->dataAdmin(),
        ];
        return view('backend/profile/v_admin_profile',$data);
    }
    public function updateProfile(){
        try {
            //code...
        } catch (\Exception $e) {
            exit($e->getMessage());
        }
    }
    public function updatePassword(){
        try {
            $validation = \Config\Services::validation();
 
            $rules = [
                'password_lama' => [
                    'label' => 'Password Lama',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],                  
                'password_baru' => [
                    'label' => 'Password Baru',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],                
                'confirm_password' => [
                    'label' => 'Kofirmasi Password ',
                    'rules' => 'required|matches[password_baru]',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                        'matches' => '{field} Anda Salah',
                    ]
                ]
            ];
 
            $validation->setRules($rules);
 
            if (!$validation->withRequest($this->request)->run()) {
                 session()->setFlashdata('error', \Config\Services::validation()->listErrors());
                 return redirect()->to(base_url('admin/profile'));
            }
            

            $id_user = $this->request->getPost('id_user');
            $password_lama = $this->request->getPost('password_lama');
            $password_baru = $this->request->getPost('password_baru');

            $update = $this->modelAuth->ubahPassword($id_user, $password_lama, $password_baru);
            if ($update) {
                session()->setFlashdata('success', 'Password Berhasil Di Update');
                return redirect()->to(base_url('admin/profile'));
            }    
            else {
                session()->setFlashdata('failed', 'Password Gagal Di Update');
                return redirect()->to(base_url('admin/profile'));
            } 
        } catch (\Exception $e) {
            exit($e->getMessage());
        }
    }
}
