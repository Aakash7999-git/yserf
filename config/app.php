<?php

declare(strict_types=1);

return [
    'name' => 'YSERF',
    'env' => getenv('APP_ENV') ?: 'production',
    'debug' => filter_var(getenv('APP_DEBUG') ?: 'false', FILTER_VALIDATE_BOOL),
    'base_url' => rtrim(getenv('APP_BASE_URL') ?: '', '/'),
];
