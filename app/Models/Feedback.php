<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;
protected $table = 'feedbacks';

    // Allow mass assignment for the message field
    protected $fillable = ['message'];
}
