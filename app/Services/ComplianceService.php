<?php

namespace App\Services;

use App\Models\ComplianceEvidence;
use App\Models\ComplianceStandard;
use App\Models\ContentRevision;
use App\Models\User;
use App\Support\ComplianceDisplay;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * All changes to the standards register go through here so that every one of them is
 * versioned, audited (who, when, IP, before/after) and published according to the record's mode.
 */
class ComplianceService
{
    /** Display-only fields an editor with `compliance.display` (Content Administrator) may change. */
    public const DISPLAY_FIELDS = ['short_name', 'description', 'display_order', 'show_in_footer', 'show_on_page', 'details_url'];

    /** Register fields for `compliance.manage`. Status fields with their own procedure are excluded. */
    public const MANAGE_FIELDS = ['name', 'short_name', 'issuing_authority', 'version', 'category', 'jurisdiction', 'applicability', 'applicability_note',
        'description', 'effective_on', 'verification_url', 'display_order', 'show_in_footer', 'show_on_page', 'show_badge', 'badge_media_id',
        'badge_authorisation', 'details_url', 'internal_remarks', 'publication_mode', 'certificate_public'];

    public function __construct(private AuditLogger $audit) {}

    public function create(array $data, User $user): ComplianceStandard
    {
        return DB::transaction(function () use ($data, $user) {
            $s = ComplianceStandard::create([...array_intersect_key($data, array_flip(self::MANAGE_FIELDS)), 'key' => $data['key'],
                'compliance_status' => 'not_verified', 'certification_status' => 'none', 'has_unpublished_changes' => true])->refresh();
            $this->revision($s, $user, 'Created');
            $this->audit->log('compliance.standard_created', $s, null, $s->revisionData());
            $this->afterChange($s, $user);

            return $s;
        });
    }

    /** Edit register fields. Only fields the user is allowed to edit are applied. */
    public function update(ComplianceStandard $s, array $data, User $user): ComplianceStandard
    {
        $allowed = $user->can('compliance.manage') ? self::MANAGE_FIELDS : ($user->can('compliance.display') ? self::DISPLAY_FIELDS : []);
        $changes = array_intersect_key($data, array_flip($allowed));

        // Compliance status may be moved between "not verified" and "in progress" here (including a downgrade from
        // "compliant"); moving to "compliant" requires the verification procedure.
        if ($user->can('compliance.manage') && isset($data['compliance_status']) && $data['compliance_status'] !== $s->compliance_status) {
            if ($data['compliance_status'] === 'compliant') {
                throw ValidationException::withMessages(['compliance_status' => 'Use "Record internal verification" to mark a standard as compliant.']);
            }
            $changes['compliance_status'] = $data['compliance_status'];
        }
        if (($changes['show_badge'] ?? $s->show_badge) && ! filled($changes['badge_authorisation'] ?? $s->badge_authorisation) && ($changes['badge_media_id'] ?? $s->badge_media_id)) {
            throw ValidationException::withMessages(['badge_authorisation' => 'Record the authorisation to use this mark (for example the letter or licence reference) before displaying it.']);
        }

        return $this->apply($s, $changes, $user, 'compliance.standard_updated');
    }

    /**
     * Internal verification: HRI confirms that the standard's applicable requirements are implemented.
     * Refused while any mandatory or conditional requirement is still open. This never changes the certification status.
     */
    public function verify(ComplianceStandard $s, string $note, User $user): ComplianceStandard
    {
        $open = $s->openRequirements();
        if ($open->isNotEmpty()) {
            throw ValidationException::withMessages(['verify' => $open->count().' mandatory or conditional requirement(s) are not yet implemented or ruled not applicable: '
                .$open->take(5)->map(fn ($r) => trim($r->ref.' '.$r->title))->implode('; ').($open->count() > 5 ? '; …' : '')]);
        }

        return $this->apply($s, ['compliance_status' => 'compliant', 'last_verified_on' => now()->toDateString(), 'last_verified_by' => $user->id,
            'verification_note' => $note], $user, 'compliance.internally_verified', 'Internal verification: '.$note);
    }

    /**
     * Record a formal certification / assessment state. Requires documentary evidence for "certified" and "assessed",
     * and records approval information. Called only from a route guarded by `compliance.certify` and fresh 2FA.
     */
    public function certify(ComplianceStandard $s, array $data, User $user): ComplianceStandard
    {
        $status = $data['certification_status'];
        $changes = ['certification_status' => $status];
        if (in_array($status, ['certified', 'assessed'], true)) {
            $ev = ComplianceEvidence::find($data['certificate_evidence_id'] ?? null);
            if (! $ev || $ev->kind !== 'certificate' || $ev->scan_status === 'infected' || ($ev->standard_id && $ev->standard_id !== $s->id)) {
                throw ValidationException::withMessages(['certificate_evidence_id' => 'Attach the certificate or assessment document (uploaded as evidence of type "Certificate").']);
            }
            $changes += ['certificate_evidence_id' => $ev->id, 'certificate_reference' => $data['certificate_reference'], 'certifying_body' => $data['certifying_body'],
                'certified_on' => $data['certified_on'], 'expires_on' => $data['expires_on'] ?? null];
            if (! $ev->standard_id) {
                $ev->update(['standard_id' => $s->id]);
            }
        } elseif ($status === 'assessment_in_progress') {
            $changes += ['certifying_body' => $data['certifying_body'] ?? $s->certifying_body];
        }
        $changes['certification_approval'] = [
            'status' => $status, 'approved_by' => $data['approved_by'], 'approval_reference' => $data['approval_reference'] ?? null,
            'note' => $data['note'] ?? null, 'recorded_by' => $user->name, 'recorded_by_id' => $user->id, 'recorded_at' => now()->toIso8601String(),
            'ip' => request()?->ip(), 'evidence_id' => $changes['certificate_evidence_id'] ?? null,
        ];

        return $this->apply($s, $changes, $user, 'compliance.certification_recorded', 'Certification: '.ComplianceStandard::CERTIFICATION[$status]);
    }

    public function publish(ComplianceStandard $s, ?User $user): ComplianceStandard
    {
        $old = $s->published_snapshot;
        $snapshot = [...$s->publicData(), 'certificate_evidence_id' => $s->certificate_public ? $s->certificate_evidence_id : null];
        $s->forceFill(['published_snapshot' => $snapshot, 'published_at' => now(), 'published_by' => $user?->id, 'has_unpublished_changes' => false])->saveQuietly();
        $this->audit->log('compliance.published', $s, $old, $snapshot, $user?->id);
        ComplianceDisplay::flush();

        return $s;
    }

    public function unpublish(ComplianceStandard $s, User $user): void
    {
        $this->audit->log('compliance.unpublished', $s, $s->published_snapshot, null);
        $s->forceFill(['published_snapshot' => null, 'published_at' => null, 'has_unpublished_changes' => true])->saveQuietly();
        ComplianceDisplay::flush();
    }

    public function delete(ComplianceStandard $s, User $user): void
    {
        $this->audit->log('compliance.standard_removed', $s, $s->revisionData(), null);
        $this->revision($s, $user, 'Removed');
        $s->delete();
        ComplianceDisplay::flush();
    }

    private function apply(ComplianceStandard $s, array $changes, User $user, string $event, ?string $note = null): ComplianceStandard
    {
        return DB::transaction(function () use ($s, $changes, $user, $event, $note) {
            $s->fill($changes);
            $dirty = array_keys($s->getDirty());
            if (! $dirty) {
                return $s;
            }
            $old = array_intersect_key($s->getOriginal(), array_flip($dirty));
            $new = array_intersect_key($s->getAttributes(), array_flip($dirty));
            if (array_intersect($dirty, ComplianceStandard::PUBLIC_FIELDS)) {
                $s->has_unpublished_changes = true;
            }
            $s->save();
            $this->revision($s, $user, $note ?? 'Updated: '.implode(', ', $dirty));
            $this->audit->log($event, $s, $old, $new);
            $this->afterChange($s, $user);

            return $s;
        });
    }

    private function afterChange(ComplianceStandard $s, User $user): void
    {
        if ($s->publication_mode === 'auto' && $s->has_unpublished_changes) {
            $this->publish($s, $user);
        }
    }

    private function revision(ComplianceStandard $s, User $user, string $note): void
    {
        ContentRevision::create([
            'revisionable_type' => $s->getMorphClass(), 'revisionable_id' => $s->id,
            'version' => (int) ContentRevision::where('revisionable_type', $s->getMorphClass())->where('revisionable_id', $s->id)->max('version') + 1,
            'data' => $s->revisionData(), 'status' => $s->compliance_status.'/'.$s->certification_status, 'note' => mb_substr($note, 0, 255), 'user_id' => $user->id,
        ]);
    }
}
