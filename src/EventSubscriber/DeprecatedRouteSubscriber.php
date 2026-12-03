<?php

declare(strict_types=1);

namespace JaWitold\DeprecatedRouteBundle\EventSubscriber;

use JaWitold\DeprecatedRouteBundle\DeprecatedRouteProvider;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class DeprecatedRouteSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private readonly DeprecatedRouteProvider $provider,
        private readonly UrlGeneratorInterface $urlGenerator,
    ) {}

    #[\Override]
    public static function getSubscribedEvents(): array
    {
        return [ResponseEvent::class => 'onResponse'];
    }

    public function onResponse(ResponseEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $request = $event->getRequest();
        $controller = $request->attributes->get('_controller');

        if (is_string($controller)) {
            $controller = explode('::', $controller, 2) + [1 => '__invoke'];
        }

        if (!is_array($controller) || !is_string($controller[0] ?? null) || !is_string($controller[1] ?? null)) {
            return;
        }

        if (null === $route = $this->provider->get($controller[0], $controller[1])) {
            return;
        }

        $event->getResponse()->headers->add([
            'Deprecation' => '@' . new \DateTimeImmutable($route->since, new \DateTimeZone('UTC'))->getTimestamp(),
            'Link' => sprintf('<%s>; rel="successor-version"', $this->urlGenerator->generate($route->successor, $request->attributes->all('_route_params'))),
        ]);
    }
}
