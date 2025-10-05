<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Circle;
use App\Models\Operator;
use App\Models\Plan;
use App\Models\Voucher;
use App\Models\Session;
use App\Models\FeedbackCategory;
use App\Models\OperatorReview;
use App\Models\Feedback;

class FeedbackTestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a test circle
        $circle = Circle::firstOrCreate(
            ['name' => 'Test Circle'],
            [
                'description' => 'Test circle for feedback functionality',
                'status_key' => 'active',
                'premium_allowed' => true,
            ]
        );

        // Create a test operator
        $operator = Operator::firstOrCreate(
            ['phone' => '+1234567890'],
            [
                'circle_id' => $circle->id,
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'pin_hash' => bcrypt('1234'),
                'status_key' => 'active',
                'premium' => false,
                'verified_key' => 'verified',
                'show_reviews_public' => true,
            ]
        );

        // Create a test plan
        $plan = Plan::firstOrCreate(
            ['name' => 'Basic Plan'],
            [
                'minutes' => 60,
                'price_cents' => 50000, // $500.00
                'scope' => 'public',
                'speed_limit_kbps' => 1024,
                'active' => true,
            ]
        );

        // Create a test device
        $device = \App\Models\Device::firstOrCreate(
            ['imei' => '123456789012345'],
            [
                'circle_id' => $circle->id,
                'device_type_id' => 1, // Assuming device type 1 exists
                'make' => 'Test Device',
                'model' => 'Test Model',
                'android_version' => '11',
                'sim_carrier' => 'Test Carrier',
                'app_version' => '1.0.0',
                'max_concurrent' => 5,
                'status_key' => 'active',
            ]
        );

        // Create a test voucher
        $voucher = Voucher::firstOrCreate(
            ['code' => 'TEST1234'],
            [
                'plan_id' => $plan->id,
                'circle_id' => $circle->id,
                'issued_by_operator_id' => $operator->id,
                'status_key' => 'active',
                'issued_at' => now(),
                'expires_at' => now()->addDays(30),
            ]
        );

        // Create a test session
        $session = Session::firstOrCreate(
            ['voucher_id' => $voucher->id],
            [
                'device_id' => $device->id,
                'client_mac_suffix' => 'AA',
                'client_name' => 'Test Client',
                'started_at' => now()->subMinutes(30),
                'ends_at' => now()->addMinutes(30),
                'end_reason_key' => null,
            ]
        );

        // Create feedback categories
        $categories = [
            ['name' => 'Connection Speed', 'sort_order' => 1],
            ['name' => 'Customer Service', 'sort_order' => 2],
            ['name' => 'Network Stability', 'sort_order' => 3],
            ['name' => 'Pricing', 'sort_order' => 4],
            ['name' => 'Overall Experience', 'sort_order' => 5],
        ];

        foreach ($categories as $categoryData) {
            FeedbackCategory::firstOrCreate(
                ['name' => $categoryData['name']],
                [
                    'sort_order' => $categoryData['sort_order'],
                    'active' => true,
                ]
            );
        }

        // Create some sample feedback and reviews
        $sampleFeedback = [
            [
                'rating' => 5,
                'message' => 'Excellent service! Fast and reliable connection.',
                'is_public' => true,
            ],
            [
                'rating' => 4,
                'message' => 'Good service overall, minor connectivity issues.',
                'is_public' => true,
            ],
            [
                'rating' => 3,
                'message' => 'Average experience, could be better.',
                'is_public' => false,
            ],
        ];

        foreach ($sampleFeedback as $feedbackData) {
            $feedback = Feedback::create([
                'session_id' => $session->id,
                'voucher_id' => $voucher->id,
                'operator_id' => $operator->id,
                'rating' => $feedbackData['rating'],
                'category_id' => FeedbackCategory::where('name', 'Overall Experience')->first()->id,
                'message' => $feedbackData['message'],
                'contact_phone' => null,
                'private_to_admin' => !$feedbackData['is_public'],
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Test Seeder',
            ]);

            // Create public review if feedback is public
            if ($feedbackData['is_public']) {
                OperatorReview::create([
                    'operator_id' => $operator->id,
                    'feedback_id' => $feedback->id,
                    'rating' => $feedbackData['rating'],
                    'review_text' => $feedbackData['message'],
                    'is_public' => true,
                ]);
            }
        }

        $this->command->info('Feedback test data created successfully!');
        $this->command->info('Test voucher code: TEST1234');
        $this->command->info('Visit: http://your-domain/f/TEST1234');
    }
}
