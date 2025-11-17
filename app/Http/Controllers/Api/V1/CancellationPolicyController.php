<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CancellationPolicy;
use App\Models\Tour;

class CancellationPolicyController extends Controller
{
    // قائمة كل السياسات
    public function index()
    {
        $policies = CancellationPolicy::with('tour')->get();
        return response()->json($policies);
    }

    // عرض سياسة محددة
    public function show(CancellationPolicy $policy)
    {
        $policy->load('tour');
        return response()->json($policy);
    }

    // إنشاء سياسة جديدة مرتبطة بجولة محددة
    public function store(Request $request, Tour $tour)
    {
        $data = $request->validate([
            'policy_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'days_before' => 'nullable|integer|min:0',
            'refund_percentage' => 'nullable|numeric|min:0|max:100',
        ]);

        $data['tour_id'] = $tour->id;

        $policy = CancellationPolicy::create($data);
        return response()->json($policy, 201);
    }

    // تحديث سياسة موجودة
    public function update(Request $request, CancellationPolicy $policy)
    {
        $data = $request->validate([
            'policy_name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'days_before' => 'nullable|integer|min:0',
            'refund_percentage' => 'nullable|numeric|min:0|max:100',
        ]);

        $policy->update($data);
        return response()->json($policy);
    }

    // حذف سياسة
    public function destroy(CancellationPolicy $policy)
    {
        $policy->delete();
        return response()->json(['message' => 'Policy deleted successfully.']);
    }
}
