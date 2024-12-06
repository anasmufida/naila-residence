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

            $password_lama = $this->request->getPost('password_lama');
            $password_baru = $this->request->getPost('password_baru');

            // $data = [
            //     'alamat' => $alamat,
            //     'no_telp1' => $no_telp1,
            // ];
            // $this->modelFooter->updateDataFooter($data);
            // if ($data) {
            //     session()->setFlashdata('success', 'Data berhasil ditambahkan');
            //     return redirect()->to(base_url('admin/footer'));
            // }    
            // else if (!$data) {
            //     session()->setFlashdata('failed', 'Data gagal ditambahkan');
            //     return redirect()->to(base_url('admin/footer'));
            // } 
        } catch (\Exception $e) {
            exit($e->getMessage());
        }
    }
}
