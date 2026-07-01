<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            // ── Super Admin ──────────────────────────────────────────
            [
                'name'        => 'Kim Manoguid',
                'email'       => 'kimmagatmanoguid@gmail.com',
                'password'    => Hash::make('password'),
                'role_name'   => 'superadmin',
            ],

            // ── Admin 1 ─────────────────────────────────────────────────
            [
                'name'        => 'Maria Santos',
                'email'       => 'admin@gmail.com',
                'password'    => Hash::make('password'),
                'role_name'   => 'admin',
                'warehouse_id' => 1, // Assigning the first warehouse to Admin 1
            ],

            // ── Admin 2 ─────────────────────────────────────────────────
            [
                'name'        => 'Maria2 Santos',
                'email'       => 'admin2@gmail.com',
                'password'    => Hash::make('password'),
                'role_name'   => 'admin',
                'warehouse_id' => 3, // Assigning the second warehouse to Admin 2  
            ],

            // ── Supply Officer ────────────────────────────────────────
            [
                'name'        => 'Jose Reyes',
                'email'       => 'supplyofficer@gmail.com',
                'password'    => Hash::make('password'),
                'role_name'   => 'supply_officer',
            ],

            // ── Custodian ─────────────────────────────────────────────
            [
                'name'        => 'Ana Dela Cruz',
                'email'       => 'custodian@gmail.com',
                'password'    => Hash::make('password'),
                'role_name'   => 'custodian',
            ],

            // ── Issuing Officer ───────────────────────────────────────
            [
                'name'        => 'Pedro Lim',
                'email'       => 'issuingofficer@gmail.com',
                'password'    => Hash::make('password'),
                'role_name'   => 'issuing_officer',
            ],

            // ── Viewer ────────────────────────────────────────────────
            [
                'name'        => 'Rosa Mendoza',
                'email'       => 'viewer@gmail.com',
                'password'    => Hash::make('password'),
                'role_name'   => 'viewer',
            ],
        ];

        foreach ($users as $data) {

            $roleName = $data['role_name'];
            unset($data['role_name']);

            $user = User::updateOrCreate(
                ['email' => $data['email']],
                $data
            );

            $user->syncRoles([$roleName]);

            $this->command->info("✔ {$user->name} → [{$roleName}]");
        }
    }
}
