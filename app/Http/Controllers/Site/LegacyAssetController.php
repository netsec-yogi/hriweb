<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Media;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Serves migrated legacy files (PDFs, images) at their original URLs.
 * In production Nginx serves these directly via try_files; this is the safe fallback.
 */
class LegacyAssetController extends Controller
{
    private const ALLOWED = ['pdf', 'png', 'jpg', 'jpeg', 'gif', 'webp', 'svg', 'ico', 'txt', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'zip'];

    public function serve(string $path): Response
    {
        $doc = Document::where('public_path', $path)->where('is_public', true)->first();
        if ($doc) {
            return Storage::disk($doc->disk)->response($doc->path, basename($path), ['Content-Type' => $doc->mime]);
        }

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $base = realpath(config('hri.legacy_assets_path'));
        if (! in_array($ext, self::ALLOWED, true) || str_contains($path, "\0")) {
            abort(404);
        }
        $full = $base ? realpath($base.'/'.ltrim(rawurldecode($path), '/')) : false;
        // Path-traversal guard: the resolved file must stay inside the asset root.
        if (! $full || ! str_starts_with($full, $base.DIRECTORY_SEPARATOR) || ! is_file($full)) {
            // Image migrated to the media library and the old file retired: send old links to the managed copy.
            if ($m = Media::publicOnly()->where('legacy_path', '/'.ltrim(rawurldecode($path), '/'))->first()) {
                return redirect($m->url('xlarge'), 301);
            }
            abort(404);
        }

        return (new BinaryFileResponse($full, 200, [
            'Cache-Control' => 'public, max-age=86400',
            'Content-Type' => $ext === 'svg' ? 'image/svg+xml' : (mime_content_type($full) ?: 'application/octet-stream'),
            'Content-Security-Policy' => "default-src 'none'; style-src 'unsafe-inline'; sandbox",
        ]))->setAutoEtag()->setAutoLastModified();
    }

    public function document(Document $document): Response
    {
        abort_unless($document->is_public, 404);

        return Storage::disk($document->disk)->response($document->path, Str::slug($document->title).'.'.pathinfo($document->path, PATHINFO_EXTENSION));
    }
}
