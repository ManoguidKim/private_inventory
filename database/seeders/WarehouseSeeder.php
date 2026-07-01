<?php

namespace Database\Seeders;

use App\Models\Supplies\Warehouse;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WarehouseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $warehouses = [
            [
                'code'           => 'WH-MAIN',
                'name'           => 'Main Armory',
                'type'           => 'armory',
                'location'       => 'Municipal Hall, Ground Floor',
                'address'        => 'Bayambang, Pangasinan',
                'contact_number' => '09171234567',
                'is_active'      => true,
                'remarks'        => 'Primary storage for all firearms ammunition and consumables.',
            ],
            [
                'code'           => 'WH-DEPOT',
                'name'           => 'Field Supply Depot',
                'type'           => 'depot',
                'location'       => 'Barangay Poblacion, Supply Building',
                'address'        => 'Bayambang, Pangasinan',
                'contact_number' => '09181234567',
                'is_active'      => true,
                'remarks'        => 'Secondary depot for field operations and patrol units.',
            ],
            [
                'code'           => 'WH-SAT-1',
                'name'           => 'Satellite Storage - Station 1',
                'type'           => 'satellite',
                'location'       => 'PNP Station 1 Compound',
                'address'        => 'Bayambang, Pangasinan',
                'contact_number' => '09191234567',
                'is_active'      => true,
                'remarks'        => 'Small satellite stock point for quick deployment.',
            ],
            [
                'code'           => 'WH-FIELD',
                'name'           => 'Mobile Field Unit',
                'type'           => 'field',
                'location'       => 'Mobile / Temporary',
                'address'        => null,
                'contact_number' => '09201234567',
                'is_active'      => false,
                'remarks'        => 'Used only during special operations or deployments.',
            ],
        ];

        foreach ($warehouses as $data) {
            $data['uuid'] = (string) \Illuminate\Support\Str::uuid();
            $warehouse = Warehouse::updateOrCreate(
                ['code' => $data['code']],
                $data
            );

            $this->command->info("✔ Warehouse created: {$warehouse->name} ({$warehouse->code})");
        }
    }
}
