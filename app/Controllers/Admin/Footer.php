<?php

namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\ModelFooter;
class Footer extends BaseController
{
    protected $modelFooter;
    public function __construct() {
        $this->modelFooter = new ModelFooter();
    }
    public function index()
    {
        $data = [
            'title' => 'Edit Footer',
            'menu_active' => 'footer',
            'sub_menu_active' => 'sub_footer',
            'data_footer' => $this->modelFooter->dataFooter(),
        ];
        return view('backend/footer/v_admin_footer',$data);
    }
    public function updateFooter(){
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
                'no_telp1' => [
                    'label' => 'No Telp 1',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],                
                'no_telp2' => [
                    'label' => 'No Telp 2',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],                
                'link_ig' => [
                    'label' => 'Link Instagram',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],                
                'link_tiktok' => [
                    'label' => 'Link Tiktok',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],                
                'link_fb' => [
                    'label' => 'Link Facebook',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],                
                'visi_misi' => [
                    'label' => 'Visi & Misi',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],
            ];
 
            $validation->setRules($rules);
 
            if (!$validation->withRequest($this->request)->run()) {
                 session()->setFlashdata('error', \Config\Services::validation()->listErrors());
                 return redirect()->to(base_url('admin/footer'));
            }

            $alamat = $this->request->getPost('alamat');
            $no_telp1 = $this->request->getPost('no_telp1');
            $no_telp2 = $this->request->getPost('no_telp2');
            $link_ig = $this->request->getPost('link_ig');
            $link_tiktok = $this->request->getPost('link_tiktok');
            $link_yt = $this->request->getPost('link_yt');
            $link_fb = $this->request->getPost('link_fb');
            $visi_misi = $this->request->getPost('visi_misi');

            $data = [
                'alamat' => $alamat,
                'no_telp1' => $no_telp1,
                'no_telp2' => $no_telp2,
                'link_ig' => $link_ig,
                'link_tiktok' => $link_tiktok,
                'link_yt' => $link_yt,
                'link_fb' => $link_fb,
                'visi_misi' => $visi_misi
            ];
            $this->modelFooter->updateDataFooter($data);
            if ($data) {
                session()->setFlashdata('success', 'Data berhasil ditambahkan');
                return redirect()->to(base_url('admin/footer'));
            }    
            else if (!$data) {
                session()->setFlashdata('failed', 'Data gagal ditambahkan');
                return redirect()->to(base_url('admin/footer'));
            } 
        } catch (\Exception $e) {
            exit($e->getMessage());
        }
    }
}
