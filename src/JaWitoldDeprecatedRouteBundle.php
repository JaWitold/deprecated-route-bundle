<?php

declare(strict_types=1);

namespace JaWitold\DeprecatedRouteBundle;

use JaWitold\DeprecatedRouteBundle\DependencyInjection\DeprecatedRouteCompilerPass;
use JaWitold\DeprecatedRouteBundle\EventSubscriber\DeprecatedRouteSubscriber;
use JaWitold\DeprecatedRouteBundle\OpenApi\DeprecatedRouteDescriber;
use Nelmio\ApiDocBundle\RouteDescriber\RouteDescriberInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

class JaWitoldDeprecatedRouteBundle extends AbstractBundle
{
    #[\Override]
    public function build(ContainerBuilder $container): void
    {
        parent::build($container);

        $container->addCompilerPass(new DeprecatedRouteCompilerPass());
    }

    /**
     * @param array<array-key, mixed> $config
     */
    #[\Override]
    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $services = $container->services();

        $services->set(DeprecatedRouteProvider::class);

        $services->set(DeprecatedRouteSubscriber::class)
            ->args([service(DeprecatedRouteProvider::class), service('router')])
            ->tag('kernel.event_subscriber');

        if (interface_exists(RouteDescriberInterface::class)) {
            $services->set(DeprecatedRouteDescriber::class)
                ->args([service(DeprecatedRouteProvider::class), service('router')])
                ->tag('nelmio_api_doc.route_describer', ['priority' => -230]);
        }
    }
}
