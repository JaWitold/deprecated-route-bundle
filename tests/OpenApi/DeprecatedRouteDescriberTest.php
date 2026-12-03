<?php

declare(strict_types=1);

namespace JaWitold\DeprecatedRouteBundle\Tests\OpenApi;

use JaWitold\DeprecatedRouteBundle\Attribute\DeprecatedRoute;
use JaWitold\DeprecatedRouteBundle\DeprecatedRouteProvider;
use JaWitold\DeprecatedRouteBundle\OpenApi\DeprecatedRouteDescriber;
use JaWitold\DeprecatedRouteBundle\Tests\Fixtures\Controller\ActionDeprecatedController;
use Nelmio\ApiDocBundle\OpenApiPhp\Util;
use OpenApi\Annotations as OA;
use OpenApi\Generator;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouteCollection;
use Symfony\Component\Routing\RouterInterface;

#[CoversClass(DeprecatedRouteDescriber::class)]
#[UsesClass(DeprecatedRouteProvider::class)]
#[UsesClass(DeprecatedRoute::class)]
class DeprecatedRouteDescriberTest extends TestCase
{
    #[TestWith(['old', true, null, 'Deprecated since 2026-12-03, use `GET /v2/items`.'])]
    #[TestWith(['old', true, 'Lists items.', "Deprecated since 2026-12-03, use `GET /v2/items`.\n\nLists items."])]
    #[TestWith(['old', false, null, 'Deprecated since 2026-12-03, use `items_list`.'])]
    #[TestWith(['current', true, 'Lists items.', 'Lists items.'])]
    public function testDescribe(string $method, bool $successorExists, string|null $description, string $expected): void
    {
        $routes = new RouteCollection();

        if ($successorExists) {
            $routes->add('items_list', new Route('/v2/items', methods: ['GET']));
        }

        $router = static::createStub(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn($routes);

        $api = new OA\OpenApi(['_context' => Util::createContext()]);
        $operation = Util::getOperation(Util::getPath($api, '/v1/item'), 'get');

        if (null !== $description) {
            $operation->description = $description;
        }

        new DeprecatedRouteDescriber(
            new DeprecatedRouteProvider([ActionDeprecatedController::class => ['old' => ['items_list', '2026-12-03']]]),
            $router,
        )->describe($api, new Route('/v1/item', methods: ['GET']), new \ReflectionMethod(ActionDeprecatedController::class, $method));

        static::assertSame('old' === $method ? true : Generator::UNDEFINED, $operation->deprecated);
        static::assertSame($expected, $operation->description);
    }
}
