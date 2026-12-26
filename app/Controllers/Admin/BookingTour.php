<?php

namespace App\Controllers\Admin;

use App\Models\ModelBookingTour;
use App\Models\ModelAuth;
use App\Controllers\BaseController;

class BookingTour extends BaseController
{
    protected $modelBookingTour;
    
    public function __construct() {
        $this->modelBookingTour = new ModelBookingTour();
    }

    public function index()
    {
        $data = [
            'title' => 'Manajemen Booking Tour',
            'data_admin' => (new ModelAuth())->dataAdmin(),
            'bookings' => $this->modelBookingTour->orderBy('created_at', 'DESC')->findAll()
        ];

        return view('backend/v_admin_dashboard', $data);
    }

    public function updateStatus()
    {
        $id = $this->request->getPost('id');
        $status = $this->request->getPost('status');
        
        if (!is_string($id) || !ctype_digit($id) || !in_array($status, ['approved', 'rejected'], true)) {
            return $this->response->setJSON(['success' => false, 'message' => 'ID atau status tidak valid']);
        }

        $booking = $this->modelBookingTour->find($id);
        if (!$booking) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Booking tidak ditemukan'
            ]);
        }

        if ($this->modelBookingTour->where('id', $id)->where('status', 'pending')
                ->set('status', $status)->update() && db_connect()->affectedRows() === 1) {
            // Jika status disetujui, kirim notifikasi WhatsApp
            if ($status === 'approved') {
                $this->sendWhatsAppNotification($booking);
            }
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Status booking berhasil diupdate'
            ]);
        }
        
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Gagal mengupdate status'
        ]);
    }

    private function sendWhatsAppNotification($booking)
    {
        $token = '9fgAgcecHSytSU3qkRmi'; 
        $target = $booking['customer_phone'];
        
        $message = "Halo {$booking['customer_name']},\n\n";
        $message .= "🎉 *Selamat!* Booking tour Anda di *Naila Residence* telah *DISETUJUI*!\n\n";
        $message .= "Berikut detail jadwal tour Anda:\n";
        $message .= "📅 Tanggal: " . date('d/m/Y', strtotime($booking['booking_date'])) . "\n";
        $message .= "🕐 Waktu: {$booking['booking_time_start']} - {$booking['booking_time_end']}\n\n";
        $message .= "Kami sangat menantikan kehadiran Anda! Silakan datang tepat waktu untuk menikmati pengalaman tour terbaik bersama kami.\n\n";
        $message .= "📍 Lokasi: *Naila Residence*\n";
        $message .= "📌 Google Maps: https://maps.app.goo.gl/LHvxzPv6DK8PzGob8\n\n";
        $message .= "Jika Anda memiliki pertanyaan atau butuh bantuan, jangan ragu menghubungi kami.\n\n";
        $message .= "Terima kasih telah memilih *Naila Residence* sebagai calon hunian impian Anda! ✨";


        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.fonnte.com/send',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => array(
                'target' => $target,
                'message' => $message,
                'countryCode' => '62'
            ),
            CURLOPT_HTTPHEADER => array(
                'Authorization: ' . $token
            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);
        
        return $response;
    }
}