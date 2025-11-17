<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SystemLog;

class SystemLogController extends Controller
{
    // قائمة كل سجلات النظام
    public function index()
    {
        return response()->json(SystemLog::all());
    }

    // عرض سجل معين
    public function show(SystemLog $systemLog)
    {
        return response()->json($systemLog);
    }

    // إنشاء سجل جديد
    public function store(Request $request)
    {
        $data = $request->validate([
            'level' => 'required|string',
            'message' => 'required|string',
            'context' => 'nullable|array',
        ]);

        $log = SystemLog::create($data);
        return response()->json($log, 201);
    }

    // تحديث سجل
    public function update(Request $request, SystemLog $systemLog)
    {
        $data = $request->validate([
            'level' => 'nullable|string',
            'message' => 'nullable|string',
            'context' => 'nullable|array',
        ]);

        $systemLog->update($data);
        return response()->json($systemLog);
    }

    // حذف سجل
    public function destroy(SystemLog $systemLog)
    {
        $systemLog->delete();
        return response()->json(['message' => 'System log deleted successfully.']);
    }
}
