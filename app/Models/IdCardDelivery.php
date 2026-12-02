<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IdCardDelivery extends Model
{
    protected $fillable = ['delivery_date', 'title', 'notes', 'created_by'];

    protected $casts = ['delivery_date' => 'date'];

    public function items()
    {
        return $this->hasMany(IdCardDeliveryItem::class, 'delivery_id');
    }
}
