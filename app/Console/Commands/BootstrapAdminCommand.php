<?php

namespace App\Console\Commands;

use App\Models\Operator;
use App\Models\Circle;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class BootstrapAdminCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'spotnet:bootstrap-admin';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create an ADMIN operator with random PIN and assign default roles';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Bootstrapping SpotNet Admin...');

        // Check if admin already exists
        $existingAdmin = Operator::whereHas('roles', function ($query) {
            $query->where('name', 'ADMIN');
        })->first();

        if ($existingAdmin) {
            $this->warn("⚠️  Admin operator already exists: {$existingAdmin->name} ({$existingAdmin->phone})");
            if ($this->confirm('Do you want to create another admin?')) {
                // Continue with creation
            } else {
                $this->info('✅ Bootstrap cancelled.');
                return 0;
            }
        }

        // Get or create INNER circle
        $circle = Circle::where('name', 'INNER')->first();
        if (!$circle) {
            $this->error('❌ INNER circle not found. Please run seeders first.');
            return 1;
        }

        // Generate random PIN
        $pin = str_pad(random_int(1000, 9999), 4, '0', STR_PAD_LEFT);

        // Create admin operator
        $admin = Operator::create([
            'circle_id' => $circle->id,
            'name' => 'System Administrator',
            'phone' => '+27123456789',
            'email' => 'admin@spotnet.local',
            'pin_hash' => Hash::make($pin),
            'status_key' => 'active',
            'premium' => true,
            'verified_key' => 'approved',
        ]);

        // Ensure roles exist and assign ADMIN role
        $this->ensureRolesExist();
        $admin->assignRole('ADMIN');

        $this->info('✅ Admin operator created successfully!');
        $this->line('');
        $this->line('📋 Admin Details:');
        $this->line("   Name: {$admin->name}");
        $this->line("   Phone: {$admin->phone}");
        $this->line("   Email: {$admin->email}");
        $this->line("   PIN: <fg=yellow>{$pin}</>");
        $this->line("   ID: {$admin->id}");
        $this->line('');
        $this->warn('🔐 IMPORTANT: Save this PIN securely! It will not be shown again.');
        $this->line('');
        $this->info('🎯 You can now login with:');
        $this->line("   POST /api/v1/auth/login");
        $this->line("   {\"phone\": \"{$admin->phone}\", \"pin\": \"{$pin}\"}");

        return 0;
    }

    /**
     * Ensure all required roles exist
     */
    private function ensureRolesExist(): void
    {
        $roles = ['ADMIN', 'INNER_OPERATOR', 'OUTER_OPERATOR', 'AUDITOR'];

        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

        $this->info('✅ Roles verified/created');
    }
}
