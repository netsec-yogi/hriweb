<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * One entry of the standards register, and the only source of public compliance statements.
 *
 * Two statuses are kept deliberately independent:
 *  - compliance_status    – HRI's own, internally verified implementation of the standard;
 *  - certification_status – a formal certificate or independent assessment by an authorised body.
 * Nothing in the application ever derives the second from the first. Certification can only be
 * recorded through ComplianceController::certify (separate permission, fresh 2FA, evidence, approval).
 */
class ComplianceStandard extends Model
{
    use SoftDeletes;

    public const CATEGORIES = [
        'government' => 'Government website guidelines', 'accessibility' => 'Accessibility', 'security' => 'Information & application security',
        'privacy' => 'Privacy & data protection', 'management' => 'Management systems', 'web' => 'Web standards & quality',
        'development' => 'Secure development',
    ];

    public const APPLICABILITY = ['mandatory' => 'Mandatory', 'conditional' => 'Conditional', 'recommended' => 'Recommended / best practice', 'not_applicable' => 'Not applicable'];

    public const COMPLIANCE = ['not_verified' => 'Not yet verified', 'in_progress' => 'Implementation in progress', 'compliant' => 'Compliant (internally verified)'];

    public const CERTIFICATION = ['none' => 'No formal assessment', 'assessment_in_progress' => 'Assessment in progress',
        'assessed' => 'Formally assessed', 'certified' => 'Certified', 'withdrawn' => 'Certificate withdrawn / lapsed'];

    /** Fields that make up a public statement; editing any of them needs (re)publication in manual mode. */
    public const PUBLIC_FIELDS = ['name', 'short_name', 'issuing_authority', 'version', 'category', 'description', 'compliance_status', 'certification_status',
        'effective_on', 'certified_on', 'expires_on', 'certificate_reference', 'certifying_body', 'certificate_evidence_id', 'certificate_public',
        'verification_url', 'display_order', 'show_in_footer', 'show_on_page', 'show_badge', 'badge_media_id', 'badge_authorisation', 'details_url', 'last_verified_on'];

    /** Fields only the certification action may change. */
    public const CERTIFICATION_FIELDS = ['certification_status', 'certified_on', 'expires_on', 'certificate_reference', 'certifying_body',
        'certificate_evidence_id', 'certification_approval'];

    protected $fillable = ['key', 'name', 'short_name', 'issuing_authority', 'version', 'category', 'jurisdiction', 'applicability', 'applicability_note',
        'description', 'compliance_status', 'certification_status', 'effective_on', 'certified_on', 'expires_on', 'certificate_reference', 'certifying_body',
        'certificate_evidence_id', 'certificate_public', 'verification_url', 'certification_approval', 'display_order', 'show_in_footer', 'show_on_page',
        'show_badge', 'badge_media_id', 'badge_authorisation', 'details_url', 'last_verified_on', 'last_verified_by', 'verification_note', 'internal_remarks',
        'publication_mode', 'published_snapshot', 'published_at', 'published_by', 'has_unpublished_changes'];

    protected function casts(): array
    {
        return [
            'effective_on' => 'date', 'certified_on' => 'date', 'expires_on' => 'date', 'last_verified_on' => 'date', 'published_at' => 'datetime',
            'certificate_public' => 'boolean', 'show_in_footer' => 'boolean', 'show_on_page' => 'boolean', 'show_badge' => 'boolean',
            'has_unpublished_changes' => 'boolean', 'published_snapshot' => 'array', 'certification_approval' => 'array',
        ];
    }

    public function requirements(): HasMany
    {
        return $this->hasMany(ComplianceRequirement::class, 'standard_id')->orderBy('sort')->orderBy('id');
    }

    public function evidence(): HasMany
    {
        return $this->hasMany(ComplianceEvidence::class, 'standard_id');
    }

    public function records(): HasMany
    {
        return $this->hasMany(ComplianceRecord::class, 'standard_id');
    }

    public function certificate(): BelongsTo
    {
        return $this->belongsTo(ComplianceEvidence::class, 'certificate_evidence_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'last_verified_by');
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'published_by');
    }

    public function revisions(): MorphMany
    {
        return $this->morphMany(ContentRevision::class, 'revisionable')->latest('version');
    }

    /** Certified or assessed, and the validity period (if any) has not ended. */
    public static function isFormallyValid(?string $status, ?string $expires, ?Carbon $today = null): bool
    {
        return in_array($status, ['certified', 'assessed'], true) && (! $expires || Carbon::parse($expires)->endOfDay()->gte($today ?? now()));
    }

    public function isExpired(): bool
    {
        return in_array($this->certification_status, ['certified', 'assessed'], true) && $this->expires_on && $this->expires_on->endOfDay()->isPast();
    }

    /** Mandatory and conditional requirements that are not yet implemented or ruled not applicable. */
    public function openRequirements(): \Illuminate\Support\Collection
    {
        return $this->requirements()->whereIn('obligation', ['mandatory', 'conditional'])
            ->whereNotIn('status', ComplianceRequirement::RESOLVED)->get(['id', 'ref', 'title', 'obligation', 'status']);
    }

    /** The statement as it would appear publicly. Internal remarks, approvals and evidence details are never included. */
    public function publicData(): array
    {
        $cert = $this->certificate_public && $this->certificate_evidence_id ? $this->certificate : null;

        return [
            'key' => $this->key, 'name' => $this->name, 'short_name' => $this->short_name, 'issuing_authority' => $this->issuing_authority,
            'version' => $this->version, 'category' => $this->category, 'description' => $this->description,
            'compliance_status' => $this->compliance_status, 'certification_status' => $this->certification_status,
            'effective_on' => $this->effective_on?->toDateString(), 'certified_on' => $this->certified_on?->toDateString(),
            'expires_on' => $this->expires_on?->toDateString(), 'certificate_reference' => $this->certificate_reference,
            'certifying_body' => $this->certifying_body,
            'certificate_url' => $cert && $cert->kind === 'certificate' ? '/website-compliance/certificate/'.$this->key : null,
            'verification_url' => $this->verification_url, 'details_url' => $this->details_url,
            'display_order' => $this->display_order, 'show_in_footer' => $this->show_in_footer, 'show_on_page' => $this->show_on_page,
            // A mark is only ever shown when an authorisation reference has been recorded for it.
            'badge_media_id' => $this->show_badge && $this->badge_media_id && filled($this->badge_authorisation) ? $this->badge_media_id : null,
            'last_verified_on' => $this->last_verified_on?->toDateString(),
        ];
    }

    /** Snapshot of all register fields, used for version history. */
    public function revisionData(): array
    {
        return collect($this->attributesToArray())->except(['published_snapshot', 'created_at', 'updated_at', 'deleted_at'])->all();
    }
}
