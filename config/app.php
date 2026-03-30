<?php

return [
    'name' => $_ENV['APP_NAME'] ?? 'Kocluk Platformu',
    'url' => $_ENV['APP_URL'] ?? 'http://localhost:8000',
    'env' => $_ENV['APP_ENV'] ?? 'production',
    'debug' => filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOLEAN),
    'timezone' => 'Europe/Istanbul',

    'free_daily_ai_messages' => (int) ($_ENV['FREE_DAILY_AI_MESSAGES'] ?? 10),
    'free_max_study_plans' => (int) ($_ENV['FREE_MAX_STUDY_PLANS'] ?? 1),
];
