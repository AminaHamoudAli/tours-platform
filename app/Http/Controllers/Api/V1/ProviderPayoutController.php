<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProviderPayout;

class ProviderPayoutController extends Controller
{
    // قائمة كل المدفوعات للمزودين
    public function index()
    {
        return response()->json(ProviderPayout::all());
    }

    // عرض مدفوع محدد
    public function show(ProviderPayout $providerPayout)
    {
        return response()->json($providerPayout);
    }

    // إنشاء مدفوع جديد
    public function store(Request $request)
    {
        $data = $request->validate([
            'provider_id' => 'required|exists:providers,id',
            'amount' => 'required|numeric',
            'status' => 'nullable|in:pending,completed,failed',
            'transaction_id' => 'nullable|string',
        ]);

        $payout = ProviderPayout::create($data);
        return response()->json($payout, 201);
    }

    // تحديث مدفوع
    public function update(Request $request, ProviderPayout $providerPayout)
    {
        $data = $request->validate([
            'amount' => 'nullable|numeric',
            'status' => 'nullable|in:pending,completed,failed',
            'transaction_id' => 'nullable|string',
        ]);

        $providerPayout->update($data);
        return response()->json($providerPayout);
    }

    // حذف مدفوع
    public function destroy(ProviderPayout $providerPayout)
    {
        $providerPayout->delete();
        return response()->json(['message' => 'Provider payout deleted successfully.']);
    }
}
