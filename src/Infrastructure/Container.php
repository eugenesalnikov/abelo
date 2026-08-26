<?php

declare(strict_types=1);

namespace Esalnikov\Abelo\Infrastructure;

class Container
{
    private static array $map = [];

    public static function get($name)
    {
        return self::$map[$name] ?? null;
    }

    public static function set($name, $dependency): void
    {
        static::$map[$name] = $dependency;
    }

}
