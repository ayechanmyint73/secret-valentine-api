<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ValentineCard extends Model
{
    protected $fillable = [
        'short_code',
        'sender_name',
        'receiver_name',
        'message',
        'theme',
        'location',
        'expires_at',
        'views_count'
    ];
}
