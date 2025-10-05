<?php

namespace Database\Seeders;

use App\Models\Operator;
use App\Models\Device;
use App\Models\Circle;
use App\Models\DeviceType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🎯 Creating demo data...');

        // Ensure roles exist
        $this->ensureRolesExist();

        // Get INNER circle
        $innerCircle = Circle::where('name', 'INNER')->first();
        if (!$innerCircle) {
            $this->command->error('❌ INNER circle not found. Please run main seeders first.');
            return;
        }

        // Get PHONE device type
        $phoneType = DeviceType::where('code', 'PHONE')->first();
        if (!$phoneType) {
            $this->command->error('❌ PHONE device type not found. Please run main seeders first.');
            return;
        }

        // Create demo INNER operator
        $demoOperator = Operator::updateOrCreate(
            ['phone' => '+27987654321'],
            [
                'circle_id' => $innerCircle->id,
                'name' => 'Demo Inner Operator',
                'email' => 'demo.inner@spotnet.local',
                'pin_hash' => Hash::make('1234'),
                'status_key' => 'active',
                'premium' => true,
                'verified_key' => 'approved',
            ]
        );

        // Assign INNER_OPERATOR role
        try {
            $demoOperator->assignRole('INNER_OPERATOR');
            $this->command->info('✅ Assigned INNER_OPERATOR role');
        } catch (\Exception $e) {
            $this->command->warn('⚠️  Role assignment failed: ' . $e->getMessage());
            // Try to create and assign the role
            try {
                Role::create(['name' => 'INNER_OPERATOR']);
                $demoOperator->assignRole('INNER_OPERATOR');
                $this->command->info('✅ Created and assigned INNER_OPERATOR role');
            } catch (\Exception $e2) {
                $this->command->error('❌ Failed to assign role: ' . $e2->getMessage());
            }
        }

        $this->command->info("✅ Demo operator created: {$demoOperator->name}");

        // Create demo device
        $demoDevice = Device::updateOrCreate(
            ['imei' => '123456789012345'],
            [
                'circle_id' => $innerCircle->id,
                'device_type_id' => $phoneType->id,
                'make' => 'Samsung',
                'model' => 'Galaxy S21',
                'android_version' => '11.0',
                'sim_carrier' => 'Vodacom',
                'iccid' => '89445012345678901234',
                'msisdn' => '+27987654321',
                'app_version' => '1.0.0',
                'max_concurrent' => 5,
                'status_key' => 'active',
                'meta' => [
                    'demo_device' => true,
                    'created_by' => 'demo_seeder',
                ],
            ]
        );

        // Assign device to operator
        $demoOperator->devices()->syncWithoutDetaching([
            $demoDevice->id => [
                'assigned_at' => now(),
            ]
        ]);

        $this->command->info("✅ Demo device created: {$demoDevice->make} {$demoDevice->model}");

        $this->command->line('');
        $this->command->info('🎯 Demo Data Summary:');
        $this->command->line("   Operator: {$demoOperator->name}");
        $this->command->line("   Phone: {$demoOperator->phone}");
        $this->command->line("   PIN: 1234");
        $this->command->line("   Device: {$demoDevice->make} {$demoDevice->model}");
        $this->command->line("   IMEI: {$demoDevice->imei}");
        $this->command->line("   Device ID: {$demoDevice->id}");
        $this->command->line('');
        $this->command->info('🔗 You can now test with:');
        $this->command->line('   POST /api/v1/auth/login');
        $this->command->line('   {"phone": "+27987654321", "pin": "1234"}');
        $this->command->line('');
        $this->command->line('   GET /api/v1/devices/{device_id}/policy');
        $this->command->line("   GET /api/v1/devices/{$demoDevice->id}/policy");
    }

    /**
     * Ensure required roles exist
     */
    private function ensureRolesExist(): void
    {
        $roles = ['ADMIN', 'INNER_OPERATOR', 'OUTER_OPERATOR', 'AUDITOR'];

        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }
    }
}
