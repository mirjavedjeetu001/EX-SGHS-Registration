<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $student = $request->user('sanctum');

        $perPage = $request->input('per_page', 20);

        $notifications = AppNotification::where('student_id', $student->id)
            ->orderByDesc('created_at')
            ->paginate($perPage);

        $unreadCount = AppNotification::where('student_id', $student->id)
            ->where('is_read', false)
            ->count();

        return response()->json([
            'success' => true,
            'notifications' => $notifications,
            'unread_count' => $unreadCount,
        ]);
    }

    public function markRead(Request $request, $id)
    {
        $student = $request->user('sanctum');

        $notification = AppNotification::where('id', $id)
            ->where('student_id', $student->id)
            ->first();

        if (!$notification) {
            return response()->json(['success' => false, 'message' => 'Notification not found'], 404);
        }

        $notification->update(['is_read' => true]);

        return response()->json(['success' => true, 'message' => 'Marked as read']);
    }

    public function markAllRead(Request $request)
    {
        $student = $request->user('sanctum');

        AppNotification::where('student_id', $student->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json(['success' => true, 'message' => 'All notifications marked as read']);
    }

    public function unreadCount(Request $request)
    {
        $student = $request->user('sanctum');

        $count = AppNotification::where('student_id', $student->id)
            ->where('is_read', false)
            ->count();

        return response()->json([
            'success' => true,
            'unread_count' => $count,
        ]);
    }
}
