<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'short_description',
        'long_description',
        'image_path',
        'location',
        'price_per_day',
        'rating',
        'item_type',
        'category',
        'discount',
        'tags',
        'amenities_description',
        'availability_days',
        'rules',
        'user_id',
        'approved',
    ];

    protected $casts = [
        'availability_days' => 'array',
        'price_per_day' => 'decimal:2',
        'rating' => 'decimal:1',
        'tags' => 'array',
        'discount' => 'integer',
    ];

    public function images()
    {
        return $this->hasMany(ItemImage::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'item_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($item) {
            if (empty($item->slug)) {
                $item->slug = Str::slug($item->name . '-' . Str::random(6));
            } else {
                $item->slug = Str::slug($item->slug);
            }
        });

        static::updating(function ($item) {
            if ($item->isDirty('name') && ! $item->isDirty('slug')) {
                $item->slug = Str::slug($item->name . '-' . Str::random(6));
            } elseif ($item->isDirty('slug')) {
                $item->slug = Str::slug($item->slug);
            }
        });
    }
}