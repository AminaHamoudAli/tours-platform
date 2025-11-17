<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use Illuminate\Http\Request;

class TourController extends Controller
{
    public function index()
    {
        return response()->json(Tour::with('provider', 'images', 'reviews')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'provider_id' => 'required|exists:providers,id',
            'title_ar' => 'required|string',
            'title_en' => 'required|string',
            'description_ar' => 'required|string',
            'description_en' => 'required|string',
            'price' => 'required|numeric',
            'max_capacity' => 'required|integer',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'sometimes|string'
        ]);

        $tour = Tour::create($data);
        return response()->json($tour, 201);
    }

    public function show(Tour $tour)
    {
        return response()->json($tour->load('provider', 'images', 'reviews'));
    }

    public function update(Request $request, Tour $tour)
    {
        $data = $request->validate([
            'title_ar' => 'sometimes|string',
            'title_en' => 'sometimes|string',
            'description_ar' => 'sometimes|string',
            'description_en' => 'sometimes|string',
            'price' => 'sometimes|numeric',
            'max_capacity' => 'sometimes|integer',
            'start_date' => 'sometimes|date',
            'end_date' => 'sometimes|date|after_or_equal:start_date',
            'status' => 'sometimes|string'
        ]);

        $tour->update($data);
        return response()->json($tour);
    }

    public function destroy(Tour $tour)
    {
        $tour->delete();
        return response()->json(['message' => 'Tour deleted successfully']);
    }
}
