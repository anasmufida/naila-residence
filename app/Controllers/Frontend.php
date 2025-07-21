<?php

namespace App\Controllers;
use App\Models\ModelHome;
use App\Models\ModelCta;
use App\Models\ModelContact;
use App\Models\ModelPrice;
use App\Models\ModelFooter;
use App\Models\ModelBookingTour;
use App\Controllers\BaseController;

class Frontend extends BaseController
{
    protected $modelHome;
    protected $modelCta;
    protected $modelContact;
    protected $modelPrice;
    protected $modelFooter;
    protected $modelBookingTour;
    
    public function __construct() {
        $this->modelHome = new ModelHome();
        $this->modelCta = new ModelCta();
        $this->modelContact = new ModelContact();
        $this->modelPrice = new ModelPrice();
        $this->modelFooter = new ModelFooter();
        $this->modelBookingTour = new ModelBookingTour();
    }
    public function index()
    {
        $data = [
            'page'  => 'v_home',
            'data_slider'  => $this->modelHome->dataSliderHome(),
            'data_galeri'  => $this->modelHome->dataGaleriHome(),
            'data_tentang'  => $this->modelHome->dataTentangKami(),
            'data_cta'  => $this->modelCta->findAll(),
            'data_footer'  => $this->modelFooter->dataFooter(),
            'data_contact'  => $this->modelContact->dataContact()
        ];
        return view('web_naila_residence',$data);
    }    
    public function about()
    {
        $data = [
            'page'  => 'v_about',
            'data_cta'  => $this->modelCta->findAll(),
            'data_footer'  => $this->modelFooter->dataFooter()
        ];
        return view('web_naila_residence' , $data);
    }    
    public function feature()
    {
        $data = [
            'page'  => 'v_feature',
            'data_cta'  => $this->modelCta->findAll(),
            'data_footer'  => $this->modelFooter->dataFooter()
        ];
        return view('web_naila_residence' ,$data);
    }    
    public function threeSixtyView()
    {
        $data = [
            'page'  => 'v_360',
            'data_cta'  => $this->modelCta->findAll(),
            'data_footer'  => $this->modelFooter->dataFooter()
        ];   
        return view('web_naila_residence',$data);
    }    
    public function price()
    {
        $data = [
            'page'  => 'v_price',
            'data_price_image'  => $this->modelPrice->dataPriceImage(),
            'data_card_one'  => $this->modelPrice->dataCardOne(),
            'data_card_two'  => $this->modelPrice->dataCardTwo(),
            'data_footer'  => $this->modelFooter->dataFooter(),
            'data_cta'  => $this->modelCta->findAll()
        ];
        return view('web_naila_residence' ,$data);
    }    
    
    public function KPR()
    {
        $data = [
            'page'  => 'v_kpr',
            'data_cta'  => $this->modelCta->findAll(),
            'data_footer'  => $this->modelFooter->dataFooter()
        ];
        return view('web_naila_residence' , $data);
    }  
    
    public function contact()
    {
        $data = [
            'page'  => 'v_contact',
            'data_contact'  => $this->modelContact->dataContact(),
            'data_cta'  => $this->modelCta->findAll(),
            'data_footer'  => $this->modelFooter->dataFooter()
        ];
        return view('web_naila_residence' , $data);
    }

    public function bookingTour()
    {
        $data = [
            'page' => 'v_booking-tour',
            'data_cta' => $this->modelCta->findAll(),
            'data_footer' => $this->modelFooter->dataFooter()
        ];

        return view('web_naila_residence', $data);
    }

    public function getAvailableSlots()
    {
        $date = $this->request->getGet('date');
        
        if (!$date || strtotime($date) < strtotime(date('Y-m-d'))) {
            return $this->response->setJSON(['error' => 'Tanggal tidak valid']);
        }

        $availableSlots = $this->modelBookingTour->getAvailableTimeSlots($date);
        
        return $this->response->setJSON(['slots' => $availableSlots]);
    }

    public function submitBooking()
    {
        if (!$this->request->isAJAX()) {
            return redirect()->back();
        }

        $data = [
            'customer_name' => $this->request->getPost('customer_name'),
            'customer_phone' => $this->request->getPost('customer_phone'),
            'customer_email' => $this->request->getPost('customer_email'),
            'booking_date' => $this->request->getPost('booking_date'),
            'booking_time_start' => $this->request->getPost('booking_time_start'),
            'booking_time_end' => $this->request->getPost('booking_time_end'),
            'notes' => $this->request->getPost('notes')
        ];

        // Validasi tanggal tidak boleh masa lalu
        if (strtotime($data['booking_date']) < strtotime(date('Y-m-d'))) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Tanggal booking tidak boleh di masa lalu'
            ]);
        }

        // Cek ketersediaan slot waktu
        if (!$this->modelBookingTour->isTimeSlotAvailable(
            $data['booking_date'], 
            $data['booking_time_start'], 
            $data['booking_time_end']
        )) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Slot waktu yang dipilih sudah tidak tersedia'
            ]);
        }

        if ($this->modelBookingTour->save($data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Booking berhasil! Silakan tunggu konfirmasi admin.',
                'booking_id' => $this->modelBookingTour->getInsertID()
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal menyimpan booking',
                'errors' => $this->modelBookingTour->errors()
            ]);
        }
    }

    public function bookingSuccess($id = null)
    {
        if (!$id) {
            return redirect()->to('/calendar-booking');
        }

        $booking = $this->modelBookingTour->find($id);
        if (!$booking) {
            return redirect()->to('/calendar-booking');
        }

        $data = [
            'page' => 'v_booking-success',
            'title' => 'Booking Berhasil - Naila Residence',
            'booking' => $booking,
            'data_cta' => $this->modelCta->findAll(),
            'data_footer' => $this->modelFooter->dataFooter()
        ];

        return view('web_naila_residence', $data);
    }
}
