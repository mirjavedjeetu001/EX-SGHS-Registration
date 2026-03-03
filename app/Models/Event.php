<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';
    protected $fillable = ['title', 'category', 'place', 'from_date', 'from_time', 'to_date', 'to_time', 'image', 'description', 'registration_fee', 'is_payment_required', 'guest_enabled', 'guest_fee', 'max_guests', 'guest_label', 'donation_enabled', 'donation_title', 'is_view_on_web', 'is_view_on_size', 'size_name', 'total_view', 'total_like', 'total_comment', 'sequence', 'remark', 'is_active', 'created_by', 'updated_by', 'approved_by', 'rejected_by', 'approved_at', 'rejected_at'];

    public function setSequenceAttribute($value)
    {
        $this->attributes['sequence'] = $value > 0 ? $value : 0;
    }

    public function setRegistrationFeeAttribute($value)
    {
        $this->attributes['registration_fee'] = $value > 0 ? $value : 0;
    }

    protected $casts = [
        'created_at' => 'datetime',
        'from_date' => 'date',
        'to_date' => 'date',
        'is_active' => 'boolean',
        'is_view_on_size' => 'boolean',
        'is_payment_required' => 'boolean',
        'guest_enabled' => 'boolean',
        'donation_enabled' => 'boolean',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function fields()
    {
        return $this->hasMany(EventField::class, 'event_id')->orderBy('sort_order');
    }

    public function activeFields()
    {
        return $this->hasMany(EventField::class, 'event_id')->where('is_active', true)->orderBy('sort_order');
    }

    public function registrations()
    {
        return $this->hasMany(EventRegistration::class, 'event_id');
    }
}
