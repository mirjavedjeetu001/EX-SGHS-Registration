<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\students;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChatController extends Controller
{
    private $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function conversations(Request $request)
    {
        $student = $request->user('sanctum');

        $conversations = DB::table('chat_messages')
            ->where(function ($q) use ($student) {
                $q->where('sender_id', $student->id)
                  ->orWhere('receiver_id', $student->id);
            })
            ->whereNull('deleted_at')
            ->select(
                DB::raw('CASE WHEN sender_id = ' . $student->id . ' THEN receiver_id ELSE sender_id END AS other_user_id'),
                DB::raw('MAX(created_at) as last_message_time')
            )
            ->groupBy('other_user_id')
            ->orderByDesc('last_message_time')
            ->get();

        $userIds = $conversations->pluck('other_user_id')->toArray();
        $users = students::whereIn('id', $userIds)->get()->keyBy('id');

        $result = [];
        foreach ($conversations as $conv) {
            $otherUser = $users->get($conv->other_user_id);
            if (!$otherUser) continue;

            $lastMessage = DB::table('chat_messages')
                ->where(function ($q) use ($student, $otherUser) {
                    $q->where('sender_id', $student->id)->where('receiver_id', $otherUser->id);
                })
                ->orWhere(function ($q) use ($student, $otherUser) {
                    $q->where('sender_id', $otherUser->id)->where('receiver_id', $student->id);
                })
                ->whereNull('deleted_at')
                ->orderByDesc('created_at')
                ->first();

            $unreadCount = DB::table('chat_messages')
                ->where('sender_id', $otherUser->id)
                ->where('receiver_id', $student->id)
                ->where('is_read', false)
                ->whereNull('deleted_at')
                ->count();

            $lastMsgPreview = '';
            if ($lastMessage) {
                if ($lastMessage->message_type === 'image') {
                    $lastMsgPreview = '📷 Photo';
                } elseif ($lastMessage->message_type === 'file') {
                    $lastMsgPreview = '📎 File';
                } else {
                    $lastMsgPreview = $lastMessage->message;
                }
            }

            $result[] = [
                'user' => [
                    'id' => $otherUser->id,
                    'FullName' => $otherUser->FullName,
                    'Batch' => $otherUser->Batch,
                    'photo_url' => $otherUser->FilePath ? url('Uploads/' . $otherUser->FilePath) : null,
                    'role' => $otherUser->roleName(),
                    'is_online' => false,
                ],
                'last_message' => $lastMessage ? [
                    'id' => $lastMessage->id,
                    'message' => $lastMsgPreview,
                    'raw_message' => $lastMessage->message,
                    'message_type' => $lastMessage->message_type,
                    'created_at' => $lastMessage->created_at,
                    'sender_id' => $lastMessage->sender_id,
                ] : null,
                'unread_count' => $unreadCount,
            ];
        }

        return response()->json([
            'success' => true,
            'conversations' => $result,
        ]);
    }

    public function messages(Request $request, $userId)
    {
        $student = $request->user('sanctum');

        $otherUser = students::where('status', 1)->find($userId);
        if (!$otherUser) {
            return response()->json(['success' => false, 'message' => 'User not found'], 404);
        }

        $canMessage = $student->canMessageDirectly($otherUser);

        $messages = DB::table('chat_messages')
            ->where(function ($q) use ($student, $userId) {
                $q->where('sender_id', $student->id)->where('receiver_id', $userId);
            })
            ->orWhere(function ($q) use ($student, $userId) {
                $q->where('sender_id', $userId)->where('receiver_id', $student->id);
            })
            ->whereNull('deleted_at')
            ->orderBy('created_at')
            ->get()
            ->map(function ($msg) use ($student) {
                return [
                    'id' => $msg->id,
                    'sender_id' => $msg->sender_id,
                    'receiver_id' => $msg->receiver_id,
                    'message' => $msg->message,
                    'message_type' => $msg->message_type,
                    'attachment_url' => $msg->attachment_url ? url($msg->attachment_url) : null,
                    'is_read' => (bool) $msg->is_read,
                    'read_at' => $msg->read_at,
                    'is_mine' => $msg->sender_id == $student->id,
                    'created_at' => $msg->created_at,
                ];
            });

        DB::table('chat_messages')
            ->where('sender_id', $userId)
            ->where('receiver_id', $student->id)
            ->where('is_read', false)
            ->whereNull('deleted_at')
            ->update(['is_read' => true, 'read_at' => now()]);

        return response()->json([
            'success' => true,
            'can_message' => $canMessage,
            'other_user' => [
                'id' => $otherUser->id,
                'FullName' => $otherUser->FullName,
                'Batch' => $otherUser->Batch,
                'photo_url' => $otherUser->FilePath ? url('Uploads/' . $otherUser->FilePath) : null,
                'role' => $otherUser->roleName(),
            ],
            'messages' => $messages,
        ]);
    }

    public function send(Request $request)
    {
        $student = $request->user('sanctum');

        $request->validate([
            'receiver_id' => 'required|integer|exists:students,id',
            'message' => 'required_without:attachment|string|min:1|max:5000',
            'attachment' => 'nullable|file|max:10240',
        ]);

        $receiver = students::where('status', 1)->find($request->receiver_id);
        if (!$receiver) {
            return response()->json(['success' => false, 'message' => 'Receiver not found'], 404);
        }

        if ($receiver->id == $student->id) {
            return response()->json(['success' => false, 'message' => 'Cannot send message to yourself'], 400);
        }

        if (!$student->canMessageDirectly($receiver)) {
            return response()->json([
                'success' => false,
                'message' => 'Message request required. Send a request first.',
                'need_request' => true,
            ], 403);
        }

        $messageType = 'text';
        $attachmentUrl = null;
        $messageText = $request->input('message', '');

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $ext = $file->getClientOriginalExtension();
            $filename = 'chat_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
            $file->move(public_path('Uploads/chat'), $filename);
            $attachmentUrl = 'Uploads/chat/' . $filename;

            if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $messageType = 'image';
            } else {
                $messageType = 'file';
            }
        }

        $id = DB::table('chat_messages')->insertGetId([
            'sender_id' => $student->id,
            'receiver_id' => $request->receiver_id,
            'message' => $messageText,
            'message_type' => $messageType,
            'attachment_url' => $attachmentUrl,
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $message = DB::table('chat_messages')->find($id);

        $this->notificationService->sendChatMessageNotification(
            $receiver->id,
            $student->FullName,
            $student->id,
            $messageType === 'image' ? '📷 Photo' : ($messageType === 'file' ? '📎 File' : $messageText)
        );

        return response()->json([
            'success' => true,
            'message' => 'Message sent',
            'data' => [
                'id' => $message->id,
                'sender_id' => $message->sender_id,
                'receiver_id' => $message->receiver_id,
                'message' => $message->message,
                'message_type' => $message->message_type,
                'attachment_url' => $message->attachment_url ? url($message->attachment_url) : null,
                'is_read' => false,
                'is_mine' => true,
                'created_at' => $message->created_at,
            ],
        ]);
    }

    public function deleteMessage(Request $request, $id)
    {
        $student = $request->user('sanctum');

        $message = DB::table('chat_messages')
            ->where('id', $id)
            ->where('sender_id', $student->id)
            ->whereNull('deleted_at')
            ->first();

        if (!$message) {
            return response()->json(['success' => false, 'message' => 'Message not found'], 404);
        }

        DB::table('chat_messages')
            ->where('id', $id)
            ->update([
                'deleted_by' => $student->id,
                'deleted_at' => now(),
            ]);

        return response()->json(['success' => true, 'message' => 'Message deleted']);
    }

    public function unreadCount(Request $request)
    {
        $student = $request->user('sanctum');

        $count = DB::table('chat_messages')
            ->where('receiver_id', $student->id)
            ->where('is_read', false)
            ->whereNull('deleted_at')
            ->count();

        return response()->json([
            'success' => true,
            'unread_count' => $count,
        ]);
    }

    public function markAsRead(Request $request, $userId)
    {
        $student = $request->user('sanctum');

        DB::table('chat_messages')
            ->where('sender_id', $userId)
            ->where('receiver_id', $student->id)
            ->where('is_read', false)
            ->whereNull('deleted_at')
            ->update(['is_read' => true, 'read_at' => now()]);

        return response()->json(['success' => true, 'message' => 'Messages marked as read']);
    }
}
