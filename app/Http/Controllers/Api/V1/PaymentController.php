<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Booking;
use App\Http\Resources\PaymentResource;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    // قائمة كل المدفوعات
    public function index()
    {
        $payments = Payment::with(['booking', 'webhooks', 'refunds', 'transactions'])->get();
        return PaymentResource::collection($payments);
    }

    // عرض مدفوع محدد
    public function show(Payment $payment)
    {
        $payment->load(['booking', 'webhooks', 'refunds', 'transactions']);
        return new PaymentResource($payment);
    }

    // تحديث مدفوع
    public function update(Request $request, Payment $payment)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['pending','completed','failed'])],
            'provider_response' => ['nullable', 'array'],
        ]);

        $payment->update($data);
        return new PaymentResource($payment);
    }

    // حذف مدفوع
    public function destroy(Payment $payment)
    {
        $payment->delete();
        return response()->json(['message' => 'Payment deleted successfully.']);
    }

    // قائمة المدفوعات لحجز محدد
    public function indexByBooking(Booking $booking)
    {
        $payments = $booking->payments()->with(['webhooks', 'refunds', 'transactions'])->get();
        return PaymentResource::collection($payments);
    }

    // إنشاء مدفوع مرتبط بحجز محدد
    public function storeByBooking(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'transaction_id' => ['required', 'unique:payments,transaction_id'],
            'amount' => ['required', 'numeric'],
            'currency' => ['nullable', 'string'],
            'provider' => ['required', 'string'],
            'status' => ['nullable', Rule::in(['pending','completed','failed'])],
            'provider_response' => ['nullable', 'array'],
        ]);

        $data['booking_id'] = $booking->id;
        $payment = Payment::create($data);
        return new PaymentResource($payment);
    }
}
