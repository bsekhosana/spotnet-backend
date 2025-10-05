<?php

namespace Database\Seeders\Initial;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CirclesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create or update INNER circle
        $innerCircleId = Str::uuid();
        DB::table('circles')->updateOrInsert(
            ['name' => 'INNER'],
            [
                'id' => $innerCircleId,
                'name' => 'INNER',
                'description' => 'Internal circle for employee-operated devices',
                'status_key' => 'active',
                'premium_allowed' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Get the actual ID for INNER circle
        $innerCircle = DB::table('circles')->where('name', 'INNER')->first();
        $innerCircleId = $innerCircle->id;

        // Create or update OUTER circle
        $outerCircleId = Str::uuid();
        DB::table('circles')->updateOrInsert(
            ['name' => 'OUTER'],
            [
                'id' => $outerCircleId,
                'name' => 'OUTER',
                'description' => 'External circle for independent operators',
                'status_key' => 'active',
                'premium_allowed' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Get the actual ID for OUTER circle
        $outerCircle = DB::table('circles')->where('name', 'OUTER')->first();
        $outerCircleId = $outerCircle->id;

        // Create revenue profiles for INNER circle (split model, admin takes 100%)
        DB::table('revenue_profiles')->updateOrInsert(
            ['circle_id' => $innerCircleId, 'model_key' => 'split'],
            [
                'id' => Str::uuid(),
                'circle_id' => $innerCircleId,
                'model_key' => 'split',
                'split_percent' => 0, // Admin takes 100%, operators are employees
                'daily_fee_cents' => null,
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Create revenue profiles for OUTER circle
        // Active split profile (80/20)
        DB::table('revenue_profiles')->updateOrInsert(
            ['circle_id' => $outerCircleId, 'model_key' => 'split'],
            [
                'id' => Str::uuid(),
                'circle_id' => $outerCircleId,
                'model_key' => 'split',
                'split_percent' => 20, // Admin takes 20%, operators get 80%
                'daily_fee_cents' => null,
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Inactive daily fee profile (for future switching)
        DB::table('revenue_profiles')->updateOrInsert(
            ['circle_id' => $outerCircleId, 'model_key' => 'daily'],
            [
                'id' => Str::uuid(),
                'circle_id' => $outerCircleId,
                'model_key' => 'daily',
                'split_percent' => null,
                'daily_fee_cents' => 15000, // R15.00 per day
                'active' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
