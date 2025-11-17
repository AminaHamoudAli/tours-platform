<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // $this->call(RolesAndPermissionsSeeder::class);
        $this->call([ UserSeeder::class,
]);
        $this->call([ PasswordResetTokenSeeder::class,
]);
        $this->call([ FailedJobSeeder::class,
]);
        $this->call([ PersonalAccessTokenSeeder::class,
]);
        $this->call([ AuditSeeder::class,
]);
        $this->call([ RolesAndPermissionsSeeder::class,
]);
        $this->call([ ProviderSeeder::class,
]);
        $this->call([ TourSeeder::class,
]);
        $this->call([ BookingSeeder::class,
]);
        $this->call([ PaymentSeeder::class,
]);
        $this->call([ TourImageSeeder::class,
]);
        $this->call([ TourReviewSeeder::class,
]);
        $this->call([ NotificationSeeder::class,
]);
        $this->call([ MediaFileSeeder::class,
]);
        $this->call([ PaymentWebhookSeeder::class,
]);
        $this->call([ TransactionSeeder::class,
]);
        $this->call([ RefundSeeder::class,
]);
        $this->call([ BookingLogSeeder::class,
]);
        $this->call([ SettingsSeeder::class,
]);
        $this->call([ SystemLogsSeeder::class,
]);
        $this->call([ ProviderDocumentSeeder::class,
]);
        $this->call([ ProviderPayoutSeeder::class,
]);
        $this->call([ CancellationPolicySeeder::class,
]);


        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
