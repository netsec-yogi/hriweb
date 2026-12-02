<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\AuditLogger;
use App\Services\MalwareScanner;
use App\Support\Emblem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Official emblem management. Uploads are raster only (PNG/JPEG/WebP; SVG is refused because it can carry script),
 * malware-scanned, and re-encoded server-side to PNG so metadata and polyglot payloads are stripped.
 * Every change is audited and the last ten emblems are kept so a change can be rolled back.
 */
class BrandingController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Branding', [
            'current' => Emblem::current(),
            'history' => Setting::get(Emblem::HISTORY_KEY, []),
        ]);
    }

    public function store(Request $request, MalwareScanner $scanner, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'file' => ['required', 'file', 'max:2048', 'mimes:png,jpg,jpeg,webp', 'extensions:png,jpg,jpeg,webp',
                'dimensions:min_width=64,min_height=64,max_width=4000,max_height=4000'],
            'alt' => ['required', 'string', 'min:3', 'max:150'],
        ]);
        $file = $request->file('file');
        if ($scanner->scan($file->getRealPath()) === 'infected') {
            $audit->log('branding.malware_blocked', null, null, ['name' => $file->getClientOriginalName()]);

            return back()->withErrors(['file' => 'The file was rejected by the malware scanner.']);
        }
        $img = @imagecreatefromstring((string) file_get_contents($file->getRealPath()));
        if (! $img) {
            return back()->withErrors(['file' => 'The image could not be read.']);
        }
        // Normalise: max 512px tall (header shows ~44px; 512 covers retina + social cards), keep transparency.
        $w = imagesx($img);
        $h = imagesy($img);
        if ($h > 512) {
            $img = imagescale($img, (int) round($w * 512 / $h), 512, IMG_BICUBIC);
            [$w, $h] = [imagesx($img), imagesy($img)];
        }
        imagealphablending($img, false);
        imagesavealpha($img, true);
        ob_start();
        imagepng($img, null, 9);
        $png = (string) ob_get_clean();
        imagedestroy($img);

        $path = 'branding/emblem-'.substr(hash('sha256', $png), 0, 16).'.png';
        Storage::disk('public')->put($path, $png);
        $entry = ['url' => Storage::disk('public')->url($path), 'path' => $path, 'alt' => $data['alt'], 'width' => $w, 'height' => $h,
            'uploaded_at' => now()->toIso8601String(), 'uploaded_by' => $request->user()->name];
        $this->activate($entry, $audit, 'branding.emblem_uploaded');

        return back()->with('success', 'Emblem updated. It is now live across the website.');
    }

    public function update(Request $request, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate(['alt' => ['required', 'string', 'min:3', 'max:150']]);
        $cur = Emblem::current();
        abort_unless($cur, 404);
        $this->activate([...$cur, 'alt' => $data['alt']], $audit, 'branding.emblem_alt_changed', false);

        return back()->with('success', 'Alternative text updated.');
    }

    /** Re-activate a previous emblem from history. */
    public function restore(Request $request, AuditLogger $audit): RedirectResponse
    {
        $path = (string) $request->validate(['path' => ['required', 'string']])['path'];
        $entry = collect(Setting::get(Emblem::HISTORY_KEY, []))->firstWhere('path', $path);
        abort_unless($entry && Storage::disk('public')->exists($path), 404);
        $this->activate($entry, $audit, 'branding.emblem_restored');

        return back()->with('success', 'Previous emblem restored.');
    }

    /** Revert to the built-in placeholder monogram. */
    public function destroy(AuditLogger $audit): RedirectResponse
    {
        $old = Emblem::current();
        Setting::put(Emblem::KEY, null);
        $this->flush();
        $audit->log('branding.emblem_removed', null, $old, null);

        return back()->with('success', 'Emblem removed; the placeholder monogram is shown.');
    }

    private function activate(array $entry, AuditLogger $audit, string $event, bool $toHistory = true): void
    {
        $old = Emblem::current();
        Setting::put(Emblem::KEY, $entry);
        if ($toHistory) {
            $history = collect(Setting::get(Emblem::HISTORY_KEY, []))->reject(fn ($h) => $h['path'] === $entry['path'])->prepend($entry);
            // Prune files that fall off the history (never the active one).
            $history->slice(10)->each(fn ($h) => Storage::disk('public')->delete($h['path']));
            Setting::put(Emblem::HISTORY_KEY, $history->take(10)->values()->all());
        }
        $this->flush();
        $audit->log($event, null, $old, $entry);
    }

    private function flush(): void
    {
        Cache::forget('site:emblem');
        Cache::forget('home:page'); // harmless if unused
    }
}
