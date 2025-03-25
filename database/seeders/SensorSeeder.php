<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sensor;

class SensorSeeder extends Seeder
{
    public function run()
    {
        Sensor::insert([
            ['sensor_id' => 'S001', 'location' => 'Colombo Fort', 'latitude' => 6.927079, 'longitude' => 79.861244, 'active' => 1],
            ['sensor_id' => 'S002', 'location' => 'Borella', 'latitude' => 6.9204, 'longitude' => 79.8791, 'active' => 1],
            ['sensor_id' => 'S003', 'location' => 'Nugegoda', 'latitude' => 6.8649, 'longitude' => 79.8997, 'active' => 1],
        ]);
    }
}
