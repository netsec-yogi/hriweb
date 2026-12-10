<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ComplianceEvidence;
use App\Models\ComplianceRecord;
use App\Models\ComplianceStandard;
use App\Services\AuditLogger;
use App\Services\MalwareScanner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Confidential evidence store (audit reports, VAPT reports, certificates, checklists, corrective actions).
 * Files live on the private disk, are malware-scanned and hashed, and are never overwritten:
 * uploading a new version keeps every earlier version available.
 */
class ComplianceEvidenceController extends Controller
{
    private const MIMES = ['pdf', 'docx', 'xlsx', 'odt', 'ods', 'csv', 'txt', 'png', 'jpg', 'jpeg'];

    public function index(Request $request): Response
    {
        $q = ComplianceEvidence::with(['uploader:id,name', 'standard:id,short_name'])
            ->when(! $request->boolean('all_versions'), fn ($q) => $q->where('is_current', true))
            ->when($request->query('kind'), fn ($q, $k) => $q->where('kind', $k))
            ->when($request->query('standard'), fn ($q, $s) => $q->where('standard_id', $s))
            ->when($request->query('q'), fn ($q, $t) => $q->where('title', 'like', '%'.addcslashes($t, '%_').'%'));

        return Inertia::render('Admin/Compliance/Evidence', [
            'evidence' => $q->latest()->paginate(30)->withQueryString()->through(fn (ComplianceEvidence $e) => $e->summary()),
            'filters' => $request->only(['kind', 'standard', 'q', 'all_versions']),
            'kinds' => ComplianceEvidence::KINDS,
            'standards' => ComplianceStandard::orderBy('short_name')->pluck('short_name', 'id'),
            'records' => ComplianceRecord::latest()->limit(200)->pluck('title', 'id'),
            'accept' => '.'.implode(',.', self::MIMES),
            'maxKb' => config('hri.uploads.max_kb'),
        ]);
    }

    public function store(Request $request, MalwareScanner $scanner, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'supersedes_id' => ['nullable', 'integer', Rule::exists('compliance_evidence', 'id')->where('is_current', true)],
            'kind' => [Rule::requiredIf(fn () => ! $request->filled('supersedes_id')), 'nullable', Rule::in(array_keys(ComplianceEvidence::KINDS))],
            'title' => ['required', 'string', 'max:255'],
            'standard_id' => ['nullable', 'integer', 'exists:compliance_standards,id'],
            'compliance_record_id' => ['nullable', 'integer', 'exists:compliance_records,id'],
            'assessed_on' => ['nullable', 'date', 'before_or_equal:today'],
            'agency' => ['nullable', 'string', 'max:255'],
            'responsible_officer' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:4000'],
            'file' => ['required', 'file', 'max:'.config('hri.uploads.max_kb'), 'mimes:'.implode(',', self::MIMES), 'extensions:'.implode(',', self::MIMES)],
        ]);
        $prev = isset($data['supersedes_id']) ? ComplianceEvidence::find($data['supersedes_id']) : null;
        $kind = $prev?->kind ?? $data['kind'];
        $file = $request->file('file');
        if ($kind === 'certificate' && $file->getMimeType() !== 'application/pdf') {
            return back()->withErrors(['file' => 'Certificates must be uploaded as PDF.']);
        }
        $status = $scanner->scan($file->getRealPath());
        if ($status === 'infected') {
            $audit->log('compliance.evidence_malware_blocked', null, null, ['name' => $file->getClientOriginalName()]);

            return back()->withErrors(['file' => 'The file was rejected by the malware scanner.']);
        }

        $e = DB::transaction(function () use ($data, $prev, $kind, $file, $status, $request) {
            $disk = config('hri.media.private_disk', 'local');
            $path = $file->storeAs('compliance/'.now()->format('Y/m'), bin2hex(random_bytes(16)).'.'.$file->guessExtension(), $disk);
            $prev?->update(['is_current' => false]);

            return ComplianceEvidence::create([
                'kind' => $kind, 'title' => $data['title'], 'version' => ($prev->version ?? 0) + 1, 'supersedes_id' => $prev?->id,
                'standard_id' => $data['standard_id'] ?? $prev?->standard_id, 'compliance_record_id' => $data['compliance_record_id'] ?? $prev?->compliance_record_id,
                'disk' => $disk, 'path' => $path, 'original_name' => Str::limit($file->getClientOriginalName(), 250, ''), 'mime' => (string) $file->getMimeType(),
                'size' => $file->getSize(), 'sha256' => hash_file('sha256', $file->getRealPath()), 'scan_status' => $status,
                'assessed_on' => $data['assessed_on'] ?? null, 'agency' => $data['agency'] ?? null, 'responsible_officer' => $data['responsible_officer'] ?? null,
                'notes' => $data['notes'] ?? null, 'uploaded_by' => $request->user()->id,
            ]);
        });
        $audit->log($prev ? 'compliance.evidence_new_version' : 'compliance.evidence_uploaded', $e, $prev?->only(['id', 'version', 'sha256']),
            $e->only(['kind', 'title', 'version', 'standard_id', 'compliance_record_id', 'sha256', 'scan_status', 'size']));

        return back()->with('success', $prev ? "Version {$e->version} uploaded; earlier versions are kept." : 'Evidence uploaded.');
    }

    public function download(ComplianceEvidence $evidence, AuditLogger $audit): StreamedResponse
    {
        abort_if($evidence->scan_status === 'infected', 410);
        $audit->log('compliance.evidence_downloaded', $evidence, null, ['version' => $evidence->version, 'sha256' => $evidence->sha256]);
        $ext = pathinfo($evidence->path, PATHINFO_EXTENSION);

        return Storage::disk($evidence->disk)->download($evidence->path, Str::slug($evidence->title)."-v{$evidence->version}.$ext", ['Cache-Control' => 'no-store, private']);
    }
}
