<?php

declare(strict_types=1);

return [
    'host'     => $_ENV['DB_HOST'] ?? 'mysql',
    'port'     => $_ENV['DB_PORT'] ?? 3306,
    'dbname'   => $_ENV['DB_DATABASE'] ?? 'abelo',
    'username' => $_ENV['DB_USERNAME'] ?? 'abelo',
    'password' => $_ENV['DB_PASSWORD'] ?? 'secret',
    'charset'  => 'utf8mb4',
];
