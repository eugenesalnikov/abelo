<?php

declare(strict_types=1);

namespace Esalnikov\Abelo\Infrastructure;

use Esalnikov\Abelo\Repository\CategoryRepository;
use Esalnikov\Abelo\Repository\PostRepository;

class DI
{
    public static function initContainer(): void
    {
        Container::set('router', new Router());
        Container::set('pdo', Database::getConnection());
        Container::set('categories', new CategoryRepository());
        Container::set('posts', new PostRepository());
        Container::set('view', new View());
    }

}
