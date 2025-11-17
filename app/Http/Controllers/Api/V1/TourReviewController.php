<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TourReview;
use App\Models\Tour;

class TourReviewController extends Controller
{
    // عرض كل التقييمات
    public function index()
    {
        $reviews = TourReview::with(['tour', 'user'])->get();
        return response()->json($reviews);
    }

    // عرض تقييم محدد
    public function show(TourReview $tourReview)
    {
        $tourReview->load(['tour', 'user']);
        return response()->json($tourReview);
    }

    // إنشاء تقييم جديد
    public function store(Request $request)
    {
        $data = $request->validate([
            'tour_id' => ['required', 'exists:tours,id'],
            'user_id' => ['required', 'exists:users,id'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string'],
        ]);

        $review = TourReview::create($data);
        return response()->json($review, 201);
    }

    // تحديث تقييم
    public function update(Request $request, TourReview $tourReview)
    {
        $data = $request->validate([
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string'],
        ]);

        $tourReview->update($data);
        return response()->json($tourReview);
    }

    // حذف تقييم
    public function destroy(TourReview $tourReview)
    {
        $tourReview->delete();
        return response()->json(['message' => 'Review deleted successfully']);
    }

    // عرض كل التقييمات لرحلة محددة
    public function indexByTour(Tour $tour)
    {
        $reviews = $tour->reviews()->with('user')->get();
        return response()->json($reviews);
    }
}
