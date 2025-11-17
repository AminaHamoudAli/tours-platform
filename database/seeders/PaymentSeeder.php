<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Payment;
use App\Models\Booking;
use Illuminate\Support\Str;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        $bookings = Booking::all();

        if ($bookings->isEmpty()) {
            $this->command->info('No bookings found. Please seed bookings first.');
            return;
        }

        foreach ($bookings as $booking) {
            Payment::create([
                'booking_id' => $booking->id,
                'transaction_id' => Str::uuid(),
                'amount' => $booking->total_price,
                'currency' => 'SAR',
                'provider' => ['Tap', 'HyperPay', 'PayTabs'][array_rand(['Tap', 'HyperPay', 'PayTabs'])],
                'status' => ['pending', 'completed', 'failed'][array_rand(['pending', 'completed', 'failed'])],
                'provider_response' => json_encode(['message' => 'Test payment']),
            ]);
        }
    }
}
