<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PasswordResetTokenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('password_reset_tokens')->insert([
            [
                'email' => 'user1@example.com',
                'token' => Str::random(60),
                'created_at' => Carbon::now(),
            ],
            [
                'email' => 'user2@example.com',
                'token' => Str::random(60),
                'created_at' => Carbon::now(),
            ],
        ]);
    }
}
