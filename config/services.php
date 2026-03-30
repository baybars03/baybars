<?php

return [
    'groq' => [
        'api_key' => $_ENV['GROQ_API_KEY'] ?? '',
        'model' => $_ENV['GROQ_MODEL'] ?? 'llama-3.3-70b-versatile',
        'base_url' => 'https://api.groq.com/openai/v1',
    ],

    'jitsi' => [
        'domain' => $_ENV['JITSI_DOMAIN'] ?? 'meet.jit.si',
    ],

    'smtp' => [
        'host' => $_ENV['SMTP_HOST'] ?? 'smtp.gmail.com',
        'port' => (int) ($_ENV['SMTP_PORT'] ?? 587),
        'username' => $_ENV['SMTP_USERNAME'] ?? '',
        'password' => $_ENV['SMTP_PASSWORD'] ?? '',
        'from_email' => $_ENV['SMTP_FROM_EMAIL'] ?? 'noreply@kocluk.com',
        'from_name' => $_ENV['SMTP_FROM_NAME'] ?? 'Kocluk Platformu',
    ],
];
