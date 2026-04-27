<?php

namespace Database\Factories;

use App\Enums\RoomStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class RoomFactory extends Factory
{
    public function definition(): array
    {
        return [
            'room_number'  => $this->faker->unique()->numerify('###'),
            'type'         => $this->faker->randomElement(['single', 'double', 'suite', 'deluxe']),
            'price'        => $this->faker->randomFloat(2, 50, 500),
            'description'  => $this->faker->sentence(),
            'status'       => RoomStatus::Available,
            'max_adults'   => $this->faker->numberBetween(1, 4),
            'max_children' => $this->faker->numberBetween(0, 2),
            'amenities'    => ['wifi', 'tv'],
            'cached_rating'=> null,
        ];
    }

    public function available(): static
    {
        return $this->state(['status' => RoomStatus::Available]);
    }

    public function maintenance(): static
    {
        return $this->state(['status' => RoomStatus::Maintenance]);
    }
}
