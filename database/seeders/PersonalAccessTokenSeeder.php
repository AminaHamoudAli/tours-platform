<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\User;

class PersonalAccessTokenSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first(); // اختر أول مستخدم في قاعدة البيانات

        if ($user) {
            DB::table('personal_access_tokens')->insert([
                'tokenable_type' => 'App\Models\User',
                'tokenable_id' => $user->id,
                'name' => 'Default Token',
                'token' => hash('sha256', Str::random(40)),
                'abilities' => json_encode(['*']),
                'last_used_at' => null,
                'expires_at' => now()->addYear(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
