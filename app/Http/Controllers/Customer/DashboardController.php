<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user()->load(['activeSubscription.plan', 'templates', 'generationJobs']);

        // ── Subscription ──────────────────────────
        $sub  = $user->activeSubscription;
        $plan = $sub?->plan;

        if ($sub) {
            $sub->resetQuotaIfNewMonth();
        }

        $expiredSub = ! $sub
            ? $user->subscriptions()->with('plan')->latest('ends_at')->first()
            : null;

        $pendingOrder = $user->subscriptionOrders()
            ->with('plan')
            ->where('status', 'pending')
            ->latest()
            ->first();

        // ── Stats ─────────────────────────────────
        $totalSertifikat = (int) $user->generationJobs()
            ->whereIn('status', ['done', 'partial'])
            ->sum('success_count');

        $totalTemplate = $user->templates()->count();

        $totalRiwayat = $user->generationJobs()
            ->whereIn('status', ['done', 'partial', 'failed'])
            ->count();

        $kuotaTerpakai = $sub?->quota_used_this_month ?? 0;
        $kuotaTotal    = $plan?->quota_per_month ?? 0;

        // ── Riwayat terbaru (5 terakhir) ──────────
        $recentJobs = $user->generationJobs()
            ->with('template')
            ->latest()
            ->take(5)
            ->get();

        // ── Paket untuk banner/card (jika belum subscribe) ──
        $plans = ! $sub ? SubscriptionPlan::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get() : collect();

        return view('customer.dashboard', compact(
            'user',
            'sub',
            'plan',
            'expiredSub',
            'pendingOrder',
            'totalSertifikat',
            'totalTemplate',
            'totalRiwayat',
            'kuotaTerpakai',
            'kuotaTotal',
            'recentJobs',
            'plans'
        ));
    }
}
