<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Refund;
use App\Models\Payment;

class RefundSeeder extends Seeder
{
    public function run(): void
    {
        $payments = Payment::all();

        foreach ($payments as $payment) {
            // إنشاء 1-2 refund لكل دفع
            $count = rand(1, 2);
            for ($i = 0; $i < $count; $i++) {
                Refund::create([
                    'payment_id' => $payment->id,
                    'amount' => rand(50, $payment->amount),
                    'status' => rand(0,1) ? 'pending' : 'processed',
                ]);
            }
        }
    }
}
