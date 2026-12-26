<?php

namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\ModelAuth;
class Profile extends BaseController
{
    use HandlesImages;

    protected $modelAuth;
    public function __construct() {
        $this->modelAuth = new ModelAuth();
    }
    public function index()
    {
        $data = [
            'title' => 'Akun',
            'data_admin' => $this->modelAuth->dataAdmin(),
        ];
        return view('backend/profile/v_admin_profile',$data);
    }
    public function updateProfile($id){
        try {
            $validation = \Config\Services::validation();
 
            $rules = [
                'nama_user' => [
                    'label' => 'Nama',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],                  
                'foto_user' => [
                    'label' => 'Foto User',
                    'rules' => [
                        'mime_in[foto_user,image/jpg,image/jpeg,image/gif,image/png]',
                        'max_size[foto_user,5096]',   
                    ],
                    'errors' => [
                        'mime_in' => '{field} harus berupa image/jpg,image/jpeg,image/gif,image/png',
                        'max_size' => '{field} Maksimal 5 mb',
                    ]
                 
                ],
            ];
 
            if (!$this->request->getFile('foto_user')) {
                unset($rules['foto_user']);
            }
            $validation->setRules($rules);
 
            if (!$validation->withRequest($this->request)->run()) {
                 session()->setFlashdata('errorProfile', \Config\Services::validation()->listErrors());
                 return redirect()->to(base_url('admin/profile'));
            }
             
            if ((int) $id !== (int) session('id_user')) {
                return redirect()->to(base_url('admin/profile'))->with('failed', 'Akun tidak sesuai.');
            }

            $data = $this->uploadedImages(['foto_user'], 'backEnd_template/assets/foto_user');
            $data['nama_user'] = $this->request->getPost('nama_user');
            $update = $this->modelAuth->update($id, $data);

            if ($update) {
                session()->setFlashdata('success', 'Profile Berhasil Di Update');
                return redirect()->to(base_url('admin/profile'));
            }    
            else {
                session()->setFlashdata('failed', 'Profile Gagal Di Update');
                return redirect()->to(base_url('admin/profile'));
            } 
            
        } catch (\Exception $e) {
            log_message('error', 'Pembaruan admin gagal: {exception}', ['exception' => $e]);
            return redirect()->back()->with('failed', 'Perubahan gagal disimpan. Silakan coba lagi.');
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
            

            $id_user = session('id_user');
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
            log_message('error', 'Pembaruan admin gagal: {exception}', ['exception' => $e]);
            return redirect()->back()->with('failed', 'Perubahan gagal disimpan. Silakan coba lagi.');
        }
    }
}
