<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SystemLogsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $logs = [
            [
                'level' => 'info',
                'message' => 'System started successfully.',
                'context' => json_encode(['user' => 'system']),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'level' => 'warning',
                'message' => 'Disk space running low.',
                'context' => json_encode(['disk_free' => '500MB']),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'level' => 'error',
                'message' => 'Failed to send email notification.',
                'context' => json_encode(['user_id' => 1, 'email' => 'test@example.com']),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        DB::table('system_logs')->insert($logs);
    }
}
