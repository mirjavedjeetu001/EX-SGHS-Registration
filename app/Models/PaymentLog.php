<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentLog extends Model
{
    use HasFactory;

    protected $table = 'payment_logs';

    protected $fillable = [
        'student_id',
        'order_id',
        'transaction_id',
        'full_name',
        'phone_number',
        'email',
        'batch',
        'amount',
        'gateway_response',
        'payment_status',
        'payment_method',
        'sp_code',
        'sp_message',
        'bank_status',
        'card_type',
        'ip_address',
        'payment_type',
        'event_id',
        'registration_created',
        'error_message',
    ];

    protected $casts = [
        'gateway_response' => 'array',
        'amount' => 'decimal:2',
    ];

    /**
     * Get the student associated with this payment
     */
    public function student()
    {
        return $this->belongsTo(students::class, 'student_id', 'id');
    }

    /**
     * Scope for successful payments
     */
    public function scopeSuccessful($query)
    {
        return $query->where('payment_status', 'success');
    }

    /**
     * Scope for failed payments
     */
    public function scopeFailed($query)
    {
        return $query->where('payment_status', 'failed');
    }

    /**
     * Scope for pending payments
     */
    public function scopePending($query)
    {
        return $query->where('payment_status', 'pending');
    }
}
