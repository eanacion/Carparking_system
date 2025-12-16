<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'user_type', 
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // A user/driver has many reservations
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    // Reservations that this user created (as admin or as themselves)
    public function createdReservations()
    {
        return $this->hasMany(Reservation::class, 'created_by');
    }

    // Helpers for roles
    public function isDriver(): bool
    {
        return $this->usertype === 'driver';
    }

    public function isParkingAdmin(): bool
    {
        return $this->usertype === 'parking_admin';
    }

    public function isSystemAdmin(): bool
    {
        return $this->usertype === 'system_admin';
    }
}
