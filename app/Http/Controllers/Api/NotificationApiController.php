<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{Notification, StaffCallRequest};
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class NotificationApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $notifications = $request->user()
            ->notifications()
            ->latest()
            ->paginate(20);

        return response()->json(['success' => true, 'data' => $notifications]);
    }

    public function unread(Request $request): JsonResponse
    {
        $notifications = $request->user()
            ->notifications()
            ->where('is_read', false)
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $notifications,
            'count' => $notifications->count(),
        ]);
    }

    public function markRead(Request $request, Notification $notification): JsonResponse
    {
        if ($notification->user_id !== $request->user()->id) {
            return response()->json(['success' => false], 403);
        }
        $notification->update(['is_read' => true, 'read_at' => now()]);
        return response()->json(['success' => true]);
    }

    public function markAllRead(Request $request): JsonResponse
    {
        $request->user()->notifications()
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return response()->json(['success' => true, 'message' => 'All notifications marked as read.']);
    }

    // Staff Call Requests (Real-time)
    public function getPendingCalls(): JsonResponse
    {
        $calls = StaffCallRequest::with(['user:id,name,phone', 'booking:id,room_id'])
            ->where('status', 'pending')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $calls,
            'count' => $calls->count(),
        ]);
    }

    public function acknowledgeCall(StaffCallRequest $call): JsonResponse
    {
        $call->update([
            'status' => 'acknowledged',
            'handled_by' => auth('sanctum')->id(),
            'acknowledged_at' => now(),
        ]);
        return response()->json(['success' => true, 'message' => 'Call acknowledged.']);
    }

    public function completeCall(StaffCallRequest $call): JsonResponse
    {
        $call->update(['status' => 'completed', 'completed_at' => now()]);

        Notification::create([
            'user_id' => $call->user_id,
            'title' => 'Request Completed',
            'message' => "Your request for Room {$call->room_number} has been completed.",
            'type' => 'success',
        ]);

        return response()->json(['success' => true, 'message' => 'Request completed.']);
    }
}
