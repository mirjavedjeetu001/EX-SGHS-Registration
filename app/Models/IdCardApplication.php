<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IdCardApplication extends Model
{
    use HasFactory;
    
    protected $table = 'id_card_applications';
    
    protected $fillable = [
        'student_id',
        'user_id',
        'phone',
        'name',
        'amount',
        'order_id',
        'payment_status',
        'application_status',
        'remark',
        'generated_at'
    ];
    
    protected $casts = [
        'amount' => 'decimal:2',
        'generated_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    /**
     * Get the student associated with this application
     */
    public function student()
    {
        return $this->belongsTo(students::class, 'student_id', 'id');
    }
    
    /**
     * Check if payment is completed
     */
    public function isPaid()
    {
        return $this->payment_status === 'paid';
    }
    
    /**
     * Check if ID card is generated
     */
    public function isGenerated()
    {
        return $this->application_status === 'generated';
    }
    
    /**
     * Scope for pending applications
     */
    public function scopePending($query)
    {
        return $query->where('payment_status', 'paid')
                     ->where('application_status', 'pending');
    }
    
    /**
     * Scope for generated applications
     */
    public function scopeGenerated($query)
    {
        return $query->where('application_status', 'generated');
    }
}
