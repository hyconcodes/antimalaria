<?php

return [
    'admin_emails' => array_values(array_filter(array_map(
        static fn (string $email): string => mb_strtolower(trim($email)),
        explode(',', (string) env('ANTIMALARIA_ADMIN_EMAILS', '')),
    ))),
    'admin_password' => env('ANTIMALARIA_ADMIN_PASSWORD'),
    'seed_token' => env('ANTIMALARIA_SEED_TOKEN'),
];
