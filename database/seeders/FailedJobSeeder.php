<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FailedJobSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('failed_jobs')->insert([
            'uuid' => Str::uuid(),
            'connection' => 'database',
            'queue' => 'default',
            'payload' => json_encode(['job' => 'TestJob', 'data' => []]),
            'exception' => 'Test exception for seeding',
        ]);
    }
}
