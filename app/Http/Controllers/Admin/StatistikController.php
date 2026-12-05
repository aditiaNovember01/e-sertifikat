<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GenerationJob;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StatistikController extends Controller
{
    public function index(Request $request)
    {
        // Kriteria 9.1: Metrik utama platform (selalu berupa angka, termasuk 0)
        $pelangganAktif = (int) User::where('role', 'customer')
            ->where('is_active', true)
            ->count();

        $subscriptionAktif = (int) User::where('role', 'customer')
            ->whereHas('activeSubscription')
            ->count();

        $sertifikatBulanIni = (int) GenerationJob::whereIn('status', ['done', 'partial'])
            ->whereBetween('created_at', [now()->startOfMonth(), now()])
            ->sum('success_count');

        $sertifikatTotal = (int) GenerationJob::whereIn('status', ['done', 'partial'])
            ->sum('success_count');

        // Kriteria 9.2 & 9.3: Filter rentang tanggal
        $startDateInput = $request->query('start_date');
        $endDateInput   = $request->query('end_date');

        $filteredStats = null;
        $filteredJobs  = collect();

        $validator = Validator::make($request->query(), [
            'start_date' => ['nullable', 'date'],
            'end_date'   => ['nullable', 'date'],
        ], [
            'start_date.date' => 'Format tanggal mulai tidak valid.',
            'end_date.date'   => 'Format tanggal akhir tidak valid.',
        ]);

        $validator->after(function ($validator) use ($startDateInput, $endDateInput): void {
            if (($startDateInput && ! $endDateInput) || (! $startDateInput && $endDateInput)) {
                $validator->errors()->add('start_date', 'Lengkapi kedua tanggal (tanggal mulai dan tanggal akhir) untuk memfilter.');
                return;
            }

            if ($startDateInput && $endDateInput && $validator->errors()->isEmpty()) {
                $start = Carbon::parse($startDateInput)->startOfDay();
                $end   = Carbon::parse($endDateInput)->endOfDay();
                if ($start->gt($end)) {
                    $validator->errors()->add('start_date', 'Tanggal mulai tidak boleh lebih besar dari tanggal akhir.');
                }
            }
        });

        if ($startDateInput || $endDateInput) {
            if (! $validator->fails()) {
                $start = Carbon::parse($startDateInput)->startOfDay();
                $end   = Carbon::parse($endDateInput)->endOfDay();

                $rangeQuery = GenerationJob::whereBetween('created_at', [$start, $end]);

                $filteredStats = [
                    'start_date' => $start->toDateString(),
                    'end_date'   => $end->toDateString(),
                    'sertifikat' => (int) (clone $rangeQuery)
                        ->whereIn('status', ['done', 'partial'])
                        ->sum('success_count'),
                    'jobs'       => (int) (clone $rangeQuery)->count(),
                ];

                $filteredJobs = (clone $rangeQuery)
                    ->with('user')
                    ->latest()
                    ->take(20)
                    ->get();
            }
        }

        $view = view('admin.statistik', compact(
            'pelangganAktif',
            'subscriptionAktif',
            'sertifikatBulanIni',
            'sertifikatTotal',
            'filteredStats',
            'filteredJobs',
            'startDateInput',
            'endDateInput'
        ));

        return $validator->fails()
            ? $view->withErrors($validator)
            : $view;
    }
}
