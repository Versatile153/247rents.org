<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiBooking extends Model
{
    protected $fillable = [
        'user_id', 'start_date', 'end_date', 'special_requests',
        'total_price', 'status', 'invoice_path', 'delivery_location',
        'logistics_fee', 'handling_fee', 'caution_fee',
        'item_delivery_date', 'event_start_time', 'event_end_time',
        'event_purpose', 'phone_no', 'address', 'email'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'item_delivery_date' => 'date',
        'event_start_time' => 'datetime:H:i',
        'event_end_time' => 'datetime:H:i',
        'total_price' => 'decimal:2',
        'logistics_fee' => 'decimal:2',
        'handling_fee' => 'decimal:2',
        'caution_fee' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->belongsToMany(Item::class, 'multi_booking_items')
                    ->withPivot('quantity')
                    ->withTimestamps();
    }
}