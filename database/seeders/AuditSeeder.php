<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AuditSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('audits')->insert([
            'user_type' => 'App\Models\User',
            'user_id' => 1,
            'event' => 'created',
            'auditable_type' => 'App\Models\Tour',
            'auditable_id' => 1,
            'old_values' => '{}',
            'new_values' => '{"title_ar":"جولة افتراضية"}',
            'url' => '/api/v1/tours/1',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Seeder',
            'tags' => 'test',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
