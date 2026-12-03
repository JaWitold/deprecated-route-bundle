<?php

declare(strict_types=1);

namespace JaWitold\DeprecatedRouteBundle\Attribute;

#[\Attribute(\Attribute::TARGET_CLASS | \Attribute::TARGET_METHOD)]
class DeprecatedRoute
{
    public function __construct(
        public readonly string $successor,
        public readonly string $since,
    ) {}
}
