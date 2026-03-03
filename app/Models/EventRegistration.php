<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class EventRegistration extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';
    protected $fillable = [
        'event_id', 'student_id', 'token', 'guest_count', 'total_amount', 'payment_status', 'token_sent_at', 'size',
        'remark', 'is_active', 'created_by', 'updated_by', 'approved_by', 'rejected_by', 'approved_at', 'rejected_at'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'token_sent_at' => 'datetime',
        'is_active' => 'boolean'
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($registration) {
            if (empty($registration->token)) {
                $registration->token = self::generateUniqueToken();
            }
        });
    }

    public static function generateUniqueToken()
    {
        do {
            // Format: IFTR-XXXXXX (6 alphanumeric chars)
            $token = 'IFTR-' . strtoupper(Str::random(6));
        } while (self::where('token', $token)->exists());
        
        return $token;
    }

    public function fieldValues()
    {
        return $this->hasMany(EventFieldValue::class, 'event_registration_id');
    }

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function student()
    {
        return $this->belongsTo(students::class, 'student_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
