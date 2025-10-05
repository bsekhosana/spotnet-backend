<?php

namespace Database\Seeders\Initial;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LookupValuesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lookupValues = [
            // CircleStatus
            ['type' => 'CircleStatus', 'key' => 'active', 'label' => 'Active', 'active' => true, 'sort_order' => 1],
            ['type' => 'CircleStatus', 'key' => 'disabled', 'label' => 'Disabled', 'active' => true, 'sort_order' => 2],

            // OperatorStatus
            ['type' => 'OperatorStatus', 'key' => 'active', 'label' => 'Active', 'active' => true, 'sort_order' => 1],
            ['type' => 'OperatorStatus', 'key' => 'blocked', 'label' => 'Blocked', 'active' => true, 'sort_order' => 2],
            ['type' => 'OperatorStatus', 'key' => 'warning', 'label' => 'Warning', 'active' => true, 'sort_order' => 3],
            ['type' => 'OperatorStatus', 'key' => 'pending', 'label' => 'Pending', 'active' => true, 'sort_order' => 4],

            // DeviceStatus
            ['type' => 'DeviceStatus', 'key' => 'active', 'label' => 'Active', 'active' => true, 'sort_order' => 1],
            ['type' => 'DeviceStatus', 'key' => 'inactive', 'label' => 'Inactive', 'active' => true, 'sort_order' => 2],
            ['type' => 'DeviceStatus', 'key' => 'pending', 'label' => 'Pending', 'active' => true, 'sort_order' => 3],
            ['type' => 'DeviceStatus', 'key' => 'blocked', 'label' => 'Blocked', 'active' => true, 'sort_order' => 4],

            // PaymentMethod
            ['type' => 'PaymentMethod', 'key' => 'CASH', 'label' => 'Cash', 'active' => true, 'sort_order' => 1],
            ['type' => 'PaymentMethod', 'key' => 'SENDCASH', 'label' => 'SendCash', 'active' => true, 'sort_order' => 2],
            ['type' => 'PaymentMethod', 'key' => 'EFT', 'label' => 'Electronic Funds Transfer', 'active' => true, 'sort_order' => 3],

            // PaymentStatus
            ['type' => 'PaymentStatus', 'key' => 'pending', 'label' => 'Pending', 'active' => true, 'sort_order' => 1],
            ['type' => 'PaymentStatus', 'key' => 'approved', 'label' => 'Approved', 'active' => true, 'sort_order' => 2],
            ['type' => 'PaymentStatus', 'key' => 'rejected', 'label' => 'Rejected', 'active' => true, 'sort_order' => 3],

            // SessionEndReason
            ['type' => 'SessionEndReason', 'key' => 'time_expired', 'label' => 'Time Expired', 'active' => true, 'sort_order' => 1],
            ['type' => 'SessionEndReason', 'key' => 'operator', 'label' => 'Operator Ended', 'active' => true, 'sort_order' => 2],
            ['type' => 'SessionEndReason', 'key' => 'refund', 'label' => 'Refund Issued', 'active' => true, 'sort_order' => 3],
            ['type' => 'SessionEndReason', 'key' => 'error', 'label' => 'System Error', 'active' => true, 'sort_order' => 4],

            // VerificationStatus
            ['type' => 'VerificationStatus', 'key' => 'pending', 'label' => 'Pending Review', 'active' => true, 'sort_order' => 1],
            ['type' => 'VerificationStatus', 'key' => 'approved', 'label' => 'Approved', 'active' => true, 'sort_order' => 2],
            ['type' => 'VerificationStatus', 'key' => 'rejected', 'label' => 'Rejected', 'active' => true, 'sort_order' => 3],

            // RevenueModel
            ['type' => 'RevenueModel', 'key' => 'split', 'label' => 'Revenue Split', 'active' => true, 'sort_order' => 1],
            ['type' => 'RevenueModel', 'key' => 'daily', 'label' => 'Daily Fee', 'active' => true, 'sort_order' => 2],

            // VoucherStatus
            ['type' => 'VoucherStatus', 'key' => 'new', 'label' => 'New', 'active' => true, 'sort_order' => 1],
            ['type' => 'VoucherStatus', 'key' => 'active', 'label' => 'Active', 'active' => true, 'sort_order' => 2],
            ['type' => 'VoucherStatus', 'key' => 'expired', 'label' => 'Expired', 'active' => true, 'sort_order' => 3],
            ['type' => 'VoucherStatus', 'key' => 'refunded', 'label' => 'Refunded', 'active' => true, 'sort_order' => 4],
        ];

        foreach ($lookupValues as $value) {
            DB::table('lookup_values')->updateOrInsert(
                ['type' => $value['type'], 'key' => $value['key']],
                array_merge($value, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
