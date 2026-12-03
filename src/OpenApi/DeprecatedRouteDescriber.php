<?php

declare(strict_types=1);

namespace JaWitold\DeprecatedRouteBundle\OpenApi;

use JaWitold\DeprecatedRouteBundle\DeprecatedRouteProvider;
use Nelmio\ApiDocBundle\RouteDescriber\RouteDescriberInterface;
use Nelmio\ApiDocBundle\RouteDescriber\RouteDescriberTrait;
use OpenApi\Annotations as OA;
use OpenApi\Generator;
use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouterInterface;

class DeprecatedRouteDescriber implements RouteDescriberInterface
{
    use RouteDescriberTrait;

    public function __construct(
        private readonly DeprecatedRouteProvider $provider,
        private readonly RouterInterface $router,
    ) {}

    #[\Override]
    public function describe(OA\OpenApi $api, Route $route, \ReflectionMethod $reflectionMethod): void
    {
        if (null === $deprecatedRoute = $this->provider->get($reflectionMethod->class, $reflectionMethod->name)) {
            return;
        }

        $successor = $this->router->getRouteCollection()->get($deprecatedRoute->successor);
        $notice = sprintf(
            'Deprecated since %s, use `%s`.',
            $deprecatedRoute->since,
            null === $successor ? $deprecatedRoute->successor : trim(implode('|', $successor->getMethods()) . ' ' . $successor->getPath()),
        );

        foreach ($this->getOperations($api, $route) as $operation) {
            $operation->deprecated = true;
            $operation->description = Generator::isDefault($operation->description) ? $notice : $notice . "\n\n" . $operation->description;
        }
    }
}
