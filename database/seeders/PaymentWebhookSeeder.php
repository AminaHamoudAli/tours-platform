<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaymentWebhook;
use App\Models\Payment;

class PaymentWebhookSeeder extends Seeder
{
    public function run(): void
    {
        $payments = Payment::all();

        foreach ($payments as $payment) {
            PaymentWebhook::create([
                'payment_id' => $payment->id,
                'payload' => json_encode([
                    'event' => 'payment_succeeded',
                    'amount' => $payment->amount,
                    'currency' => $payment->currency,
                ]),
                'provider' => $payment->provider,
            ]);
        }
    }
}
