<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PocTask extends Model
{
    protected $fillable = [
        'title',
        'payload',
        'status',
        'attempts',
        'processed_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'processed_at' => 'datetime',
    ];
}
