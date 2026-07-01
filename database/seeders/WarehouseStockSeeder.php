<?php

namespace Database\Seeders;

use App\Models\Supplies\SupplyItem;
use App\Models\Supplies\Warehouse;
use App\Models\Supplies\WarehouseStock;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WarehouseStockSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mainArmory = Warehouse::where('code', 'WH-MAIN')->first();
        $depot      = Warehouse::where('code', 'WH-DEPOT')->first();
        $satellite  = Warehouse::where('code', 'WH-SAT-1')->first();

        if (!$mainArmory || !$depot || !$satellite) {
            $this->command->warn('⚠ Required warehouses not found. Run WarehouseSeeder first.');
            return;
        }

        $stockByWarehouse = [
            $mainArmory->id => [
                'AMMO-9MM-FMJ'      => 400,
                'AMMO-45ACP-FMJ'    => 150,
                'AMMO-38SPL-FMJ'    => 80,
                'AMMO-556-FMJ'      => 250,
                'AMMO-762-FMJ'      => 100,
                'AMMO-12GA-00BUCK'  => 60,
                'AMMO-12GA-RUBBER'  => 25,
                'CLN-CLP-001'       => 35,
                'CLN-BPX-001'       => 80,
                'CLN-BRUSH-001'     => 18,
                'ACC-MAG-9MM-17'    => 40,
                'ACC-HOLSTER-001'   => 12,
                'CON-GLOVES-001'    => 25,
                'CON-EARPRO-001'    => 150,
                'CON-BATT-AA'       => 15,
            ],

            // Field Depot — moderate stock for patrol operations
            $depot->id => [
                'AMMO-9MM-FMJ'      => 120,
                'AMMO-45ACP-FMJ'    => 40,
                'AMMO-556-FMJ'      => 80,
                'AMMO-12GA-00BUCK'  => 20,
                'CLN-CLP-001'       => 8,      // below reorder level (intentional)
                'CON-GLOVES-001'    => 10,
                'CON-EARPRO-001'    => 40,
            ],

            // Satellite Storage - Station 1 — light stock, quick deployment
            $satellite->id => [
                'AMMO-9MM-FMJ'      => 50,
                'AMMO-556-FMJ'      => 30,
                'CLN-BPX-001'       => 15,
                'CON-EARPRO-001'    => 20,
            ],
        ];

        DB::transaction(function () use ($stockByWarehouse) {
            foreach ($stockByWarehouse as $warehouseId => $items) {
                foreach ($items as $itemCode => $quantity) {
                    $item = SupplyItem::where('item_code', $itemCode)->first();

                    if (!$item) {
                        $this->command->warn("⚠ Item not found: {$itemCode} — skipped.");
                        continue;
                    }

                    $stock = WarehouseStock::updateOrCreate(
                        [
                            'warehouse_id'   => $warehouseId,
                            'supply_item_id' => $item->id,
                        ],
                        [
                            'quantity'           => $quantity,
                        ]
                    );

                    $this->command->info(
                        "✔ Stock set: [WH#{$warehouseId}] {$item->name} → {$quantity} {$item->unit_of_measure}(s)"
                    );
                }
            }
        });

        $this->command->info('✔ Warehouse stock seeding complete.');
    }
}
