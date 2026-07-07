<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\students;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChatController extends Controller
{
    public function conversations(Request $request)
    {
        $student = $request->user('sanctum');

        $conversations = DB::table('chat_messages')
            ->where('sender_id', $student->id)
            ->orWhere('receiver_id', $student->id)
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
                ->orderByDesc('created_at')
                ->first();

            $unreadCount = DB::table('chat_messages')
                ->where('sender_id', $otherUser->id)
                ->where('receiver_id', $student->id)
                ->where('is_read', false)
                ->count();

            $result[] = [
                'user' => [
                    'id' => $otherUser->id,
                    'FullName' => $otherUser->FullName,
                    'Batch' => $otherUser->Batch,
                    'photo_url' => $otherUser->FilePath ? url('Uploads/' . $otherUser->FilePath) : null,
                ],
                'last_message' => $lastMessage ? [
                    'message' => $lastMessage->message,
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
            return response()->json([
                'success' => false,
                'message' => 'User not found',
            ], 404);
        }

        $messages = DB::table('chat_messages')
            ->where(function ($q) use ($student, $userId) {
                $q->where('sender_id', $student->id)->where('receiver_id', $userId);
            })
            ->orWhere(function ($q) use ($student, $userId) {
                $q->where('sender_id', $userId)->where('receiver_id', $student->id);
            })
            ->orderBy('created_at')
            ->get();

        DB::table('chat_messages')
            ->where('sender_id', $userId)
            ->where('receiver_id', $student->id)
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return response()->json([
            'success' => true,
            'other_user' => [
                'id' => $otherUser->id,
                'FullName' => $otherUser->FullName,
                'Batch' => $otherUser->Batch,
                'photo_url' => $otherUser->FilePath ? url('Uploads/' . $otherUser->FilePath) : null,
            ],
            'messages' => $messages,
        ]);
    }

    public function send(Request $request)
    {
        $student = $request->user('sanctum');

        $request->validate([
            'receiver_id' => 'required|integer|exists:students,id',
            'message' => 'required|string|min:1|max:1000',
        ]);

        $receiver = students::where('status', 1)->find($request->receiver_id);
        if (!$receiver) {
            return response()->json([
                'success' => false,
                'message' => 'Receiver not found',
            ], 404);
        }

        if ($receiver->id == $student->id) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot send message to yourself',
            ], 400);
        }

        $id = DB::table('chat_messages')->insertGetId([
            'sender_id' => $student->id,
            'receiver_id' => $request->receiver_id,
            'message' => $request->message,
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $message = DB::table('chat_messages')->find($id);

        return response()->json([
            'success' => true,
            'message' => 'Message sent',
            'data' => $message,
        ]);
    }

    public function unreadCount(Request $request)
    {
        $student = $request->user('sanctum');

        $count = DB::table('chat_messages')
            ->where('receiver_id', $student->id)
            ->where('is_read', false)
            ->count();

        return response()->json([
            'success' => true,
            'unread_count' => $count,
        ]);
    }
}
