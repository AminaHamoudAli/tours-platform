<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Payment;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $payments = Payment::all();

        foreach ($users as $user) {
            // إنشاء 2-3 معاملات لكل مستخدم
            for ($i = 0; $i < 3; $i++) {
                Transaction::create([
                    'user_id' => $user->id,
                    'payment_id' => $payments->random()->id ?? null,
                    'amount' => rand(100, 1000),
                    'type' => rand(0, 1) ? 'debit' : 'credit',
                    'status' => rand(0, 1) ? 'pending' : 'completed',
                ]);
            }
        }
    }
}
