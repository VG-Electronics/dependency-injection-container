<?php

namespace Tests\Fixtures\CircularComplex;

class FixtureE
{
    public function __construct(FixtureB $b) {}
}
