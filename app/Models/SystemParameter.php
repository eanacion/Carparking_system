<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemParameter extends Model
{
    protected $fillable = [
        'max_reservation_hours',
        'max_active_reservations_per_user',
    ];

    // Always work with a single "global" row of settings
    public static function current(): self
    {
        return static::firstOrCreate(
            ['id' => 1],
            [
                'max_reservation_hours' => 8,  // default 8 hours
                'max_active_reservations_per_user' => 1,
            ]
        );
    }
}
