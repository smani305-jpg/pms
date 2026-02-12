<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ParkingSlotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $slots = [];

        // Bike Slots (B-001 to B-200)
        for ($i = 1; $i <= 200; $i++) {
            $slots[] = [
                'slot_number' => 'B-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'vehicle_type' => 'bike',
                'is_occupied' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Car Slots (C-001 to C-100)
        for ($i = 1; $i <= 100; $i++) {
            $slots[] = [
                'slot_number' => 'C-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'vehicle_type' => 'car',
                'is_occupied' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Truck Slots (T-001 to T-020)
        for ($i = 1; $i <= 20; $i++) {
            $slots[] = [
                'slot_number' => 'T-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'vehicle_type' => 'truck',
                'is_occupied' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('parking_slots')->insert($slots);
    }
}
