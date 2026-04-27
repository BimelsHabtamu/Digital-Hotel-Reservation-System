<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'room_id', 'booking_id', 'rating', 'comment', 'status', 'admin_note',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    protected $appends = ['stars'];

    // ─── Relationships ───────────────────────────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class)->select('id', 'name');
    }

    public function room()
    {
        return $this->belongsTo(Room::class)->select('id', 'room_number', 'type');
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class)->select('id', 'check_in', 'check_out');
    }

    // ─── Scopes ──────────────────────────────────────────────────────────────────

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    // ─── Accessors ───────────────────────────────────────────────────────────────

    public function getStarsAttribute(): string
    {
        return str_repeat('★', $this->rating) . str_repeat('☆', 5 - $this->rating);
    }
}
