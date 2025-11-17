<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    // عرض كل الإشعارات للمستخدم/المزود الحالي
    public function index()
    {
        $user = Auth::user();
        $notifications = Notification::where('notifiable_type', get_class($user))
                                     ->where('notifiable_id', $user->id)
                                     ->orderBy('created_at', 'desc')
                                     ->get();
        return response()->json($notifications);
    }

    // عرض إشعار محدد
    public function show(Notification $notification)
    {
        return response()->json($notification);
    }

    // إنشاء إشعار جديد
    public function store(Request $request)
    {
        $data = $request->validate([
            'notifiable_type' => 'required|string',
            'notifiable_id' => 'required|integer',
            'type' => 'required|string',
            'data' => 'required',
        ]);

        $notification = Notification::create($data);
        return response()->json($notification, 201);
    }

    // تحديث حالة القراءة
    public function markAsRead(Notification $notification)
    {
        $notification->update(['read_at' => now()]);
        return response()->json($notification);
    }

    // حذف إشعار
    public function destroy(Notification $notification)
    {
        $notification->delete();
        return response()->json(['message' => 'Notification deleted successfully.']);
    }
}
