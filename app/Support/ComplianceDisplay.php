<?php

namespace App\Support;

use App\Models\ComplianceStandard;
use Illuminate\Support\Facades\Cache;

/**
 * Builds public compliance statements from *published snapshots* only, so draft edits never leak.
 * Grouping is evaluated at render time: a certificate past its expiry date silently leaves the
 * "Certified" group even if nobody republishes the record.
 */
class ComplianceDisplay
{
    private const KEY = 'compliance:public';

    /** Public fields that may leave the server. Anything else in a snapshot stays internal. */
    private const PUBLIC = ['key', 'name', 'short_name', 'issuing_authority', 'version', 'category', 'description', 'compliance_status', 'certification_status',
        'effective_on', 'certified_on', 'expires_on', 'certificate_reference', 'certifying_body', 'certificate_url', 'verification_url', 'details_url', 'last_verified_on'];

    public static function flush(): void
    {
        Cache::forget(self::KEY);
    }

    /** @return list<array> published snapshots, ordered */
    private static function published(): array
    {
        return Cache::remember(self::KEY, 3600, fn () => ComplianceStandard::query()->whereNotNull('published_snapshot')
            ->get(['id', 'published_snapshot'])->map(fn ($s) => $s->published_snapshot)
            ->sortBy([['display_order', 'asc'], ['short_name', 'asc']])->values()->all());
    }

    private static function group(array $s): string
    {
        if (ComplianceStandard::isFormallyValid($s['certification_status'], $s['expires_on'])) {
            return $s['certification_status']; // certified | assessed
        }
        if ($s['certification_status'] === 'assessment_in_progress') {
            return 'in_progress';
        }

        return $s['compliance_status'] === 'compliant' ? 'compliant' : 'other';
    }

    private static function item(array $s): array
    {
        $out = array_intersect_key($s, array_flip(self::PUBLIC));
        $out['expired'] = in_array($s['certification_status'], ['certified', 'assessed'], true) && ! ComplianceStandard::isFormallyValid($s['certification_status'], $s['expires_on']);
        $out['badge'] = ! empty($s['badge_media_id']) && in_array(self::group($s), ['certified', 'assessed'], true) ? MediaRenderer::one($s['badge_media_id']) : null;

        return $out;
    }

    /**
     * Footer statement. Each group only contains records marked for footer display; a record that is internally
     * compliant AND under formal assessment appears in both "Compliant with" and "Assessment in progress".
     */
    public static function footer(): array
    {
        $rows = array_filter(self::published(), fn ($s) => ! empty($s['show_in_footer']));
        MediaRenderer::load(array_column($rows, 'badge_media_id'));
        $g = ['compliant' => [], 'certified' => [], 'assessed' => [], 'in_progress' => []];
        foreach ($rows as $s) {
            $grp = self::group($s);
            if ($grp !== 'other') {
                $g[$grp][] = self::item($s);
            }
            if ($grp === 'in_progress' && $s['compliance_status'] === 'compliant') {
                $g['compliant'][] = self::item($s);
            }
        }

        return array_filter($g);
    }

    /** Full public register for /website-compliance/. */
    public static function register(): array
    {
        $rows = array_filter(self::published(), fn ($s) => ! empty($s['show_on_page']));
        MediaRenderer::load(array_column($rows, 'badge_media_id'));
        $g = ['certified' => [], 'assessed' => [], 'compliant' => [], 'in_progress' => [], 'other' => []];
        foreach ($rows as $s) {
            $g[self::group($s)][] = self::item($s);
        }

        return $g;
    }
}
