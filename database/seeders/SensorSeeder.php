<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Sensor;
use Carbon\Carbon;

class SensorSeeder extends Seeder
{
    public function run()
    {
        // Add missing columns if they don't exist
        if (!Schema::hasColumn('sensors', 'location_type')) {
            DB::statement('ALTER TABLE sensors ADD COLUMN location_type VARCHAR(20) AFTER longitude');
        }
        if (!Schema::hasColumn('sensors', 'description')) {
            DB::statement('ALTER TABLE sensors ADD COLUMN description TEXT AFTER location_type');
        }
        if (!Schema::hasColumn('sensors', 'installation_date')) {
            DB::statement('ALTER TABLE sensors ADD COLUMN installation_date DATE AFTER active');
        }

        // Update existing sensors (the ones you already inserted)
        $existingSensors = [
            'Colombo Fort' => [
                'location_type' => 'traffic',
                'description' => 'High traffic area near Fort Railway Station',
                'installation_date' => '2023-01-15'
            ],
            'Dehiwala' => [
                'location_type' => 'residential',
                'description' => 'Residential zone near Dehiwala Zoo',
                'installation_date' => '2023-02-10'
            ],
            'Bambalapitiya' => [
                'location_type' => 'coastal',
                'description' => 'Coastal monitoring station near Galle Face',
                'installation_date' => '2023-01-20'
            ],
            'Nugegoda' => [
                'location_type' => 'commercial',
                'description' => 'Busy commercial junction in suburban Colombo',
                'installation_date' => '2023-03-05'
            ],
            'Rajagiriya' => [
                'location_type' => 'residential',
                'description' => 'Urban residential area monitoring station',
                'installation_date' => '2023-02-28'
            ]
        ];

        foreach ($existingSensors as $name => $data) {
            Sensor::where('name', $name)->update($data);
        }

        // Add new strategic sensor locations
        $newSensors = [
            [
                'name' => 'Kolonnawa Industrial',
                'latitude' => 6.9286,
                'longitude' => 79.8918,
                'location_type' => 'industrial',
                'description' => 'Industrial zone air quality monitor near factories',
                'active' => true,
                'installation_date' => '2023-04-15',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Pettah Market',
                'latitude' => 6.9350,
                'longitude' => 79.8547,
                'location_type' => 'commercial',
                'description' => 'High density market area with heavy pedestrian traffic',
                'active' => true,
                'installation_date' => '2023-03-20',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Mount Lavinia Beach',
                'latitude' => 6.8279,
                'longitude' => 79.8647,
                'location_type' => 'coastal',
                'description' => 'Beachfront air quality station measuring sea breeze effects',
                'active' => true,
                'installation_date' => '2023-05-10',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Kotte Government Area',
                'latitude' => 6.9108,
                'longitude' => 79.8878,
                'location_type' => 'institutional',
                'description' => 'Monitoring station near government buildings',
                'active' => true,
                'installation_date' => '2023-04-01',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ];

        // Insert new sensors only if they don't exist
        foreach ($newSensors as $sensor) {
            Sensor::firstOrCreate(
                ['name' => $sensor['name']],
                $sensor
            );
        }

        $this->command->info('Successfully updated '.count($existingSensors).' existing sensors and added '.count($newSensors).' new sensors.');
    }
}