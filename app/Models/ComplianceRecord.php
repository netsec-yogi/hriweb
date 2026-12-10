<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Internal findings, incidents, audits and corrective actions. Never shown on the public website. */
class ComplianceRecord extends Model
{
    public const CATEGORIES = [
        'security_audit' => 'Security audit', 'vapt' => 'Vulnerability assessment / penetration test',
        'cert_in_incident' => 'CERT-In reportable incident', 'incident_response' => 'Incident response record',
        'compliance_checklist' => 'Compliance checklist (GIGW / STQC / ASVS)', 'accessibility_audit' => 'Accessibility audit',
        'dependency_audit' => 'Dependency audit', 'patch' => 'Security patch', 'backup_test' => 'Backup / DR test',
        'policy' => 'Security policy', 'risk' => 'Risk assessment & remediation',
        'corrective_action' => 'Corrective action', 'assessment' => 'Compliance assessment',
    ];

    public const OPEN = ['open', 'in_progress'];

    protected $fillable = ['category', 'standard_id', 'title', 'summary', 'corrective_action', 'status', 'severity', 'performed_on', 'due_on', 'closed_on',
        'reference', 'document_id', 'owner_id', 'responsible_officer'];

    protected function casts(): array
    {
        return ['performed_on' => 'date', 'due_on' => 'date', 'closed_on' => 'date'];
    }

    public function standard(): BelongsTo
    {
        return $this->belongsTo(ComplianceStandard::class, 'standard_id');
    }

    public function evidence(): HasMany
    {
        return $this->hasMany(ComplianceEvidence::class);
    }
}
