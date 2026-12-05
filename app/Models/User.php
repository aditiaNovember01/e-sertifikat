<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'whatsapp',
        'email_verified_at',
        'whatsapp_verified_at',
        'password',
        'google_id',
        'avatar',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at'    => 'datetime',
            'whatsapp_verified_at' => 'datetime',
            'password'             => 'hashed',
            'is_active'            => 'boolean',
        ];
    }

    // ── Helpers ──────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }

    // ── Relations ─────────────────────────────

    public function subscriptions(): HasMany
    {
        return $this->hasMany(\App\Models\Subscription::class);
    }

    public function activeSubscription(): HasOne
    {
        return $this->hasOne(\App\Models\Subscription::class)
            ->where('status', 'active')
            ->where('ends_at', '>=', now()->toDateString())
            ->latestOfMany();
    }

    public function templates(): HasMany
    {
        return $this->hasMany(\App\Models\Template::class);
    }

    public function generationJobs(): HasMany
    {
        return $this->hasMany(\App\Models\GenerationJob::class);
    }

    public function subscriptionOrders(): HasMany
    {
        return $this->hasMany(\App\Models\SubscriptionOrder::class);
    }
}
