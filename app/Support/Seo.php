<?php

namespace App\Support;

/** Builds the per-page metadata rendered server-side into <head> (title, canonical, OG, JSON-LD). */
final class Seo
{
    public static function make(string $title, ?string $description = null, ?string $path = null, array $jsonLd = [], array $breadcrumbs = [], bool $noindex = false, ?string $image = null): array
    {
        $path ??= '/'.ltrim(request()->path(), '/');
        $canonical = rtrim(config('app.url'), '/').($path === '/' ? '/' : $path);
        $site = 'Harish-Chandra Research Institute';
        $graph = $jsonLd;
        if ($breadcrumbs) {
            $graph[] = ['@type' => 'BreadcrumbList', 'itemListElement' => array_map(fn ($b, $i) => [
                '@type' => 'ListItem', 'position' => $i + 1, 'name' => $b['label'], 'item' => isset($b['url']) ? rtrim(config('app.url'), '/').$b['url'] : null,
            ], $breadcrumbs, array_keys($breadcrumbs))];
        }

        return [
            'title' => $title === $site ? $site : "$title · HRI",
            'description' => $description ? self::clip(trim(preg_replace('/\s+/u', ' ', strip_tags($description))), 160) : 'Harish-Chandra Research Institute, Prayagraj: fundamental research in mathematics and theoretical physics.',
            'canonical' => $canonical,
            'image' => $image ?? rtrim(config('app.url'), '/').'/images/og-default.png',
            'noindex' => $noindex,
            'jsonLd' => $graph ? ['@context' => 'https://schema.org', '@graph' => $graph] : null,
            'breadcrumbs' => $breadcrumbs,
        ];
    }

    public static function organization(): array
    {
        return [
            '@type' => ['Organization', 'ResearchOrganization'], '@id' => rtrim(config('app.url'), '/').'/#org',
            'name' => 'Harish-Chandra Research Institute', 'alternateName' => 'HRI', 'url' => rtrim(config('app.url'), '/').'/',
            'logo' => Emblem::absoluteUrl(),
            'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'Chhatnag Road, Jhunsi', 'addressLocality' => 'Prayagraj', 'addressRegion' => 'Uttar Pradesh', 'postalCode' => '211019', 'addressCountry' => 'IN'],
            'parentOrganization' => ['@type' => 'GovernmentOrganization', 'name' => 'Department of Atomic Energy, Government of India'],
            'knowsAbout' => ['Mathematics', 'Theoretical Physics', 'String Theory', 'Number Theory', 'Quantum Information', 'Astrophysics', 'Condensed Matter Physics'],
        ];
    }

    /** Shorten to at most $max characters at a word boundary (search engines truncate descriptions at about 160). */
    private static function clip(string $text, int $max): string
    {
        if (mb_strlen($text) <= $max) {
            return $text;
        }
        $cut = mb_substr($text, 0, $max - 1);
        $space = mb_strrpos($cut, ' ');

        return rtrim($space > $max * 0.6 ? mb_substr($cut, 0, $space) : $cut, " ,;:.-").'…';
    }
}
