<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RouteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Route::insert([
            [
                'mountain_id'              => 1,
                'name'                     => 'Jalur Ranu Pani',
                'difficulty'               => 'hard',
                'distance_km'              => 16.50,
                'estimated_duration_hours' => 10,
                'description'              => 'Jalur resmi pendakian Semeru',
                'status'                   => 'active',
                'created_at'               => now(),
                'updated_at'               => now(),
            ],
            [
                'mountain_id'              => 2,
                'name'                     => 'Jalur Cemoro Lawang',
                'difficulty'               => 'easy',
                'distance_km'              => 5.00,
                'estimated_duration_hours' => 3,
                'description'              => 'Jalur utama menuju kawah Bromo',
                'status'                   => 'active',
                'created_at'               => now(),
                'updated_at'               => now(),
            ],
            [
                'mountain_id'              => 3,
                'name'                     => 'Jalur Senaru',
                'difficulty'               => 'medium',
                'distance_km'              => 22.00,
                'estimated_duration_hours' => 14,
                'description'              => 'Jalur populer pendakian Rinjani',
                'status'                   => 'active',
                'created_at'               => now(),
                'updated_at'               => now(),
            ],
        ]);
    }
}
