<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'site_name', 'value' => 'Tours Platform'],
            ['key' => 'site_email', 'value' => 'info@example.com'],
            ['key' => 'site_phone', 'value' => '+966000000000'],
            ['key' => 'currency', 'value' => 'SAR'],
            ['key' => 'timezone', 'value' => 'Asia/Riyadh'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
