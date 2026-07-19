<?php

return [
    'name' => 'CarePoint Clinic CRM',
    'env' => getenv('APP_ENV') ?: 'production',
    'debug' => filter_var(getenv('APP_DEBUG') ?: false, FILTER_VALIDATE_BOOLEAN),
    'timezone' => 'Asia/Bangkok',
    'session_timeout' => 900,
];
