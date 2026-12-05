<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    public function index()
    {
        $plans = SubscriptionPlan::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.paket', compact('plans'));
    }

    public function store(Request $request)
    {
        $data = $this->validatePlan($request);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active']  = true;

        SubscriptionPlan::create($data);

        return back()->with('success', 'Paket berhasil ditambahkan.');
    }

    public function update(Request $request, SubscriptionPlan $plan)
    {
        $data = $this->validatePlan($request);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active']  = $request->boolean('is_active');

        $plan->update($data);

        return back()->with('success', 'Paket berhasil diperbarui.');
    }

    public function destroy(SubscriptionPlan $plan)
    {
        if ($plan->subscriptions()->count() > 0) {
            return back()->withErrors(['plan' => 'Tidak dapat menghapus paket yang masih digunakan pelanggan.']);
        }

        $plan->delete();

        return back()->with('success', 'Paket berhasil dihapus.');
    }

    private function validatePlan(Request $request): array
    {
        return $request->validate([
            'name'            => 'required|string|max:100',
            'description'     => 'nullable|string|max:500',
            'price'           => 'required|numeric|gt:0',
            'duration_days'   => 'required|integer|min:1|max:365',
            'quota_per_month' => 'required|integer|min:0|max:100000',
            'sort_order'      => 'nullable|integer|min:0|max:255',
        ], [
            'name.required'            => 'Nama paket wajib diisi.',
            'name.max'                 => 'Nama paket maksimal 100 karakter.',
            'price.required'           => 'Harga paket wajib diisi.',
            'price.numeric'            => 'Harga paket harus berupa angka.',
            'price.gt'                 => 'Harga paket harus lebih dari 0.',
            'duration_days.required'   => 'Durasi paket wajib diisi.',
            'duration_days.integer'    => 'Durasi paket harus berupa angka bulat.',
            'duration_days.min'        => 'Durasi paket minimal 1 hari.',
            'duration_days.max'        => 'Durasi paket maksimal 365 hari.',
            'quota_per_month.required' => 'Kuota bulanan wajib diisi.',
            'quota_per_month.integer'  => 'Kuota bulanan harus berupa angka bulat.',
            'quota_per_month.min'      => 'Kuota bulanan minimal 0.',
            'quota_per_month.max'      => 'Kuota bulanan maksimal 100.000.',
        ]);
    }
}
