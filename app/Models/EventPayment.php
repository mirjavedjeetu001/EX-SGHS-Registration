<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventPayment extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';
    protected $fillable = [
        'event_id', 'student_id', 'order_id', 'amount', 'payment_status', 'payment_note',
        'remark', 'is_active', 'created_by', 'updated_by', 'approved_by', 'rejected_by', 'approved_at', 'rejected_at'
    ];

    public function setAmountAttribute($value)
    {
        $this->attributes['amount'] = $value > 0 ? $value : 0;
    }

    protected $casts = [
        'created_at' => 'datetime',
        'is_active' => 'boolean'
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
