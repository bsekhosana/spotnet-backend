<?php

namespace App\Console\Commands;

use App\Services\SettingsService;
use Illuminate\Console\Command;

class ToggleSettingCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'spotnet:toggle-setting {group} {key} {value} {--editable : Mark setting as editable}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Quickly toggle or update a system setting';

    /**
     * Execute the console command.
     */
    public function handle(SettingsService $settingsService)
    {
        $group = $this->argument('group');
        $key = $this->argument('key');
        $value = $this->argument('value');
        $editable = $this->option('editable');

        $this->info("🔧 Updating setting: {$group}.{$key}");

        // Get current value
        $currentValue = $settingsService->get($group, $key);

        if ($currentValue !== null) {
            $this->line("   Current value: " . $this->formatValue($currentValue));
        } else {
            $this->line("   Current value: <fg=yellow>not set</>");
        }

        // Parse the new value
        $parsedValue = $this->parseValue($value);

        // Update the setting
        $settingsService->set($group, $key, $parsedValue, $editable);

        $this->line("   New value: " . $this->formatValue($parsedValue));
        $this->line("   Editable: " . ($editable ? 'Yes' : 'No'));
        $this->info('✅ Setting updated successfully!');

        // Show some helpful examples
        $this->line('');
        $this->line('💡 Common settings you might want to toggle:');
        $this->line('   php artisan spotnet:toggle-setting toggles show_operator_reviews_public true');
        $this->line('   php artisan spotnet:toggle-setting toggles send_device_alerts false');
        $this->line('   php artisan spotnet:toggle-setting general heartbeat_interval_seconds 30');
        $this->line('   php artisan spotnet:toggle-setting general session_grace_window_seconds 180');
        $this->line('   php artisan spotnet:toggle-setting general default_phone_max_concurrent 10');

        return 0;
    }

    /**
     * Parse the value argument into appropriate type
     */
    private function parseValue(string $value)
    {
        // Boolean values
        if (in_array(strtolower($value), ['true', 'false'])) {
            return strtolower($value) === 'true';
        }

        // Numeric values
        if (is_numeric($value)) {
            return str_contains($value, '.') ? (float) $value : (int) $value;
        }

        // JSON arrays/objects
        if (str_starts_with($value, '[') || str_starts_with($value, '{')) {
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                return $decoded;
            }
        }

        // String value
        return $value;
    }

    /**
     * Format value for display
     */
    private function formatValue($value): string
    {
        if (is_bool($value)) {
            return $value ? '<fg=green>true</>' : '<fg=red>false</>';
        }

        if (is_numeric($value)) {
            return "<fg=cyan>{$value}</>";
        }

        if (is_array($value)) {
            return '<fg=yellow>' . json_encode($value) . '</>';
        }

        return "<fg=white>\"{$value}\"</>";
    }
}
