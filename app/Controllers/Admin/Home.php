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
            'menu_active' => 'home',
            'data_slider' => $this->modelHome->dataSliderHome(),
        ];
        return view('backend/home/v_slider_home',$data);
    }
    public function updateDataSlider(){
        try {
            // $validation = \Config\Services::validation();
 
            // $rules = [
            //     'image_slider_1' => [
            //         'label' => 'Image Slider 1',
            //         'rules' => 'required',
            //         'errors' => [
            //             'required' => '{field} harus diisi dulu',
            //         ]
            //     ],
            // ];
 
            // $validation->setRules($rules);
 
            // if (!$validation->withRequest($this->request)->run()) {
            //      session()->setFlashdata('error', \Config\Services::validation()->listErrors());
            //      return redirect()->to(base_url('admin/home/slider'));
            // }
 
            $image_slider_1 = $this->request->getFile('image_slider_1');
            $image_slider_2 = $this->request->getFile('image_slider_2');
            $image_slider_3 = $this->request->getFile('image_slider_3');
            
            // cek gambar, apakah tetap gambar lama
            if ($image_slider_1->getError() == 4) {
                $slider_1 = $this->request->getVar('image_slider_1Lama');
            } else {
                $slider_1 = $image_slider_1->getName();
                //pindahkan gambar
                $image_slider_1->move('web_naila_residence/images_tes/', $slider_1);
    
                //hapus gambar lama digantii gambar baru
                unlink('web_naila_residence/images_tes/' . $this->request->getVar('image_slider_1Lama'));
            }

            if ($image_slider_2->getError() == 4) {
                $slider_2 = $this->request->getVar('image_slider_2Lama');
            } else {
                $slider_2 = $image_slider_2->getName();

                $image_slider_2->move('web_naila_residence/images_tes/', $slider_2);

                unlink('web_naila_residence/images_tes/' . $this->request->getVar('image_slider_2Lama'));
            }            
            if ($image_slider_3->getError() == 4) {
                $slider_3 = $this->request->getVar('image_slider_3Lama');
            } else {
                $slider_3 = $image_slider_3->getName();

                $image_slider_3->move('web_naila_residence/images_tes/', $slider_3);

                unlink('web_naila_residence/images_tes/' . $this->request->getVar('image_slider_3Lama'));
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
            'menu_active' => 'galeri_home',
            'data_galeri' => $this->modelHome->dataGaleriHome(),
        ];
        return view('backend/home/v_galeri_home',$data);
    }
    public function updateDataGaleriHome(){
        try {
            $validation = \Config\Services::validation();
 
            $rules = [
                'image_slider_1' => [
                    'label' => 'Image Slider 1',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],
            ];
 
            $validation->setRules($rules);
 
            if (!$validation->withRequest($this->request)->run()) {
                 session()->setFlashdata('error', \Config\Services::validation()->listErrors());
                 return redirect()->to(base_url('home/slider'));
            }
 
            $image_slider_1 = $this->request->getFile('image_slider_1');
            $image_slider_2 = $this->request->getFile('image_slider_2');
            $image_slider_3 = $this->request->getFile('image_slider_3');
            // cek gambar, apakah tetap gambar lama
            if ($fileSampul->getError() == 4) {
                $namaSampul = $this->request->getVar('sampulLama');
            } else {
                $namaSampul = $fileSampul->getName();
                //pindahkan gambar
                $fileSampul->move('img', $namaSampul);
    
                //hapus gambar lama digantii gambar baru
                unlink('img/' . $this->request->getVar('sampulLama'));
            }

            $data = [
                'image_slider_1' => $image_slider_1,
                'image_slider_2' => $image_slider_2,
                'image_slider_3' => $image_slider_3,
            ];
            $this->modelHome->updateSliderHome($data);
            if ($data) {
                session()->setFlashdata('success', 'Data berhasil ditambahkan');
                return redirect()->to(base_url('home/slider'));
            }    
            else if (!$data) {
                session()->setFlashdata('failed', 'Data gagal ditambahkan');
                return redirect()->to(base_url('home/slider'));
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
            'menu_active' => 'tentang_kami',
            'data_tentang' => $this->modelHome->dataTentangKami(),
        ];
        return view('backend/home/v_tentangKami_home',$data);
    }
    public function updateDataTentangKami(){
        try {
            // $validation = \Config\Services::validation();
 
            // $rules = [
            //     'image_slider_1' => [
            //         'label' => 'Image Slider 1',
            //         'rules' => 'required',
            //         'errors' => [
            //             'required' => '{field} harus diisi dulu',
            //         ]
            //     ],
            // ];
 
            // $validation->setRules($rules);
 
            // if (!$validation->withRequest($this->request)->run()) {
            //      session()->setFlashdata('error', \Config\Services::validation()->listErrors());
            //      return redirect()->to(base_url('home/tentang'));
            // }
 
            $image_tentang_1 = $this->request->getFile('image_1');
            $image_tentang_2 = $this->request->getFile('image_2');
            
            // cek gambar, apakah tetap gambar lama
            if ($image_tentang_1->getError() == 4) {
                $tentang_1 = $this->request->getVar('image_tentang_1Lama');
            } else {
                $tentang_1 = $image_tentang_1->getName();
                //pindahkan gambar
                $image_tentang_1->move('web_naila_residence/images_tes/', $tentang_1);
    
                //hapus gambar lama digantii gambar baru
                unlink('web_naila_residence/images_tes/' . $this->request->getVar('image_tentang_1Lama'));
            }

            if ($image_tentang_2->getError() == 4) {
                $tentang_2 = $this->request->getVar('image_tentang_2Lama');
            } else {
                $tentang_2 = $image_tentang_2->getName();

                $image_tentang_2->move('web_naila_residence/images_tes/', $tentang_2);

                unlink('web_naila_residence/images_tes/' . $this->request->getVar('image_tentang_2Lama'));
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
