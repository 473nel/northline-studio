<?php
declare(strict_types=1);

return [
    'app' => [
        'name' => 'Northline Studio',
        'tagline' => 'Web design for organisations that need to be understood.',
        'base_url' => getenv('WD_BASE_URL') ?: '/web-design-final/public',
    ],
    'db' => [
        'host'    => getenv('WD_DB_HOST') ?: '127.0.0.1',
        'port'    => (int) (getenv('WD_DB_PORT') ?: 3306),
        'name'    => getenv('WD_DB_NAME') ?: 'northline',
        'user'    => getenv('WD_DB_USER') ?: 'root',
        'pass'    => getenv('WD_DB_PASS') ?: '',
        'charset' => 'utf8mb4',
    ],
];
