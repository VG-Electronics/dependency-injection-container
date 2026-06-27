<?php

namespace Tests\Fixtures\CircularComplex;

class FixtureD
{
    public function __construct(FixtureC $c) {}
}
