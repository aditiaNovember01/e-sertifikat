<?php

namespace Tests\Feature;

use App\Models\SubscriptionPlan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Landing page renders cleanly and shows active plans.
     */
    public function test_landing_page_renders_with_active_plans(): void
    {
        SubscriptionPlan::create([
            'name'            => 'Paket Event',
            'price'           => 75000,
            'duration_days'   => 30,
            'quota_per_month' => 200,
            'is_active'       => true,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('E-Sert')
            ->assertSee('Paket Event')
            ->assertSee(route('login'))
            ->assertSee(route('register'));
    }
}
