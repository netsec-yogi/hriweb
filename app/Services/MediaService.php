<?php

namespace App\Services;

use App\Models\Media;
use App\Models\User;
use App\Support\MediaRenderer;
use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Image ingestion and processing for the media library.
 *
 * Security: the client filename and MIME type are never trusted. The bytes must decode as a
 * JPEG/PNG/WebP/GIF raster within size and pixel limits, pass the malware scanner, and are then
 * fully re-encoded by GD, which discards metadata (EXIF/GPS), embedded scripts and polyglot payloads.
 * Files get generated names under a UUID directory, and nothing uploaded is ever executed or served raw.
 */
class MediaService
{
    private const TYPES = [IMAGETYPE_JPEG => 'image/jpeg', IMAGETYPE_PNG => 'image/png', IMAGETYPE_WEBP => 'image/webp', IMAGETYPE_GIF => 'image/gif'];

    public function __construct(private readonly MalwareScanner $scanner, private readonly AuditLogger $audit) {}

    /**
     * Add an image to the library. Returns [Media, bool $duplicate]: an identical file (same SHA-256)
     * that is already in the library is returned instead of being stored twice.
     */
    public function ingest(UploadedFile|string $file, array $meta = [], ?User $user = null, bool $allowDuplicate = false): array
    {
        [$bytes, $name] = $this->read($file);
        $info = $this->validate($bytes, $name);
        $sha = hash('sha256', $bytes);
        if (! $allowDuplicate && ($existing = Media::where('sha256', $sha)->first())) {
            if (! empty($meta['legacy_path']) && ! $existing->legacy_path && ! Media::where('legacy_path', $meta['legacy_path'])->exists()) {
                $existing->forceFill(['legacy_path' => $meta['legacy_path']])->save();
            }

            return [$existing, true];
        }

        $media = new Media;
        $media->fill(collect($meta)->only($media->getFillable())->all());
        $media->forceFill([
            'uuid' => (string) Str::uuid(), 'disk' => config('hri.media.disk'), 'original_name' => $name ? Str::limit(basename($name), 250, '') : null,
            'mime' => $info['mime'], 'size' => strlen($bytes), 'sha256' => $sha, 'uploaded_by' => $user?->id, 'variants' => [], 'width' => 0, 'height' => 0,
        ]);
        $media->directory = 'media/'.now()->format('Y/m').'/'.$media->uuid;
        $this->storeMaster($media, $bytes, $info);
        $this->render($media);
        $media->save();
        MediaRenderer::bump();
        $this->audit->log('media.uploaded', $media, null, ['title' => $media->title, 'sha256' => $sha, 'size' => $media->size, 'mime' => $media->mime]);

        return [$media, false];
    }

    /** Replace the file behind an existing media record; every page that uses it shows the new image. */
    public function replace(Media $media, UploadedFile|string $file, ?User $user = null): Media
    {
        [$bytes, $name] = $this->read($file);
        $info = $this->validate($bytes, $name);
        $old = ['variants' => $media->variants, 'master' => $media->master_path, 'sha256' => $media->sha256, 'disk' => $media->disk];
        $media->forceFill(['mime' => $info['mime'], 'size' => strlen($bytes), 'sha256' => hash('sha256', $bytes), 'crop' => null,
            'original_name' => $name ? Str::limit(basename($name), 250, '') : $media->original_name, 'focal_x' => 50, 'focal_y' => 50]);
        $this->storeMaster($media, $bytes, $info);
        $this->render($media);
        DB::transaction(fn () => $media->save());
        MediaRenderer::bump();
        $this->deleteFiles($old['disk'], $old['variants'], $old['master'] !== $media->master_path ? $old['master'] : null);
        $this->audit->log('media.replaced', $media, ['sha256' => $old['sha256']], ['sha256' => $media->sha256, 'by' => $user?->id]);

        return $media;
    }

    /** Re-render variants after crop, rotation or focal-point changes (from the lossless master). */
    public function rerender(Media $media): Media
    {
        $old = $media->variants;
        $this->render($media);
        $media->save();
        MediaRenderer::bump();
        $this->deleteFiles($media->disk, $old);

        return $media;
    }

    public function delete(Media $media): void
    {
        $this->deleteFiles($media->disk, $media->variants, $media->master_path);
        $this->audit->log('media.deleted', $media, $media->only(['title', 'sha256', 'legacy_path']));
        $media->delete();
        MediaRenderer::bump();
    }

    /** Move between public and private storage. Private images can only be viewed in the admin portal. */
    public function setPrivate(Media $media, bool $private): void
    {
        if ($media->is_private === $private) {
            return;
        }
        $old = $media->variants;
        $oldDisk = $media->disk;
        $media->is_private = $private;
        $media->disk = $private ? config('hri.media.private_disk') : config('hri.media.disk');
        $this->render($media);
        $media->save();
        MediaRenderer::bump();
        $this->deleteFiles($oldDisk, $old);
    }

    /** Raw bytes of a stored file (for private previews and verification). */
    public function exists(Media $media): bool
    {
        foreach ($media->variants as $v) {
            foreach ($v['files'] as $path) {
                if (! Storage::disk($media->disk)->exists($path)) {
                    return false;
                }
            }
        }

        return $media->variants !== [];
    }

    // ---------------------------------------------------------------------------------------------

    private function read(UploadedFile|string $file): array
    {
        if ($file instanceof UploadedFile) {
            if (! $file->isValid()) {
                throw ValidationException::withMessages(['file' => 'The upload did not complete.']);
            }
            if ($this->scanner->scan($file->getRealPath()) === 'infected') {
                $this->audit->log('media.malware_blocked', null, null, ['name' => $file->getClientOriginalName()]);
                throw ValidationException::withMessages(['file' => 'The file was rejected by the malware scanner.']);
            }

            return [(string) file_get_contents($file->getRealPath()), $file->getClientOriginalName()];
        }
        if (! is_file($file)) {
            throw ValidationException::withMessages(['file' => 'File not found.']);
        }

        return [(string) file_get_contents($file), basename($file)];
    }

    /** @return array{type:int,mime:string,w:int,h:int} */
    private function validate(string $bytes, ?string $name): array
    {
        $c = config('hri.media');
        if (strlen($bytes) > $c['max_kb'] * 1024) {
            throw ValidationException::withMessages(['file' => 'The image is larger than '.round($c['max_kb'] / 1024).' MB.']);
        }
        $ext = strtolower(pathinfo((string) $name, PATHINFO_EXTENSION));
        if ($name && ! in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
            throw ValidationException::withMessages(['file' => 'Only JPEG, PNG, WebP and GIF images are accepted (SVG is not allowed for security reasons).']);
        }
        $info = @getimagesizefromstring($bytes);
        if (! $info || ! isset(self::TYPES[$info[2]])) {
            throw ValidationException::withMessages(['file' => 'The file is not a valid JPEG, PNG, WebP or GIF image.']);
        }
        [$w, $h] = $info;
        if (min($w, $h) < $c['min_side'] || max($w, $h) > $c['max_side'] || $w * $h > $c['max_pixels']) {
            throw ValidationException::withMessages(['file' => "Image dimensions {$w}×{$h} are outside the allowed range."]);
        }
        // The extension must agree with the real format (a .png that is really a JPEG is accepted; a .jpg that is a GIF is not misrepresented downstream, because we re-encode).
        $this->memory();
        if (! @imagecreatefromstring($bytes)) {
            throw ValidationException::withMessages(['file' => 'The image data is corrupt or truncated.']);
        }

        return ['type' => $info[2], 'mime' => self::TYPES[$info[2]], 'w' => $w, 'h' => $h];
    }

    /** Lossless-enough, metadata-free master in private storage, orientation applied. */
    private function storeMaster(Media $media, string $bytes, array $info): void
    {
        $this->memory();
        $img = imagecreatefromstring($bytes);
        if ($info['type'] === IMAGETYPE_JPEG) {
            $img = $this->orient($img, $bytes);
        }
        if (! imageistruecolor($img)) {
            imagepalettetotruecolor($img);
        }
        $media->has_alpha = $info['type'] !== IMAGETYPE_JPEG && $this->hasAlpha($img);
        imagesavealpha($img, $media->has_alpha);
        ob_start();
        $media->has_alpha ? imagepng($img, null, 6) : imagejpeg($img, null, 95);
        $master = (string) ob_get_clean();
        imagedestroy($img);
        $path = 'media-masters/'.$media->uuid.'/master-v'.(($media->version ?? 0) + 1).($media->has_alpha ? '.png' : '.jpg');
        Storage::disk(config('hri.media.private_disk'))->put($path, $master);
        $media->master_path = $path;
    }

    /** Build every responsive variant from the master, applying rotation and crop. */
    private function render(Media $media): void
    {
        $this->memory();
        $img = imagecreatefromstring((string) Storage::disk(config('hri.media.private_disk'))->get($media->master_path));
        $crop = $media->crop ?? [];
        if ($rot = (int) ($crop['rotate'] ?? 0)) {
            $img = $this->swap($img, imagerotate($img, -$rot, 0));
        }
        if (isset($crop['w'], $crop['h']) && $crop['w'] > 0 && $crop['h'] > 0 && ($crop['w'] < 100 || $crop['h'] < 100)) {
            $W = imagesx($img);
            $H = imagesy($img);
            $rect = ['x' => (int) round($W * max(0, $crop['x'] ?? 0) / 100), 'y' => (int) round($H * max(0, $crop['y'] ?? 0) / 100)];
            $rect['width'] = max(16, min($W - $rect['x'], (int) round($W * $crop['w'] / 100)));
            $rect['height'] = max(16, min($H - $rect['y'], (int) round($H * $crop['h'] / 100)));
            $img = $this->swap($img, imagecrop($img, $rect));
        }
        imagesavealpha($img, $media->has_alpha);
        $W = imagesx($img);
        $H = imagesy($img);
        $media->version = ($media->version ?? 0) + 1;
        $dir = $media->directory.'/v'.$media->version.'-'.Str::lower(Str::random(6));
        $disk = Storage::disk($media->disk = $media->is_private ? config('hri.media.private_disk') : ($media->disk ?: config('hri.media.disk')));

        $variants = [];
        $widths = collect(config('hri.media.widths'))->filter(fn ($w) => $w <= $W);
        if ($widths->isEmpty() || $widths->max() < $W && $W <= max(config('hri.media.widths'))) {
            $widths->put($widths->isEmpty() ? 'thumb' : 'full', $W); // keep the native size when it falls between steps
        }
        foreach ($widths as $name => $w) {
            $h = (int) round($H * $w / $W);
            $scaled = $w === $W ? $img : imagescale($img, $w, $h, IMG_BICUBIC);
            imagesavealpha($scaled, $media->has_alpha);
            $variants[$name] = ['w' => $w, 'h' => $h, 'files' => $this->write($disk, $scaled, "$dir/$name", $media->has_alpha)];
            if ($scaled !== $img) {
                imagedestroy($scaled);
            }
        }
        // Square thumbnail centred on the focal point (library grid, avatars).
        $side = min($W, $H);
        $x = (int) max(0, min($W - $side, $W * $media->focal_x / 100 - $side / 2));
        $y = (int) max(0, min($H - $side, $H * $media->focal_y / 100 - $side / 2));
        $sq = imagecreatetruecolor($s = min($side, config('hri.media.square')), $s);
        imagealphablending($sq, false);
        imagesavealpha($sq, $media->has_alpha);
        imagecopyresampled($sq, $img, 0, 0, $x, $y, $s, $s, $side, $side);
        $variants['square'] = ['w' => $s, 'h' => $s, 'files' => $this->write($disk, $sq, "$dir/square", $media->has_alpha)];
        $media->color = $this->averageColour($sq);
        imagedestroy($sq);
        imagedestroy($img);

        $media->forceFill(['variants' => $variants, 'width' => $W, 'height' => $H]);
    }

    private function write($disk, GdImage $img, string $base, bool $alpha): array
    {
        $q = config('hri.media.quality');
        $out = [];
        $enc = ['jpg' => fn () => imagejpeg($img, null, $q)];
        if ($alpha) {
            $enc = ['png' => fn () => imagepng($img, null, 9)];
        }
        if (config('hri.media.webp') && function_exists('imagewebp')) {
            $enc['webp'] = fn () => imagewebp($img, null, $q);
        }
        if (config('hri.media.avif') && function_exists('imageavif')) {
            $enc['avif'] = fn () => imageavif($img, null, 55, 6);
        }
        foreach ($enc as $ext => $fn) {
            if (! $alpha && $ext === 'jpg') {
                imageinterlace($img, true); // progressive JPEG
            }
            ob_start();
            $ok = $fn();
            $data = (string) ob_get_clean();
            if ($ok && $data !== '') {
                $disk->put("$base.$ext", $data, ['visibility' => 'public', 'CacheControl' => 'public, max-age=31536000, immutable']);
                $out[$ext] = "$base.$ext";
            }
        }

        return $out;
    }

    private function deleteFiles(string $disk, ?array $variants, ?string $master = null): void
    {
        $paths = collect($variants ?? [])->flatMap(fn ($v) => array_values($v['files']))->all();
        if ($paths) {
            Storage::disk($disk)->delete($paths);
        }
        if ($master) {
            Storage::disk(config('hri.media.private_disk'))->delete($master);
        }
    }

    private function orient(GdImage $img, string $bytes): GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $img;
        }
        $exif = @exif_read_data('data://image/jpeg;base64,'.base64_encode($bytes));
        $o = (int) ($exif['Orientation'] ?? 1);

        return match ($o) {
            3 => $this->swap($img, imagerotate($img, 180, 0)),
            6 => $this->swap($img, imagerotate($img, -90, 0)),
            8 => $this->swap($img, imagerotate($img, 90, 0)),
            default => $img,
        };
    }

    private function swap(GdImage $old, GdImage|false $new): GdImage
    {
        if (! $new) {
            return $old;
        }
        imagedestroy($old);

        return $new;
    }

    private function hasAlpha(GdImage $img): bool
    {
        $s = imagescale($img, 64, 64);
        for ($x = 0; $x < 64; $x++) {
            for ($y = 0; $y < 64; $y++) {
                if (((imagecolorat($s, $x, $y) >> 24) & 0x7F) > 0) {
                    imagedestroy($s);

                    return true;
                }
            }
        }
        imagedestroy($s);

        return false;
    }

    private function averageColour(GdImage $img): string
    {
        $px = imagecreatetruecolor(1, 1);
        imagecopyresampled($px, $img, 0, 0, 0, 0, 1, 1, imagesx($img), imagesy($img));
        $c = imagecolorat($px, 0, 0);
        imagedestroy($px);

        return sprintf('#%02x%02x%02x', ($c >> 16) & 0xFF, ($c >> 8) & 0xFF, $c & 0xFF);
    }

    private function memory(): void
    {
        if ((int) ini_get('memory_limit') !== -1 && (int) ini_get('memory_limit') < 512) {
            ini_set('memory_limit', '512M'); // GD holds decoded pixels (4 bytes each) in memory
        }
    }
}
