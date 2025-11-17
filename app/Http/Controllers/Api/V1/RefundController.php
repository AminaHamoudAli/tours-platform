<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Refund;
use App\Models\Payment;
use App\Http\Resources\RefundResource;
use Illuminate\Validation\Rule;

class RefundController extends Controller
{
    // قائمة كل الـ Refunds
    public function index()
    {
        $refunds = Refund::with('payment')->get();
        return RefundResource::collection($refunds);
    }

    // عرض Refund محدد
    public function show(Refund $refund)
    {
        $refund->load('payment');
        return new RefundResource($refund);
    }

    // تحديث Refund
    public function update(Request $request, Refund $refund)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['pending','processed'])],
            'amount' => ['required','numeric'],
        ]);

        $refund->update($data);
        return new RefundResource($refund);
    }

    // حذف Refund
    public function destroy(Refund $refund)
    {
        $refund->delete();
        return response()->json(['message' => 'Refund deleted successfully.']);
    }

    // إنشاء Refund مرتبط بـ Payment محدد
    public function storeByPayment(Request $request, Payment $payment)
    {
        $data = $request->validate([
            'amount' => ['required','numeric'],
            'status' => ['nullable', Rule::in(['pending','processed'])],
        ]);

        $data['payment_id'] = $payment->id;
        $refund = Refund::create($data);
        return new RefundResource($refund);
    }

    // قائمة Refunds لحساب Payment محدد
    public function indexByPayment(Payment $payment)
    {
        $refunds = $payment->refunds()->get();
        return RefundResource::collection($refunds);
    }
}
