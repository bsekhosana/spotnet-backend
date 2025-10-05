<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $started = microtime(true);
        \DB::enableQueryLog();
        /* ---------------------------- */

        $this->call([
            // Initial system data (must run first)
            \Database\Seeders\Initial\LookupValuesSeeder::class,
            \Database\Seeders\Initial\SystemSettingsSeeder::class,
            \Database\Seeders\Initial\DeviceTypesSeeder::class,
            \Database\Seeders\Initial\FeedbackCategoriesSeeder::class,
            \Database\Seeders\Initial\CirclesSeeder::class,
            \Database\Seeders\Initial\RoleSeeder::class,

            // Existing seeders
            SettingSeeder::class,
            AdminSeeder::class,
            UserSeeder::class,

            // Demo data (optional - for testing)
            DemoDataSeeder::class,
        ]);

        /* ---------------------------- */
        \DB::disableQueryLog();
        $ended = microtime(true);

        $this->command->comment(
            sprintf('This seed ran %d queries in %.3f seconds.', count(\DB::getQueryLog()), ($ended - $started))
        );
    }
}
