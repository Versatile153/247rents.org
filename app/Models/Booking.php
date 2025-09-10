<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id', 'item_id', 'name', 'location', 'price_per_day',
        'type', 'category', 'amenities_description', 'rules',
        'start_date', 'end_date', 'guest_count', 'special_requests',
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
        'price_per_day' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}