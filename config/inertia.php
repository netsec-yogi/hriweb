<?php

// Only overrides the page location; every other Inertia setting keeps the package default (shallow merge).
// The package default is resources/js/pages (lower-case); this project uses resources/js/Pages, which matters on case-sensitive file systems.
return [
    'pages' => [
        'ensure_pages_exist' => false,
        'paths' => [resource_path('js/Pages')],
        'extensions' => ['vue', 'ts', 'js'],
    ],
];
