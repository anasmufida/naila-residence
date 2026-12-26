<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelBookingTour extends Model
{
    public const SLOTS = [
        ['start' => '08:00', 'end' => '10:00'],
        ['start' => '10:00', 'end' => '12:00'],
        ['start' => '14:00', 'end' => '16:00'],
        ['start' => '16:00', 'end' => '17:00']
    ];

    protected $table = 'booking_tour';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'customer_name',
        'customer_phone', 
        'customer_email',
        'booking_date',
        'booking_time_start',
        'booking_time_end',
        'notes',
        'status'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validasi rules
    protected $validationRules = [
        'customer_name' => 'required|min_length[3]|max_length[100]',
        'customer_phone' => 'required|regex_match[/^628[0-9]{8,12}$/]',
        'customer_email' => 'permit_empty|valid_email',
        'booking_date' => 'required|valid_date',
        'booking_time_start' => 'required',
        'booking_time_end' => 'required'
    ];

    protected $validationMessages = [
        'customer_phone' => [
            'regex_match' => 'Nomor telepon harus dimulai dengan 628 dan berisi 11-15 digit'
        ]
    ];

    // Cek apakah slot waktu tersedia
    public function isTimeSlotAvailable($date, $timeStart, $timeEnd, $excludeId = null)
    {
        $builder = $this->where('booking_date', $date)
                        ->where('status !=', 'rejected')
                        ->groupStart()
                            ->where('booking_time_start <', $timeEnd)
                            ->where('booking_time_end >', $timeStart)
                        ->groupEnd();
        
        if ($excludeId) {
            $builder->where('id !=', $excludeId);
        }
        
        return $builder->countAllResults() == 0;
    }

    // Get available time slots untuk tanggal tertentu
    public function getAvailableTimeSlots($date)
    {
        $availableSlots = [];
        foreach (self::SLOTS as $slot) {
            if ($date . ' ' . $slot['start'] <= date('Y-m-d H:i')) {
                continue;
            }
            if ($this->isTimeSlotAvailable($date, $slot['start'], $slot['end'])) {
                $availableSlots[] = $slot;
            }
        }

        return $availableSlots;
    }
}