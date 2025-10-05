<?php

namespace Database\Seeders\Initial;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FeedbackCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Speed issues', 'active' => true, 'sort_order' => 1],
            ['name' => 'No connection', 'active' => true, 'sort_order' => 2],
            ['name' => 'Rude operator', 'active' => true, 'sort_order' => 3],
            ['name' => 'Overcharged', 'active' => true, 'sort_order' => 4],
            ['name' => 'Other', 'active' => true, 'sort_order' => 5],
        ];

        foreach ($categories as $category) {
            DB::table('feedback_categories')->updateOrInsert(
                ['name' => $category['name']],
                array_merge($category, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
