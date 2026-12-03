<?php

declare(strict_types=1);

namespace JaWitold\DeprecatedRouteBundle\DependencyInjection;

use JaWitold\DeprecatedRouteBundle\Attribute\DeprecatedRoute;
use JaWitold\DeprecatedRouteBundle\DeprecatedRouteProvider;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class DeprecatedRouteCompilerPass implements CompilerPassInterface
{
    #[\Override]
    public function process(ContainerBuilder $container): void
    {
        if (!$container->hasDefinition(DeprecatedRouteProvider::class)) {
            return;
        }

        $routes = [];

        foreach (array_keys($container->findTaggedServiceIds('controller.service_arguments')) as $id) {
            $class = $container->getDefinition($id)->getClass() ?? $id;

            if (null === $reflection = $container->getReflectionClass($class, false)) {
                continue;
            }

            foreach ([$reflection, ...$reflection->getMethods(\ReflectionMethod::IS_PUBLIC)] as $target) {
                if (null === $attribute = $target->getAttributes(DeprecatedRoute::class)[0] ?? null) {
                    continue;
                }

                $route = $attribute->newInstance();
                $routes[$class][$target instanceof \ReflectionMethod ? $target->getName() : DeprecatedRouteProvider::DEFAULT] = [$route->successor, $route->since];
            }
        }

        $container->getDefinition(DeprecatedRouteProvider::class)->setArgument('$routes', $routes);
    }
}
