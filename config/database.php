<?php

declare(strict_types=1);

return [
    'host'     => getenv('DB_HOST') ?? 'mysql',
    'port'     => getenv('DB_PORT') ?? 3306,
    'dbname'   => getenv('DB_DATABASE') ?? 'abelo',
    'username' => getenv('DB_USERNAME') ?? 'abelo',
    'password' => getenv('DB_PASSWORD') ?? 'secret',
    'charset'  => 'utf8mb4',
];
