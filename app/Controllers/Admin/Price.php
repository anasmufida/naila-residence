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
            'menu_active' => 'price',
            'sub_menu_active' => 'price_image',
            'data_price_image' => $this->modelPrice->dataPriceImage()
        ];
        return view('backend/price/v_admin_price_image',$data);
    }   
    public function updateDataImagePrice(){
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
            //      return redirect()->to(base_url('home/price'));
            // }
 
            $image_price_1 = $this->request->getFile('image_price_1');
            $image_price_2 = $this->request->getFile('image_price_2');
            $image_price_3 = $this->request->getFile('image_price_3');
            
            // cek gambar, apakah tetap gambar lama
            if ($image_price_1->getError() == 4) {
                $price_1 = $this->request->getVar('image_price_1Lama');
            } else {
                $price_1 = $image_price_1->getName();
                //pindahkan gambar
                $image_price_1->move('web_naila_residence/images_tes/', $price_1);
    
                //hapus gambar lama digantii gambar baru
                unlink('web_naila_residence/images_tes/' . $this->request->getVar('image_price_1Lama'));
            }

            if ($image_price_2->getError() == 4) {
                $price_2 = $this->request->getVar('image_price_2Lama');
            } else {
                $price_2 = $image_price_2->getName();

                $image_price_2->move('web_naila_residence/images_tes/', $price_2);

                unlink('web_naila_residence/images_tes/' . $this->request->getVar('image_price_2Lama'));
            }             
            
            if ($image_price_3->getError() == 4) {
                $price_3 = $this->request->getVar('image_price_3Lama');
            } else {
                $price_3 = $image_price_3->getName();

                $image_price_3->move('web_naila_residence/images_tes/', $price_3);

                unlink('web_naila_residence/images_tes/' . $this->request->getVar('image_price_3Lama'));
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
    public function PriceCardOne()
    {
        $data = [
            'title' => 'Edit Menu Price',
            'menu_active' => 'price',
            'sub_menu_active' => 'price_image',
        ];
        return view('backend/price/v_admin_price',$data);
    }    
    public function PriceCardTwo()
    {
        $data = [
            'title' => 'Edit Menu Price',
            'menu_active' => 'price',
            'sub_menu_active' => 'price_image',
        ];
        return view('backend/price/v_admin_price',$data);
    }
}
