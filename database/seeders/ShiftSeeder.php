<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Shift;

class ShiftSeeder extends Seeder
{
    public function run(): void
    {
        $shifts = [
            ['name' => 'Morning Shift', 'start_time' => '08:00', 'end_time' => '14:00'],
            ['name' => 'Evening Shift', 'start_time' => '14:00', 'end_time' => '20:00'],
            ['name' => 'Night Shift',   'start_time' => '20:00', 'end_time' => '02:00'],
        ];

        foreach ($shifts as $shift) {
            Shift::create([
                'name' => $shift['name'],
                'start_time' => $shift['start_time'],
                'end_time' => $shift['end_time'],
                'status' => 'active',
            ]);
        }
    }
}
