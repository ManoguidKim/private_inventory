<?php

namespace Database\Seeders;

use App\Models\Supplies\SupplyCategory;
use App\Models\Supplies\SupplyItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SupplyItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Resolve category IDs by slug so this seeder doesn't depend on hardcoded IDs
        $pistolAmmo  = SupplyCategory::where('slug', 'pistol-ammunition')->first();
        $rifleAmmo   = SupplyCategory::where('slug', 'rifle-ammunition')->first();
        $shotgunAmmo = SupplyCategory::where('slug', 'shotgun-ammunition')->first();
        $lessLethal  = SupplyCategory::where('slug', 'less-lethal-ammunition')->first();
        $cleaning    = SupplyCategory::where('slug', 'cleaning-supplies')->first();
        $accessories = SupplyCategory::where('slug', 'firearm-accessories')->first();
        $consumables = SupplyCategory::where('slug', 'general-consumables')->first();

        $items = [

            // ── Pistol Ammunition ──────────────────────────────
            [
                'category_id'      => $pistolAmmo?->id,
                'item_code'        => 'AMMO-9MM-FMJ',
                'name'             => '9mm FMJ 115gr',
                'brand'            => 'Armscor',
                'caliber'          => '9mm',
                'bullet_type'      => 'FMJ',
                'grain'            => 115,
                'unit_of_measure'  => 'box',
                'rounds_per_unit'  => 50,
                'reorder_level'    => 500,
                'unit_cost'        => 850.00,
                'description'      => 'Standard duty ammunition for service pistols.',
                'is_active'        => true,
            ],
            [
                'category_id'      => $pistolAmmo?->id,
                'item_code'        => 'AMMO-45ACP-FMJ',
                'name'             => '.45 ACP FMJ 230gr',
                'brand'            => 'Federal',
                'caliber'          => '.45 ACP',
                'bullet_type'      => 'FMJ',
                'grain'            => 230,
                'unit_of_measure'  => 'box',
                'rounds_per_unit'  => 50,
                'reorder_level'    => 200,
                'unit_cost'        => 1100.00,
                'description'      => 'Standard ammunition for .45 caliber service pistols.',
                'is_active'        => true,
            ],
            [
                'category_id'      => $pistolAmmo?->id,
                'item_code'        => 'AMMO-38SPL-FMJ',
                'name'             => '.38 Special FMJ 130gr',
                'brand'            => 'Armscor',
                'caliber'          => '.38 Special',
                'bullet_type'      => 'FMJ',
                'grain'            => 130,
                'unit_of_measure'  => 'box',
                'rounds_per_unit'  => 50,
                'reorder_level'    => 150,
                'unit_cost'        => 700.00,
                'description'      => 'Standard revolver ammunition.',
                'is_active'        => true,
            ],

            // ── Rifle Ammunition ───────────────────────────────
            [
                'category_id'      => $rifleAmmo?->id,
                'item_code'        => 'AMMO-556-FMJ',
                'name'             => '5.56mm NATO FMJ 62gr',
                'brand'            => 'Armscor',
                'caliber'          => '5.56mm',
                'bullet_type'      => 'FMJ',
                'grain'            => 62,
                'unit_of_measure'  => 'box',
                'rounds_per_unit'  => 30,
                'reorder_level'    => 300,
                'unit_cost'        => 950.00,
                'description'      => 'Standard rifle ammunition for M4/M16 platform.',
                'is_active'        => true,
            ],
            [
                'category_id'      => $rifleAmmo?->id,
                'item_code'        => 'AMMO-762-FMJ',
                'name'             => '7.62mm NATO FMJ 147gr',
                'brand'            => 'Federal',
                'caliber'          => '7.62mm',
                'bullet_type'      => 'FMJ',
                'grain'            => 147,
                'unit_of_measure'  => 'box',
                'rounds_per_unit'  => 20,
                'reorder_level'    => 150,
                'unit_cost'        => 1250.00,
                'description'      => 'Standard ammunition for designated marksman rifles.',
                'is_active'        => true,
            ],

            // ── Shotgun Ammunition ─────────────────────────────
            [
                'category_id'      => $shotgunAmmo?->id,
                'item_code'        => 'AMMO-12GA-00BUCK',
                'name'             => '12 Gauge 00 Buckshot',
                'brand'            => 'Armscor',
                'caliber'          => '12 Gauge',
                'bullet_type'      => 'Buckshot',
                'grain'            => null,
                'unit_of_measure'  => 'box',
                'rounds_per_unit'  => 25,
                'reorder_level'    => 100,
                'unit_cost'        => 600.00,
                'description'      => 'Standard 12 gauge buckshot shells.',
                'is_active'        => true,
            ],

            // ── Less-Lethal ────────────────────────────────────
            [
                'category_id'      => $lessLethal?->id,
                'item_code'        => 'AMMO-12GA-RUBBER',
                'name'             => '12 Gauge Rubber Buckshot',
                'brand'            => 'Condor Non-Lethal',
                'caliber'          => '12 Gauge',
                'bullet_type'      => 'Rubber',
                'grain'            => null,
                'unit_of_measure'  => 'box',
                'rounds_per_unit'  => 25,
                'reorder_level'    => 50,
                'unit_cost'        => 750.00,
                'description'      => 'Less-lethal crowd control ammunition.',
                'is_active'        => true,
            ],

            // ── Cleaning Supplies ──────────────────────────────
            [
                'category_id'      => $cleaning?->id,
                'item_code'        => 'CLN-CLP-001',
                'name'             => 'CLP Lubricant (Cleaner-Lubricant-Protectant)',
                'brand'            => 'Break-Free',
                'caliber'          => null,
                'bullet_type'      => null,
                'grain'            => null,
                'unit_of_measure'  => 'bottle',
                'rounds_per_unit'  => null,
                'reorder_level'    => 20,
                'unit_cost'        => 350.00,
                'description'      => '4 oz. multi-purpose firearm cleaning solution.',
                'is_active'        => true,
            ],
            [
                'category_id'      => $cleaning?->id,
                'item_code'        => 'CLN-BPX-001',
                'name'             => 'Bore Cleaning Patches',
                'brand'            => 'Generic',
                'caliber'          => null,
                'bullet_type'      => null,
                'grain'            => null,
                'unit_of_measure'  => 'pack',
                'rounds_per_unit'  => null,
                'reorder_level'    => 50,
                'unit_cost'        => 120.00,
                'description'      => 'Pack of 100 cotton bore cleaning patches.',
                'is_active'        => true,
            ],
            [
                'category_id'      => $cleaning?->id,
                'item_code'        => 'CLN-BRUSH-001',
                'name'             => 'Bore Cleaning Brush Set',
                'brand'            => 'Otis',
                'caliber'          => null,
                'bullet_type'      => null,
                'grain'            => null,
                'unit_of_measure'  => 'piece',
                'rounds_per_unit'  => null,
                'reorder_level'    => 15,
                'unit_cost'        => 280.00,
                'description'      => 'Multi-caliber bore brush cleaning set.',
                'is_active'        => true,
            ],

            // ── Accessories ────────────────────────────────────
            [
                'category_id'      => $accessories?->id,
                'item_code'        => 'ACC-MAG-9MM-17',
                'name'             => '9mm Pistol Magazine (17rd)',
                'brand'            => 'Glock',
                'caliber'          => '9mm',
                'bullet_type'      => null,
                'grain'            => null,
                'unit_of_measure'  => 'piece',
                'rounds_per_unit'  => null,
                'reorder_level'    => 30,
                'unit_cost'        => 1800.00,
                'description'      => 'Standard capacity magazine for Glock 9mm pistols.',
                'is_active'        => true,
            ],
            [
                'category_id'      => $accessories?->id,
                'item_code'        => 'ACC-HOLSTER-001',
                'name'             => 'Duty Holster - Universal',
                'brand'            => 'Safariland',
                'caliber'          => null,
                'bullet_type'      => null,
                'grain'            => null,
                'unit_of_measure'  => 'piece',
                'rounds_per_unit'  => null,
                'reorder_level'    => 10,
                'unit_cost'        => 2500.00,
                'description'      => 'Universal duty holster with retention.',
                'is_active'        => true,
            ],

            // ── General Consumables ─────────────────────────────
            [
                'category_id'      => $consumables?->id,
                'item_code'        => 'CON-GLOVES-001',
                'name'             => 'Tactical Gloves',
                'brand'            => 'Mechanix',
                'caliber'          => null,
                'bullet_type'      => null,
                'grain'            => null,
                'unit_of_measure'  => 'pair',
                'rounds_per_unit'  => null,
                'reorder_level'    => 20,
                'unit_cost'        => 450.00,
                'description'      => 'Tactical gloves for range and field use.',
                'is_active'        => true,
            ],
            [
                'category_id'      => $consumables?->id,
                'item_code'        => 'CON-EARPRO-001',
                'name'             => 'Ear Protection - Foam Plugs',
                'brand'            => 'Howard Leight',
                'caliber'          => null,
                'bullet_type'      => null,
                'grain'            => null,
                'unit_of_measure'  => 'pair',
                'rounds_per_unit'  => null,
                'reorder_level'    => 100,
                'unit_cost'        => 15.00,
                'description'      => 'Disposable foam ear plugs for range use.',
                'is_active'        => true,
            ],
            [
                'category_id'      => $consumables?->id,
                'item_code'        => 'CON-BATT-AA',
                'name'             => 'AA Batteries',
                'brand'            => 'Energizer',
                'caliber'          => null,
                'bullet_type'      => null,
                'grain'            => null,
                'unit_of_measure'  => 'pack',
                'rounds_per_unit'  => null,
                'reorder_level'    => 10,
                'unit_cost'        => 180.00,
                'description'      => 'Pack of 4 AA batteries for flashlights/equipment.',
                'is_active'        => true,
            ],
        ];

        foreach ($items as $data) {
            $data['uuid'] = (string) \Illuminate\Support\Str::uuid();

            $item = SupplyItem::updateOrCreate(
                ['item_code' => $data['item_code']],
                $data
            );

            $this->command->info("✔ Item created: {$item->name} ({$item->item_code})");
        }
    }
}
