<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';
    protected $fillable = ['title', 'place', 'from_date', 'to_date', 'image', 'description', 'registration_fee', 'is_view_on_web', 'is_view_on_size', 'size_name', 'total_view', 'total_like', 'total_comment', 'sequence', 'remark', 'is_active', 'created_by', 'updated_by', 'approved_by', 'rejected_by', 'approved_at', 'rejected_at'];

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
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
