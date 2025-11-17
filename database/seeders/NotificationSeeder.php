<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Provider;
use App\Models\Notification;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $providers = Provider::all();

        foreach ($users as $user) {
            Notification::create([
                'notifiable_type' => User::class,
                'notifiable_id' => $user->id,
                'type' => 'App\Notifications\SampleNotification',
                'data' => json_encode([
                    'message' => 'Welcome ' . $user->name . '!',
                    'action_url' => '/dashboard',
                ]),
            ]);
        }

        foreach ($providers as $provider) {
            Notification::create([
                'notifiable_type' => Provider::class,
                'notifiable_id' => $provider->id,
                'type' => 'App\Notifications\SampleNotification',
                'data' => json_encode([
                    'message' => 'Hello ' . $provider->company_name . ', check your tours!',
                    'action_url' => '/provider/tours',
                ]),
            ]);
        }
    }
}
