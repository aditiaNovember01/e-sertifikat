<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subscription extends Model
{
    protected $fillable = [
        'user_id', 'subscription_plan_id', 'starts_at', 'ends_at',
        'status', 'quota_used_this_month', 'quota_reset_at',
    ];

    protected function casts(): array
    {
        return [
            'starts_at'        => 'date',
            'ends_at'          => 'date',
            'quota_reset_at'   => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(SubscriptionPlan::class, 'subscription_plan_id');
    }

    public function isActive(): bool
    {
        return $this->status === 'active'
            && ! $this->ends_at->lt(now()->startOfDay());
    }

    // Kuota tersisa bulan ini (dengan auto-reset jika bulan berganti)
    public function quotaRemaining(): int
    {
        $this->resetQuotaIfNewMonth();
        return max(0, $this->plan->quota_per_month - $this->quota_used_this_month);
    }

    public function resetQuotaIfNewMonth(): void
    {
        $now = now()->startOfMonth()->toDateString();
        if (is_null($this->quota_reset_at) || $this->quota_reset_at->toDateString() !== $now) {
            $this->update([
                'quota_used_this_month' => 0,
                'quota_reset_at'        => $now,
            ]);
        }
    }
}
