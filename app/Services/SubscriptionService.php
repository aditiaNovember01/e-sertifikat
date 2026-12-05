<?php

namespace App\Services;

use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\User;

class SubscriptionService
{
    /**
     * Aktifkan langganan baru atau perpanjang langganan aktif milik pelanggan.
     */
    public function activateOrExtend(User $user, SubscriptionPlan $plan): Subscription
    {
        $activeSub = $user->activeSubscription()->first();

        if ($activeSub) {
            $newEndsAt = $activeSub->ends_at->copy()->addDays($plan->duration_days);
            $activeSub->update([
                'subscription_plan_id' => $plan->id,
                'ends_at'              => $newEndsAt->toDateString(),
            ]);

            return $activeSub->fresh('plan');
        }

        $startsAt = now()->startOfDay();
        $endsAt   = $startsAt->copy()->addDays($plan->duration_days);

        return Subscription::create([
            'user_id'               => $user->id,
            'subscription_plan_id'  => $plan->id,
            'starts_at'             => $startsAt->toDateString(),
            'ends_at'               => $endsAt->toDateString(),
            'status'                => 'active',
            'quota_used_this_month' => 0,
            'quota_reset_at'        => $startsAt->copy()->startOfMonth()->toDateString(),
        ]);
    }
}
