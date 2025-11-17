<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Booking;
use App\Models\User;
use App\Models\Tour;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::where('type', 'user')->get();
        $tours = Tour::all();

        if ($users->isEmpty() || $tours->isEmpty()) {
            $this->command->info('No users or tours found. Please seed users and tours first.');
            return;
        }

        foreach ($users as $user) {
            $tour = $tours->random();

            $seats = rand(1, min(5, $tour->max_capacity));
            $totalPrice = $seats * $tour->price;

            Booking::create([
                'user_id' => $user->id,
                'tour_id' => $tour->id,
                'seats_booked' => $seats,
                'total_price' => $totalPrice,
                'status' => 'confirmed',
            ]);
        }
    }
}
