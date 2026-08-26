<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use Esalnikov\Abelo\Infrastructure\DI;
use Esalnikov\Abelo\Infrastructure\Container;
use Esalnikov\Abelo\Infrastructure\Router;

DI::initContainer();

/** @var Router $router **/
$router = Container::get('router');
$router->dispatch();
