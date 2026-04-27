<?php

namespace App\Enums;

enum RoomStatus: string
{
    case Available   = 'available';
    case Booked      = 'booked';
    case Occupied    = 'occupied';
    case Maintenance = 'maintenance';
    case Cleaning    = 'cleaning';

    // Statuses that block a new booking
    public function isBookable(): bool
    {
        return $this === self::Available;
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
