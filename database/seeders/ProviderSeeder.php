<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Provider;
use App\Models\User;

class ProviderSeeder extends Seeder
{
    public function run(): void
    {
        // إنشاء مستخدم مزود افتراضي إذا لم يكن موجود
        $user = User::firstOrCreate(
            ['email' => 'provider@example.com'],
            [
                'name' => 'Default Provider',
                'password' => bcrypt('password123'),
                'type' => 'provider',
                'is_active' => true,
            ]
        );

        // إنشاء مزود مرتبط بالمستخدم
        Provider::create([
            'user_id' => $user->id,
            'company_name' => 'Default Company',
            'phone' => '123456789',
            'address' => 'Default Address',
            'is_approved' => true,
        ]);
    }
}
