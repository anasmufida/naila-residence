<?php

namespace App\Controllers\Admin;

use App\Models\ModelContact;
use App\Controllers\BaseController;

class Contact extends BaseController
{
    protected $modelContact;
    public function __construct() {
        $this->modelContact = new ModelContact();
    }
    public function index()
    {
        $data = [
            'title' => 'Edit Menu Contact',
            'menu_active' => 'contact',
            'sub_menu_active' => 'sub_contact',
            'data_contact' => $this->modelContact->dataContact(),
        ];
        return view('backend/contact/v_admin_contact',$data);
    }
    public function updateContact(){
        try {
            $validation = \Config\Services::validation();
 
            $rules = [
                'alamat' => [
                    'label' => 'Alamat',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],                  
                'nama_admin1' => [
                    'label' => 'Nama Admin 1',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],                          
                'no_telp_1' => [
                    'label' => 'No Telp Admin  1',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],                
                'nama_admin2' => [
                    'label' => 'Nama Admin 2',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],                
                'no_telp_2' => [
                    'label' => 'No Telp  Admin 2',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],                
                'jam_buka' => [
                    'label' => 'Jam Buka',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],                
                'jam_tutup' => [
                    'label' => 'Jam Tutup',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],                
                'email' => [
                    'label' => 'Email',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],                
                'link_maps' => [
                    'label' => 'Link Maps',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],
            ];
 
            $validation->setRules($rules);
 
            if (!$validation->withRequest($this->request)->run()) {
                 session()->setFlashdata('error', \Config\Services::validation()->listErrors());
                 return redirect()->to(base_url('admin/contact'));
            }

            $alamat = $this->request->getPost('alamat');
            $nama_admin1 = $this->request->getPost('nama_admin1');
            $no_telp_1 = $this->request->getPost('no_telp_1');
            $nama_admin2 = $this->request->getPost('nama_admin2');
            $no_telp_2 = $this->request->getPost('no_telp_2');
            $jam_buka = $this->request->getPost('jam_buka');
            $jam_tutup = $this->request->getPost('jam_tutup');
            $email = $this->request->getPost('email');
            $link_maps = $this->request->getPost('link_maps');

            $data = [
                'alamat' => $alamat,
                'nama_admin1' => $nama_admin1,
                'no_telp_1' => $no_telp_1,
                'nama_admin2' => $nama_admin2,
                'no_telp_2' => $no_telp_2,
                'jam_buka' => $jam_buka,
                'jam_tutup' => $jam_tutup,
                'email' => $email,
                'link_maps' => $link_maps
            ];
            $this->modelContact->updateDataContact($data);
            if ($data) {
                session()->setFlashdata('success', 'Data berhasil ditambahkan');
                return redirect()->to(base_url('admin/contact'));
            }    
            else if (!$data) {
                session()->setFlashdata('failed', 'Data gagal ditambahkan');
                return redirect()->to(base_url('admin/contact'));
            } 
        } catch (\Exception $e) {
            exit($e->getMessage());
        }
    }
}

