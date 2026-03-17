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
        'event_id', 'student_id', 'token', 'guest_count', 'teacher_count', 'teacher_phone', 'total_amount', 'donation_amount', 'payment_status', 'token_sent_at', 'size',
        'remark', 'is_active', 'created_by', 'updated_by', 'approved_by', 'rejected_by', 'approved_at', 'rejected_at', 'email_sent_at'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'token_sent_at' => 'datetime',
        'email_sent_at' => 'datetime',
        'is_active' => 'boolean'
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($registration) {
            if (empty($registration->token)) {
                $registration->token = self::generateUniqueToken($registration->event_id);
            }
        });
    }

    /**
     * Generate prefix from event title
     * Examples: "Iftar Party 2026" → "IFTAR", "Annual Reunion" → "REUN", "Picnic 2026" → "PICNC"
     */
    public static function generatePrefixFromTitle($title)
    {
        if (empty($title)) {
            return 'EVT';
        }

        // Remove year numbers and special characters, get just meaningful words
        $cleaned = preg_replace('/\b(20\d{2}|19\d{2})\b/', '', $title); // Remove years
        $cleaned = preg_replace('/[^a-zA-Z\s]/', '', $cleaned); // Keep only letters and spaces
        $cleaned = trim(preg_replace('/\s+/', ' ', $cleaned)); // Normalize spaces
        
        $words = array_filter(explode(' ', $cleaned), function($w) {
            return strlen($w) > 0;
        });
        
        if (empty($words)) {
            return 'EVT';
        }
        
        // If single word, take first 5 chars
        if (count($words) == 1) {
            $prefix = strtoupper(substr($words[0], 0, 5));
        }
        // If two words, take 3 chars from first word
        elseif (count($words) == 2) {
            $prefix = strtoupper(substr($words[0], 0, 4));
        }
        // If more words, take first letter of first 2-3 significant words + first 2 chars of last meaningful word
        else {
            // Get initials of first 2 words + 2 chars of last
            $prefix = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
            $lastWord = end($words);
            $prefix .= strtoupper(substr($lastWord, 0, 2));
        }
        
        // Ensure minimum 3 chars
        if (strlen($prefix) < 3) {
            $prefix = str_pad($prefix, 3, 'X');
        }
        
        return $prefix;
    }

    public static function generateUniqueToken($eventId = null)
    {
        // Get event title for prefix
        $prefix = 'EVT';
        if ($eventId) {
            $event = Event::find($eventId);
            if ($event && $event->title) {
                $prefix = self::generatePrefixFromTitle($event->title);
            }
        }
        
        do {
            // Format: PREFIX-XXXXXX (6 alphanumeric chars)
            $token = $prefix . '-' . strtoupper(Str::random(6));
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
