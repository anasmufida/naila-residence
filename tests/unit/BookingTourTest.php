<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

final class BookingTourTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testBookingDetailsRequireOriginalSession(): void
    {
        $this->withSession([])->get('booking-success/1')
            ->assertRedirectTo(base_url('booking-tour'));
    }

    public function testDateOutsideCalendarIsRejected(): void
    {
        $date = date('Y-m-d', strtotime('+31 days'));
        $this->get('get-available-slots?date=' . $date)
            ->assertJSONFragment(['error' => 'Tanggal tidak valid']);
    }

    public function testInvalidTimeRangeIsRejected(): void
    {
        $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->post('submit-booking', [
                'booking_date' => date('Y-m-d', strtotime('+1 day')),
                'booking_time_start' => '10:00',
                'booking_time_end' => '08:00',
            ])->assertJSONFragment(['success' => false, 'message' => 'Pilih jam tour yang masih tersedia.']);
    }
}
