<?php

return [
    // Argon2id for administrator passwords (OWASP ASVS V2.4).
    'driver' => env('HASH_DRIVER', 'argon2id'),
    'bcrypt' => ['rounds' => env('BCRYPT_ROUNDS', 12), 'verify' => true, 'limit' => null],
    'argon' => ['memory' => (int) env('ARGON_MEMORY', 65536), 'threads' => 1, 'time' => (int) env('ARGON_TIME', 4), 'verify' => true],
    'rehash_on_login' => true,
];
