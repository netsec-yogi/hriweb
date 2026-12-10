<?php

return [
    // Admin portal lives under an unguessable-but-documented prefix; never rely on obscurity alone.
    'admin_prefix' => env('HRI_ADMIN_PREFIX', 'admin-portal'),

    // Institution-wide approved networks (comma-separated CIDRs). Further ranges are managed
    // in the database (trusted_networks) through the Security → Trusted networks screen.
    'admin_networks' => array_values(array_filter(array_map('trim', explode(',', (string) env('HRI_ADMIN_NETWORKS', ''))))),

    // When true (production default), an admin request from outside every approved network is refused.
    'enforce_ip_binding' => (bool) env('HRI_ENFORCE_IP_BINDING', true),

    // Only these reverse proxies may set X-Forwarded-For. Never use '*'.
    'trusted_proxies' => env('HRI_TRUSTED_PROXIES', ''),

    'two_factor' => [
        'issuer' => env('HRI_2FA_ISSUER', 'HRI Admin Portal'),
        'window' => 1,                       // ±30 s clock skew
        'reauth_minutes' => (int) env('HRI_REAUTH_MINUTES', 10),
        'recovery_codes' => 10,
    ],

    'security' => [
        'idle_timeout_minutes' => (int) env('HRI_ADMIN_IDLE_TIMEOUT', 20),
        'max_failed_logins' => 5,            // per account, before lockout
        'lockout_minutes' => 15,             // doubles on each subsequent lockout window (progressive)
        'password_min_length' => 14,
        'password_max_age_days' => (int) env('HRI_PASSWORD_MAX_AGE_DAYS', 180),
        'max_concurrent_sessions' => (int) env('HRI_MAX_ADMIN_SESSIONS', 2),
        'security_alert_email' => env('HRI_SECURITY_ALERT_EMAIL'),
    ],

    'uploads' => [
        'max_kb' => 20480,
        'mimes' => ['pdf', 'jpg', 'jpeg', 'png', 'webp', 'docx', 'xlsx', 'pptx', 'odt', 'ods', 'txt', 'csv'],
        // Optional ClamAV daemon socket; when unset uploads are marked "skipped" and flagged on the dashboard.
        'clamd_socket' => env('HRI_CLAMD_SOCKET'),
    ],

    // Legacy static files (PDFs, images) are served from this directory at their original URLs.
    // Centralised media library (see app/Services/MediaService.php). Public variants go to `disk`
    // (local "public" disk by default; point at an S3-compatible disk for object storage/CDN),
    // private masters and restricted assets to `private_disk`.
    // Automated compliance checks (hri:compliance-check). Link prefixes served by the web server rather than the
    // application (legacy ~user directories are proxied by nginx) are not link-checked.
    // Old-server ~user directories (e-tenders, vigilance, achievements …) are not part of this application.
    // When the web server does not proxy them (shared hosting), the app 301-redirects /~… here, path and query kept.
    // After the hri.res.in domain moves to this application, set HRI_LEGACY_ORIGIN to the old server's new name.
    'legacy_origin' => rtrim((string) env('HRI_LEGACY_ORIGIN', 'https://www.hri.res.in'), '/'),
    'legacy_origin_prefixes' => array_values(array_filter(array_map('trim', explode(',', (string) env('HRI_LEGACY_ORIGIN_PREFIXES', '/~,/recapp/'))))),

    'compliance' => [
        'skip_link_prefixes' => array_values(array_filter(array_map('trim', explode(',', (string) env('HRI_CHECK_SKIP_LINKS', '/~'))))),
    ],

    'media' => [
        'disk' => env('HRI_MEDIA_DISK', 'public'),
        'private_disk' => env('HRI_MEDIA_PRIVATE_DISK', 'local'),
        'max_kb' => (int) env('HRI_MEDIA_MAX_KB', 15360),
        'max_pixels' => 60_000_000,
        'min_side' => 16,
        'max_side' => 12000,
        // Responsive widths; a variant is produced only when the source is at least that wide.
        'widths' => ['thumb' => 320, 'small' => 640, 'medium' => 1024, 'large' => 1600, 'xlarge' => 2400],
        'square' => 400,
        'quality' => 82,
        'webp' => true,
        'avif' => (bool) env('HRI_MEDIA_AVIF', false), // needs GD built with libavif; slow to encode
    ],

    'legacy_assets_path' => env('HRI_LEGACY_ASSETS_PATH', storage_path('app/legacy-public')),

    'contact' => [
        'address' => 'Chhatnag Road, Jhunsi, Prayagraj (Allahabad) 211 019, India',
        'phone' => '+91-532-2274 001',
    ],
];
