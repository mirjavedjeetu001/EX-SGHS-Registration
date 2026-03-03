<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventField extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id', 'label', 'type', 'options', 'placeholder',
        'is_required', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'options'     => 'array',
        'is_required' => 'boolean',
        'is_active'   => 'boolean',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function values()
    {
        return $this->hasMany(EventFieldValue::class, 'event_field_id');
    }
}
