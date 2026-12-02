<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComplianceRecord extends Model
{
    public const CATEGORIES = [
        'security_audit' => 'Security audit', 'vapt' => 'Vulnerability assessment / penetration test',
        'cert_in_incident' => 'CERT-In reportable incident', 'incident_response' => 'Incident response record',
        'compliance_checklist' => 'Compliance checklist (GIGW / STQC / ASVS)', 'accessibility_audit' => 'Accessibility audit',
        'dependency_audit' => 'Dependency audit', 'patch' => 'Security patch', 'backup_test' => 'Backup / DR test',
        'policy' => 'Security policy', 'risk' => 'Risk assessment & remediation',
    ];

    protected $fillable = ['category', 'title', 'summary', 'status', 'severity', 'performed_on', 'due_on', 'reference', 'document_id', 'owner_id'];

    protected function casts(): array
    {
        return ['performed_on' => 'date', 'due_on' => 'date'];
    }
}
