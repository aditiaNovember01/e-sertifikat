<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class TemplatePubController extends Controller
{
    private const ALLOWED_FONTS = [
        'Italianno-Regular',
        'AlexBrush-Regular',
        'GreatVibes-Regular',
        'PinyonScript-Regular',
    ];

    public function index()
    {
        $templates = Template::where('is_public', true)->latest()->get();
        $fonts = self::ALLOWED_FONTS;

        return view('admin.template-publik', compact('templates', 'fonts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:100',
            'background' => 'required|file|mimes:png,jpg,jpeg|max:10240',
        ], [
            'name.required'       => 'Nama template wajib diisi.',
            'name.max'            => 'Nama template maksimal 100 karakter.',
            'background.required' => 'Gambar latar wajib diunggah.',
            'background.mimes'    => 'Format gambar latar harus PNG atau JPG.',
            'background.max'      => 'Ukuran gambar latar maksimal 10 MB.',
        ]);

        $file = $request->file('background');
        if (! $this->isValidImageContent($file)) {
            return back()->withErrors([
                'background' => 'File tidak dapat dibaca sebagai gambar PNG atau JPG yang utuh.',
            ])->withInput();
        }

        $path = $file->store('public-templates', 'local');

        Template::create([
            'user_id'         => null,
            'name'            => trim($request->input('name')),
            'background_path' => $path,
            'text_elements'   => [[
                'type'  => 'name',
                'x_pct' => 50,
                'y_pct' => 45.5,
                'font'  => 'Italianno-Regular',
                'size'  => 150,
                'color' => '#0d1b3e',
                'align' => 'center',
            ]],
            'is_public' => true,
        ]);

        return back()->with('success', 'Template publik berhasil ditambahkan.');
    }

    public function serveBackground(Template $template)
    {
        if (! $template->is_public) {
            abort(404);
        }

        if (! $template->background_path || ! Storage::disk('local')->exists($template->background_path)) {
            abort(404);
        }

        return response()->file(Storage::disk('local')->path($template->background_path));
    }

    public function edit(Template $template)
    {
        if (! $template->is_public) {
            abort(404);
        }

        $fonts = self::ALLOWED_FONTS;

        return view('admin.template-publik-edit', compact('template', 'fonts'));
    }

    public function update(Request $request, Template $template)
    {
        if (! $template->is_public) {
            abort(404);
        }

        $request->validate([
            'name'          => 'required|string|max:100',
            'text_elements' => 'required|json',
        ], [
            'name.required'          => 'Nama template wajib diisi.',
            'name.max'               => 'Nama template maksimal 100 karakter.',
            'text_elements.required' => 'Konfigurasi elemen teks wajib diisi.',
            'text_elements.json'     => 'Format konfigurasi elemen teks tidak valid.',
        ]);

        $elements = json_decode($request->input('text_elements'), true);
        if (! is_array($elements)) {
            return back()->withErrors(['text_elements' => 'Format elemen teks tidak valid.']);
        }

        if (count($elements) > 10) {
            return back()->withErrors(['text_elements' => 'Maksimal 10 elemen teks per template.']);
        }

        foreach ($elements as $index => $el) {
            $num = $index + 1;
            $x = $el['x_pct'] ?? null;
            $y = $el['y_pct'] ?? null;
            $size = $el['size'] ?? null;
            $color = (string) ($el['color'] ?? '');

            if (! is_numeric($x) || $x < 0 || $x > 100 || ! is_numeric($y) || $y < 0 || $y > 100) {
                return back()->withErrors(['text_elements' => "Posisi X/Y elemen #{$num} harus di antara 0 dan 100%."]);
            }
            if (! is_numeric($size) || $size < 8 || $size > 200) {
                return back()->withErrors(['text_elements' => "Ukuran font elemen #{$num} harus di antara 8 dan 200."]);
            }
            if (! preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $color)) {
                return back()->withErrors(['text_elements' => "Warna elemen #{$num} harus berupa kode hex CSS yang valid (contoh: #0d1b3e)."]);
            }
        }

        $template->update([
            'name'          => trim($request->input('name')),
            'text_elements' => $elements,
        ]);

        return back()->with('success', 'Template publik berhasil diperbarui.');
    }

    public function updateBackground(Request $request, Template $template)
    {
        if (! $template->is_public) {
            abort(404);
        }

        $request->validate([
            'background' => 'required|file|mimes:png,jpg,jpeg|max:10240',
        ], [
            'background.required' => 'Gambar latar wajib dipilih.',
            'background.mimes'    => 'Format gambar latar harus PNG atau JPG.',
            'background.max'      => 'Ukuran gambar latar maksimal 10 MB.',
        ]);

        $file = $request->file('background');
        if (! $this->isValidImageContent($file)) {
            return back()->withErrors([
                'background' => 'File tidak dapat dibaca sebagai gambar PNG atau JPG yang utuh.',
            ]);
        }

        $oldPath = $template->background_path;
        $newPath = $file->store('public-templates', 'local');

        $template->update(['background_path' => $newPath]);

        // Pertahankan gambar lama jika masih dipakai salinan customer
        if ($oldPath) {
            $stillReferenced = Template::where('id', '!=', $template->id)
                ->where('background_path', $oldPath)
                ->exists();
            if (! $stillReferenced) {
                Storage::disk('local')->delete($oldPath);
            }
        }

        return back()->with('success', 'Background template publik berhasil diperbarui.');
    }

    public function destroy(Template $template)
    {
        if (! $template->is_public) {
            abort(404);
        }

        // Jangan hapus background jika masih dipakai salinan customer (cloned_from)
        $stillReferenced = Template::where('id', '!=', $template->id)
            ->where(function ($q) use ($template) {
                $q->where('cloned_from', $template->id)
                  ->orWhere('background_path', $template->background_path);
            })
            ->exists();

        if (! $stillReferenced && $template->background_path) {
            Storage::disk('local')->delete($template->background_path);
        }

        $template->delete();

        return back()->with('success', 'Template publik berhasil dihapus.');
    }

    private function isValidImageContent(UploadedFile $file): bool
    {
        $info = @getimagesize($file->getRealPath());

        return is_array($info)
            && in_array($info[2] ?? null, [IMAGETYPE_PNG, IMAGETYPE_JPEG], true);
    }
}
