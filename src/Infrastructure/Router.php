<?php

declare(strict_types=1);

namespace Esalnikov\Abelo\Infrastructure;

use Esalnikov\Abelo\Controller\CategoryController;
use Esalnikov\Abelo\Controller\HomeController;
use Esalnikov\Abelo\Controller\PostController;

class Router
{
    public function dispatch(): void
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = rtrim($uri, '/') ?: '/';

        switch ($uri) {
            case '/':
                (new HomeController())->index();
                break;

            case (bool)preg_match('#^/category/(\d+)$#', $uri, $matches):
                (new CategoryController())->show((int)$matches[1]);
                break;

            case (bool)preg_match('#^/post/(\d+)$#', $uri, $matches):
                (new PostController())->show((int)$matches[1]);
                break;

            default:
                http_response_code(404);
                echo 'Page not found';
        }
    }

}
