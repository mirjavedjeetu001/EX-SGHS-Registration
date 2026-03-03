<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventFieldValue extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_registration_id', 'event_field_id', 'value',
    ];

    public function field()
    {
        return $this->belongsTo(EventField::class, 'event_field_id');
    }

    public function registration()
    {
        return $this->belongsTo(EventRegistration::class, 'event_registration_id');
    }
}
