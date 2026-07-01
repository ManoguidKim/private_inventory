<?php

namespace Database\Seeders;

use App\Models\Supplies\SupplyCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SupplyCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name'        => 'Pistol Ammunition',
                'slug'        => 'pistol-ammunition',
                'type'        => 'ammunition',
                'description' => 'Ammunition for handguns/pistols (9mm, .45 ACP, .38 Special, etc.)',
                'is_active'   => true,
            ],
            [
                'name'        => 'Rifle Ammunition',
                'slug'        => 'rifle-ammunition',
                'type'        => 'ammunition',
                'description' => 'Ammunition for rifles (5.56mm, 7.62mm, etc.)',
                'is_active'   => true,
            ],
            [
                'name'        => 'Shotgun Ammunition',
                'slug'        => 'shotgun-ammunition',
                'type'        => 'ammunition',
                'description' => 'Shotgun shells (00 buckshot, slugs, birdshot)',
                'is_active'   => true,
            ],
            [
                'name'        => 'Less-Lethal Ammunition',
                'slug'        => 'less-lethal-ammunition',
                'type'        => 'ammunition',
                'description' => 'Rubber bullets, beanbag rounds, pepper balls',
                'is_active'   => true,
            ],
            [
                'name'        => 'Cleaning Supplies',
                'slug'        => 'cleaning-supplies',
                'type'        => 'cleaning_supply',
                'description' => 'Solvents, lubricants (CLP), bore patches, brushes',
                'is_active'   => true,
            ],
            [
                'name'        => 'Firearm Accessories',
                'slug'        => 'firearm-accessories',
                'type'        => 'accessory',
                'description' => 'Magazines, holsters, slings, optics',
                'is_active'   => true,
            ],
            [
                'name'        => 'General Consumables',
                'slug'        => 'general-consumables',
                'type'        => 'consumable',
                'description' => 'Batteries, gloves, ear protection, misc. supplies',
                'is_active'   => true,
            ],
        ];

        foreach ($categories as $data) {
            $data['uuid'] = (string) \Illuminate\Support\Str::uuid();
            $category = SupplyCategory::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );

            $this->command->info("✔ Category created: {$category->name}");
        }
    }
}
