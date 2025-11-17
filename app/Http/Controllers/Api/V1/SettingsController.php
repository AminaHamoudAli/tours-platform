<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;

class SettingsController extends Controller
{
    // قائمة كل الإعدادات
    public function index()
    {
        return response()->json(Setting::all());
    }

    // عرض إعداد معين
    public function show(Setting $setting)
    {
        return response()->json($setting);
    }

    // إنشاء إعداد جديد
    public function store(Request $request)
    {
        $data = $request->validate([
            'key' => 'required|unique:settings,key',
            'value' => 'nullable|string',
        ]);

        $setting = Setting::create($data);
        return response()->json($setting, 201);
    }

    // تحديث إعداد
    public function update(Request $request, Setting $setting)
    {
        $data = $request->validate([
            'value' => 'nullable|string',
        ]);

        $setting->update($data);
        return response()->json($setting);
    }

    // حذف إعداد
    public function destroy(Setting $setting)
    {
        $setting->delete();
        return response()->json(['message' => 'Setting deleted successfully.']);
    }
}
