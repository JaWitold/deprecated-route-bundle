<?php

declare(strict_types=1);

namespace JaWitold\DeprecatedRouteBundle\Tests;

use JaWitold\DeprecatedRouteBundle\DependencyInjection\DeprecatedRouteCompilerPass;
use JaWitold\DeprecatedRouteBundle\DeprecatedRouteProvider;
use JaWitold\DeprecatedRouteBundle\EventSubscriber\DeprecatedRouteSubscriber;
use JaWitold\DeprecatedRouteBundle\JaWitoldDeprecatedRouteBundle;
use JaWitold\DeprecatedRouteBundle\OpenApi\DeprecatedRouteDescriber;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\ExtensionInterface;

#[CoversClass(JaWitoldDeprecatedRouteBundle::class)]
class JaWitoldDeprecatedRouteBundleTest extends TestCase
{
    public function testBuildAddsCompilerPass(): void
    {
        $container = new ContainerBuilder();

        new JaWitoldDeprecatedRouteBundle()->build($container);

        static::assertNotEmpty(array_filter(
            $container->getCompilerPassConfig()->getPasses(),
            static fn (object $pass): bool => $pass instanceof DeprecatedRouteCompilerPass,
        ));
    }

    public function testRegistersServices(): void
    {
        $container = new ContainerBuilder();
        $container->setParameter('kernel.environment', 'test');
        $container->setParameter('kernel.build_dir', sys_get_temp_dir());

        $extension = new JaWitoldDeprecatedRouteBundle()->getContainerExtension();
        static::assertInstanceOf(ExtensionInterface::class, $extension);
        $extension->load([], $container);

        static::assertTrue($container->hasDefinition(DeprecatedRouteProvider::class));
        static::assertSame([[]], $container->getDefinition(DeprecatedRouteSubscriber::class)->getTag('kernel.event_subscriber'));
        static::assertSame([['priority' => -230]], $container->getDefinition(DeprecatedRouteDescriber::class)->getTag('nelmio_api_doc.route_describer'));
    }
}
