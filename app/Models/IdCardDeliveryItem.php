<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IdCardDeliveryItem extends Model
{
    protected $fillable = [
        'delivery_id', 'student_id', 'status', 'status_note', 'printed_at',
        'dispatched_at', 'delivered_at', 'sms_sent_at', 'sms_result',
    ];

    protected $casts = [
        'printed_at' => 'datetime',
        'dispatched_at' => 'datetime',
        'delivered_at' => 'datetime',
        'sms_sent_at' => 'datetime',
    ];

    public function delivery()
    {
        return $this->belongsTo(IdCardDelivery::class, 'delivery_id');
    }

    public function student()
    {
        return $this->belongsTo(students::class, 'student_id');
    }
}
