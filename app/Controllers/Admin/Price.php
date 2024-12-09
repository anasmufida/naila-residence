<?php

namespace App\Controllers\Admin;

use App\Models\ModelPrice;
use App\Controllers\BaseController;

class Price extends BaseController
{
    protected $modelPrice;
    public function __construct() {
        $this->modelPrice = new ModelPrice();
    }
    public function index()
    {
        $data = [
            'title' => 'Edit Menu Price',
            'data_price_image' => $this->modelPrice->dataPriceImage()
        ];
        return view('backend/price/v_admin_price_image',$data);
    }   
    public function updateDataImagePrice(){
        try {
            $validation = \Config\Services::validation();
 
            $rules = [
                'image_price_1' => [
                    'label' => 'Image Price 1',
                    'rules' => [
                        'mime_in[image_price_1,image/jpg,image/jpeg,image/gif,image/png]',
                        'max_size[image_price_1,5096]',   
                    ],
                    'errors' => [
                        'mime_in' => '{field} harus berupa image/jpg,image/jpeg,image/gif,image/png',
                        'max_size' => '{field} Maksimal 5 mb',
                    ]
                 
                ],                
                'image_price_2' => [
                    'label' => 'Image Price 2',
                    'rules' => [
                        'mime_in[image_price_2,image/jpg,image/jpeg,image/gif,image/png]',
                        'max_size[image_price_2,5096]',   
                    ],
                    'errors' => [
                        'mime_in' => '{field} harus berupa image/jpg,image/jpeg,image/gif,image/png',
                        'max_size' => '{field} Maksimal 5 mb',
                    ]
                 
                ],                
                'image_price_3' => [
                    'label' => 'Image Price 3',
                    'rules' => [
                        'mime_in[image_price_3,image/jpg,image/jpeg,image/gif,image/png]',
                        'max_size[image_price_3,5096]',   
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
                 return redirect()->to(base_url('admin/price/image'));
            }
 
            $image_price_1 = $this->request->getFile('image_price_1');
            $image_price_2 = $this->request->getFile('image_price_2');
            $image_price_3 = $this->request->getFile('image_price_3');
            
            // cek gambar, apakah tetap gambar lama
            if ($image_price_1->getError() == 4) {
                $price_1 = $this->request->getVar('image_price_1Lama');
            } else {
                $price_1 = $image_price_1->getName();
                //pindahkan gambar
                $image_price_1->move('web_naila_residence/images/', $price_1);
    
                //hapus gambar lama digantii gambar baru
                unlink('web_naila_residence/images/' . $this->request->getVar('image_price_1Lama'));
            }

            if ($image_price_2->getError() == 4) {
                $price_2 = $this->request->getVar('image_price_2Lama');
            } else {
                $price_2 = $image_price_2->getName();

                $image_price_2->move('web_naila_residence/images/', $price_2);

                unlink('web_naila_residence/images/' . $this->request->getVar('image_price_2Lama'));
            }             
            
            if ($image_price_3->getError() == 4) {
                $price_3 = $this->request->getVar('image_price_3Lama');
            } else {
                $price_3 = $image_price_3->getName();

                $image_price_3->move('web_naila_residence/images/', $price_3);

                unlink('web_naila_residence/images/' . $this->request->getVar('image_price_3Lama'));
            } 

            $data = [
                'image_price_1' => $price_1,
                'image_price_2' => $price_2,
                'image_price_3' => $price_3
            ];
            $this->modelPrice->updatePriceImage($data);
            if ($data) {
                session()->setFlashdata('success', 'Data berhasil ditambahkan');
                return redirect()->to(base_url('admin/price/image'));
            }    
            else if (!$data) {
                session()->setFlashdata('failed', 'Data gagal ditambahkan');
                return redirect()->to(base_url('admin/price/image'));
            } 
        } catch (\Exception $e) {
            exit($e->getMessage());
        }
    }
    
    //card 1
    public function PriceCardOne()
    {
        $data = [
            'title' => 'Edit Menu Price',
            'menu_active' => 'price',
            'sub_menu_active' => 'price_card_one',
            'data_card_one' => $this->modelPrice->dataCardOne(),
        ];
        return view('backend/price/v_admin_cardOne',$data);
    } 

    public function updatePriceCardOne(){
        try {
            $validation = \Config\Services::validation();
 
            $rules = [
                'judul_card' => [
                    'label' => 'Judul Card',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],                  
                'harga_cash' => [
                    'label' => 'Harga Cash',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],                
                'harga_kredit' => [
                    'label' => 'Harga Kredit',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],                
                'rumah_tersedia' => [
                    'label' => 'Rumah Tersedia',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],                
                'luas_tanah' => [
                    'label' => 'Luas Tanah',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],                
                'luas_bangunan' => [
                    'label' => 'Luas Bangunan',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],                
                'no_telp' => [
                    'label' => 'No. Telp',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],                
                'deskripsi' => [
                    'label' => 'Deskripsi',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],
            ];
 
            $validation->setRules($rules);
 
            if (!$validation->withRequest($this->request)->run()) {
                 session()->setFlashdata('error', \Config\Services::validation()->listErrors());
                 return redirect()->to(base_url('admin/price/cardOne'));
            }

            $judul_card = $this->request->getPost('judul_card');
            $harga_cash = str_replace(".","", $this->request->getPost('harga_cash'));
            $harga_kredit = str_replace(".","", $this->request->getPost('harga_kredit'));
            $rumah_tersedia = $this->request->getPost('rumah_tersedia');
            $luas_tanah = $this->request->getPost('luas_tanah');
            $luas_bangunan = $this->request->getPost('luas_bangunan');
            $no_telp = $this->request->getPost('no_telp');
            $deskripsi = $this->request->getPost('deskripsi');

            $data = [
                'judul_card' => $judul_card,
                'harga_cash' => $harga_cash,
                'harga_kredit' => $harga_kredit,
                'rumah_tersedia' => $rumah_tersedia,
                'luas_tanah' => $luas_tanah,
                'luas_bangunan' => $luas_bangunan,
                'no_telp' => $no_telp,
                'deskripsi' => $deskripsi,
            ];
            $this->modelPrice->updateDataCardOne($data);
            if ($data) {
                session()->setFlashdata('success', 'Data berhasil ditambahkan');
                return redirect()->to(base_url('admin/price/cardOne'));
            }    
            else if (!$data) {
                session()->setFlashdata('failed', 'Data gagal ditambahkan');
                return redirect()->to(base_url('admin/price/cardOne'));
            } 
        } catch (\Exception $e) {
            exit($e->getMessage());
        }
    }
    
    //card 2
    public function PriceCardTwo()
    {
        $data = [
            'title' => 'Edit Menu Price',
            'menu_active' => 'price',
            'sub_menu_active' => 'price_card_two',
            'data_card_two' => $this->modelPrice->dataCardTwo()
        ];
        return view('backend/price/v_admin_cardTwo',$data);
    }

    public function updatePriceCardTwo(){
        try {
            $validation = \Config\Services::validation();
 
            $rules = [
                'judul_card' => [
                    'label' => 'Judul Card',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],                  
                'harga_cash' => [
                    'label' => 'Harga Cash',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],                
                'harga_kredit' => [
                    'label' => 'Harga Kredit',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],                
                'rumah_tersedia' => [
                    'label' => 'Rumah Tersedia',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],                
                'luas_tanah' => [
                    'label' => 'Luas Tanah',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],                
                'luas_bangunan' => [
                    'label' => 'Luas Bangunan',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],                
                'no_telp' => [
                    'label' => 'No. Telp',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],                
                'deskripsi' => [
                    'label' => 'Deskripsi',
                    'rules' => 'required',
                    'errors' => [
                        'required' => '{field} harus diisi dulu',
                    ]
                ],
            ];
 
            $validation->setRules($rules);
 
            if (!$validation->withRequest($this->request)->run()) {
                 session()->setFlashdata('error', \Config\Services::validation()->listErrors());
                 return redirect()->to(base_url('admin/price/cardTwo'));
            }

            $judul_card = $this->request->getPost('judul_card');
            $harga_cash = str_replace(".","", $this->request->getPost('harga_cash'));
            $harga_kredit =  str_replace(".","", $this->request->getPost('harga_kredit'));
            $rumah_tersedia = $this->request->getPost('rumah_tersedia');
            $luas_tanah = $this->request->getPost('luas_tanah');
            $luas_bangunan = $this->request->getPost('luas_bangunan');
            $no_telp = $this->request->getPost('no_telp');
            $deskripsi = $this->request->getPost('deskripsi');

            $data = [
                'judul_card' => $judul_card,
                'harga_cash' => $harga_cash,
                'harga_kredit' => $harga_kredit,
                'rumah_tersedia' => $rumah_tersedia,
                'luas_tanah' => $luas_tanah,
                'luas_bangunan' => $luas_bangunan,
                'no_telp' => $no_telp,
                'deskripsi' => $deskripsi,
            ];
            $this->modelPrice->updateDataCardTwo($data);
            if ($data) {
                session()->setFlashdata('success', 'Data berhasil ditambahkan');
                return redirect()->to(base_url('admin/price/cardTwo'));
            }    
            else if (!$data) {
                session()->setFlashdata('failed', 'Data gagal ditambahkan');
                return redirect()->to(base_url('admin/price/cardTwo'));
            } 
        } catch (\Exception $e) {
            exit($e->getMessage());
        }
    }
}
