<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PelangganController extends Controller
{
    public function __construct(
        private readonly SubscriptionService $subscriptionService,
    ) {}
    public function index(Request $request)
    {
        $search = $request->input('q');

        $users = User::where('role', 'customer')
            ->with(['activeSubscription.plan'])
            ->when($search, fn($q) => $q->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('whatsapp', 'like', "%{$search}%");
            }))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.pelanggan', compact('users', 'search'));
    }

    public function toggle(User $user)
    {
        if ($user->role !== 'customer') {
            abort(403);
        }

        $user->update(['is_active' => ! $user->is_active]);

        if (! $user->is_active) {
            DB::table('sessions')->where('user_id', $user->id)->delete();
        }

        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Akun {$user->name} berhasil {$status}.");
    }

    public function show(User $user)
    {
        if ($user->role !== 'customer') {
            abort(404);
        }

        $user->load([
            'activeSubscription.plan',
            'subscriptions' => fn($q) => $q->with('plan')->latest(),
            'templates',
            'generationJobs' => fn($q) => $q->latest()->take(10),
        ]);

        $totalSertifikat = (int) $user->generationJobs()
            ->whereIn('status', ['done', 'partial'])
            ->sum('success_count');

        $plans = SubscriptionPlan::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.pelanggan-detail', compact('user', 'totalSertifikat', 'plans'));
    }

    public function activateSubscription(Request $request, User $user)
    {
        if ($user->role !== 'customer') {
            abort(403);
        }

        $validated = $request->validate([
            'subscription_plan_id' => ['required', 'exists:subscription_plans,id'],
        ], [
            'subscription_plan_id.required' => 'Pilih paket langganan terlebih dahulu.',
            'subscription_plan_id.exists'   => 'Paket langganan tidak ditemukan.',
        ]);

        $plan = SubscriptionPlan::findOrFail($validated['subscription_plan_id']);
        $hadActive = (bool) $user->activeSubscription()->first();
        $subscription = $this->subscriptionService->activateOrExtend($user, $plan);

        $verb = $hadActive ? 'diperpanjang' : 'diaktifkan';

        return back()->with(
            'success',
            "Langganan paket {$plan->name} untuk {$user->name} {$verb} hingga {$subscription->ends_at->format('d M Y')}."
        );
    }
}
