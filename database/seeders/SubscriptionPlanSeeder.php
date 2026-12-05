<?php

namespace Database\Seeders;

use App\Models\SubscriptionPlan;
use Illuminate\Database\Seeder;

class SubscriptionPlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name'             => 'Starter',
                'description'      => 'Cocok untuk individu dan acara kecil',
                'price'            => 49000,
                'duration_days'    => 30,
                'quota_per_month'  => 100,
                'is_active'        => true,
                'sort_order'       => 1,
            ],
            [
                'name'             => 'Pro',
                'description'      => 'Untuk organisasi dan acara skala menengah',
                'price'            => 149000,
                'duration_days'    => 30,
                'quota_per_month'  => 500,
                'is_active'        => true,
                'sort_order'       => 2,
            ],
            [
                'name'             => 'Business',
                'description'      => 'Unlimited untuk perusahaan dan institusi',
                'price'            => 349000,
                'duration_days'    => 30,
                'quota_per_month'  => 2000,
                'is_active'        => true,
                'sort_order'       => 3,
            ],
        ];

        foreach ($plans as $plan) {
            SubscriptionPlan::updateOrCreate(['name' => $plan['name']], $plan);
        }

        $this->command->info('Subscription plans seeded.');
    }
}
