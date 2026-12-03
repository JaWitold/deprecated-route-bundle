<?php

declare(strict_types=1);

namespace JaWitold\DeprecatedRouteBundle\Tests\Fixtures\Controller;

use JaWitold\DeprecatedRouteBundle\Attribute\DeprecatedRoute;

#[DeprecatedRoute('items_get', '2026-11-01')]
class ClassDeprecatedController
{
    public function __invoke(): void {}
}
