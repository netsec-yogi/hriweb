<?php

namespace App\Http\Controllers\Admin;

use App\Cms\ResourceRegistry;
use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Media;
use App\Models\MediaCategory;
use App\Models\MediaUsage;
use App\Models\NewsItem;
use App\Models\Page;
use App\Models\Person;
use App\Services\AuditLogger;
use App\Services\MediaService;
use App\Support\MediaRenderer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

/** Centralised media library: browse, upload (single/bulk), metadata, crop/focal point, replace, usage, safe delete. */
class MediaController extends Controller
{
    public function __construct(private readonly MediaService $media, private readonly AuditLogger $audit) {}

    public function index(Request $request): Response|JsonResponse
    {
        $q = $this->query($request);
        $page = $q->paginate($request->wantsJson() ? 36 : 48)->withQueryString();
        $items = $page->getCollection()->map(fn (Media $m) => $m->adminSummary());

        if ($request->wantsJson()) {
            return response()->json(['data' => $items, 'next' => $page->hasMorePages() ? $page->currentPage() + 1 : null, 'total' => $page->total(),
                'categories' => $request->boolean('with_categories') ? MediaCategory::orderBy('sort')->orderBy('name')->get(['id', 'name', 'slug']) : null]);
        }

        return Inertia::render('Admin/Media/Index', [
            'media' => ['data' => $items, 'links' => $page->linkCollection(), 'total' => $page->total()],
            'filters' => $request->only('q', 'category', 'tag', 'usage', 'alt', 'sort', 'visibility'),
            'categories' => $this->categories(),
            'tags' => Media::whereNotNull('tags')->pluck('tags')->flatten()->unique()->sort()->values(),
            'stats' => ['total' => Media::count(), 'bytes' => (int) Media::sum('size'), 'needsAlt' => Media::where('is_decorative', false)->where(fn ($w) => $w->whereNull('alt')->orWhere('alt', ''))->count(),
                'unused' => Media::doesntHave('usages')->count()],
            'limits' => ['maxKb' => config('hri.media.max_kb')],
            'can' => ['delete' => $request->user()->can('media.delete')],
        ]);
    }

    /** Summaries for a list of ids (image fields in the content editors). */
    public function lookup(Request $request): JsonResponse
    {
        $ids = array_slice(array_filter(array_map('intval', explode(',', (string) $request->query('ids')))), 0, 200);

        return response()->json(Media::with('category', 'uploader')->withCount('usages')->whereIn('id', $ids)->get()->mapWithKeys(fn ($m) => [$m->id => $m->adminSummary()]));
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $request->validate([
            'files' => ['required', 'array', 'min:1', 'max:50'],
            'files.*' => ['required', 'file', 'max:'.config('hri.media.max_kb'), 'mimes:jpg,jpeg,png,webp,gif', 'extensions:jpg,jpeg,png,webp,gif'],
            'meta' => ['nullable', 'array'],
            'meta.*.title' => ['nullable', 'string', 'max:255'],
            'meta.*.alt' => ['nullable', 'string', 'max:500'],
            'meta.*.caption' => ['nullable', 'string', 'max:1000'],
            'meta.*.credit' => ['nullable', 'string', 'max:500'],
            'meta.*.is_decorative' => ['nullable', 'boolean'],
            'category_id' => ['nullable', 'exists:media_categories,id'],
            'tags' => ['nullable', 'string', 'max:500'],
            'is_private' => ['nullable', 'boolean'],
            'require_alt' => ['nullable', 'boolean'],
        ]);
        $created = [];
        $dupes = 0;
        foreach ($request->file('files') as $i => $file) {
            $meta = (array) $request->input("meta.$i", []);
            $decorative = filter_var($meta['is_decorative'] ?? false, FILTER_VALIDATE_BOOL);
            if ($request->boolean('require_alt') && ! $decorative && blank($meta['alt'] ?? null)) {
                throw ValidationException::withMessages(["meta.$i.alt" => 'Alternative text is required for '.$file->getClientOriginalName().' (or mark it as decorative).']);
            }
            try {
                [$m, $dupe] = $this->media->ingest($file, [
                    'title' => $meta['title'] ?? Str::headline(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)),
                    'alt' => $meta['alt'] ?? null, 'caption' => $meta['caption'] ?? null, 'credit' => $meta['credit'] ?? null, 'is_decorative' => $decorative,
                    'category_id' => $request->input('category_id'), 'tags' => $this->tags($request->input('tags')),
                ], $request->user());
            } catch (ValidationException $e) {
                throw ValidationException::withMessages(["files.$i" => $file->getClientOriginalName().': '.collect($e->errors())->flatten()->first()]);
            }
            if ($request->boolean('is_private') && ! $dupe) {
                $this->media->setPrivate($m, true);
            }
            $dupes += (int) $dupe;
            $created[] = $m->load('category', 'uploader')->adminSummary() + ['duplicate' => $dupe];
        }
        $msg = count($created) - $dupes.' image(s) added to the library.'.($dupes ? " $dupes already existed and were reused." : '');

        return $request->wantsJson() ? response()->json(['data' => $created, 'message' => $msg]) : back()->with('success', $msg);
    }

    public function show(Media $media): Response
    {
        $media->load('category', 'uploader')->loadCount('usages');

        return Inertia::render('Admin/Media/Show', [
            'item' => $media->adminSummary() + [
                'original_name' => $media->original_name, 'version' => $media->version, 'crop' => $media->crop ?? (object) [],
                'legacy_path' => $media->legacy_path, 'sha256' => $media->sha256, 'color' => $media->color,
                'master' => route('admin.media.master', $media), 'present' => $media->is_private ? null : $media->present(),
                'variants' => collect($media->variants)->map(fn ($v, $k) => ['name' => $k, 'w' => $v['w'], 'h' => $v['h'], 'formats' => array_keys($v['files']),
                    'url' => $media->fileUrl($v['files']['jpg'] ?? $v['files']['png'])])->values(),
            ],
            'usages' => $this->usages($media),
            'categories' => $this->categories(),
            'can' => ['delete' => request()->user()->can('media.delete')],
        ]);
    }

    public function update(Request $request, Media $media): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'], 'alt' => ['nullable', 'string', 'max:500'], 'is_decorative' => ['boolean'],
            'caption' => ['nullable', 'string', 'max:1000'], 'description' => ['nullable', 'string', 'max:5000'],
            'credit' => ['nullable', 'string', 'max:500'], 'source' => ['nullable', 'string', 'max:500'],
            'category_id' => ['nullable', 'exists:media_categories,id'], 'tags' => ['nullable'],
            'focal_x' => ['nullable', 'integer', 'between:0,100'], 'focal_y' => ['nullable', 'integer', 'between:0,100'],
            'crop' => ['nullable', 'array'], 'crop.x' => ['numeric', 'between:0,100'], 'crop.y' => ['numeric', 'between:0,100'],
            'crop.w' => ['numeric', 'between:1,100'], 'crop.h' => ['numeric', 'between:1,100'], 'crop.rotate' => ['nullable', Rule::in([0, 90, 180, 270])],
            'is_private' => ['nullable', 'boolean'],
        ]);
        if (($data['is_decorative'] ?? $media->is_decorative) === false && array_key_exists('alt', $data) && blank($data['alt']) && $media->usages()->exists()) {
            throw ValidationException::withMessages(['alt' => 'This image is used on the website: it needs alternative text, or mark it as decorative.']);
        }
        $before = $media->only(['title', 'alt', 'is_decorative', 'caption', 'credit', 'source', 'category_id', 'focal_x', 'focal_y', 'crop', 'is_private']);
        $data['tags'] = array_key_exists('tags', $data) ? $this->tags($data['tags']) : $media->tags;
        if (isset($data['crop'])) {
            $c = $data['crop'];
            $data['crop'] = ['x' => (float) ($c['x'] ?? 0), 'y' => (float) ($c['y'] ?? 0), 'w' => (float) ($c['w'] ?? 100), 'h' => (float) ($c['h'] ?? 100), 'rotate' => (int) ($c['rotate'] ?? 0)];
            if ($data['crop']['x'] + $data['crop']['w'] > 100.01 || $data['crop']['y'] + $data['crop']['h'] > 100.01) {
                throw ValidationException::withMessages(['crop' => 'The crop area must lie inside the image.']);
            }
        }
        $private = $data['is_private'] ?? null;
        unset($data['is_private']);
        if ($private === true && $media->usages()->exists()) {
            throw ValidationException::withMessages(['is_private' => 'This image is used on public pages and cannot be made private.']);
        }
        $media->fill($data);
        $regen = $media->isDirty(['crop', 'focal_x', 'focal_y']);
        $media->save();
        if ($regen) {
            $this->media->rerender($media);
        }
        if ($private !== null) {
            $this->media->setPrivate($media, $private);
        }
        MediaRenderer::bump();
        $this->audit->log('media.updated', $media, $before, $media->only(array_keys($before)));

        return $request->wantsJson() ? response()->json(['data' => $media->fresh(['category', 'uploader'])->adminSummary()]) : back()->with('success', $regen ? 'Saved. Image sizes regenerated.' : 'Saved.');
    }

    /** Replace the file, keeping the record (and therefore every page that uses it). */
    public function replace(Request $request, Media $media): RedirectResponse|JsonResponse
    {
        $request->validate(['file' => ['required', 'file', 'max:'.config('hri.media.max_kb'), 'mimes:jpg,jpeg,png,webp,gif', 'extensions:jpg,jpeg,png,webp,gif']]);
        $this->media->replace($media, $request->file('file'), $request->user());
        $n = $media->usages()->count();

        return $request->wantsJson() ? response()->json(['data' => $media->fresh(['category', 'uploader'])->adminSummary()])
            : back()->with('success', 'Image replaced'.($n ? " on $n page(s)/record(s) that use it." : '.'));
    }

    public function destroy(Media $media): RedirectResponse
    {
        if ($n = $media->usages()->count()) {
            return back()->with('error', "This image is used in $n place(s). Remove it from that content first (see “Where this image is used”).");
        }
        $this->media->delete($media);

        return redirect()->route('admin.media.index')->with('success', 'Image deleted.');
    }

    public function bulk(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'max:500'], 'ids.*' => ['integer'], 'action' => ['required', 'in:category,tag,delete'],
            'category_id' => ['nullable', 'exists:media_categories,id'], 'tag' => ['nullable', 'string', 'max:60'],
        ]);
        $items = Media::whereIn('id', $data['ids'])->withCount('usages')->get();
        $done = 0;
        $skipped = 0;
        foreach ($items as $m) {
            if ($data['action'] === 'delete') {
                abort_unless($request->user()->can('media.delete'), 403);
                if ($m->usages_count) {
                    $skipped++;

                    continue;
                }
                $this->media->delete($m);
            } elseif ($data['action'] === 'category') {
                $m->update(['category_id' => $data['category_id']]);
            } elseif (filled($data['tag'])) {
                $m->update(['tags' => array_values(array_unique([...($m->tags ?? []), ...$this->tags($data['tag'])]))]);
            }
            $done++;
        }
        $this->audit->log("media.bulk_{$data['action']}", null, null, ['ids' => $items->pluck('id'), 'done' => $done, 'skipped' => $skipped]);

        return back()->with('success', "$done image(s) updated.".($skipped ? " $skipped in-use image(s) were not deleted." : ''));
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:120']]);
        $slug = Str::slug($data['name']);
        if ($slug === '' || MediaCategory::where('slug', $slug)->exists()) {
            throw ValidationException::withMessages(['name' => 'A category with this name already exists.']);
        }
        MediaCategory::create(['name' => $data['name'], 'slug' => $slug, 'sort' => 500]);

        return back()->with('success', 'Category added.');
    }

    public function updateCategory(Request $request, MediaCategory $category): RedirectResponse
    {
        $category->update($request->validate(['name' => ['required', 'string', 'max:120']]));

        return back()->with('success', 'Category renamed.');
    }

    public function destroyCategory(MediaCategory $category): RedirectResponse
    {
        if ($category->is_system || $category->media()->exists()) {
            return back()->with('error', 'Only empty, custom categories can be deleted.');
        }
        $category->delete();

        return back()->with('success', 'Category deleted.');
    }

    /** Private files and masters are only ever streamed to signed-in administrators. */
    public function file(Media $media, string $file): HttpResponse
    {
        $path = collect($media->variants)->flatMap(fn ($v) => array_values($v['files']))->first(fn ($p) => basename($p) === $file);
        abort_unless($path, 404);

        return Storage::disk($media->disk)->response($path, $file, ['Cache-Control' => 'private, max-age=600', 'X-Content-Type-Options' => 'nosniff']);
    }

    /** Uncropped preview of the master (optionally rotated) for the crop editor; max 1600px, admin only. */
    public function master(Request $request, Media $media): HttpResponse
    {
        abort_unless($media->master_path, 404);
        ini_set('memory_limit', '512M');
        $img = imagecreatefromstring((string) Storage::disk(config('hri.media.private_disk'))->get($media->master_path));
        abort_unless($img, 404);
        $rot = (int) $request->query('rotate', 0);
        if (in_array($rot, [90, 180, 270], true)) {
            $r = imagerotate($img, -$rot, 0);
            imagedestroy($img);
            $img = $r;
        }
        if (max(imagesx($img), imagesy($img)) > 1600) {
            $w = imagesx($img) >= imagesy($img) ? 1600 : (int) round(imagesx($img) * 1600 / imagesy($img));
            $r = imagescale($img, $w, -1);
            imagedestroy($img);
            $img = $r;
        }
        ob_start();
        imagejpeg($img, null, 85);
        imagedestroy($img);

        return response((string) ob_get_clean(), 200, ['Content-Type' => 'image/jpeg', 'Cache-Control' => 'private, max-age=600', 'X-Content-Type-Options' => 'nosniff']);
    }

    // ---------------------------------------------------------------------------------------------

    private function query(Request $request): Builder
    {
        $q = Media::query()->with('category', 'uploader')->withCount('usages');
        if ($t = trim((string) $request->query('q'))) {
            $like = '%'.addcslashes($t, '%_\\').'%';
            $q->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('alt', 'like', $like)->orWhere('original_name', 'like', $like)
                ->orWhere('caption', 'like', $like)->orWhere('tags', 'like', $like)->orWhere('legacy_path', 'like', $like)
                ->orWhereHas('category', fn ($c) => $c->where('name', 'like', $like))
                ->orWhereIn('id', $this->contentMatching($t)));
        }
        if ($c = $request->query('category')) {
            $c === 'none' ? $q->whereNull('category_id') : $q->where('category_id', (int) $c);
        }
        if ($tag = $request->query('tag')) {
            $q->where('tags', 'like', '%"'.addcslashes($tag, '%_\\"').'"%');
        }
        match ($request->query('usage')) {
            'used' => $q->has('usages'), 'unused' => $q->doesntHave('usages'), default => null
        };
        if ($request->query('alt') === 'missing') {
            $q->where('is_decorative', false)->where(fn ($w) => $w->whereNull('alt')->orWhere('alt', ''));
        }
        match ($request->query('visibility')) {
            'private' => $q->where('is_private', true), 'public' => $q->where('is_private', false), default => null
        };
        if ($request->boolean('pickable')) {
            $q->where('is_private', false);
        }
        match ($request->query('sort', 'newest')) {
            'oldest' => $q->orderBy('created_at')->orderBy('id'),
            'title' => $q->orderBy('title'),
            'largest' => $q->orderByDesc('size'),
            'most-used' => $q->orderByDesc('usages_count'),
            default => $q->orderByDesc('created_at')->orderByDesc('id'),
        };

        return $q;
    }

    /** Media used by people, pages, news or galleries whose name/title matches (search by associated content). */
    private function contentMatching(string $t): Builder
    {
        $like = '%'.addcslashes($t, '%_\\').'%';
        $q = MediaUsage::query()->select('media_id');
        $q->where(function ($w) use ($like) {
            foreach ([Person::class => ['first_name', 'last_name'], Page::class => ['title'], NewsItem::class => ['title'], Gallery::class => ['title']] as $model => $cols) {
                $ids = $model::where(fn ($x) => array_map(fn ($c) => $x->orWhere($c, 'like', $like), $cols))->limit(500)->pluck('id');
                $w->orWhere(fn ($x) => $x->where('usable_type', (new $model)->getMorphClass())->whereIn('usable_id', $ids));
            }
        });

        return $q;
    }

    private function usages(Media $media): array
    {
        $types = collect(ResourceRegistry::all())->mapWithKeys(fn ($d, $k) => [(new $d['model'])->getMorphClass() => [$k, $d['singular']]]);
        $prefix = '/'.config('hri.admin_prefix');

        return $media->usages()->with('usable')->get()->map(function (MediaUsage $u) use ($types, $prefix) {
            [$key, $label] = $types[$u->usable_type] ?? [null, class_basename($u->usable_type)];
            $m = $u->usable;
            $public = match (true) {
                $m instanceof Page => $m->path,
                $m instanceof Person => ($d = $m->currentPositions()->with('discipline')->first()?->discipline) ? "/people/{$d->slug}/{$m->slug}/" : null,
                $m instanceof NewsItem => "/news/{$m->slug}",
                $m instanceof Gallery => "/gallery/{$m->slug}/",
                default => null,
            };

            return [
                'type' => $label, 'field' => $u->field,
                'title' => $m ? ($m->title ?? $m->name ?? $m->full_name ?? "#{$m->getKey()}").(method_exists($m, 'trashed') && $m->trashed() ? ' (deleted)' : '') : 'Missing record',
                'edit' => $key && $m ? "$prefix/content/$key/{$m->getKey()}" : null,
                'public' => $public,
            ];
        })->all();
    }

    private function categories(): array
    {
        return MediaCategory::withCount('media')->orderBy('sort')->orderBy('name')->get(['id', 'name', 'slug', 'is_system'])
            ->map(fn ($c) => ['id' => $c->id, 'name' => $c->name, 'system' => $c->is_system, 'count' => $c->media_count])->all();
    }

    private function tags(mixed $v): array
    {
        $list = is_array($v) ? $v : explode(',', (string) $v);

        return array_values(array_unique(array_filter(array_map(fn ($t) => mb_substr(trim(strip_tags((string) $t)), 0, 60), $list))));
    }
}
