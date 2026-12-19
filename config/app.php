<?php

declare(strict_types=1);

return [
    'name' => $_ENV['APP_NAME'] ?? 'NexStore - Desafio PHP',
    'env' => $_ENV['APP_ENV'] ?? 'local',
    'debug' => filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOLEAN),
    'timezone' => $_ENV['APP_TIMEZONE'] ?? 'America/Sao_Paulo',
    'low_stock_threshold' => 5,
];
