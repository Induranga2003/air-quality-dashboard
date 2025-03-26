<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sensor;
use Carbon\Carbon;

class SensorSeeder extends Seeder
{
    public function run()
    {
        // Define all sensors as new (including previously existing ones)
        $allSensors = [
            [
                'name' => 'Colombo Fort',
                'latitude' => 6.9335,
                'longitude' => 79.8506,
                'location_type' => 'traffic',
                'description' => 'High traffic area near Fort Railway Station',
                'active' => true,
                'installation_date' => '2023-01-15'
            ],
            [
                'name' => 'Dehiwala',
                'latitude' => 6.8572,
                'longitude' => 79.8650,
                'location_type' => 'residential',
                'description' => 'Residential zone near Dehiwala Zoo',
                'active' => true,
                'installation_date' => '2023-02-10'
            ],
            [
                'name' => 'Bambalapitiya',
                'latitude' => 6.9000,
                'longitude' => 79.8530,
                'location_type' => 'coastal',
                'description' => 'Coastal monitoring station near Galle Face',
                'active' => true,
                'installation_date' => '2023-01-20'
            ],
            [
                'name' => 'Nugegoda',
                'latitude' => 6.8698,
                'longitude' => 79.8993,
                'location_type' => 'commercial',
                'description' => 'Busy commercial junction in suburban Colombo',
                'active' => true,
                'installation_date' => '2023-03-05'
            ],
            [
                'name' => 'Rajagiriya',
                'latitude' => 6.9156,
                'longitude' => 79.8912,
                'location_type' => 'residential',
                'description' => 'Urban residential area monitoring station',
                'active' => true,
                'installation_date' => '2023-02-28'
            ],
            [
                'name' => 'Kolonnawa Industrial',
                'latitude' => 6.9286,
                'longitude' => 79.8918,
                'location_type' => 'industrial',
                'description' => 'Industrial zone air quality monitor near factories',
                'active' => true,
                'installation_date' => '2023-04-15'
            ],
            [
                'name' => 'Pettah Market',
                'latitude' => 6.9350,
                'longitude' => 79.8547,
                'location_type' => 'commercial',
                'description' => 'High-density market area with heavy pedestrian traffic',
                'active' => true,
                'installation_date' => '2023-03-20'
            ],
            [
                'name' => 'Mount Lavinia Beach',
                'latitude' => 6.8279,
                'longitude' => 79.8647,
                'location_type' => 'coastal',
                'description' => 'Beachfront air quality station measuring sea breeze effects',
                'active' => true,
                'installation_date' => '2023-05-10'
            ],
            [
                'name' => 'Kotte Government Area',
                'latitude' => 6.9108,
                'longitude' => 79.8878,
                'location_type' => 'institutional',
                'description' => 'Monitoring station near government buildings',
                'active' => true,
                'installation_date' => '2023-04-01'
            ]
        ];

        // Insert all sensors, ensuring they are new
        foreach ($allSensors as $sensor) {
            Sensor::create(array_merge($sensor, [
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]));
        }

        $this->command->info('Successfully added '.count($allSensors).' new sensors.');
    }
}
