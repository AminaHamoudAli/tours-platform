<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TourImage;
use App\Models\Tour;
use Illuminate\Validation\Rule;

class TourImageController extends Controller
{
    // عرض كل الصور
    public function index()
    {
        $images = TourImage::with('tour')->get();
        return response()->json($images);
    }

    // عرض صورة محددة
    public function show(TourImage $tourImage)
    {
        $tourImage->load('tour');
        return response()->json($tourImage);
    }

    // إنشاء صورة مرتبطة برحلة
    public function store(Request $request)
    {
        $data = $request->validate([
            'tour_id' => ['required', 'exists:tours,id'],
            'path' => ['required', 'string'],
            'caption' => ['nullable', 'string'],
            'is_main' => ['nullable', 'boolean'],
        ]);

        $image = TourImage::create($data);
        return response()->json($image, 201);
    }

    // تحديث صورة
    public function update(Request $request, TourImage $tourImage)
    {
        $data = $request->validate([
            'tour_id' => ['nullable', 'exists:tours,id'],
            'path' => ['nullable', 'string'],
            'caption' => ['nullable', 'string'],
            'is_main' => ['nullable', 'boolean'],
        ]);

        $tourImage->update($data);
        return response()->json($tourImage);
    }

    // حذف صورة
    public function destroy(TourImage $tourImage)
    {
        $tourImage->delete();
        return response()->json(['message' => 'Tour image deleted successfully']);
    }

    // عرض كل الصور لرحلة محددة
    public function indexByTour(Tour $tour)
    {
        $images = $tour->images()->get();
        return response()->json($images);
    }
}
