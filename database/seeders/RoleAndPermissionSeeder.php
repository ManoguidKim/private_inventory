<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ── PERMISSIONS ────────────────────────────────────────────────

        $permissions = [

            // Warehouses
            'warehouse.view',
            'warehouse.create',
            'warehouse.edit',
            'warehouse.delete',

            // Supply Categories
            'supply_category.view',
            'supply_category.create',
            'supply_category.edit',
            'supply_category.delete',

            // Supply Items / Catalog
            'supply_item.view',
            'supply_item.create',
            'supply_item.edit',
            'supply_item.delete',

            // Suppliers
            'supplier.view',
            'supplier.create',
            'supplier.edit',
            'supplier.delete',

            // Stock Receipts
            'receipt.view',
            'receipt.create',
            'receipt.edit',
            'receipt.post',         // post/finalize a receipt → updates stock
            'receipt.cancel',

            // Stock Issuances
            'issuance.view',
            'issuance.view_any',
            'issuance.create',
            'issuance.approve',
            'issuance.release',
            'issuance.cancel',
            'issuance.delete',

            // Stock Returns
            'stock_return.view',
            'stock_return.view_any',
            'stock_return.create',
            'stock_return.delete',

            // Warehouse Transfers
            'transfer.view',
            'transfer.create',
            'transfer.approve',
            'transfer.complete',
            'transfer.cancel',
            'transfer.view_any',
            'transfer.delete',

            // Stock Adjustments
            'stock_adjustment.view',
            'stock_adjustment.view_any',
            'stock_adjustment.create',
            'stock_adjustment.approve',
            'stock_adjustment.reject',
            'stock_adjustment.delete',

            // Reports & Audit Trail
            'report.view',
            'transaction.view',     // view full ledger

            // Stock Card
            'stock_card.view',
            'stock_card.view_any',

            // Analytics
            'analytics.view',
            'analytics.view_any',

            // User Management
            'user.view',
            'user.create',
            'user.edit',
            'user.delete',
            'role.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
            $this->command->info("✔ Permission created: {$permission}");
        }

        // ── ROLES & PERMISSION ASSIGNMENT ──────────────────────────────

        // ── 1. Super Admin ──────────────────────────────
        // Full access to everything
        $superAdmin = Role::firstOrCreate(['name' => 'superadmin']);
        $superAdmin->syncPermissions(Permission::all());

        // ── 2. Admin ────────────────────────────────────
        // All inventory ops, cannot manage roles
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions([
            'warehouse.view',
            'warehouse.edit',
            'supply_item.view',
            'supply_category.view',
            'supplier.view',
            'receipt.view',
            'receipt.create',
            'receipt.edit',
            'receipt.post',
            'receipt.cancel',
            'issuance.view',
            'issuance.view_any',
            'issuance.create',
            'issuance.approve',
            'issuance.release',
            'issuance.cancel',
            'issuance.delete',
            'stock_return.view',
            'stock_return.view_any',
            'stock_return.create',
            'stock_return.delete',
            'transfer.view',
            'transfer.create',
            'transfer.approve',
            'transfer.complete',
            'transfer.cancel',
            'stock_adjustment.view',
            'stock_adjustment.create',
            'stock_adjustment.approve',
            'report.view',
            'transaction.view',
            'user.view',
            'user.create',
            'user.edit',

            'stock_card.view',

            // Analytics
            'analytics.view',
        ]);

        // ── 3. Supply Officer ────────────────────────────
        // Manages receipts, approves and releases issuances
        $supplyOfficer = Role::firstOrCreate(['name' => 'supply_officer']);
        $supplyOfficer->syncPermissions([
            'warehouse.view',
            'supply_item.view',
            'supply_item.create',
            'supply_item.edit',
            'supplier.view',
            'supplier.create',
            'supplier.edit',
            'receipt.view',
            'receipt.create',
            'receipt.edit',
            'receipt.post',
            'receipt.cancel',
            'issuance.view',
            'issuance.view_any',
            'issuance.create',
            'issuance.approve',
            'issuance.release',
            'issuance.cancel',
            'issuance.delete',
            'stock_return.view',
            'stock_return.view_any',
            'stock_return.create',
            'stock_return.delete',
            'transfer.view',
            'transfer.create',
            'transfer.approve',
            'transfer.complete',
            'stock_adjustment.view',
            'stock_adjustment.create',
            'report.view',
            'transaction.view',
        ]);

        // ── 4. Custodian ─────────────────────────────────
        // Manages stock in their assigned warehouse only
        $custodian = Role::firstOrCreate(['name' => 'custodian']);
        $custodian->syncPermissions([
            'warehouse.view',
            'supply_item.view',
            'supplier.view',
            'receipt.view',
            'receipt.create',
            'receipt.edit',
            'receipt.post',

            'issuance.view',
            'issuance.create',
            'issuance.approve',
            'issuance.release',

            'stock_return.view',
            'stock_return.view_any',
            'stock_return.create',
            'stock_return.delete',

            'transfer.view',
            'transfer.create',
            'stock_adjustment.view',
            'report.view',
            'transaction.view',
        ]);

        // ── 5. Issuing Officer ────────────────────────────
        // Creates and releases issuances only
        $issuingOfficer = Role::firstOrCreate(['name' => 'issuing_officer']);
        $issuingOfficer->syncPermissions([
            'warehouse.view',
            'supply_item.view',

            'issuance.view',
            'issuance.release',
            'issuance.delete',

            'stock_return.view',
            'stock_return.create',
            'stock_return.delete',

            'report.view',
            'transaction.view',
        ]);

        // ── 6. Viewer ─────────────────────────────────────
        // Read-only across all modules
        $viewer = Role::firstOrCreate(['name' => 'viewer']);
        $viewer->syncPermissions([
            'warehouse.view',
            'supply_item.view',
            'supplier.view',
            'receipt.view',
            'issuance.view',
            'stock_return.view',
            'transfer.view',
            'stock_adjustment.view',
            'report.view',
            'transaction.view',
        ]);

        $this->command->info('✔ Roles and permissions seeded.');
    }
}
