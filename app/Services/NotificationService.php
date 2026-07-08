<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\FcmToken;

class NotificationService
{
    private $fcmService;

    public function __construct(FcmService $fcmService)
    {
        $this->fcmService = $fcmService;
    }

    public function send($studentId, $type, $title, $body, $data = [])
    {
        $notification = AppNotification::create([
            'student_id' => $studentId,
            'type' => $type,
            'title' => $title,
            'body' => $body,
            'data' => $data,
            'is_read' => false,
        ]);

        $data['notification_id'] = (string) $notification->id;
        $data['type'] = $type;

        $this->fcmService->sendToUser($studentId, $title, $body, $data);

        return $notification;
    }

    public function sendChatRequestNotification($receiverId, $senderName, $senderId)
    {
        return $this->send(
            $receiverId,
            'chat_request',
            'New Message Request',
            "{$senderName} wants to message you",
            ['sender_id' => (string) $senderId, 'action' => 'chat_request']
        );
    }

    public function sendRequestAcceptedNotification($senderId, $receiverName, $receiverId)
    {
        return $this->send(
            $senderId,
            'request_accepted',
            'Request Accepted',
            "{$receiverName} accepted your message request",
            ['receiver_id' => (string) $receiverId, 'action' => 'request_accepted']
        );
    }

    public function sendChatMessageNotification($receiverId, $senderName, $senderId, $messagePreview)
    {
        $preview = strlen($messagePreview) > 50 ? substr($messagePreview, 0, 50) . '...' : $messagePreview;

        return $this->send(
            $receiverId,
            'chat_message',
            $senderName,
            $preview,
            ['sender_id' => (string) $senderId, 'action' => 'chat_message']
        );
    }
}
