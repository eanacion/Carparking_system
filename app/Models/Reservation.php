<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Carbon;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'parking_slot_id',
        'reservation_date',
        'start_time',
        'end_time',
        'status',
        'created_by',
        'cancelled_at',
        'notes',
        // 'system_parameter_id', // add if you’re using it in the table
    ];

    protected $casts = [
        'reservation_date' => 'date',
        'start_time'       => 'datetime:H:i',
        'end_time'         => 'datetime:H:i',
        'cancelled_at'     => 'datetime',
    ];

    // Reservation belongs to a user/driver
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Reservation belongs to a parking slot
    public function parkingSlot()
    {
        return $this->belongsTo(ParkingSlot::class);
    }

    // Reservation created by (could be admin)
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Optional: link to system parameter
    public function systemParameter()
    {
        return $this->belongsTo(SystemParameter::class, 'system_parameter_id');
    }

    // Scope: active reservations (not cancelled, in the future or ongoing)
    public function scopeActive($query)
    {
        return $query->where('status', '!=', 'cancelled');
    }

    // Scope: upcoming for given user
    public function scopeUpcomingForUser($query, $userId)
    {
        return $query
            ->where('user_id', $userId)
            ->whereDate('reservation_date', '>=', now()->toDateString())
            ->orderBy('reservation_date')
            ->orderBy('start_time');
    }

    // Check if this reservation can still be updated/cancelled
    public function canBeModified(): bool
    {
        $reservationDateTime = Carbon::parse(
            $this->reservation_date->format('Y-m-d') . ' ' . $this->start_time->format('H:i:s')
        );

        return now()->lt($reservationDateTime) && $this->status !== 'cancelled';
    }
}
