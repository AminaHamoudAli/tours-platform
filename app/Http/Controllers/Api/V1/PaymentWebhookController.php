<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PaymentWebhook;
use App\Models\Payment;
use App\Http\Resources\PaymentWebhookResource;
use Illuminate\Validation\Rule;

class PaymentWebhookController extends Controller
{
    // قائمة كل Webhooks
    public function index()
    {
        $webhooks = PaymentWebhook::with('payment')->get();
        return PaymentWebhookResource::collection($webhooks);
    }

    // عرض Webhook محدد
    public function show(PaymentWebhook $webhook)
    {
        $webhook->load('payment');
        return new PaymentWebhookResource($webhook);
    }

    // تحديث Webhook
    public function update(Request $request, PaymentWebhook $webhook)
    {
        $data = $request->validate([
            'payload' => ['nullable', 'array'],
            'provider' => ['nullable', 'string'],
        ]);

        $webhook->update($data);
        return new PaymentWebhookResource($webhook);
    }

    // حذف Webhook
    public function destroy(PaymentWebhook $webhook)
    {
        $webhook->delete();
        return response()->json(['message' => 'Webhook deleted successfully.']);
    }

    // قائمة Webhooks لمدفوع معين
    public function indexByPayment(Payment $payment)
    {
        $webhooks = $payment->webhooks()->get();
        return PaymentWebhookResource::collection($webhooks);
    }

    // إنشاء Webhook مرتبط بمدفوع معين
    public function storeByPayment(Request $request, Payment $payment)
    {
        $data = $request->validate([
            'payload' => ['required', 'array'],
            'provider' => ['required', 'string'],
        ]);

        $data['payment_id'] = $payment->id;
        $webhook = PaymentWebhook::create($data);
        return new PaymentWebhookResource($webhook);
    }
}
