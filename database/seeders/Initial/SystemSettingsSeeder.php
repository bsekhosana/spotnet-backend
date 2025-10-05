<?php

namespace Database\Seeders\Initial;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SystemSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // General settings
            ['group' => 'general', 'key' => 'heartbeat_interval_seconds', 'value' => json_encode(60), 'editable' => true],
            ['group' => 'general', 'key' => 'session_grace_window_seconds', 'value' => json_encode(120), 'editable' => true],
            ['group' => 'general', 'key' => 'default_phone_max_concurrent', 'value' => json_encode(5), 'editable' => true],

            // Toggle settings
            ['group' => 'toggles', 'key' => 'show_operator_reviews_public', 'value' => json_encode(true), 'editable' => true],
            ['group' => 'toggles', 'key' => 'send_device_alerts', 'value' => json_encode(false), 'editable' => true],

            // File settings
            ['group' => 'files', 'key' => 'max_upload_mb', 'value' => json_encode(10), 'editable' => true],
            ['group' => 'files', 'key' => 'allowed_mimes', 'value' => json_encode(['image/jpeg', 'image/png', 'application/pdf']), 'editable' => true],
        ];

        foreach ($settings as $setting) {
            DB::table('system_settings')->updateOrInsert(
                ['group' => $setting['group'], 'key' => $setting['key']],
                array_merge($setting, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
