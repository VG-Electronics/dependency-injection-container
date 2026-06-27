<?php

namespace Tests\Fixtures\CircularComplex;

class FixtureB
{
    public function __construct(FixtureD $d) {}
}
