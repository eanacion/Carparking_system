<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParkingSlot extends Model
{
    use HasFactory;

    protected $fillable = [
        'location',
        'type',
        'capacity',
        'status',
    ];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    // Scope: only available regular slots
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available')
                     ->where('type', 'Regular');
    }
}
