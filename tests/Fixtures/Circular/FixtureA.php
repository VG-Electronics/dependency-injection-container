<?php

namespace Tests\Fixtures\Circular;

class FixtureA
{
    public function __construct(FixtureB $b) {}
}
