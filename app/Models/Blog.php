<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;
    
     protected $fillable = ['title', 'author', 'content', 'short_description','image'];
     
     protected $casts = [
    'published_at' => 'datetime',
];

}
