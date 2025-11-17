<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Tour;
use App\Models\User;
use App\Http\Resources\BookingResource;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    // جلب كل الحجوزات
    public function index()
    {
        $bookings = Booking::with(['user', 'tour', 'payment', 'logs'])->get();
        return BookingResource::collection($bookings);
    }

    // إنشاء حجز جديد
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'tour_id' => ['required', 'exists:tours,id'],
            'seats_booked' => ['required', 'integer', 'min:1'],
        ]);

        $tour = Tour::findOrFail($data['tour_id']);

        // حساب السعر الإجمالي
        $data['total_price'] = $tour->price * $data['seats_booked'];

        $booking = Booking::create($data);

        return new BookingResource($booking->load(['user', 'tour', 'payment', 'logs']));
    }

    // عرض حجز محدد
    public function show(Booking $booking)
    {
        $booking->load(['user', 'tour', 'payment', 'logs']);
        return new BookingResource($booking);
    }

    // تحديث الحجز
    public function update(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'seats_booked' => ['nullable', 'integer', 'min:1'],
            'status' => ['nullable', Rule::in(['pending', 'confirmed', 'cancelled', 'paid'])],
        ]);

        if(isset($data['seats_booked'])){
            $data['total_price'] = $booking->tour->price * $data['seats_booked'];
        }

        $booking->update($data);

        return new BookingResource($booking->load(['user', 'tour', 'payment', 'logs']));
    }

    // حذف الحجز
    public function destroy(Booking $booking)
    {
        $booking->delete();
        return response()->json(['message' => 'Booking deleted successfully.']);
    }
}
