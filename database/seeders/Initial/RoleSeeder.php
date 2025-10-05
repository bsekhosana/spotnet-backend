<?php

namespace Database\Seeders\Initial;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles
        $roles = [
            'ADMIN' => 'System Administrator',
            'INNER_OPERATOR' => 'Inner Circle Operator',
            'OUTER_OPERATOR' => 'Outer Circle Operator',
            'AUDITOR' => 'Auditor',
        ];

        foreach ($roles as $name => $description) {
            Role::updateOrCreate(
                ['name' => $name],
                ['guard_name' => 'sanctum']
            );
        }

        // Create basic permissions
        $permissions = [
            // Device management
            'view-devices',
            'create-devices',
            'update-devices',
            'delete-devices',

            // Operator management
            'view-operators',
            'create-operators',
            'update-operators',
            'delete-operators',

            // Voucher management
            'view-vouchers',
            'create-vouchers',
            'update-vouchers',
            'delete-vouchers',

            // Session management
            'view-sessions',
            'manage-sessions',

            // Payment management
            'view-payments',
            'create-payments',
            'approve-payments',

            // Circle management
            'view-circles',
            'manage-circles',

            // Settings management
            'view-settings',
            'update-settings',

            // Reports and auditing
            'view-reports',
            'audit-logs',
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['name' => $permission],
                ['guard_name' => 'sanctum']
            );
        }

        // Assign permissions to roles
        $adminRole = Role::where('name', 'ADMIN')->first();
        $adminRole->givePermissionTo(Permission::all());

        $innerOperatorRole = Role::where('name', 'INNER_OPERATOR')->first();
        $innerOperatorRole->givePermissionTo([
            'view-devices',
            'update-devices',
            'view-vouchers',
            'create-vouchers',
            'view-sessions',
            'manage-sessions',
            'view-payments',
            'create-payments',
            'view-circles',
        ]);

        $outerOperatorRole = Role::where('name', 'OUTER_OPERATOR')->first();
        $outerOperatorRole->givePermissionTo([
            'view-devices',
            'update-devices',
            'view-vouchers',
            'create-vouchers',
            'view-sessions',
            'manage-sessions',
            'view-payments',
            'create-payments',
            'view-circles',
        ]);

        $auditorRole = Role::where('name', 'AUDITOR')->first();
        $auditorRole->givePermissionTo([
            'view-devices',
            'view-operators',
            'view-vouchers',
            'view-sessions',
            'view-payments',
            'view-circles',
            'view-reports',
            'audit-logs',
        ]);

        // Create initial admin operator
        $innerCircle = DB::table('circles')->where('name', 'INNER')->first();

        if ($innerCircle) {
            $adminOperatorId = Str::uuid();

            DB::table('operators')->updateOrInsert(
                ['phone' => 'admin'],
                [
                    'id' => $adminOperatorId,
                    'circle_id' => $innerCircle->id,
                    'name' => 'System Administrator',
                    'phone' => 'admin',
                    'email' => 'admin@spotnet.local',
                    'pin_hash' => Hash::make('1234'), // Default PIN
                    'status_key' => 'active',
                    'premium' => true,
                    'verified_key' => 'approved',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            // Assign ADMIN role to the admin operator using model_has_roles table
            DB::table('model_has_roles')->updateOrInsert(
                [
                    'role_id' => $adminRole->id,
                    'model_type' => 'App\\Models\\Operator',
                    'model_id' => $adminOperatorId,
                ],
                [
                    'role_id' => $adminRole->id,
                    'model_type' => 'App\\Models\\Operator',
                    'model_id' => $adminOperatorId,
                ]
            );
        }
    }
}
