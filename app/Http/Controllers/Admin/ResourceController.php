<?php

namespace App\Http\Controllers\Admin;

use App\Cms\MediaRules;
use App\Cms\ResourceRegistry;
use App\Cms\SectionRegistry;
use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Site\PageController;
use App\Models\Concerns\TracksMedia;
use App\Models\ContentRevision;
use App\Models\Media;
use App\Services\AuditLogger;
use App\Services\HtmlSanitizer;
use App\Services\MediaUsageService;
use App\Services\WorkflowService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

/** Generic, registry-driven CRUD with workflow, revisions and audit for every content type. */
class ResourceController extends Controller
{
    public function __construct(
        private readonly HtmlSanitizer $sanitizer,
        private readonly WorkflowService $workflow,
        private readonly AuditLogger $audit,
    ) {}

    public function index(Request $request, string $resource): Response
    {
        $def = $this->def($request, $resource, 'view');
        $q = $def['model']::query();
        if ($term = trim((string) $request->query('q'))) {
            $q->where(function ($w) use ($def, $term) {
                foreach ($def['search'] as $col) {
                    $w->orWhere($col, 'like', '%'.addcslashes($term, '%_\\').'%');
                }
            });
        }
        if ($def['workflow'] && ($status = $request->query('status'))) {
            $q->where('status', $status);
        }
        $q->orderBy(...$def['order']);

        return Inertia::render('Admin/Resource/Index', [
            'resource' => $this->meta($resource, $def),
            'rows' => $q->paginate(25)->withQueryString()->through(fn (Model $m) => ['id' => $m->getKey()] + $this->present($m, $def['columns'])),
            'filters' => $request->only('q', 'status'),
        ]);
    }

    public function create(Request $request, string $resource): Response
    {
        $def = $this->def($request, $resource, 'edit');

        return $this->form($resource, $def, new $def['model']);
    }

    public function store(Request $request, string $resource): RedirectResponse
    {
        $def = $this->def($request, $resource, 'edit');
        $model = new $def['model'];
        $this->fill($model, $this->validated($request, $def, $model), $def);
        if ($def['workflow']) {
            $model->owner_id = $request->user()->id;
        }
        $model->save();
        if ($def['workflow']) {
            $this->workflow->snapshot($model, $request->user(), 'Created');
        }
        $this->audit->log("$resource.created", $model, null, Arr::except($model->getAttributes(), ['sections', 'body', 'abstract', 'description']));

        return redirect()->route('admin.resource.edit', [$resource, $model->getKey()])->with('success', $def['singular'].' created.');
    }

    public function edit(Request $request, string $resource, int $id): Response
    {
        $def = $this->def($request, $resource, 'view');

        return $this->form($resource, $def, $def['model']::findOrFail($id));
    }

    public function update(Request $request, string $resource, int $id): RedirectResponse
    {
        $def = $this->def($request, $resource, 'edit');
        $model = $def['model']::findOrFail($id);
        $before = $model->getOriginal();
        $this->fill($model, $this->validated($request, $def, $model), $def);
        // Editing published content sends it back through review; the live version stays in the revision history.
        if ($def['workflow'] && $model->isDirty() && $model->status->value !== 'draft' && ! $request->user()->can('content.publish')) {
            $model->status = ContentStatus::Draft;
        }
        $dirty = array_keys($model->getDirty());
        $model->save();
        if ($def['workflow'] && $dirty) {
            $this->workflow->snapshot($model, $request->user(), 'Edited');
        }
        if ($dirty) {
            $this->audit->log("$resource.updated", $model, Arr::only($before, $dirty), Arr::only($model->getAttributes(), $dirty));
        }

        return back()->with('success', 'Changes saved.');
    }

    public function destroy(Request $request, string $resource, int $id): RedirectResponse
    {
        $def = $this->def($request, $resource, 'delete');
        $model = $def['model']::findOrFail($id);
        $this->audit->log("$resource.deleted", $model, Arr::except($model->getAttributes(), ['sections']));
        $model->delete();

        return redirect()->route('admin.resource.index', $resource)->with('success', $def['singular'].' deleted.');
    }

    public function transition(Request $request, string $resource, int $id): RedirectResponse
    {
        $def = $this->def($request, $resource, 'view');
        abort_unless($def['workflow'], 404);
        $data = $request->validate(['action' => ['required', 'string'], 'comment' => ['nullable', 'string', 'max:5000']]);
        $this->workflow->transition($def['model']::findOrFail($id), $data['action'], $request->user(), $data['comment'] ?? null);

        return back()->with('success', 'Status updated.');
    }

    public function rollback(Request $request, string $resource, int $id, ContentRevision $revision): RedirectResponse
    {
        $def = $this->def($request, $resource, 'edit');
        abort_unless($def['workflow'], 404);
        $this->workflow->rollback($def['model']::findOrFail($id), $revision, $request->user());

        return back()->with('success', "Version {$revision->version} restored as a draft.");
    }

    /** Preview unpublished content with the public templates (never cached, never indexed). */
    public function preview(Request $request, string $resource, int $id)
    {
        $def = $this->def($request, $resource, 'view');
        abort_unless($resource === 'pages', 404);

        return app(PageController::class)->render($def['model']::findOrFail($id), preview: true);
    }

    private function form(string $resource, array $def, Model $model): Response
    {
        $fields = collect($def['fields'])->map(function ($f) {
            if (isset($f['options']) && is_callable($f['options'])) {
                $f['options'] = ($f['options'])();
            }
            unset($f['rules']);

            return $f;
        })->all();

        return Inertia::render('Admin/Resource/Form', [
            'resource' => $this->meta($resource, $def),
            'fields' => $fields,
            'sectionTypes' => isset($def['fields']['sections']) ? SectionRegistry::types() : null,
            // Library summaries for images this record already references (fields show thumbnails without extra requests).
            'media' => $model->exists && in_array(TracksMedia::class, class_uses_recursive($model), true)
                ? Media::with('category', 'uploader')->whereIn('id', array_column(app(MediaUsageService::class)->references($model), 0))->get()
                    ->mapWithKeys(fn ($m) => [$m->id => $m->adminSummary()])
                : (object) [],
            'record' => $model->exists ? ['id' => $model->getKey()] + $model->only(array_keys($def['fields'])) : (object) [],
            'workflow' => $def['workflow'] && $model->exists ? [
                'status' => $model->status->value,
                'statusLabel' => $model->status->label(),
                'actions' => collect(ContentStatus::transitions())
                    ->filter(fn ($t) => in_array($model->status, $t['from'], true) && request()->user()->can($t['permission']))->keys()->values(),
                'comments' => $model->reviewComments()->with('user:id,name')->limit(50)->get()
                    ->map(fn ($c) => ['action' => $c->action, 'body' => $c->body, 'user' => $c->user?->name, 'at' => $c->created_at->toIso8601String()]),
                'revisions' => $model->revisions()->with('user:id,name')->limit(30)->get(['id', 'version', 'status', 'note', 'user_id', 'created_at', 'revisionable_id', 'revisionable_type'])
                    ->map(fn ($r) => ['id' => $r->id, 'version' => $r->version, 'status' => $r->status, 'note' => $r->note, 'user' => $r->user?->name, 'at' => $r->created_at->toIso8601String()]),
                'publicUrl' => isset($def['public_url']) ? ($def['public_url'])($model) : null,
            ] : null,
        ]);
    }

    private function validated(Request $request, array $def, Model $model): array
    {
        $rules = collect($def['fields'])->map(fn ($f) => $f['rules'])->all();
        if (isset($rules['path'])) {
            $rules['path'][] = Rule::unique('pages', 'path')->ignore($model->getKey());
        }
        if (isset($rules['slug'])) {
            $rules['slug'][] = Rule::unique($model->getTable(), 'slug')->ignore($model->getKey());
        }
        if (isset($rules['from_path'])) {
            $rules['from_path'][] = Rule::unique('redirects', 'from_path')->ignore($model->getKey());
        }

        return $request->validate($rules);
    }

    private function fill(Model $model, array $data, array $def): void
    {
        foreach ($def['fields'] as $key => $f) {
            if (! array_key_exists($key, $data)) {
                continue;
            }
            $v = $data[$key];
            if ($f['type'] === 'html') {
                MediaRules::assertLibraryImages($v, $key);
            }
            $data[$key] = match ($f['type']) {
                'html' => $v === null ? null : $this->sanitizer->clean($v),
                'sections' => SectionRegistry::clean((array) $v, $this->sanitizer),
                'image' => MediaRules::ref($v, $key, $f['label']),
                'gallery' => MediaRules::gallery($v, $key),
                'seo' => array_filter([
                    'description' => is_string($v['description'] ?? null) ? mb_substr(strip_tags($v['description']), 0, 300) : null,
                    'og_image' => MediaRules::ref($v['og_image'] ?? null, "$key.og_image", 'Social sharing image'),
                    'noindex' => (bool) ($v['noindex'] ?? false),
                ], fn ($x) => $x !== null),
                default => $v === '' ? null : $v,
            };
        }
        $model->fill($data);
    }

    private function present(Model $m, array $cols): array
    {
        return collect($cols)->mapWithKeys(function ($c) use ($m) {
            $v = $m->{$c};

            return [$c => match (true) {
                $v instanceof \BackedEnum => $v->value,
                $v instanceof \DateTimeInterface => $v->format('Y-m-d'),
                is_bool($v) => $v ? 'Yes' : 'No',
                default => is_string($v) ? mb_strimwidth($v, 0, 120, '…') : $v,
            }];
        })->all();
    }

    private function meta(string $key, array $def): array
    {
        $u = request()->user();

        return ['key' => $key, 'label' => $def['label'], 'singular' => $def['singular'], 'columns' => $def['columns'], 'workflow' => $def['workflow'],
            'can' => ['edit' => $u->can(ResourceRegistry::permission($def, 'edit')), 'delete' => $u->can(ResourceRegistry::permission($def, 'delete'))]];
    }

    private function def(Request $request, string $resource, string $ability): array
    {
        $def = ResourceRegistry::get($resource);
        abort_unless($request->user()->can(ResourceRegistry::permission($def, $ability)), 403);

        return $def;
    }
}
