<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TemplateController extends Controller
{
    private const ALLOWED_FONTS = [
        'Italianno-Regular',
        'AlexBrush-Regular',
        'GreatVibes-Regular',
        'PinyonScript-Regular',
    ];

    public function index()
    {
        $user = Auth::user()->load('activeSubscription');

        $myTemplates = Template::where('user_id', Auth::id())
            ->latest()
            ->get();

        $publicTemplates = Template::where('is_public', true)->latest()->get();

        return view('customer.templates', compact('user', 'myTemplates', 'publicTemplates'));
    }

    public function create()
    {
        $user = Auth::user()->load('activeSubscription');
        if (! $user->activeSubscription?->isActive()) {
            return redirect()->route('customer.templates')
                ->withErrors(['sub' => 'Langganan aktif diperlukan untuk membuat template baru.']);
        }

        return view('customer.template-create', compact('user'));
    }

    public function store(Request $request)
    {
        $user = Auth::user()->load('activeSubscription');
        if (! $user->activeSubscription?->isActive()) {
            return redirect()->route('customer.templates')
                ->withErrors(['sub' => 'Langganan aktif diperlukan untuk membuat template baru.']);
        }

        $request->validate([
            'name'       => 'required|string|max:100',
            'background' => 'required|file|mimes:png,jpg,jpeg|max:5120',
        ], [
            'name.required'       => 'Nama template wajib diisi.',
            'name.max'            => 'Nama template maksimal 100 karakter.',
            'background.required' => 'Gambar latar wajib diunggah.',
            'background.mimes'    => 'Format gambar latar harus PNG atau JPG.',
            'background.max'      => 'Ukuran gambar latar maksimal 5 MB.',
        ]);

        $file = $request->file('background');
        if (! $this->isValidImageContent($file)) {
            return back()->withErrors([
                'background' => 'File tidak dapat dibaca sebagai gambar PNG atau JPG yang utuh.',
            ])->withInput();
        }

        $path = $file->store('users/' . $user->id . '/templates', 'local');

        $elements = [[
            'type'  => 'name',
            'x_pct' => 50,
            'y_pct' => 45.5,
            'font'  => 'Italianno-Regular',
            'size'  => 150,
            'color' => '#0d1b3e',
            'align' => 'center',
        ]];

        $template = Template::create([
            'user_id'         => $user->id,
            'name'            => trim($request->input('name')),
            'background_path' => $path,
            'text_elements'   => $elements,
            'is_public'       => false,
        ]);

        return redirect()->route('customer.template.edit', $template)
            ->with('success', 'Template berhasil dibuat. Sesuaikan posisi nama di bawah.');
    }

    public function edit(Template $template)
    {
        if ($template->user_id !== Auth::id() || $template->is_public) {
            abort(403);
        }

        $fonts = self::ALLOWED_FONTS;

        return view('customer.template-edit', compact('template', 'fonts'));
    }

    public function update(Request $request, Template $template)
    {
        if ($template->user_id !== Auth::id() || $template->is_public) {
            abort(403);
        }

        $request->validate([
            'name'          => 'required|string|max:100',
            'text_elements' => 'required|json',
        ], [
            'name.required'          => 'Nama template wajib diisi.',
            'name.max'               => 'Nama template maksimal 100 karakter.',
            'text_elements.required' => 'Konfigurasi elemen teks wajib diisi.',
            'text_elements.json'     => 'Format elemen teks tidak valid.',
        ]);

        $elements = json_decode($request->input('text_elements'), true);
        if (! is_array($elements)) {
            return back()->withErrors(['text_elements' => 'Format elemen teks tidak valid.']);
        }

        if (count($elements) > 10) {
            return back()->withErrors(['text_elements' => 'Maksimal 10 elemen teks per template.']);
        }

        foreach ($elements as $index => $el) {
            $num   = $index + 1;
            $x     = $el['x_pct'] ?? null;
            $y     = $el['y_pct'] ?? null;
            $size  = $el['size'] ?? null;
            $color = (string) ($el['color'] ?? '');

            if (! is_numeric($x) || $x < 0 || $x > 100 || ! is_numeric($y) || $y < 0 || $y > 100) {
                return back()->withErrors(['text_elements' => "Posisi X/Y elemen #{$num} harus antara 0 dan 100%."]);
            }
            if (! is_numeric($size) || $size < 8 || $size > 200) {
                return back()->withErrors(['text_elements' => "Ukuran font elemen #{$num} harus antara 8 dan 200."]);
            }
            if (! preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $color)) {
                return back()->withErrors(['text_elements' => "Warna elemen #{$num} bukan kode warna CSS hex yang valid."]);
            }
        }

        $template->update([
            'name'          => trim($request->input('name')),
            'text_elements' => $elements,
        ]);

        return back()->with('success', 'Template berhasil disimpan.');
    }

    public function updateBackground(Request $request, Template $template)
    {
        if ($template->user_id !== Auth::id() || $template->is_public) {
            abort(403);
        }

        $request->validate([
            'background' => 'required|file|mimes:png,jpg,jpeg|max:5120',
        ], [
            'background.required' => 'Gambar latar wajib dipilih.',
            'background.mimes'    => 'Format gambar latar harus PNG atau JPG.',
            'background.max'      => 'Ukuran gambar latar maksimal 5 MB.',
        ]);

        $file = $request->file('background');
        if (! $this->isValidImageContent($file)) {
            return back()->withErrors([
                'background' => 'File tidak dapat dibaca sebagai gambar PNG atau JPG yang utuh.',
            ]);
        }

        $oldPath = $template->background_path;
        $newPath = $file->store('users/' . Auth::id() . '/templates', 'local');

        $template->update(['background_path' => $newPath]);

        if ($oldPath) {
            $stillReferenced = Template::where('id', '!=', $template->id)
                ->where('background_path', $oldPath)
                ->exists();
            if (! $stillReferenced) {
                Storage::disk('local')->delete($oldPath);
            }
        }

        return back()->with('success', 'Background berhasil diperbarui.');
    }

    public function serveBackground(Template $template)
    {
        if ($template->user_id !== Auth::id() && ! $template->is_public) {
            abort(403);
        }
        if (! $template->background_path || ! Storage::disk('local')->exists($template->background_path)) {
            abort(404);
        }

        return response()->file(Storage::disk('local')->path($template->background_path));
    }

    public function destroy(Template $template)
    {
        if ($template->user_id !== Auth::id() || $template->is_public) {
            abort(403);
        }

        $bgPath = $template->background_path;
        $template->delete();

        if ($bgPath) {
            $stillReferenced = Template::where('background_path', $bgPath)->exists();
            if (! $stillReferenced) {
                Storage::disk('local')->delete($bgPath);
            }
        }

        return redirect()->route('customer.templates')->with('success', 'Template berhasil dihapus.');
    }

    public function clone(Template $template)
    {
        if (! $template->is_public) {
            abort(403);
        }

        $user = Auth::user()->load('activeSubscription');
        if (! $user->activeSubscription?->isActive()) {
            return redirect()->route('customer.templates')
                ->withErrors(['sub' => 'Langganan aktif diperlukan untuk menyalin template publik.']);
        }

        $cloned = Template::create([
            'user_id'         => $user->id,
            'name'            => $template->name . ' (salinan)',
            'background_path' => $template->background_path,
            'text_elements'   => $template->text_elements,
            'is_public'       => false,
            'cloned_from'     => $template->id,
        ]);

        return redirect()->route('customer.template.edit', $cloned)
            ->with('success', 'Template berhasil disalin. Sesuaikan sesuai kebutuhan Anda.');
    }

    private function isValidImageContent(UploadedFile $file): bool
    {
        $info = @getimagesize($file->getRealPath());

        return is_array($info)
            && in_array($info[2] ?? null, [IMAGETYPE_PNG, IMAGETYPE_JPEG], true);
    }
}
