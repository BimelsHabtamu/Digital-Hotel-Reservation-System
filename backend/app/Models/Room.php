<?php

namespace App\Models;

use App\Enums\RoomStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_number', 'type', 'price', 'description', 'status',
        'max_adults', 'max_children', 'amenities', 'cached_rating',
    ];

    protected $casts = [
        'price'         => 'decimal:2',
        'status'        => RoomStatus::class,
        'amenities'     => 'array',
        'cached_rating' => 'decimal:2',
        'max_adults'    => 'integer',
        'max_children'  => 'integer',
    ];

    public function isAvailable(): bool
    {
        return $this->status === RoomStatus::Available;
    }

    // ─── Relationships ───────────────────────────────────────────────────────────

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function images()
    {
        return $this->hasMany(RoomImage::class)->orderBy('sort_order');
    }

    public function primaryImage()
    {
        return $this->hasOne(RoomImage::class)->where('is_primary', true)->orderBy('sort_order');
    }

    // ─── Scopes ──────────────────────────────────────────────────────────────────

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', RoomStatus::Available);
    }
}
