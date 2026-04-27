<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'is_admin', 'is_receptionist', 'google_id', 'avatar',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'is_admin'          => 'boolean',
        'is_receptionist'   => 'boolean',
    ];

    /**
     * Virtual "role" attribute for convenience.
     * Accepts: 'admin' | 'receptionist' | 'customer'
     */
    public function getRoleAttribute(): string
    {
        if ($this->is_admin)        return 'admin';
        if ($this->is_receptionist) return 'receptionist';
        return 'customer';
    }

    public function setRoleAttribute(string $value): void
    {
        $this->attributes['is_admin']        = $value === 'admin';
        $this->attributes['is_receptionist'] = $value === 'receptionist';
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
