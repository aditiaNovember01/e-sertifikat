<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\GenerationJob;
use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class GenerateController extends Controller
{
    // ── Halaman generate single ───────────────
    public function single(Request $request)
    {
        $user = Auth::user()->load('activeSubscription.plan');
        $sub  = $user->activeSubscription;

        $templates = Template::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)
              ->orWhere('is_public', true);
        })->orderBy('name')->get();

        $selectedId = $request->query('template_id', $templates->first()?->id);
        $selected   = $templates->find($selectedId) ?? $templates->first();

        return view('customer.generate-single', compact('user', 'sub', 'templates', 'selected'));
    }

    // ── Preview live (GET, gambar PNG) ────────
    public function preview(Request $request)
    {
        $request->validate([
            'nama'        => 'required|string|max:100',
            'template_id' => 'required|integer',
        ]);

        $user     = Auth::user();
        $template = $this->resolveTemplate($request->integer('template_id'), $user->id);
        if (! $template) abort(404);

        $image = $this->renderCertificate($template, $request->input('nama'));

        return response($image->toPng())
            ->header('Content-Type', 'image/png')
            ->header('Cache-Control', 'no-store');
    }

    // ── Download single ───────────────────────
    public function download(Request $request)
    {
        $request->validate([
            'nama'        => 'required|string|max:100',
            'template_id' => 'required|integer',
        ]);

        $user = Auth::user()->load('activeSubscription.plan');
        $sub  = $user->activeSubscription;

        // Cek langganan
        if (! $sub || ! $sub->isActive()) {
            return back()->withErrors(['nama' => 'Langganan Anda tidak aktif.']);
        }

        // Cek kuota
        if ($sub->quotaRemaining() <= 0) {
            return back()->withErrors(['nama' => 'Kuota generate bulan ini telah habis.']);
        }

        $nama     = trim($request->input('nama'));
        $template = $this->resolveTemplate($request->integer('template_id'), $user->id);
        if (! $template) abort(404);

        // Generate & simpan GenerationJob
        $job = GenerationJob::create([
            'user_id'       => $user->id,
            'template_id'   => $template->id,
            'template_name' => $template->name,
            'type'          => 'single',
            'status'        => 'processing',
            'total_count'   => 1,
        ]);

        try {
            $image = $this->renderCertificate($template, $nama);
            $singleDir = storage_path('app/users/' . $user->id . '/single');
            if (! is_dir($singleDir)) {
                mkdir($singleDir, 0775, true);
            }
            $savedPath = $singleDir . '/job-' . $job->id . '.png';
            $image->save($savedPath);

            $sub->increment('quota_used_this_month');
            $job->update([
                'status'        => 'done',
                'success_count' => 1,
                'output_zip'    => $savedPath,
            ]);

            $filename = 'Sertifikat-' . $this->safeName($nama) . '.png';
            return response($image->toPng())
                ->header('Content-Type', 'image/png')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
        } catch (\Throwable $e) {
            $job->update(['status' => 'failed', 'failed_count' => 1]);
            return back()->withErrors(['nama' => 'Gagal generate sertifikat: ' . $e->getMessage()]);
        }
    }

    // ── Halaman bulk CSV ──────────────────────
    public function bulk(Request $request)
    {
        $user = Auth::user()->load('activeSubscription.plan');
        $sub  = $user->activeSubscription;

        $templates = Template::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)->orWhere('is_public', true);
        })->orderBy('name')->get();

        $jobs = GenerationJob::where('user_id', $user->id)
            ->where('type', 'bulk')
            ->latest()
            ->paginate(10);

        return view('customer.generate-bulk', compact('user', 'sub', 'templates', 'jobs'));
    }

    // ── Proses bulk dari CSV ──────────────────
    public function bulkProcess(Request $request)
    {
        $request->validate([
            'csv_file'    => 'required|file|mimes:csv,txt|max:2048',
            'template_id' => 'required|integer',
            'kolom_nama'  => 'nullable|string|max:50',
        ]);

        $user = Auth::user()->load('activeSubscription.plan');
        $sub  = $user->activeSubscription;

        if (! $sub || ! $sub->isActive()) {
            return back()->withErrors(['csv_file' => 'Langganan Anda tidak aktif.']);
        }

        $template = $this->resolveTemplate($request->integer('template_id'), $user->id);
        if (! $template) return back()->withErrors(['template_id' => 'Template tidak ditemukan.']);

        // Baca CSV
        $handle = fopen($request->file('csv_file')->getRealPath(), 'r');
        $header = fgetcsv($handle);
        if (! $header) { fclose($handle); return back()->withErrors(['csv_file' => 'File CSV kosong.']); }

        $kolomNama = $request->input('kolom_nama', '');
        $colIndex  = 0;
        if ($kolomNama !== '') {
            $found = array_search(strtolower(trim($kolomNama)), array_map('strtolower', array_map('trim', $header)));
            $colIndex = ($found !== false) ? (int)$found : 0;
        }

        $names        = [];
        $emptySkipped = 0;
        while (($row = fgetcsv($handle)) !== false) {
            $n = isset($row[$colIndex]) ? trim($row[$colIndex]) : '';
            if ($n !== '') {
                $names[] = $n;
            } else {
                $emptySkipped++;
            }
        }
        fclose($handle);

        if (empty($names)) {
            return back()->withErrors(['csv_file' => 'File CSV tidak berisi nama peserta sama sekali.']);
        }

        if (count($names) > 500) {
            return back()->withErrors(['csv_file' => 'Jumlah baris nama dalam file CSV melebihi batas maksimum 500 baris.']);
        }

        $remaining = $sub->quotaRemaining();
        $skipped   = 0;
        if (count($names) > $remaining) {
            $skipped = count($names) - $remaining;
            $names   = array_slice($names, 0, $remaining);
        }

        if (empty($names)) {
            return back()->withErrors(['csv_file' => 'Kuota bulan ini telah habis.']);
        }

        // Buat folder output terisolasi per user
        $folderName = date('Y-m-d_H-i-s') . '_' . $this->safeName($template->name);
        $folderPath = storage_path('app/users/' . $user->id . '/sertifikat/' . $folderName);
        mkdir($folderPath, 0775, true);

        $job = GenerationJob::create([
            'user_id'       => $user->id,
            'template_id'   => $template->id,
            'template_name' => $template->name,
            'type'          => 'bulk',
            'status'        => 'processing',
            'total_count'   => count($names),
            'output_folder' => $folderPath,
        ]);

        // Generate semua
        $success = 0; $failed = 0; $failedNames = [];
        foreach ($names as $nama) {
            try {
                $img  = $this->renderCertificate($template, $nama);
                $file = $folderPath . '/' . $this->safeName($nama) . '.png';
                $img->save($file);
                $success++;
            } catch (\Throwable $e) {
                $failed++;
                $failedNames[] = $nama;
            }
        }

        // Buat ZIP (termasuk ZIP valid apabila berhasil 0)
        $zipPath = $folderPath . '.zip';
        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true) {
            $pngFiles = glob($folderPath . '/*.png') ?: [];
            if (empty($pngFiles)) {
                $zip->addFromString('README.txt', 'Tidak ada sertifikat yang berhasil dibuat.');
            } else {
                foreach ($pngFiles as $f) {
                    $zip->addFile($f, basename($f));
                }
            }
            $zip->close();
        }

        $status = $failed === 0 ? 'done' : ($success > 0 ? 'partial' : 'failed');
        $job->update([
            'status'        => $status,
            'success_count' => $success,
            'failed_count'  => $failed,
            'failed_names'  => $failedNames ?: null,
            'output_zip'    => $zipPath,
        ]);

        if ($success > 0) {
            $sub->increment('quota_used_this_month', $success);
        }

        $msg = "Berhasil generate {$success} sertifikat.";
        if ($emptySkipped > 0) $msg .= " {$emptySkipped} baris kosong dilewati.";
        if ($skipped > 0)      $msg .= " {$skipped} nama ditolak karena kuota habis.";
        if ($failed > 0)       $msg .= " {$failed} nama gagal diproses.";

        return redirect()->route('customer.riwayat')->with('success', $msg);
    }

    // ── Download ZIP dari riwayat ─────────────
    public function downloadZip(GenerationJob $job)
    {
        if ($job->user_id !== Auth::id()) abort(403);
        if (! $job->output_zip || ! file_exists($job->output_zip)) abort(404);

        return response()->download($job->output_zip, $job->template_name . '.zip');
    }

    // ── Helpers ──────────────────────────────
    private function resolveTemplate(int $id, int $userId): ?Template
    {
        return Template::where('id', $id)
            ->where(function ($q) use ($userId) {
                $q->where('user_id', $userId)->orWhere('is_public', true);
            })->first();
    }

    private function renderCertificate(Template $template, string $nama)
    {
        $bgPath = Storage::disk('local')->path($template->background_path);
        if (! file_exists($bgPath)) {
            // fallback ke template lama jika ada
            $bgPath = public_path('assets/sertifikat/template.png');
        }

        $manager = new ImageManager(new Driver());
        $image   = $manager->read($bgPath);
        $w = $image->width();
        $h = $image->height();

        $elements = $template->text_elements ?: [[
            'type'  => 'name',
            'x_pct' => 50,
            'y_pct' => 45.5,
            'font'  => 'Italianno-Regular',
            'size'  => 150,
            'color' => '#0d1b3e',
            'align' => 'center',
        ]];

        foreach ($elements as $el) {
            $text     = $el['type'] === 'name' ? $nama : ($el['text'] ?? '');
            $x        = (int)($w * ($el['x_pct'] ?? 50) / 100);
            $y        = (int)($h * ($el['y_pct'] ?? 45) / 100);
            $fontFile = $this->resolveFontPath($el['font'] ?? 'Italianno-Regular');
            $size     = (int)($el['size'] ?? 100);
            $color    = $el['color'] ?? '#000000';
            $align    = $el['align'] ?? 'center';

            // Auto-shrink jika nama terlalu panjang
            $maxW = (int)($w * 0.80);
            while ($size > 30) {
                $bbox = imagettfbbox($size, 0, $fontFile, $text);
                if (abs($bbox[4] - $bbox[0]) <= $maxW) break;
                $size -= 4;
            }

            $image->text($text, $x, $y, function ($f) use ($fontFile, $size, $color, $align) {
                $f->filename($fontFile);
                $f->size($size);
                $f->color($color);
                $f->align($align);
                $f->valign('middle');
            });
        }

        return $image;
    }

    private function resolveFontPath(string $fontName): string
    {
        $map = [
            'Italianno-Regular'    => public_path('assets/fonts/Italianno-Regular.ttf'),
            'AlexBrush-Regular'    => public_path('assets/fonts/AlexBrush-Regular.ttf'),
            'GreatVibes-Regular'   => public_path('assets/fonts/GreatVibes-Regular.ttf'),
            'PinyonScript-Regular' => public_path('assets/fonts/PinyonScript-Regular.ttf'),
        ];
        return $map[$fontName] ?? ($map['Italianno-Regular'] ?? 'C:/Windows/Fonts/georgia.ttf');
    }

    private function safeName(string $name): string
    {
        return preg_replace('/[^a-zA-Z0-9\-_]/', '-', $name);
    }
}
