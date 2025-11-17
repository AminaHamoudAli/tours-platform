<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BookingLog;
use App\Models\Booking;
use Illuminate\Validation\Rule;

class BookingLogController extends Controller
{
    // استعراض كل الـ logs
    public function index()
    {
        $logs = BookingLog::with('booking')->get();
        return response()->json($logs);
    }

    // عرض لوج معين
    public function show(BookingLog $bookingLog)
    {
        $bookingLog->load('booking');
        return response()->json($bookingLog);
    }

    // إنشاء لوج جديد بشكل مستقل
    public function store(Request $request)
    {
        $data = $request->validate([
            'booking_id' => ['required', 'exists:bookings,id'],
            'status' => ['required', 'string'],
            'note' => ['nullable', 'string'],
        ]);

        $log = BookingLog::create($data);
        return response()->json($log, 201);
    }

    // تحديث لوج
    public function update(Request $request, BookingLog $bookingLog)
    {
        $data = $request->validate([
            'status' => ['sometimes', 'string'],
            'note' => ['nullable', 'string'],
        ]);

        $bookingLog->update($data);
        return response()->json($bookingLog);
    }

    // حذف لوج
    public function destroy(BookingLog $bookingLog)
    {
        $bookingLog->delete();
        return response()->json(['message' => 'Booking log deleted successfully.']);
    }

    // استعراض جميع اللوجات لحجز معين
    public function indexByBooking(Booking $booking)
    {
        $logs = $booking->logs()->get();
        return response()->json($logs);
    }

    // إنشاء لوج مرتبط بحجز معين
    public function storeByBooking(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'status' => ['required', 'string'],
            'note' => ['nullable', 'string'],
        ]);

        $data['booking_id'] = $booking->id;
        $log = BookingLog::create($data);
        return response()->json($log, 201);
    }
}
