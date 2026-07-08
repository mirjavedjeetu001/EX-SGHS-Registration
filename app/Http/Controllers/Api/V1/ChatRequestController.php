<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\students;
use App\Models\ChatRequest;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChatRequestController extends Controller
{
    private $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function sendRequest(Request $request)
    {
        $student = $request->user('sanctum');

        $request->validate([
            'receiver_id' => 'required|integer|exists:students,id',
        ]);

        $receiver = students::where('status', 1)->find($request->receiver_id);
        if (!$receiver) {
            return response()->json(['success' => false, 'message' => 'User not found'], 404);
        }

        if ($receiver->id == $student->id) {
            return response()->json(['success' => false, 'message' => 'Cannot send request to yourself'], 400);
        }

        if ($student->canMessageDirectly($receiver)) {
            return response()->json([
                'success' => true,
                'message' => 'You can message this user directly',
                'status' => 'accepted',
            ]);
        }

        $existing = ChatRequest::where(function ($q) use ($student, $receiver) {
            $q->where('sender_id', $student->id)->where('receiver_id', $receiver->id);
        })->orWhere(function ($q) use ($student, $receiver) {
            $q->where('sender_id', $receiver->id)->where('receiver_id', $student->id);
        })->first();

        if ($existing) {
            if ($existing->status == 'pending') {
                $isMine = $existing->sender_id == $student->id;
                return response()->json([
                    'success' => false,
                    'message' => $isMine ? 'Request already sent, waiting for response' : 'You have a pending request from this user',
                    'status' => 'pending',
                    'request_id' => $existing->id,
                    'direction' => $isMine ? 'sent' : 'received',
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => $existing->status == 'accepted' ? 'Already connected' : 'Request was declined',
                'status' => $existing->status,
            ]);
        }

        $chatRequest = ChatRequest::create([
            'sender_id' => $student->id,
            'receiver_id' => $receiver->id,
            'status' => 'pending',
        ]);

        $this->notificationService->sendChatRequestNotification(
            $receiver->id,
            $student->FullName,
            $student->id
        );

        return response()->json([
            'success' => true,
            'message' => 'Message request sent',
            'request_id' => $chatRequest->id,
            'status' => 'pending',
        ]);
    }

    public function myRequests(Request $request)
    {
        $student = $request->user('sanctum');

        $sent = ChatRequest::where('sender_id', $student->id)
            ->with('receiver:id,FullName,Batch,FilePath,br_status')
            ->orderByDesc('created_at')
            ->get();

        $received = ChatRequest::where('receiver_id', $student->id)
            ->with('sender:id,FullName,Batch,FilePath,br_status')
            ->orderByDesc('created_at')
            ->get();

        $formatUser = function ($req, $user, $direction) {
            return [
                'id' => $req->id,
                'status' => $req->status,
                'direction' => $direction,
                'user' => [
                    'id' => $user->id,
                    'FullName' => $user->FullName,
                    'Batch' => $user->Batch,
                    'photo_url' => $user->FilePath ? url('Uploads/' . $user->FilePath) : null,
                    'role' => $user->roleName(),
                ],
                'created_at' => $req->created_at,
            ];
        };

        return response()->json([
            'success' => true,
            'sent' => $sent->map(fn($r) => $formatUser($r, $r->receiver, 'sent')),
            'received' => $received->map(fn($r) => $formatUser($r, $r->sender, 'received')),
            'pending_count' => $received->where('status', 'pending')->count(),
        ]);
    }

    public function accept(Request $request, $id)
    {
        $student = $request->user('sanctum');

        $chatRequest = ChatRequest::where('id', $id)
            ->where('receiver_id', $student->id)
            ->where('status', 'pending')
            ->first();

        if (!$chatRequest) {
            return response()->json(['success' => false, 'message' => 'Request not found or already processed'], 404);
        }

        $chatRequest->update(['status' => 'accepted']);

        $sender = students::find($chatRequest->sender_id);

        $this->notificationService->sendRequestAcceptedNotification(
            $chatRequest->sender_id,
            $student->FullName,
            $student->id
        );

        return response()->json([
            'success' => true,
            'message' => 'Request accepted. You can now chat with each other.',
        ]);
    }

    public function decline(Request $request, $id)
    {
        $student = $request->user('sanctum');

        $chatRequest = ChatRequest::where('id', $id)
            ->where('receiver_id', $student->id)
            ->where('status', 'pending')
            ->first();

        if (!$chatRequest) {
            return response()->json(['success' => false, 'message' => 'Request not found or already processed'], 404);
        }

        $chatRequest->update(['status' => 'declined']);

        return response()->json([
            'success' => true,
            'message' => 'Request declined',
        ]);
    }

    public function status(Request $request, $userId)
    {
        $student = $request->user('sanctum');

        $otherUser = students::find($userId);
        if (!$otherUser) {
            return response()->json(['success' => false, 'message' => 'User not found'], 404);
        }

        if ($student->canMessageDirectly($otherUser)) {
            return response()->json([
                'success' => true,
                'status' => 'accepted',
                'can_message' => true,
                'reason' => $student->isPrivileged() ? 'privileged' : 'same_batch',
            ]);
        }

        $chatRequest = ChatRequest::where(function ($q) use ($student, $userId) {
            $q->where('sender_id', $student->id)->where('receiver_id', $userId);
        })->orWhere(function ($q) use ($student, $userId) {
            $q->where('sender_id', $userId)->where('receiver_id', $student->id);
        })->first();

        if (!$chatRequest) {
            return response()->json([
                'success' => true,
                'status' => 'none',
                'can_message' => false,
            ]);
        }

        $direction = $chatRequest->sender_id == $student->id ? 'sent' : 'received';

        return response()->json([
            'success' => true,
            'status' => $chatRequest->status,
            'can_message' => $chatRequest->status == 'accepted',
            'direction' => $direction,
            'request_id' => $chatRequest->id,
        ]);
    }
}
