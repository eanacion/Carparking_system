<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ParkingSlotSeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('parking_slots')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $slots = [];

        for ($i = 1; $i <= 20; $i++) {
            $slots[] = [
                'location' => 'Slot ' . $i,
                'type'     => 'Regular',
                'capacity' => 1,
                'status'   => 'available',
            ];
        }

        DB::table('parking_slots')->insert($slots);
    }
}
