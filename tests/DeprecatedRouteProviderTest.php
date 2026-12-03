<?php

declare(strict_types=1);

namespace JaWitold\DeprecatedRouteBundle\Tests;

use JaWitold\DeprecatedRouteBundle\Attribute\DeprecatedRoute;
use JaWitold\DeprecatedRouteBundle\DeprecatedRouteProvider;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

#[CoversClass(DeprecatedRouteProvider::class)]
#[CoversClass(DeprecatedRoute::class)]
class DeprecatedRouteProviderTest extends TestCase
{
    #[TestWith(['App\Old', 'list', 'items_list', '2026-12-03'])]
    #[TestWith(['App\Old', 'get', 'items_any', '2026-11-01'])]
    #[TestWith(['App\Old', 'delete', 'items_any', '2026-11-01'])]
    #[TestWith(['App\Method', 'list', 'items_list', '2026-12-03'])]
    #[TestWith(['App\Method', 'get', null, null])]
    #[TestWith(['App\Plain', 'list', null, null])]
    public function testGet(string $class, string $method, string|null $successor, string|null $since): void
    {
        $provider = new DeprecatedRouteProvider([
            'App\Old' => [
                'list' => ['items_list', '2026-12-03'],
                DeprecatedRouteProvider::DEFAULT => ['items_any', '2026-11-01'],
            ],
            'App\Method' => [
                'list' => ['items_list', '2026-12-03'],
            ],
        ]);

        $route = $provider->get($class, $method);

        static::assertSame($successor, $route?->successor);
        static::assertSame($since, $route?->since);
    }
}
