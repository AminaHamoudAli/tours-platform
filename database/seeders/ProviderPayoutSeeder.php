<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Provider;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ProviderPayoutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = ['pending', 'completed', 'failed'];

        // جلب كل المزودين
        $providers = Provider::all();

        foreach ($providers as $provider) {
            // لكل مزود، نضيف 1-3 دفعات عشوائية
            $count = rand(1, 3);
            for ($i = 0; $i < $count; $i++) {
                DB::table('provider_payouts')->insert([
                    'provider_id'    => $provider->id,
                    'amount'         => rand(100, 1000), // مبلغ عشوائي بين 100 و 1000
                    'status'         => $statuses[array_rand($statuses)],
                    'transaction_id' => Str::uuid(), // معرف عشوائي
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ]);
            }
        }
    }
}
