<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tour;
use App\Models\User;
use App\Models\TourReview;

class TourReviewSeeder extends Seeder
{
    public function run(): void
    {
        $tours = Tour::all();
        $users = User::where('type', 'user')->get();

        if ($tours->isEmpty() || $users->isEmpty()) {
            $this->command->info('No tours or users found. Please seed them first.');
            return;
        }

        foreach ($tours as $tour) {
            foreach ($users->take(3) as $user) { // كل جولة يحصل على 3 تقييمات
                TourReview::create([
                    'tour_id' => $tour->id,
                    'user_id' => $user->id,
                    'rating' => rand(3, 5),
                    'comment' => 'This is a sample review for ' . $tour->title_en,
                ]);
            }
        }
    }
}
