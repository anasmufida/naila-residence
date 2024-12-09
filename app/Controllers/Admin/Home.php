<?php

namespace App\Controllers\Admin;

use App\Models\ModelHome;
use App\Controllers\BaseController;

class Home extends BaseController
{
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
 
            $validation->setRules($rules);
 
            if (!$validation->withRequest($this->request)->run()) {
                 session()->setFlashdata('error', \Config\Services::validation()->listErrors());
                 return redirect()->to(base_url('admin/home/slider'));
            }
 
            $image_slider_1 = $this->request->getFile('image_slider_1');
            $image_slider_2 = $this->request->getFile('image_slider_2');
            $image_slider_3 = $this->request->getFile('image_slider_3');
            
            // cek gambar, apakah tetap gambar lama
            if ($image_slider_1->getError() == 4) {
                $slider_1 = $this->request->getVar('image_slider_1Lama');
            } else {
                $slider_1 = $image_slider_1->getName();
                //pindahkan gambar
                $image_slider_1->move('web_naila_residence/images/', $slider_1);
    
                //hapus gambar lama digantii gambar baru
                unlink('web_naila_residence/images/' . $this->request->getVar('image_slider_1Lama'));
            }

            if ($image_slider_2->getError() == 4) {
                $slider_2 = $this->request->getVar('image_slider_2Lama');
            } else {
                $slider_2 = $image_slider_2->getName();

                $image_slider_2->move('web_naila_residence/images/', $slider_2);

                unlink('web_naila_residence/images/' . $this->request->getVar('image_slider_2Lama'));
            }            
            if ($image_slider_3->getError() == 4) {
                $slider_3 = $this->request->getVar('image_slider_3Lama');
            } else {
                $slider_3 = $image_slider_3->getName();

                $image_slider_3->move('web_naila_residence/images/', $slider_3);

                unlink('web_naila_residence/images/' . $this->request->getVar('image_slider_3Lama'));
            }

            $data = [
                'image_slider_1' => $slider_1,
                'image_slider_2' => $slider_2,
                'image_slider_3' => $slider_3,
            ];
            $this->modelHome->updateSliderHome($data);
            if ($data) {
                session()->setFlashdata('success', 'Data berhasil ditambahkan');
                return redirect()->to(base_url('admin/home/slider'));
            }    
            else if (!$data) {
                session()->setFlashdata('failed', 'Data gagal ditambahkan');
                return redirect()->to(base_url('admin/home/slider'));
            } 
        } catch (\Exception $e) {
            exit($e->getMessage());
        }
    }

    // galeri home
    public function galeriHome()
    {
        $data = [
            'title' => 'Edit Gelari Home',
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
                        'mime_in[fotoperumahan_belakang , image/jpg,image/jpeg,image/gif,image/png]',
                        'max_size[fotoperumahan_belakang , 5096]',   
                    ],
                    'errors' => [
                        'mime_in' => '{field} harus berupa image/jpg,image/jpeg,image/gif,image/png',
                        'max_size' => '{field} Maksimal 5 mb',
                    ]
                ],
                'fotoperumahan_keseluruhan' => [
                    'label' => 'Tampak Keseluruhan Perumahan',
                    'rules' => [
                        'mime_in[fotoperumahan_keseluruhan , image/jpg,image/jpeg,image/gif,image/png]',
                        'max_size[fotoperumahan_keseluruhan , 5096]',   
                    ],
                    'errors' => [
                        'mime_in' => '{field} harus berupa image/jpg,image/jpeg,image/gif,image/png',
                        'max_size' => '{field} Maksimal 5 mb',
                    ]
                ],
            ];
 
            $validation->setRules($rules);
 
            if (!$validation->withRequest($this->request)->run()) {
                 session()->setFlashdata('error', \Config\Services::validation()->listErrors());
                 return redirect()->to(base_url('admin/home/galeri'));
            }

            //foto rumah
            $fotorumah_depan = $this->request->getFile('fotorumah_depan');
            $fotorumah_halaman = $this->request->getFile('fotorumah_halaman');
            $fotorumah_samping = $this->request->getFile('fotorumah_samping');
            $fotorumah_belakang = $this->request->getFile('fotorumah_belakang');
            //foto perumahan
            $fotoperumahan_depan = $this->request->getFile('fotoperumahan_depan');
            $fotoperumahan_dalam = $this->request->getFile('fotoperumahan_dalam');
            $fotoperumahan_belakang = $this->request->getFile('fotoperumahan_belakang');
            $fotoperumahan_keseluruhan = $this->request->getFile('fotoperumahan_keseluruhan');

           // cek gambar, apakah tetap gambar lama
            if ($fotorumah_depan->getError() == 4) {
                $rumah_depan = $this->request->getVar('rumah_depan_Lama');
            } else {
                $rumah_depan = $fotorumah_depan->getName();
                //pindahkan gambar
                $fotorumah_depan->move('web_naila_residence/images/', $rumah_depan);

                //hapus gambar lama digantii gambar baru
                unlink('web_naila_residence/images/' . $this->request->getVar('rumah_depan_Lama'));
            }

            if ($fotorumah_halaman->getError() == 4) {
                $rumah_halaman = $this->request->getVar('rumah_halaman_Lama');
            } else {
                $rumah_halaman = $fotorumah_halaman->getName();

                $fotorumah_halaman->move('web_naila_residence/images/', $rumah_halaman);

                unlink('web_naila_residence/images/' . $this->request->getVar('rumah_halaman_Lama'));
            }  

            if ($fotorumah_samping->getError() == 4) {
                $rumah_samping = $this->request->getVar('rumah_samping_Lama');
            } else {
                $rumah_samping = $fotorumah_samping->getName();

                $fotorumah_samping->move('web_naila_residence/images/', $rumah_samping);

                unlink('web_naila_residence/images/' . $this->request->getVar('rumah_samping_Lama'));
            } 

            if ($fotorumah_belakang->getError() == 4) {
                $rumah_belakang = $this->request->getVar('rumah_belakang_Lama');
            } else {
                $rumah_belakang = $fotorumah_belakang->getName();

                $fotorumah_belakang->move('web_naila_residence/images/', $rumah_belakang);

                unlink('web_naila_residence/images/' . $this->request->getVar('rumah_belakang_Lama'));
            }

            // foto perumahan
            if ($fotoperumahan_depan->getError() == 4) {
                $perumahan_depan = $this->request->getVar('perumahan_depan_Lama');
            } else {
                $perumahan_depan = $fotoperumahan_depan->getName();

                $fotoperumahan_depan->move('web_naila_residence/images/', $perumahan_depan);

                unlink('web_naila_residence/images/' . $this->request->getVar('perumahan_depan_Lama'));
            }            
            
            if ($fotoperumahan_dalam->getError() == 4) {
                $perumahan_dalam = $this->request->getVar('perumahan_dalam_Lama');
            } else {
                $perumahan_dalam = $fotoperumahan_dalam->getName();

                $fotoperumahan_dalam->move('web_naila_residence/images/', $perumahan_dalam);

                unlink('web_naila_residence/images/' . $this->request->getVar('perumahan_dalam_Lama'));
            }            
            
            if ($fotoperumahan_belakang->getError() == 4) {
                $perumahan_belakang = $this->request->getVar('perumahan_belakang_Lama');
            } else {
                $perumahan_belakang = $fotoperumahan_belakang->getName();

                $fotoperumahan_belakang->move('web_naila_residence/images/', $perumahan_belakang);

                unlink('web_naila_residence/images/' . $this->request->getVar('perumahan_belakang_Lama'));
            }            
            
            if ($fotoperumahan_keseluruhan->getError() == 4) {
                $perumahan_keselurahan = $this->request->getVar('perumahan_keseluruhan_Lama');
            } else {
                $perumahan_keselurahan = $fotoperumahan_keseluruhan->getName();

                $fotoperumahan_keseluruhan->move('web_naila_residence/images/', $perumahan_keselurahan);

                unlink('web_naila_residence/images/' . $this->request->getVar('perumahan_keseluruhan_Lama'));
            }

            $data = [
                'fotorumah_depan' => $rumah_depan,
                'fotorumah_halaman' => $rumah_halaman,
                'fotorumah_samping' => $rumah_samping,
                'fotorumah_belakang' => $rumah_belakang,
                'fotoperumahan_depan' => $perumahan_depan,
                'fotoperumahan_dalam' => $perumahan_dalam,
                'fotoperumahan_keseluruhan' => $perumahan_keselurahan,
            ];
            $this->modelHome->updateDataGaleriHome($data);
            if ($data) {
                session()->setFlashdata('success', 'Data berhasil ditambahkan');
                return redirect()->to(base_url('admin/home/galeri'));
            }    
            else if (!$data) {
                session()->setFlashdata('failed', 'Data gagal ditambahkan');
                return redirect()->to(base_url('admin/home/galeri'));
            } 
        } catch (\Exception $e) {
            exit($e->getMessage());
        }
    }

    //tengtang kami
    public function tentangKami()
    {
        $data = [
            'title' => 'Edit Tengtang Kami Home',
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
 
            $validation->setRules($rules);
 
            if (!$validation->withRequest($this->request)->run()) {
                 session()->setFlashdata('error', \Config\Services::validation()->listErrors());
                 return redirect()->to(base_url('admin/home/tentang'));
            }
 
            $image_tentang_1 = $this->request->getFile('image_1');
            $image_tentang_2 = $this->request->getFile('image_2');
            
            // cek gambar, apakah tetap gambar lama
            if ($image_tentang_1->getError() == 4) {
                $tentang_1 = $this->request->getVar('image_tentang_1Lama');
            } else {
                $tentang_1 = $image_tentang_1->getName();
                //pindahkan gambar
                $image_tentang_1->move('web_naila_residence/images/', $tentang_1);
    
                //hapus gambar lama digantii gambar baru
                unlink('web_naila_residence/images/' . $this->request->getVar('image_tentang_1Lama'));
            }

            if ($image_tentang_2->getError() == 4) {
                $tentang_2 = $this->request->getVar('image_tentang_2Lama');
            } else {
                $tentang_2 = $image_tentang_2->getName();

                $image_tentang_2->move('web_naila_residence/images/', $tentang_2);

                unlink('web_naila_residence/images/' . $this->request->getVar('image_tentang_2Lama'));
            } 

            $data = [
                'image_1' => $tentang_1,
                'image_2' => $tentang_2,
            ];
            $this->modelHome->updateDataTentangKami($data);
            if ($data) {
                session()->setFlashdata('success', 'Data berhasil ditambahkan');
                return redirect()->to(base_url('admin/home/tentang'));
            }    
            else if (!$data) {
                session()->setFlashdata('failed', 'Data gagal ditambahkan');
                return redirect()->to(base_url('admin/home/tentang'));
            } 
        } catch (\Exception $e) {
            exit($e->getMessage());
        }
    }   
}
