<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tour;
use App\Models\TourImage;

class TourImageSeeder extends Seeder
{
    public function run(): void
    {
        $tours = Tour::all();

        if ($tours->isEmpty()) {
            $this->command->info('No tours found. Please seed tours first.');
            return;
        }

        foreach ($tours as $tour) {
            // صورة رئيسية
            TourImage::create([
                'tour_id' => $tour->id,
                'path' => 'images/tours/main_' . $tour->id . '.jpg',
                'caption' => 'Main image for ' . $tour->title_en,
                'is_main' => true,
            ]);

            // صورة إضافية
            TourImage::create([
                'tour_id' => $tour->id,
                'path' => 'images/tours/extra_' . $tour->id . '.jpg',
                'caption' => 'Extra image for ' . $tour->title_en,
                'is_main' => false,
            ]);
        }
    }
}
