<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\RedirectResponse;

/**
 * /media/{uuid}/{variant}: a stable address for a library image. Rich text is rewritten to the real
 * files at render time; this redirect covers anything else (feeds, copied links, e-mail).
 */
class MediaController extends Controller
{
    public function __invoke(string $uuid, string $variant = 'large'): RedirectResponse
    {
        $m = Media::publicOnly()->where('uuid', strtolower($uuid))->firstOrFail();
        $v = $m->variants[$variant] ?? $m->variantFor(['thumb' => 320, 'small' => 640, 'medium' => 1024, 'large' => 1600, 'xlarge' => 2400][$variant] ?? 1600);
        abort_unless($v, 404);

        return redirect($m->fileUrl($v['files']['jpg'] ?? $v['files']['png']), 302)->header('Cache-Control', 'public, max-age=300');
    }
}
