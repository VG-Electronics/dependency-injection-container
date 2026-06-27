<?php

namespace Tests\Fixtures\NonCircular;

class FixtureA
{
    public function __construct(FixtureB $b, FixtureC $c) {}
}
