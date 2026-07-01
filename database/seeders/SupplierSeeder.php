<?php

namespace Database\Seeders;

use App\Models\Supplies\Supplier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = [
            [
                'name'           => 'PNP Logistics Support Service',
                'contact_person' => 'Juan Dela Cruz',
                'phone'          => '09171234567',
                'email'          => 'lss@pnp.gov.ph',
                'address'        => 'Camp Crame, Quezon City',
                'is_active'      => true,
                'remarks'        => 'Primary government issuance channel for ammunition.',
            ],
            [
                'name'           => 'Armscor Global Defense Inc.',
                'contact_person' => 'Maria Lopez',
                'phone'          => '09181234567',
                'email'          => 'sales@armscor.com',
                'address'        => 'Marikina City, Metro Manila',
                'is_active'      => true,
                'remarks'        => 'Local ammunition manufacturer and supplier.',
            ],
            [
                'name'           => 'Shooters Arms Industries Inc.',
                'contact_person' => 'Ricardo Santos',
                'phone'          => '09191234567',
                'email'          => 'info@shootersarms.com.ph',
                'address'        => 'Cebu City, Cebu',
                'is_active'      => true,
                'remarks'        => 'Firearms and accessories supplier.',
            ],
            [
                'name'           => 'Tactical Gear & Supplies Co.',
                'contact_person' => 'Liza Fernandez',
                'phone'          => '09201234567',
                'email'          => 'orders@tacticalgearph.com',
                'address'        => 'Pasig City, Metro Manila',
                'is_active'      => true,
                'remarks'        => 'Cleaning supplies, accessories, and consumables.',
            ],
            [
                'name'           => 'Local Hardware & General Merchandise',
                'contact_person' => 'Roberto Cruz',
                'phone'          => '09211234567',
                'email'          => null,
                'address'        => 'Bayambang, Pangasinan',
                'is_active'      => true,
                'remarks'        => 'Local supplier for general consumables and miscellaneous items.',
            ],
            [
                'name'           => 'Discontinued Surplus Trading',
                'contact_person' => 'N/A',
                'phone'          => null,
                'email'          => null,
                'address'        => null,
                'is_active'      => false,
                'remarks'        => 'No longer accredited supplier — kept for historical records.',
            ],
        ];

        foreach ($suppliers as $data) {
            $data['uuid'] = (string) \Illuminate\Support\Str::uuid();
            $supplier = Supplier::updateOrCreate(
                ['name' => $data['name']],
                $data
            );

            $this->command->info("✔ Supplier created: {$supplier->name}");
        }
    }
}
