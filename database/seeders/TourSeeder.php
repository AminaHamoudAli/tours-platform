<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tour;
use App\Models\Provider;

class TourSeeder extends Seeder
{
    public function run(): void
    {
        $providers = Provider::all();

        if ($providers->isEmpty()) {
            $this->command->info('No providers found. Please seed providers first.');
            return;
        }

        foreach ($providers as $provider) {
            Tour::create([
                'provider_id' => $provider->id,
                'title_ar' => 'جولة افتراضية',
                'title_en' => 'Default Tour',
                'description_ar' => 'وصف افتراضي للجولة باللغة العربية.',
                'description_en' => 'Default description for the tour in English.',
                'price' => 150.00,
                'max_capacity' => 20,
                'start_date' => now()->addDays(7),
                'end_date' => now()->addDays(10),
                'status' => 'published',
            ]);
        }
    }
}
