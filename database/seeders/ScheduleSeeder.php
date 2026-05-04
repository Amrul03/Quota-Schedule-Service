<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Schedule::insert([
            [
                'route_id'     => 1,
                'date'         => '2026-06-01',
                'max_quota'    => 50,
                'booked_quota' => 10,
                'status'       => 'available',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'route_id'     => 2,
                'date'         => '2026-06-01',
                'max_quota'    => 100,
                'booked_quota' => 100,
                'status'       => 'full',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'route_id'     => 3,
                'date'         => '2026-06-05',
                'max_quota'    => 75,
                'booked_quota' => 20,
                'status'       => 'available',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
        ]);
    }
}
