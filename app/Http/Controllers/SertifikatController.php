<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class SertifikatController extends Controller
{
    private string $templatePath;
    private string $fontPath;
    private int    $fontSize = 150;

    // Posisi nama: tengah horizontal, 45.5% dari atas
    private float $posX = 0.5;
    private float $posY = 0.455;

    public function __construct()
    {
        $this->templatePath = public_path('assets/sertifikat/template.png');

        $fonts = [
            public_path('assets/fonts/Italianno-Regular.ttf'),   // mirip Malou J Aguinaldo
            public_path('assets/fonts/PinyonScript-Regular.ttf'),
            public_path('assets/fonts/AlexBrush-Regular.ttf'),
            public_path('assets/fonts/GreatVibes-Regular.ttf'),
            'C:/Windows/Fonts/georgia.ttf',
        ];

        $this->fontPath = $fonts[0];
        foreach ($fonts as $f) {
            if (file_exists($f)) {
                $this->fontPath = $f;
                break;
            }
        }
    }

    // ─────────────────────────────────────────
    //  Halaman utama (single)
    // ─────────────────────────────────────────
    public function index()
    {
        return view('sertifikat');
    }

    // ─────────────────────────────────────────
    //  Preview live (single)
    // ─────────────────────────────────────────
    public function preview(Request $request)
    {
        $request->validate(['nama' => 'required|string|max:100']);

        return response($this->generateImage($request->input('nama'))->toPng())
            ->header('Content-Type', 'image/png')
            ->header('Cache-Control', 'no-store');
    }

    // ─────────────────────────────────────────
    //  Download single
    // ─────────────────────────────────────────
    public function download(Request $request)
    {
        $request->validate(['nama' => 'required|string|max:100']);

        $nama = $request->input('nama');
        $file = 'Sertifikat-' . $this->safeName($nama) . '.png';

        return response($this->generateImage($nama)->toPng())
            ->header('Content-Type', 'image/png')
            ->header('Content-Disposition', 'attachment; filename="' . $file . '"');
    }

    // ─────────────────────────────────────────
    //  Halaman bulk (CSV)
    // ─────────────────────────────────────────
    public function bulkIndex()
    {
        // Ambil daftar folder hasil generate (storage/app/sertifikat/*)
        $baseDir = storage_path('app/sertifikat');
        $folders = [];

        if (is_dir($baseDir)) {
            foreach (array_reverse(glob($baseDir . '/*', GLOB_ONLYDIR)) as $dir) {
                $folderName = basename($dir);
                $files      = glob($dir . '/*.png') ?: [];
                $folders[]  = [
                    'name'  => $folderName,
                    'count' => count($files),
                    'path'  => $dir,
                ];
            }
        }

        return view('sertifikat-bulk', compact('folders'));
    }

    // ─────────────────────────────────────────
    //  Generate dari CSV → folder baru
    // ─────────────────────────────────────────
    public function bulkGenerate(Request $request)
    {
        $request->validate([
            'csv_file'   => 'required|file|mimes:csv,txt|max:2048',
            'kolom_nama' => 'nullable|string|max:50',
        ]);

        $csvFile   = $request->file('csv_file');
        $kolomNama = $request->input('kolom_nama', ''); // nama header kolom, boleh kosong

        // Baca CSV
        $handle = fopen($csvFile->getRealPath(), 'r');
        if (!$handle) {
            return back()->withErrors(['csv_file' => 'Gagal membaca file CSV.']);
        }

        // Baris pertama = header
        $header = fgetcsv($handle);
        if (!$header) {
            fclose($handle);
            return back()->withErrors(['csv_file' => 'File CSV kosong.']);
        }

        // Tentukan index kolom nama
        $colIndex = 0;
        if ($kolomNama !== '') {
            $found = array_search(strtolower(trim($kolomNama)), array_map('strtolower', array_map('trim', $header)));
            $colIndex = ($found !== false) ? $found : 0;
        }

        // Baca semua nama
        $names = [];
        while (($row = fgetcsv($handle)) !== false) {
            $nama = isset($row[$colIndex]) ? trim($row[$colIndex]) : '';
            if ($nama !== '') {
                $names[] = $nama;
            }
        }
        fclose($handle);

        if (empty($names)) {
            return back()->withErrors(['csv_file' => 'Tidak ada nama yang ditemukan di CSV.']);
        }

        // Buat folder baru: storage/app/sertifikat/YYYY-MM-DD_HH-MM-SS_NamaFile
        $csvOriginal = pathinfo($csvFile->getClientOriginalName(), PATHINFO_FILENAME);
        $folderName  = date('Y-m-d_H-i-s') . '_' . $this->safeName($csvOriginal);
        $folderPath  = storage_path('app/sertifikat/' . $folderName);
        mkdir($folderPath, 0775, true);

        // Generate semua sertifikat
        $generated = 0;
        $errors    = [];
        foreach ($names as $nama) {
            try {
                $image    = $this->generateImage($nama);
                $filename = $folderPath . '/' . $this->safeName($nama) . '.png';
                $image->save($filename);
                $generated++;
            } catch (\Throwable $e) {
                $errors[] = $nama . ': ' . $e->getMessage();
            }
        }

        return redirect()->route('sertifikat.bulk.index')
            ->with('success', "Berhasil generate {$generated} sertifikat ke folder \"{$folderName}\".")
            ->with('errors_list', $errors);
    }

    // ─────────────────────────────────────────
    //  Download folder sebagai ZIP
    // ─────────────────────────────────────────
    public function bulkDownload(string $folder)
    {
        // Validasi nama folder (hindari path traversal)
        if (!preg_match('/^[\w\-]+$/', $folder)) {
            abort(404);
        }

        $folderPath = storage_path('app/sertifikat/' . $folder);
        if (!is_dir($folderPath)) {
            abort(404);
        }

        $zipPath = storage_path('app/sertifikat/' . $folder . '.zip');

        // Buat ZIP
        $zip   = new \ZipArchive();
        $open  = $zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        if ($open !== true) {
            abort(500, 'Gagal membuat file ZIP.');
        }

        foreach (glob($folderPath . '/*.png') as $file) {
            $zip->addFile($file, basename($file));
        }
        $zip->close();

        return response()->download($zipPath, $folder . '.zip')->deleteFileAfterSend(true);
    }

    // ─────────────────────────────────────────
    //  Hapus folder
    // ─────────────────────────────────────────
    public function bulkDelete(string $folder)
    {
        if (!preg_match('/^[\w\-]+$/', $folder)) {
            abort(404);
        }

        $folderPath = storage_path('app/sertifikat/' . $folder);
        if (is_dir($folderPath)) {
            foreach (glob($folderPath . '/*') as $file) {
                unlink($file);
            }
            rmdir($folderPath);
        }

        return redirect()->route('sertifikat.bulk.index')
            ->with('success', "Folder \"{$folder}\" berhasil dihapus.");
    }

    // ─────────────────────────────────────────
    //  Helper
    // ─────────────────────────────────────────
    private function generateImage(string $nama)
    {
        $manager = new ImageManager(new Driver());
        $image   = $manager->read($this->templatePath);

        $w = $image->width();
        $h = $image->height();

        $x        = (int)($w * $this->posX);
        $y        = (int)($h * $this->posY);
        $fontPath = $this->fontPath;

        // Lebar maksimal area nama = 80% dari lebar gambar
        $maxWidth = (int)($w * 0.80);

        // Auto-resize: mulai dari ukuran maksimal, turunkan sampai nama muat
        $fontSize = $this->fontSize;
        while ($fontSize > 40) {
            $bbox = imagettfbbox($fontSize, 0, $fontPath, $nama);
            $textWidth = abs($bbox[4] - $bbox[0]);
            if ($textWidth <= $maxWidth) {
                break;
            }
            $fontSize -= 5;
        }

        $image->text($nama, $x, $y, function ($font) use ($fontPath, $fontSize) {
            $font->filename($fontPath);
            $font->size($fontSize);
            $font->color('#0d1b3e');
            $font->align('center');
            $font->valign('middle');
        });

        return $image;
    }

    private function safeName(string $name): string
    {
        return preg_replace('/[^a-zA-Z0-9\-_]/', '-', $name);
    }
}
