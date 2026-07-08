<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatRequest extends Model
{
    protected $table = 'chat_requests';

    protected $fillable = ['sender_id', 'receiver_id', 'status'];

    public function sender()
    {
        return $this->belongsTo(students::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(students::class, 'receiver_id');
    }
}
