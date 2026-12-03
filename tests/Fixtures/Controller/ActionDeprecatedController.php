<?php

declare(strict_types=1);

namespace JaWitold\DeprecatedRouteBundle\Tests\Fixtures\Controller;

use JaWitold\DeprecatedRouteBundle\Attribute\DeprecatedRoute;

class ActionDeprecatedController
{
    #[DeprecatedRoute('items_list', '2026-12-03')]
    public function old(): void {}

    public function current(): void {}
}
