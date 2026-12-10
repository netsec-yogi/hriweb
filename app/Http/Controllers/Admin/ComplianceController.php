<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ComplianceCheckResult;
use App\Models\ComplianceEvidence;
use App\Models\ComplianceRecord;
use App\Models\ComplianceRequirement;
use App\Models\ComplianceStandard;
use App\Models\Media;
use App\Services\AuditLogger;
use App\Services\ComplianceChecks;
use App\Services\ComplianceService;
use App\Support\ComplianceDisplay;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

/** Admin → Website Compliance & Certifications. */
class ComplianceController extends Controller
{
    public function __construct(private ComplianceService $svc, private AuditLogger $audit) {}

    public function index(Request $request): Response
    {
        $standards = ComplianceStandard::withCount([
            'requirements',
            'requirements as open_count' => fn ($q) => $q->whereIn('obligation', ['mandatory', 'conditional'])->whereNotIn('status', ComplianceRequirement::RESOLVED),
            'requirements as done_count' => fn ($q) => $q->whereIn('status', ComplianceRequirement::RESOLVED),
        ])->orderBy('display_order')->orderBy('short_name')->get();

        $valid = fn ($s) => ComplianceStandard::isFormallyValid($s->certification_status, $s->expires_on?->toDateString());
        $latest = ComplianceCheckResult::whereIn('id', ComplianceCheckResult::selectRaw('max(id)')->groupBy('check'))->get()->keyBy('check');

        return Inertia::render('Admin/Compliance/Index', [
            'stats' => [
                'applicable' => $standards->where('applicability', '!=', 'not_applicable')->count(),
                'compliant' => $standards->where('compliance_status', 'compliant')->count(),
                'certified' => $standards->filter($valid)->count(),
                'in_assessment' => $standards->where('certification_status', 'assessment_in_progress')->count(),
                'not_verified' => $standards->where('applicability', '!=', 'not_applicable')->where('compliance_status', '!=', 'compliant')->count(),
                'pending_requirements' => (int) $standards->sum('open_count'),
                'expired' => $standards->filter(fn ($s) => $s->isExpired())->count(),
                'expiring' => $standards->filter(fn ($s) => $valid($s) && $s->expires_on && $s->expires_on->lte(now()->addDays(90)))->count(),
                'open_actions' => ComplianceRecord::whereIn('status', ComplianceRecord::OPEN)->count(),
                'overdue_actions' => ComplianceRecord::whereIn('status', ComplianceRecord::OPEN)->whereDate('due_on', '<', now())->count(),
                'unpublished' => $standards->where('has_unpublished_changes', true)->count(),
            ],
            'standards' => $standards->map(fn (ComplianceStandard $s) => [
                'id' => $s->id, 'key' => $s->key, 'name' => $s->name, 'short_name' => $s->short_name, 'version' => $s->version,
                'category' => $s->category, 'applicability' => $s->applicability, 'compliance_status' => $s->compliance_status,
                'certification_status' => $s->certification_status, 'expired' => $s->isExpired(), 'expires_on' => $s->expires_on?->toDateString(),
                'show_in_footer' => $s->show_in_footer, 'show_on_page' => $s->show_on_page, 'display_order' => $s->display_order,
                'unpublished' => $s->has_unpublished_changes, 'published' => (bool) $s->published_snapshot, 'mode' => $s->publication_mode,
                'requirements' => $s->requirements_count, 'open' => $s->open_count, 'done' => $s->done_count,
                'last_verified_on' => $s->last_verified_on?->toDateString(),
            ])->values(),
            'checks' => collect(ComplianceChecks::CHECKS)->map(fn ($label, $k) => ['key' => $k, 'label' => $label, 'status' => $latest[$k]->status ?? null,
                'summary' => $latest[$k]->summary ?? null, 'at' => $latest->get($k)?->created_at?->toDateTimeString()])->values(),
            'options' => $this->options(),
            'can' => $this->can($request),
        ]);
    }

    public function create(Request $request): Response
    {
        return Inertia::render('Admin/Compliance/Edit', ['standard' => null, 'options' => $this->options(), 'can' => $this->can($request)]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'key' => ['required', 'string', 'max:64', 'regex:/^[a-z0-9][a-z0-9\-]*$/', Rule::unique('compliance_standards', 'key')],
            ...$this->rules(),
        ]);
        $this->guardMode($request, $data, null);
        $s = $this->svc->create($data, $request->user());

        return redirect()->route('admin.compliance.edit', $s)->with('success', 'Standard added to the register.');
    }

    public function edit(Request $request, ComplianceStandard $standard): Response
    {
        $s = $standard->load(['requirements.reviewer:id,name', 'verifier:id,name', 'publisher:id,name']);
        $can = $this->can($request);

        return Inertia::render('Admin/Compliance/Edit', [
            'standard' => [
                ...$s->only(['id', 'key', 'name', 'short_name', 'issuing_authority', 'version', 'category', 'jurisdiction', 'applicability', 'applicability_note',
                    'description', 'compliance_status', 'certification_status', 'certificate_reference', 'certifying_body', 'certificate_evidence_id', 'certificate_public',
                    'verification_url', 'certification_approval', 'display_order', 'show_in_footer', 'show_on_page', 'show_badge', 'badge_media_id', 'badge_authorisation',
                    'details_url', 'verification_note', 'internal_remarks', 'publication_mode', 'has_unpublished_changes']),
                'effective_on' => $s->effective_on?->toDateString(), 'certified_on' => $s->certified_on?->toDateString(), 'expires_on' => $s->expires_on?->toDateString(),
                'last_verified_on' => $s->last_verified_on?->toDateString(), 'verifier' => $s->verifier?->name, 'expired' => $s->isExpired(),
                'published_at' => $s->published_at?->toDateTimeString(), 'publisher' => $s->publisher?->name,
                'published' => $s->published_snapshot, 'draft' => $s->publicData(),
                'badge' => $s->badge_media_id ? Media::find($s->badge_media_id)?->adminSummary() : null,
            ],
            'requirements' => $s->requirements->map(fn (ComplianceRequirement $r) => [...$r->only(['id', 'ref', 'title', 'obligation', 'condition_note', 'status', 'implementation', 'check_key']),
                'reviewed_at' => $r->reviewed_at?->toDateString(), 'reviewer' => $r->reviewer?->name])->values(),
            'evidence' => $can['evidence'] ? ComplianceEvidence::with('uploader:id,name')->where('standard_id', $s->id)->orderByDesc('is_current')->latest()->get()->map->summary()->values() : [],
            'certificates' => $can['certify'] ? ComplianceEvidence::where('kind', 'certificate')->where('is_current', true)->where('scan_status', '!=', 'infected')
                ->where(fn ($q) => $q->whereNull('standard_id')->orWhere('standard_id', $s->id))->latest()->get(['id', 'title', 'version', 'assessed_on', 'agency'])->values() : [],
            'records' => ComplianceRecord::where('standard_id', $s->id)->latest()->limit(50)->get(['id', 'category', 'title', 'status', 'severity', 'due_on', 'responsible_officer'])
                ->map(fn ($r) => [...$r->toArray(), 'category' => ComplianceRecord::CATEGORIES[$r->category] ?? $r->category, 'due_on' => $r->due_on?->toDateString()]),
            'history' => AuditLog::with('user:id,name')->where(fn ($q) => $q->where('auditable_type', $s->getMorphClass())->where('auditable_id', $s->id))
                ->orWhere(fn ($q) => $q->where('auditable_type', (new ComplianceRequirement)->getMorphClass())->whereIn('auditable_id', $s->requirements->pluck('id')))
                ->latest('id')->limit(100)->get()
                ->map(fn (AuditLog $a) => ['id' => $a->id, 'event' => $a->event, 'user' => $a->user?->name, 'ip' => $a->ip_address, 'at' => $a->created_at->toDateTimeString(),
                    'old' => $a->old_values, 'new' => $a->new_values]),
            'revisions' => $s->revisions()->with('user:id,name')->limit(50)->get()->map(fn ($r) => ['version' => $r->version, 'note' => $r->note, 'status' => $r->status,
                'user' => $r->user?->name, 'at' => $r->created_at->toDateTimeString()]),
            'checks' => ComplianceCheckResult::whereIn('id', ComplianceCheckResult::selectRaw('max(id)')->whereIn('check', $s->requirements->pluck('check_key')->filter()->unique())->groupBy('check'))
                ->get()->mapWithKeys(fn ($c) => [$c->check => ['status' => $c->status, 'summary' => $c->summary, 'at' => $c->created_at->toDateTimeString()]]),
            'options' => $this->options(),
            'can' => $can,
        ]);
    }

    public function update(Request $request, ComplianceStandard $standard): RedirectResponse
    {
        abort_unless($request->user()->canAny(['compliance.manage', 'compliance.display']), 403);
        $data = $request->validate($this->rules(partial: true));
        $this->guardMode($request, $data, $standard);
        $this->svc->update($standard, $data, $request->user());

        return back()->with('success', $standard->publication_mode === 'auto' ? 'Saved and published.' : 'Saved. Publish the record to update the public website.');
    }

    public function destroy(Request $request, ComplianceStandard $standard): RedirectResponse
    {
        $this->svc->delete($standard, $request->user());

        return redirect()->route('admin.compliance.index')->with('success', "“{$standard->short_name}” removed from the register and the public website.");
    }

    public function reorder(Request $request): RedirectResponse
    {
        $ids = $request->validate(['ids' => ['required', 'array', 'max:500'], 'ids.*' => ['integer']])['ids'];
        DB::transaction(function () use ($ids, $request) {
            foreach (array_values($ids) as $i => $id) {
                if ($s = ComplianceStandard::find($id)) {
                    $this->svc->update($s, ['display_order' => ($i + 1) * 10], $request->user());
                }
            }
        });

        return back()->with('success', 'Order saved.');
    }

    // ── requirements ──────────────────────────────────────────────────────────

    public function storeRequirement(Request $request, ComplianceStandard $standard): RedirectResponse
    {
        $data = $request->validate($this->requirementRules());
        $r = $standard->requirements()->create([...$data, 'sort' => (int) $standard->requirements()->max('sort') + 1]);
        $this->audit->log('compliance.requirement_added', $r, null, $r->only(array_keys($data)));

        return back()->with('success', 'Requirement added.');
    }

    public function updateRequirement(Request $request, ComplianceRequirement $requirement): RedirectResponse
    {
        $data = $request->validate($this->requirementRules(partial: true));
        $requirement->fill($data);
        if ($requirement->isDirty()) {
            $dirty = array_keys($requirement->getDirty());
            $old = array_intersect_key($requirement->getOriginal(), array_flip($dirty));
            // A material change invalidates the previous review.
            $requirement->forceFill(['reviewed_at' => null, 'reviewed_by' => null])->save();
            $this->audit->log('compliance.requirement_updated', $requirement, $old, $requirement->only($dirty));
        }

        return back()->with('success', 'Requirement saved.');
    }

    public function reviewRequirement(Request $request, ComplianceRequirement $requirement): RedirectResponse
    {
        $requirement->forceFill(['reviewed_at' => now(), 'reviewed_by' => $request->user()->id])->save();
        $this->audit->log('compliance.requirement_reviewed', $requirement, null, ['status' => $requirement->status]);

        return back()->with('success', 'Marked as reviewed.');
    }

    public function destroyRequirement(ComplianceRequirement $requirement): RedirectResponse
    {
        $this->audit->log('compliance.requirement_removed', $requirement, $requirement->only(['standard_id', 'ref', 'title', 'obligation', 'status']));
        $requirement->delete();

        return back()->with('success', 'Requirement removed.');
    }

    // ── status procedures ─────────────────────────────────────────────────────

    public function verify(Request $request, ComplianceStandard $standard): RedirectResponse
    {
        $data = $request->validate(['note' => ['required', 'string', 'min:10', 'max:2000']]);
        $this->svc->verify($standard, $data['note'], $request->user());

        return back()->with('success', 'Internal verification recorded. The standard is now marked "Compliant with".'
            .($standard->publication_mode === 'manual' ? ' Publish the record to show it on the website.' : ''));
    }

    public function certify(Request $request, ComplianceStandard $standard): RedirectResponse
    {
        $formal = ['certified', 'assessed'];
        $data = $request->validate([
            'certification_status' => ['required', Rule::in(array_keys(ComplianceStandard::CERTIFICATION))],
            'certificate_evidence_id' => [Rule::requiredIf(fn () => in_array($request->input('certification_status'), $formal, true)), 'nullable', 'integer'],
            'certificate_reference' => [Rule::requiredIf(fn () => in_array($request->input('certification_status'), $formal, true)), 'nullable', 'string', 'max:255'],
            'certifying_body' => [Rule::requiredIf(fn () => in_array($request->input('certification_status'), [...$formal, 'assessment_in_progress'], true)), 'nullable', 'string', 'max:255'],
            'certified_on' => [Rule::requiredIf(fn () => in_array($request->input('certification_status'), $formal, true)), 'nullable', 'date', 'before_or_equal:today'],
            'expires_on' => ['nullable', 'date', 'after:certified_on'],
            'approved_by' => ['required', 'string', 'min:3', 'max:255'],
            'approval_reference' => ['nullable', 'string', 'max:255'],
            'note' => [Rule::requiredIf(fn () => in_array($request->input('certification_status'), ['withdrawn', 'none'], true)), 'nullable', 'string', 'max:2000'],
            'confirm' => ['accepted'],
        ], ['confirm.accepted' => 'Confirm that the certificate or assessment was issued to HRI by the named body.']);
        $this->svc->certify($standard, $data, $request->user());

        return back()->with('success', 'Certification status recorded.'.($standard->publication_mode === 'manual' ? ' Publish the record to show it on the website.' : ''));
    }

    public function publish(Request $request, ComplianceStandard $standard): RedirectResponse
    {
        $this->svc->publish($standard, $request->user());

        return back()->with('success', 'Published. The public website now shows this record as displayed in the preview.');
    }

    public function unpublish(Request $request, ComplianceStandard $standard): RedirectResponse
    {
        $this->svc->unpublish($standard, $request->user());

        return back()->with('success', 'Withdrawn from the public website.');
    }

    public function runChecks(Request $request): RedirectResponse
    {
        \Illuminate\Support\Facades\Artisan::queue('hri:compliance-check');
        $this->audit->log('compliance.checks_requested');

        return back()->with('success', 'Automated checks queued. Results appear here when the run finishes (usually within a few minutes).');
    }

    public function checks(): Response
    {
        $runs = ComplianceCheckResult::select('run_id')->selectRaw('max(created_at) as at')->groupBy('run_id')->orderByDesc('at')->limit(10)->get();
        $latest = $runs->first()?->run_id;

        return Inertia::render('Admin/Compliance/Checks', [
            'labels' => ComplianceChecks::CHECKS,
            'results' => $latest ? ComplianceCheckResult::where('run_id', $latest)->orderBy('id')->get()->map(fn ($r) => $r->only(['check', 'status', 'summary', 'details', 'target', 'created_at'])) : [],
            'runs' => $runs->map(fn ($r) => ['id' => $r->run_id, 'at' => (string) $r->at,
                'fail' => ComplianceCheckResult::where('run_id', $r->run_id)->where('status', 'fail')->count(),
                'warn' => ComplianceCheckResult::where('run_id', $r->run_id)->where('status', 'warn')->count()]),
        ]);
    }

    // ── helpers ───────────────────────────────────────────────────────────────

    private function guardMode(Request $request, array $data, ?ComplianceStandard $s): void
    {
        if (isset($data['publication_mode']) && $data['publication_mode'] !== ($s->publication_mode ?? 'manual') && ! $request->user()->can('compliance.publish')) {
            throw ValidationException::withMessages(['publication_mode' => 'Only a user who may publish compliance records can change the publication mode.']);
        }
        if (! empty($data['badge_media_id']) && Media::whereKey($data['badge_media_id'])->where('is_private', false)->doesntExist()) {
            throw ValidationException::withMessages(['badge_media_id' => 'Choose a public image from the media library.']);
        }
    }

    private function rules(bool $partial = false): array
    {
        $req = $partial ? 'sometimes' : 'required';
        $link = ['nullable', 'string', 'max:500', 'regex:#^(https://|/)[^\s<>"]*$#'];

        return [
            'name' => [$req, 'string', 'max:255'], 'short_name' => [$req, 'string', 'max:120'],
            'issuing_authority' => ['nullable', 'string', 'max:255'], 'version' => ['nullable', 'string', 'max:120'],
            'category' => [$req, Rule::in(array_keys(ComplianceStandard::CATEGORIES))], 'jurisdiction' => ['sometimes', 'in:india,international'],
            'applicability' => [$req, Rule::in(array_keys(ComplianceStandard::APPLICABILITY))], 'applicability_note' => ['nullable', 'string', 'max:2000'],
            'description' => ['nullable', 'string', 'max:2000'], 'effective_on' => ['nullable', 'date'],
            'compliance_status' => ['sometimes', Rule::in(['not_verified', 'in_progress', 'compliant'])],
            'verification_url' => ['nullable', 'url:https', 'max:500'], 'details_url' => $link,
            'display_order' => ['sometimes', 'integer', 'min:0', 'max:100000'],
            'show_in_footer' => ['sometimes', 'boolean'], 'show_on_page' => ['sometimes', 'boolean'], 'show_badge' => ['sometimes', 'boolean'],
            'badge_media_id' => ['nullable', 'integer'], 'badge_authorisation' => ['nullable', 'string', 'max:255'],
            'certificate_public' => ['sometimes', 'boolean'], 'internal_remarks' => ['nullable', 'string', 'max:5000'],
            'publication_mode' => ['sometimes', 'in:auto,manual'],
        ];
    }

    private function requirementRules(bool $partial = false): array
    {
        $req = $partial ? 'sometimes' : 'required';

        return [
            'ref' => ['nullable', 'string', 'max:48'], 'title' => [$req, 'string', 'max:500'],
            'obligation' => [$req, Rule::in(array_keys(ComplianceRequirement::OBLIGATIONS))], 'condition_note' => ['nullable', 'string', 'max:255'],
            'status' => [$req, Rule::in(array_keys(ComplianceRequirement::STATUSES))], 'implementation' => ['nullable', 'string', 'max:4000'],
            'check_key' => ['nullable', Rule::in(array_keys(ComplianceChecks::CHECKS))],
        ];
    }

    private function options(): array
    {
        return ['categories' => ComplianceStandard::CATEGORIES, 'applicability' => ComplianceStandard::APPLICABILITY, 'compliance' => ComplianceStandard::COMPLIANCE,
            'certification' => ComplianceStandard::CERTIFICATION, 'obligations' => ComplianceRequirement::OBLIGATIONS, 'requirementStatuses' => ComplianceRequirement::STATUSES,
            'checks' => ComplianceChecks::CHECKS, 'evidenceKinds' => ComplianceEvidence::KINDS];
    }

    private function can(Request $request): array
    {
        $u = $request->user();

        return ['manage' => $u->can('compliance.manage'), 'display' => $u->canAny(['compliance.manage', 'compliance.display']), 'verify' => $u->can('compliance.verify'),
            'certify' => $u->can('compliance.certify'), 'publish' => $u->can('compliance.publish'), 'evidence' => $u->can('compliance.evidence'),
            'records' => $u->can('compliance.manage'), 'media' => $u->can('media.manage')];
    }
}
