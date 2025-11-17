<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tour;
use Illuminate\Support\Facades\DB;

class CancellationPolicySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tours = Tour::all();

        foreach ($tours as $tour) {
            DB::table('cancellation_policies')->insert([
                [
                    'tour_id' => $tour->id,
                    'policy_name' => 'Flexible',
                    'description' => 'إلغاء مجاني حتى يومين قبل الرحلة',
                    'days_before' => 2,
                    'refund_percentage' => 100,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'tour_id' => $tour->id,
                    'policy_name' => 'Moderate',
                    'description' => 'إلغاء مع خصم 50% قبل يوم واحد من الرحلة',
                    'days_before' => 1,
                    'refund_percentage' => 50,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'tour_id' => $tour->id,
                    'policy_name' => 'Strict',
                    'description' => 'لا يوجد استرجاع بعد الحجز',
                    'days_before' => 0,
                    'refund_percentage' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }
}
