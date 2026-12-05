<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionOrder;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    public function __construct(
        private readonly SubscriptionService $subscriptionService,
    ) {}

    public function index(Request $request)
    {
        $status = $request->query('status');

        $orders = SubscriptionOrder::with(['user', 'plan', 'reviewer'])
            ->when(in_array($status, ['pending', 'approved', 'rejected', 'cancelled'], true), fn($q) => $q->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $pendingCount = SubscriptionOrder::where('status', 'pending')->count();

        return view('admin.pembayaran', compact('orders', 'status', 'pendingCount'));
    }

    public function approve(SubscriptionOrder $order)
    {
        if ($order->status !== 'pending') {
            return back()->withErrors(['order' => 'Pesanan ini sudah diproses sebelumnya.']);
        }

        $order->load(['user', 'plan']);

        DB::transaction(function () use ($order): void {
            $this->subscriptionService->activateOrExtend($order->user, $order->plan);

            $order->update([
                'status'      => 'approved',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);
        });

        return back()->with(
            'success',
            "Pembayaran {$order->user->name} untuk paket {$order->plan->name} disetujui dan langganan diaktifkan."
        );
    }

    public function reject(Request $request, SubscriptionOrder $order)
    {
        if ($order->status !== 'pending') {
            return back()->withErrors(['order' => 'Pesanan ini sudah diproses sebelumnya.']);
        }

        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:255'],
        ]);

        $order->update([
            'status'      => 'rejected',
            'admin_note'  => filled($validated['admin_note'] ?? null) ? trim($validated['admin_note']) : 'Bukti pembayaran tidak valid atau belum diterima.',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', "Pesanan {$order->user->name} ditolak. Status langganan sebelumnya tetap dipertahankan.");
    }

    public function serveProof(SubscriptionOrder $order)
    {
        if (! $order->payment_proof_path || ! Storage::disk('local')->exists($order->payment_proof_path)) {
            abort(404);
        }

        return response()->file(Storage::disk('local')->path($order->payment_proof_path));
    }
}
