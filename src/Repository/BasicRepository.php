<?php

declare(strict_types=1);

namespace Esalnikov\Abelo\Repository;

use Esalnikov\Abelo\Infrastructure\Container;
use PDO;

class BasicRepository
{
    protected PDO $pdo;

    public function __construct()
    {
        $this->pdo = Container::get('pdo');
    }

}
