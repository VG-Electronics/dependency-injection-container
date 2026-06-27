<?php

namespace Tests\Fixtures\CircularComplex;

class FixtureC
{
    public function __construct(FixtureE $e) {}
}
