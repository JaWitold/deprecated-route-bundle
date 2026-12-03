<?php

declare(strict_types=1);

namespace JaWitold\DeprecatedRouteBundle;

use JaWitold\DeprecatedRouteBundle\Attribute\DeprecatedRoute;

class DeprecatedRouteProvider
{
    public const string DEFAULT = '__default';

    /**
     * @param array<string, array<string, array{string, string}>> $routes
     */
    public function __construct(
        private readonly array $routes = [],
    ) {}

    public function get(string $class, string $method): DeprecatedRoute|null
    {
        $route = $this->routes[$class][$method] ?? $this->routes[$class][self::DEFAULT] ?? null;

        return null === $route ? null : new DeprecatedRoute(...$route);
    }
}
