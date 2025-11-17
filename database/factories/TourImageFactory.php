<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TourImage>
 */
class TourImageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
  public function definition()
{
    return [
        'tour_id' => Tour::factory(),
        'path' => $this->faker->imageUrl(640, 480, 'travel'),
        'caption' => $this->faker->sentence(),
        'is_main' => $this->faker->boolean(20)
    ];
}

}
