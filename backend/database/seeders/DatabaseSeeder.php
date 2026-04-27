<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Room;
use App\Models\RoomImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    // Default image per room type (stored in storage/app/public/rooms/)
    private array $typeImages = [
        'single'  => 'rooms/room-single.jpg',
        'double'  => 'rooms/room-double.jpg',
        'suite'   => 'rooms/room-suite.jpg',
        'deluxe'  => 'rooms/room-deluxe.jpg',
    ];

    public function run(): void
    {
        // Admin user
        User::firstOrCreate(['email' => 'admin@hotel.com'], [
            'name'            => 'Admin',
            'password'        => Hash::make('password'),
            'phone'           => '1234567890',
            'is_admin'        => true,
            'is_receptionist' => false,
        ]);

        // Receptionist
        User::firstOrCreate(['email' => 'receptionist@hotel.com'], [
            'name'            => 'Receptionist',
            'password'        => Hash::make('password'),
            'phone'           => '0987654321',
            'is_admin'        => false,
            'is_receptionist' => true,
        ]);

        // Sample rooms with images
        $rooms = [
            ['room_number' => '101', 'type' => 'single',  'price' => 4500,  'description' => 'Cozy single room with city view.',    'status' => 'available'],
            ['room_number' => '102', 'type' => 'double',  'price' => 7200,  'description' => 'Spacious double room with balcony.',   'status' => 'available'],
            ['room_number' => '201', 'type' => 'suite',   'price' => 15000, 'description' => 'Luxury suite with living area.',       'status' => 'available'],
            ['room_number' => '202', 'type' => 'deluxe',  'price' => 10800, 'description' => 'Deluxe room with premium amenities.', 'status' => 'available'],
            ['room_number' => '301', 'type' => 'single',  'price' => 4000,  'description' => 'Budget-friendly single room.',        'status' => 'maintenance'],
            ['room_number' => '302', 'type' => 'double',  'price' => 8000,  'description' => 'Modern double room with garden view.', 'status' => 'available'],
            ['room_number' => '401', 'type' => 'suite',   'price' => 18000, 'description' => 'Presidential suite with panoramic view.', 'status' => 'available'],
            ['room_number' => '402', 'type' => 'deluxe',  'price' => 12000, 'description' => 'Deluxe corner room with twin beds.',  'status' => 'available'],
        ];

        foreach ($rooms as $data) {
            $room = Room::firstOrCreate(
                ['room_number' => $data['room_number']],
                $data
            );

            // Add default image if room has no images yet
            if ($room->images()->count() === 0) {
                $imagePath = $this->typeImages[$data['type']] ?? 'rooms/room-default.jpg';
                RoomImage::create([
                    'room_id'    => $room->id,
                    'image_path' => $imagePath,
                    'is_primary' => true,
                    'sort_order' => 0,
                ]);
            }
        }
    }
}
