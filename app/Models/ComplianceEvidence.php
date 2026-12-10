<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * An evidence file. Rows are immutable: a new version is a new row that supersedes the old one,
 * so every earlier report stays retrievable for auditors.
 */
class ComplianceEvidence extends Model
{
    protected $table = 'compliance_evidence';

    public const KINDS = [
        'assessment_report' => 'Compliance assessment report',
        'accessibility_audit' => 'Accessibility audit report',
        'security_audit' => 'Security audit report',
        'vulnerability_assessment' => 'Vulnerability assessment report',
        'penetration_test' => 'Penetration testing report',
        'certificate' => 'Certificate / formal assessment document',
        'corrective_action' => 'Corrective action report',
        'checklist' => 'Compliance checklist',
        'remediation' => 'Remediation record',
        'authorisation' => 'Authorisation to use a mark or logo',
        'policy' => 'Policy / procedure document',
        'other' => 'Other supporting document',
    ];

    /** Only these kinds may ever be offered for public download (and only when the standard says so). */
    public const PUBLISHABLE = ['certificate'];

    protected $fillable = ['standard_id', 'compliance_record_id', 'kind', 'title', 'version', 'supersedes_id', 'is_current', 'disk', 'path', 'original_name',
        'mime', 'size', 'sha256', 'scan_status', 'assessed_on', 'agency', 'responsible_officer', 'notes', 'uploaded_by'];

    protected function casts(): array
    {
        return ['assessed_on' => 'date', 'is_current' => 'boolean'];
    }

    protected static function booted(): void
    {
        // The file and its hash are fixed once stored; only the "current" flag may change.
        static::updating(fn (self $e) => ! $e->isDirty(['path', 'sha256', 'size', 'disk', 'mime']));
    }

    public function standard(): BelongsTo
    {
        return $this->belongsTo(ComplianceStandard::class, 'standard_id');
    }

    public function record(): BelongsTo
    {
        return $this->belongsTo(ComplianceRecord::class, 'compliance_record_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function summary(): array
    {
        return ['id' => $this->id, 'kind' => $this->kind, 'kind_label' => self::KINDS[$this->kind] ?? $this->kind, 'title' => $this->title,
            'version' => $this->version, 'current' => $this->is_current, 'size' => $this->size, 'sha256' => $this->sha256, 'scan' => $this->scan_status,
            'assessed_on' => $this->assessed_on?->toDateString(), 'agency' => $this->agency, 'officer' => $this->responsible_officer, 'notes' => $this->notes,
            'standard' => $this->standard?->short_name, 'standard_id' => $this->standard_id, 'record_id' => $this->compliance_record_id,
            'uploaded_by' => $this->uploader?->name, 'uploaded_at' => $this->created_at?->toDateTimeString()];
    }
}
