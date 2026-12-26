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
            'slots' => ModelBookingTour::SLOTS,
            'data_cta' => $this->modelCta->findAll(),
            'data_footer' => $this->modelFooter->dataFooter()
        ];

        return view('web_naila_residence', $data);
    }

    private function validTourDate($date): bool
    {
        return is_string($date)
            && preg_match('/^\d{4}-\d{2}-\d{2}$/D', $date)
            && date('Y-m-d', strtotime($date) ?: 0) === $date
            && $date >= date('Y-m-d')
            && $date <= date('Y-m-d', strtotime('+30 days'));
    }

    public function getAvailableSlots()
    {
        $date = $this->request->getGet('date');
        
        if (!$this->validTourDate($date)) {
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

        if (!$this->validTourDate($data['booking_date'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Pilih tanggal hari ini hingga 30 hari ke depan.'
            ]);
        }

        $slot = ['start' => $data['booking_time_start'], 'end' => $data['booking_time_end']];
        if (!in_array($slot, ModelBookingTour::SLOTS, true)
            || $data['booking_date'] . ' ' . $slot['start'] <= date('Y-m-d H:i')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Pilih jam tour yang masih tersedia.']);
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
            $id = (int) $this->modelBookingTour->getInsertID();
            session()->set('tour_bookings', array_merge(session('tour_bookings') ?? [], [$id]));
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Booking berhasil! Silakan tunggu konfirmasi admin.',
                'booking_id' => $id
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
        if (!in_array((int) $id, session('tour_bookings') ?? [], true)) {
            return redirect()->to(base_url('booking-tour'));
        }

        $booking = $this->modelBookingTour->find($id);
        if (!$booking) {
            return redirect()->to(base_url('booking-tour'));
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
