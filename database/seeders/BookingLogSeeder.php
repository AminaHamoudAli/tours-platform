<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Booking;
use App\Models\BookingLog;

class BookingLogSeeder extends Seeder
{
    public function run(): void
    {
        $bookings = Booking::all();

        foreach ($bookings as $booking) {
            // إضافة 1-3 سجلات لكل حجز
            $count = rand(1, 3);
            for ($i = 0; $i < $count; $i++) {
                BookingLog::create([
                    'booking_id' => $booking->id,
                    'status' => ['pending', 'confirmed', 'cancelled', 'paid'][array_rand(['pending', 'confirmed', 'cancelled', 'paid'])],
                    'note' => 'Log note ' . ($i + 1),
                ]);
            }
        }
    }
}
