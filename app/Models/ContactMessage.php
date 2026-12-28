<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'email',
        'service_type',
        'message',
        'pickup_address',
        'estimated_distance_km',
        'estimated_total',
        'is_read',
    ];

    protected function casts(): array
    {
        return [
            'estimated_distance_km' => 'float',
            'estimated_total' => 'float',
            'is_read' => 'boolean',
        ];
    }
}
