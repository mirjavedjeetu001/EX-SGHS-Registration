<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FcmToken extends Model
{
    protected $table = 'fcm_tokens';

    protected $fillable = ['student_id', 'token', 'device_type'];

    public function student()
    {
        return $this->belongsTo(students::class, 'student_id');
    }
}
