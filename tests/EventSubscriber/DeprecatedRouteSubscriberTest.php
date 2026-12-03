<?php

declare(strict_types=1);

namespace JaWitold\DeprecatedRouteBundle\Tests\EventSubscriber;

use JaWitold\DeprecatedRouteBundle\Attribute\DeprecatedRoute;
use JaWitold\DeprecatedRouteBundle\DeprecatedRouteProvider;
use JaWitold\DeprecatedRouteBundle\EventSubscriber\DeprecatedRouteSubscriber;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\HttpKernelInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

#[CoversClass(DeprecatedRouteSubscriber::class)]
#[UsesClass(DeprecatedRouteProvider::class)]
#[UsesClass(DeprecatedRoute::class)]
class DeprecatedRouteSubscriberTest extends TestCase
{
    public function testSubscribesToResponse(): void
    {
        static::assertSame([ResponseEvent::class => 'onResponse'], DeprecatedRouteSubscriber::getSubscribedEvents());
    }

    #[TestWith(['App\Old::list', HttpKernelInterface::MAIN_REQUEST, '@1796256000', '</v2/items?page=2>; rel="successor-version"'])]
    #[TestWith([['App\Old', 'list'], HttpKernelInterface::MAIN_REQUEST, '@1796256000', '</v2/items?page=2>; rel="successor-version"'])]
    #[TestWith(['App\Invokable', HttpKernelInterface::MAIN_REQUEST, '@1793491200', '</v2/items/7>; rel="successor-version"'])]
    #[TestWith(['App\Old::get', HttpKernelInterface::MAIN_REQUEST, null, null])]
    #[TestWith(['App\Old::list', HttpKernelInterface::SUB_REQUEST, null, null])]
    #[TestWith([null, HttpKernelInterface::MAIN_REQUEST, null, null])]
    #[TestWith([['App\Old'], HttpKernelInterface::MAIN_REQUEST, null, null])]
    public function testOnResponse(mixed $controller, int $requestType, string|null $deprecation, string|null $link): void
    {
        $provider = new DeprecatedRouteProvider([
            'App\Old' => ['list' => ['items_list', '2026-12-03']],
            'App\Invokable' => [DeprecatedRouteProvider::DEFAULT => ['items_get', '2026-11-01']],
        ]);

        $urlGenerator = $this->createMock(UrlGeneratorInterface::class);
        $urlGenerator->expects(null === $link ? static::never() : static::once())
            ->method('generate')
            ->willReturnCallback(static fn (string $name, array $parameters): string => match ($name) {
                'items_list' => '/v2/items?' . http_build_query($parameters),
                default => '/v2/items/' . $parameters['id'],
            });

        $request = new Request();
        $request->attributes->set('_controller', $controller);
        $request->attributes->set('_route_params', 'App\Invokable' === $controller ? ['id' => 7] : ['page' => 2]);
        $event = new ResponseEvent(static::createStub(HttpKernelInterface::class), $request, $requestType, $response = new Response());

        new DeprecatedRouteSubscriber($provider, $urlGenerator)->onResponse($event);

        static::assertSame($deprecation, $response->headers->get('Deprecation'));
        static::assertSame($link, $response->headers->get('Link'));
    }
}
