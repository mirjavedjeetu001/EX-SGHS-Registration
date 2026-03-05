<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    use HasFactory;
    protected $fillable = [
        'batch','name','phone', 'email', 'category', 'purpose', 'donation_amount', 'remarks','payment_status', 'payment_method'
    ];
}
