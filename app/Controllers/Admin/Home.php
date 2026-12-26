<?php

namespace App\Controllers\Admin;

use App\Models\ModelHome;
use App\Controllers\BaseController;

class Home extends BaseController
{
    use HandlesImages;

    protected $modelHome;
    public function __construct() {
        $this->modelHome = new ModelHome();
    }
    public function index()
    {
        $data = [
            'title' => 'Edit Slider Image Home',
            'data_slider' => $this->modelHome->dataSliderHome(),
        ];
        return view('backend/home/v_slider_home',$data);
    }
    public function updateDataSlider(){
        try {
            $validation = \Config\Services::validation();
 
            $rules = [
                'image_slider_1' => [
                    'label' => 'Image Slider 1',
                    'rules' => [
                        'mime_in[image_slider_1,image/jpg,image/jpeg,image/gif,image/png]',
                        'max_size[image_slider_1,5096]',   
                    ],
                    'errors' => [
                        'mime_in' => '{field} harus berupa image/jpg,image/jpeg,image/gif,image/png',
                        'max_size' => '{field} Maksimal 5 mb',
                    ]
                 
                ],
                'image_slider_2' => [
                    'label' => 'Image Slider 2',
                    'rules' => [
                        'mime_in[image_slider_2,image/jpg,image/jpeg,image/gif,image/png]',
                        'max_size[image_slider_2,5096]',   
                    ],
                    'errors' => [
                        'mime_in' => '{field} harus berupa image/jpg,image/jpeg,image/gif,image/png',
                        'max_size' => '{field} Maksimal 5 mb',
                    ]
                 
                ],
                'image_slider_3' => [
                    'label' => 'Image Slider 3',
                    'rules' => [
                        'mime_in[image_slider_3,image/jpg,image/jpeg,image/gif,image/png]',
                        'max_size[image_slider_3,5096]',   
                    ],
                    'errors' => [
                        'mime_in' => '{field} harus berupa image/jpg,image/jpeg,image/gif,image/png',
                        'max_size' => '{field} Maksimal 5 mb',
                    ]
                 
                ],
            ];
 
            $rules = array_intersect_key($rules, $this->request->getFiles());
            if (!$rules) {
                return redirect()->back()->with('failed', 'Pilih gambar terlebih dahulu.');
            }
            $validation->setRules($rules);
 
            if (!$validation->withRequest($this->request)->run()) {
                 session()->setFlashdata('error', \Config\Services::validation()->listErrors());
                 return redirect()->to(base_url('admin/home/slider'));
            }
 
            $data = $this->uploadedImages(array_keys($rules));
            if ($data && $this->modelHome->updateSliderHome($data)) {
                session()->setFlashdata('success', 'Data berhasil ditambahkan');
                return redirect()->to(base_url('admin/home/slider'));
            }    
            else {
                session()->setFlashdata('failed', 'Data gagal ditambahkan');
                return redirect()->to(base_url('admin/home/slider'));
            } 
        } catch (\Exception $e) {
            log_message('error', 'Pembaruan admin gagal: {exception}', ['exception' => $e]);
            return redirect()->back()->with('failed', 'Perubahan gagal disimpan. Silakan coba lagi.');
        }
    }

    // galeri home
    public function galeriHome()
    {
        $data = [
            'title' => 'Edit Galeri Home',
            'menu_active' => 'home',
            'sub_menu_active' => 'galeri_home',
            'data_galeri' => $this->modelHome->dataGaleriHome(),
        ];
        return view('backend/home/v_galeri_home',$data);
    }
    public function updateDataGaleriHome(){
        try {
            $validation = \Config\Services::validation();
 
            $rules = [
                'fotorumah_depan' => [
                    'label' => 'Foto Depan Rumah',
                    'rules' => [
                        'mime_in[fotorumah_depan,image/jpg,image/jpeg,image/gif,image/png]',
                        'max_size[fotorumah_depan,5096]',   
                    ],
                    'errors' => [
                        'mime_in' => '{field} harus berupa image/jpg,image/jpeg,image/gif,image/png',
                        'max_size' => '{field} Maksimal 5 mb',
                    ]
                ],                
                'fotorumah_halaman' => [
                    'label' => 'Foto Halaman Rumah',
                    'rules' => [
                        'mime_in[fotorumah_halaman,image/jpg,image/jpeg,image/gif,image/png]',
                        'max_size[fotorumah_halaman,5096]',   
                    ],
                    'errors' => [
                        'mime_in' => '{field} harus berupa image/jpg,image/jpeg,image/gif,image/png',
                        'max_size' => '{field} Maksimal 5 mb',
                    ]
                ],                
                'fotorumah_samping' => [
                    'label' => 'Foto Samping Rumah',
                    'rules' => [
                        'mime_in[fotorumah_samping,image/jpg,image/jpeg,image/gif,image/png]',
                        'max_size[fotorumah_samping,5096]',   
                    ],
                    'errors' => [
                        'mime_in' => '{field} harus berupa image/jpg,image/jpeg,image/gif,image/png',
                        'max_size' => '{field} Maksimal 5 mb',
                    ]
                ],            
                'fotorumah_belakang' => [
                    'label' => 'Foto Belakang Rumah',
                    'rules' => [
                        'mime_in[fotorumah_belakang,image/jpg,image/jpeg,image/gif,image/png]',
                        'max_size[fotorumah_belakang,5096]',   
                    ],
                    'errors' => [
                        'mime_in' => '{field} harus berupa image/jpg,image/jpeg,image/gif,image/png',
                        'max_size' => '{field} Maksimal 5 mb',
                    ]
                ],                
                //perumahan
                'fotoperumahan_depan' => [
                    'label' => 'Tampak Depan Perumahan',
                    'rules' => [
                        'mime_in[fotoperumahan_depan,image/jpg,image/jpeg,image/gif,image/png]',
                        'max_size[fotoperumahan_depan,5096]',   
                    ],
                    'errors' => [
                        'mime_in' => '{field} harus berupa image/jpg,image/jpeg,image/gif,image/png',
                        'max_size' => '{field} Maksimal 5 mb',
                    ]
                ],
                'fotoperumahan_dalam' => [
                    'label' => 'Tampak Dalam Perumahan',
                    'rules' => [
                        'mime_in[fotoperumahan_dalam,image/jpg,image/jpeg,image/gif,image/png]',
                        'max_size[fotoperumahan_dalam,5096]',   
                    ],
                    'errors' => [
                        'mime_in' => '{field} harus berupa image/jpg,image/jpeg,image/gif,image/png',
                        'max_size' => '{field} Maksimal 5 mb',
                    ]
                ],
                'fotoperumahan_belakang' => [
                    'label' => 'Tampak Belakang Perumahan',
                    'rules' => [
                        'mime_in[fotoperumahan_belakang,image/jpg,image/jpeg,image/gif,image/png]',
                        'max_size[fotoperumahan_belakang,5096]',
                    ],
                    'errors' => [
                        'mime_in' => '{field} harus berupa image/jpg,image/jpeg,image/gif,image/png',
                        'max_size' => '{field} Maksimal 5 mb',
                    ]
                ],
                'fotoperumahan_keseluruhan' => [
                    'label' => 'Tampak Keseluruhan Perumahan',
                    'rules' => [
                        'mime_in[fotoperumahan_keseluruhan,image/jpg,image/jpeg,image/gif,image/png]',
                        'max_size[fotoperumahan_keseluruhan,5096]',
                    ],
                    'errors' => [
                        'mime_in' => '{field} harus berupa image/jpg,image/jpeg,image/gif,image/png',
                        'max_size' => '{field} Maksimal 5 mb',
                    ]
                ],
            ];
 
            $rules = array_intersect_key($rules, $this->request->getFiles());
            if (!$rules) {
                return redirect()->back()->with('failed', 'Pilih gambar terlebih dahulu.');
            }
            $validation->setRules($rules);
 
            if (!$validation->withRequest($this->request)->run()) {
                 session()->setFlashdata('error', \Config\Services::validation()->listErrors());
                 return redirect()->to(base_url('admin/home/galeri'));
            }

            //foto rumah
            $data = $this->uploadedImages(array_keys($rules));
            if ($data && $this->modelHome->updateDataGaleriHome($data)) {
                session()->setFlashdata('success', 'Data berhasil ditambahkan');
                return redirect()->to(base_url('admin/home/galeri'));
            }    
            else {
                session()->setFlashdata('failed', 'Data gagal ditambahkan');
                return redirect()->to(base_url('admin/home/galeri'));
            } 
        } catch (\Exception $e) {
            log_message('error', 'Pembaruan admin gagal: {exception}', ['exception' => $e]);
            return redirect()->back()->with('failed', 'Perubahan gagal disimpan. Silakan coba lagi.');
        }
    }

    //tengtang kami
    public function tentangKami()
    {
        $data = [
            'title' => 'Edit Tentang Kami Home',
            'menu_active' => 'home',
            'sub_menu_active' => 'tentang_kami',
            'data_tentang' => $this->modelHome->dataTentangKami(),
        ];
        return view('backend/home/v_tentangKami_home',$data);
    }
    public function updateDataTentangKami(){
        try {
            $validation = \Config\Services::validation();
 
            $rules = [
                'image_1' => [
                    'label' => 'Image Tentang 1',
                    'rules' => [
                        'mime_in[image_1,image/jpg,image/jpeg,image/gif,image/png]',
                        'max_size[image_1,5096]',   
                    ],
                    'errors' => [
                        'mime_in' => '{field} harus berupa image/jpg,image/jpeg,image/gif,image/png',
                        'max_size' => '{field} Maksimal 5 mb',
                    ]
                ],                
                'image_2' => [
                    'label' => 'Image Tentang 2',
                    'rules' => [
                        'mime_in[image_2,image/jpg,image/jpeg,image/gif,image/png]',
                        'max_size[image_2,5096]',   
                    ],
                    'errors' => [
                        'mime_in' => '{field} harus berupa image/jpg,image/jpeg,image/gif,image/png',
                        'max_size' => '{field} Maksimal 5 mb',
                    ]
                ],
            ];
 
            $rules = array_intersect_key($rules, $this->request->getFiles());
            if (!$rules) {
                return redirect()->back()->with('failed', 'Pilih gambar terlebih dahulu.');
            }
            $validation->setRules($rules);
 
            if (!$validation->withRequest($this->request)->run()) {
                 session()->setFlashdata('error', \Config\Services::validation()->listErrors());
                 return redirect()->to(base_url('admin/home/tentang'));
            }
 
            $data = $this->uploadedImages(array_keys($rules));
            if ($data && $this->modelHome->updateDataTentangKami($data)) {
                session()->setFlashdata('success', 'Data berhasil ditambahkan');
                return redirect()->to(base_url('admin/home/tentang'));
            }    
            else {
                session()->setFlashdata('failed', 'Data gagal ditambahkan');
                return redirect()->to(base_url('admin/home/tentang'));
            } 
        } catch (\Exception $e) {
            log_message('error', 'Pembaruan admin gagal: {exception}', ['exception' => $e]);
            return redirect()->back()->with('failed', 'Perubahan gagal disimpan. Silakan coba lagi.');
        }
    }   
}
