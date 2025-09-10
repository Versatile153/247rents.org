<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiBookingItem extends Model
{
    protected $fillable = [
        'multi_booking_id', 
        'item_id', 
        'name', 
        'location', 
        'price_per_day',
        'type', 
        'category', 
        'amenities_description', 
        'rules', 
        'quantity', // Add quantity
        
    ];

    protected $casts = [
        'price_per_day' => 'decimal:2',
        'quantity' => 'integer', // Cast quantity as integer
        'discount' => 'integer', // Cast discount as integer
    ];

    public function multiBooking()
    {
        return $this->belongsTo(MultiBooking::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}