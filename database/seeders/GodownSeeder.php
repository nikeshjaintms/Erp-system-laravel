<?php

namespace Database\Seeders;

use App\Models\Godown;
use Illuminate\Database\Seeder;

class GodownSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $godowns = [
            [
                'name' => 'SUMIT SHUTTERING STORE(GJ)',
                'code' => 'SSS-GJ',
                'city' => 'Ahmedabad',
                'address' => 'Plot 12-14, Shuttering Yard, GIDC Odhav, Ahmedabad, Gujarat - 382415',
                'incharge_name' => 'Sumit Patel',
                'contact_number' => '9825012345',
                'is_active' => true,
                'notes' => 'Primary Gujarat central depot & shuttering material fabrication store.',
            ],
            [
                'name' => 'Main Godown (Warehouse A)',
                'code' => 'WH-A',
                'city' => 'Surat',
                'address' => 'Ring Road Heavy Material Logistics Hub, Surat, Gujarat - 395002',
                'incharge_name' => 'Ramesh Shah',
                'contact_number' => '9825054321',
                'is_active' => true,
                'notes' => 'Heavy scaffolding pipes, props, and steel plate storage depot.',
            ],
            [
                'name' => 'Secondary Depot',
                'code' => 'DEP-02',
                'city' => 'Vadodara',
                'address' => 'Expressway Yard #4, Makarpura GIDC, Vadodara, Gujarat - 390010',
                'incharge_name' => 'Vikram Singh',
                'contact_number' => '9825098765',
                'is_active' => true,
                'notes' => 'Secondary dispatch depot for Central & North Gujarat projects.',
            ],
        ];

        foreach ($godowns as $data) {
            Godown::firstOrCreate(['code' => $data['code']], $data);
        }
    }
}
