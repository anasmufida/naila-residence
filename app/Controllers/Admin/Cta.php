<?php

namespace App\Controllers\Admin;

use App\Models\ModelCta;
use App\Controllers\BaseController;

class Cta extends BaseController
{
    protected $modelCta;
    public function __construct() {
        $this->modelCta = new ModelCta();
    }
    public function index()
    {
        $data = [
            'title' => 'Call To Action',
            'menu_active' => 'cta',
            'sub_menu_active' => 'sub_cta',
            'cta' => $this->modelCta->findAll(),
        ];
        return view('backend/cta/v_admin_cta',$data);
    }
    public function save(){
        try {
           $validation = \Config\Services::validation();

           $rules = [
               'nama' => [
                   'label' => 'Nama Jabatan',
                   'rules' => 'required',
                   'errors' => [
                       'required' => '{field} harus diisi dulu',
                   ]
               ],               
               'no_telp' => [
                   'label' => 'Nama Jabatan',
                   'rules' => 'required',
                   'errors' => [
                       'required' => '{field} harus diisi dulu',
                   ]
               ],
           ];

           $validation->setRules($rules);

           if (!$validation->withRequest($this->request)->run()) {
                session()->setFlashdata('error', \Config\Services::validation()->listErrors());
                return redirect()->to(base_url('admin/cta'));
           }
           $nama_admin = $this->request->getPost('nama');
           $no_telp = $this->request->getPost('no_telp');
           // proses insert data 
           $insert = $this->modelCta->insert([
               'nama' => $nama_admin,
               'no_telp' => $no_telp
           ]);
           
          if (!$insert) {
                session()->setFlashdata('failed', 'Data Gagal ditambahkan');
                return redirect()->to(base_url('admin/cta'));
          } 
          else if ($insert) {
                session()->setFlashdata('success', 'Data berhasil ditambahkan');
                return redirect()->to(base_url('admin/cta'));
          } 

       } catch (\Exception $e) {
            exit($e->getMessage());
       }

       echo json_encode($response);
       exit();
   }
   public function updateBy($id) {

       try { 
           if (!$id) {
               throw new Exception("id tidak ditemukan");
           }
           $nama_admin = $this->request->getPost('nama');  
           $no_telp = $this->request->getPost('no_telp');  
          
           $update = $this->modelCta->update($id,[
               'nama' => $nama_admin,
               'no_telp' => $no_telp,
            ]
           );

           if (!$update) {
                session()->setFlashdata('failed', 'Data gagal diubah');
                return redirect()->to(base_url('admin/cta'));
           } 
           else if ($update) {
                session()->setFlashdata('success', 'Data berhasil di ubah');
                return redirect()->to(base_url('admin/cta'));
           } 
    
       } catch (\Exception $e) {
            exit($e->getMessage());
       }
   }
   public function delete($id) {
       try {
           $delete = $this->modelCta->delete($id);
           
           if (!$delete) {
                session()->setFlashdata('failed', 'Data Gagal Di hapus');
                return redirect()->to(base_url('admin/cta'));
           }
           else if ($delete) {
                session()->setFlashdata('delete-success', 'Data Berhasil Di hapus');
               return redirect()->to(base_url('admin/cta'));
           }

       } catch (\Exception $e) {
           exit($e->getMessage());
       }
   }
}
