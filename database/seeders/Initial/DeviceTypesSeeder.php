<?php

namespace Database\Seeders\Initial;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DeviceTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $deviceTypes = [
            ['code' => 'PHONE', 'label' => 'Smartphone', 'active' => true],
            ['code' => 'ROUTER', 'label' => 'WiFi Router', 'active' => true],
            ['code' => 'MIFI', 'label' => 'MiFi Device', 'active' => true],
            ['code' => 'TABLET', 'label' => 'Tablet', 'active' => true],
        ];

        foreach ($deviceTypes as $type) {
            DB::table('device_types')->updateOrInsert(
                ['code' => $type['code']],
                array_merge($type, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
