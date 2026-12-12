<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Invoice;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Database\Seeder;

class HotelSeeder extends Seeder
{
    public function run(): void
    {
        $deluxe = RoomType::firstOrCreate(
            ['name' => 'Deluxe'],
            ['base_price' => 120.00, 'max_guests' => 2, 'description' => 'Spacious room with city view']
        );

        $suite = RoomType::firstOrCreate(
            ['name' => 'Suite'],
            ['base_price' => 220.00, 'max_guests' => 4, 'description' => 'Executive suite with living area']
        );

        $room101 = Room::firstOrCreate(
            ['room_number' => '101'],
            ['room_type_id' => $deluxe->id, 'floor' => 1, 'status' => 'available']
        );

        Room::firstOrCreate(
            ['room_number' => '201'],
            ['room_type_id' => $suite->id, 'floor' => 2, 'status' => 'available']
        );

        $guest = Guest::firstOrCreate(
            ['phone' => '09123456789'],
            ['full_name' => 'Kyaw Kyaw', 'email' => 'kyaw@example.com', 'id_number' => '10/KHTANA(N)123456']
        );

        $booking = Booking::firstOrCreate(
            [
                'room_id' => $room101->id,
                'guest_id' => $guest->id,
                'check_in_date' => '2026-12-15',
            ],
            [
                'check_out_date' => '2026-12-17',
                'status' => 'reserved',
            ]
        );

        Invoice::firstOrCreate(
            ['booking_id' => $booking->id],
            [
                'room_charge' => 240.00,
                'extra_charge' => 0.00,
                'total_amount' => 240.00,
                'payment_status' => 'unpaid',
            ]
        );
    }
}