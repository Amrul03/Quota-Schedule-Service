<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MountainSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Mountain::insert([
            [
                'name'         => 'Gunung Semeru',
                'location'     => 'Jawa Timur',
                'max_altitude' => 3676,
                'description'  => 'Gunung tertinggi di Pulau Jawa',
                'status'       => 'open',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'name'         => 'Gunung Bromo',
                'location'     => 'Jawa Timur',
                'max_altitude' => 2329,
                'description'  => 'Gunung berapi aktif yang populer',
                'status'       => 'open',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'name'         => 'Gunung Rinjani',
                'location'     => 'Nusa Tenggara Barat',
                'max_altitude' => 3726,
                'description'  => 'Gunung berapi di Pulau Lombok',
                'status'       => 'open',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
        ]);
    }
}
