<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\GenerationJob;
use Illuminate\Support\Facades\Auth;

class RiwayatController extends Controller
{
    public function index()
    {
        $jobs = GenerationJob::where('user_id', Auth::id())
            ->with('template')
            ->latest()
            ->paginate(20);

        return view('customer.riwayat', compact('jobs'));
    }

    public function downloadZip(GenerationJob $job)
    {
        if ($job->user_id !== Auth::id()) {
            abort(403);
        }

        if (! $job->output_zip || ! file_exists($job->output_zip)) {
            return back()->withErrors(['file' => 'File hasil generate tidak tersedia.']);
        }

        $safeTemplate = preg_replace('/[^a-zA-Z0-9\-_]/', '-', $job->template_name);
        $ext = $job->type === 'single' ? 'png' : 'zip';

        return response()->download($job->output_zip, $safeTemplate . '.' . $ext);
    }
}
