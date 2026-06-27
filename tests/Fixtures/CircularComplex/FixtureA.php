<?php

namespace Tests\Fixtures\CircularComplex;

class FixtureA
{
    public function __construct(FixtureB $b, FixtureC $c) {}
}
