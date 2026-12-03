<?php

declare(strict_types=1);

namespace JaWitold\DeprecatedRouteBundle\Tests\DependencyInjection;

use JaWitold\DeprecatedRouteBundle\Attribute\DeprecatedRoute;
use JaWitold\DeprecatedRouteBundle\DependencyInjection\DeprecatedRouteCompilerPass;
use JaWitold\DeprecatedRouteBundle\DeprecatedRouteProvider;
use JaWitold\DeprecatedRouteBundle\Tests\Fixtures\Controller\ActionDeprecatedController;
use JaWitold\DeprecatedRouteBundle\Tests\Fixtures\Controller\ClassDeprecatedController;
use JaWitold\DeprecatedRouteBundle\Tests\Fixtures\Controller\PlainController;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;

#[CoversClass(DeprecatedRouteCompilerPass::class)]
#[UsesClass(DeprecatedRoute::class)]
class DeprecatedRouteCompilerPassTest extends TestCase
{
    public function testMapsDeprecatedControllerActions(): void
    {
        $container = new ContainerBuilder();
        $container->setDefinition(DeprecatedRouteProvider::class, new Definition(DeprecatedRouteProvider::class));
        $container->register('action', ActionDeprecatedController::class)->addTag('controller.service_arguments');
        $container->register(ClassDeprecatedController::class)->addTag('controller.service_arguments');
        $container->register('plain', PlainController::class)->addTag('controller.service_arguments');
        $container->register('missing', 'App\DoesNotExist')->addTag('controller.service_arguments');
        $container->register('classless')->addTag('controller.service_arguments');
        $container->register('not_a_controller', ActionDeprecatedController::class);

        new DeprecatedRouteCompilerPass()->process($container);

        static::assertSame(
            [
                ActionDeprecatedController::class => ['old' => ['items_list', '2026-12-03']],
                ClassDeprecatedController::class => [DeprecatedRouteProvider::DEFAULT => ['items_get', '2026-11-01']],
            ],
            $container->getDefinition(DeprecatedRouteProvider::class)->getArgument('$routes'),
        );
    }

    public function testSkipsWithoutProvider(): void
    {
        $container = new ContainerBuilder();
        $container->register('action', ActionDeprecatedController::class)->addTag('controller.service_arguments');

        new DeprecatedRouteCompilerPass()->process($container);

        static::assertFalse($container->hasDefinition(DeprecatedRouteProvider::class));
    }
}
