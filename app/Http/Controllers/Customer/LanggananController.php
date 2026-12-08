<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionOrder;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LanggananController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user()->load('activeSubscription.plan');
        $sub  = $user->activeSubscription;

        if ($sub) {
            $sub->resetQuotaIfNewMonth();
        }

        $expiredSub = ! $sub
            ? $user->subscriptions()->with('plan')->latest('ends_at')->first()
            : null;

        $plans = SubscriptionPlan::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $orders = $user->subscriptionOrders()
            ->with('plan')
            ->latest()
            ->take(15)
            ->get();

        $selectedPlanId = $request->integer('plan') ?: $plans->first()?->id;

        return view('customer.langganan', compact(
            'user',
            'sub',
            'expiredSub',
            'plans',
            'orders',
            'selectedPlanId'
        ));
    }

    public function storeOrder(Request $request)
    {
        $validated = $request->validate([
            'subscription_plan_id' => ['required', 'exists:subscription_plans,id'],
            'payment_method'       => ['required', 'in:qris,seabank,dana,transfer_bank'],
            'payment_note'         => ['nullable', 'string', 'max:255'],
            'payment_proof'        => ['nullable', 'file', 'mimes:png,jpg,jpeg', 'max:5120'],
        ], [
            'subscription_plan_id.required' => 'Pilih paket langganan terlebih dahulu.',
            'subscription_plan_id.exists'   => 'Paket langganan tidak ditemukan.',
            'payment_method.required'       => 'Pilih metode pembayaran terlebih dahulu.',
            'payment_method.in'             => 'Metode pembayaran tidak valid.',
            'payment_note.max'              => 'Catatan pembayaran maksimal 255 karakter.',
            'payment_proof.mimes'           => 'Bukti transfer harus berupa file PNG atau JPG.',
            'payment_proof.max'             => 'Ukuran bukti transfer maksimal 5 MB.',
        ]);

        $plan = SubscriptionPlan::where('id', $validated['subscription_plan_id'])
            ->where('is_active', true)
            ->first();

        if (! $plan) {
            return back()->withErrors(['subscription_plan_id' => 'Paket langganan sedang tidak tersedia.']);
        }

        $user = Auth::user();

        if ($user->subscriptionOrders()->where('status', 'pending')->exists()) {
            return back()->withErrors([
                'order' => 'Anda masih memiliki pesanan yang menunggu verifikasi admin. Batalkan pesanan tersebut terlebih dahulu jika ingin memilih paket lain.',
            ]);
        }

        $proofPath = null;
        if ($request->hasFile('payment_proof')) {
            $file = $request->file('payment_proof');
            if (! $this->isValidImageContent($file)) {
                return back()->withErrors([
                    'payment_proof' => 'File bukti transfer bukan gambar PNG atau JPG yang valid.',
                ])->withInput();
            }

            $proofPath = $file->store('users/' . $user->id . '/payments', 'local');
        }

        SubscriptionOrder::create([
            'user_id'              => $user->id,
            'subscription_plan_id' => $plan->id,
            'amount'               => $plan->price,
            'status'               => 'pending',
            'payment_method'       => $validated['payment_method'] ?? 'qris',
            'payment_note'         => filled($validated['payment_note'] ?? null) ? trim($validated['payment_note']) : null,
            'payment_proof_path'   => $proofPath,
        ]);

        return redirect()->route('customer.langganan')
            ->with('status', "Pesanan paket {$plan->name} berhasil dikirim. Menunggu verifikasi transfer bank oleh Admin.");
    }

    public function cancelOrder(SubscriptionOrder $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->status !== 'pending') {
            return back()->withErrors(['order' => 'Hanya pesanan berstatus menunggu verifikasi yang dapat dibatalkan.']);
        }

        $order->update(['status' => 'cancelled']);

        return back()->with('status', 'Pesanan langganan dibatalkan. Status langganan Anda sebelumnya tetap dipertahankan.');
    }

    public function serveProof(SubscriptionOrder $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if (! $order->payment_proof_path || ! Storage::disk('local')->exists($order->payment_proof_path)) {
            abort(404);
        }

        return response()->file(Storage::disk('local')->path($order->payment_proof_path));
    }

    private function isValidImageContent(UploadedFile $file): bool
    {
        $info = @getimagesize($file->getRealPath());

        return is_array($info)
            && in_array($info[2] ?? null, [IMAGETYPE_PNG, IMAGETYPE_JPEG], true);
    }
}
