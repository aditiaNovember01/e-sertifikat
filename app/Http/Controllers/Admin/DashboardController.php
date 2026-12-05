<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GenerationJob;
use App\Models\SubscriptionOrder;
use App\Models\Template;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPelanggan     = User::where('role', 'customer')->count();
        $pelangganAktif     = User::where('role', 'customer')->where('is_active', true)->count();

        $subscriptionAktif  = User::where('role', 'customer')
            ->whereHas('activeSubscription')
            ->count();

        $sertifikatBulanIni = (int) GenerationJob::whereIn('status', ['done', 'partial'])
            ->whereBetween('created_at', [now()->startOfMonth(), now()])
            ->sum('success_count');

        $sertifikatTotal    = (int) GenerationJob::whereIn('status', ['done', 'partial'])
            ->sum('success_count');

        $templatePublik     = Template::where('is_public', true)->count();
        $pendingOrdersCount = SubscriptionOrder::where('status', 'pending')->count();

        // 10 pelanggan terbaru
        $recentUsers = User::where('role', 'customer')
            ->with('activeSubscription.plan')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalPelanggan',
            'pelangganAktif',
            'subscriptionAktif',
            'sertifikatBulanIni',
            'sertifikatTotal',
            'templatePublik',
            'pendingOrdersCount',
            'recentUsers'
        ));
    }
}
