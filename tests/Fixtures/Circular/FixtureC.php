<?php

namespace Tests\Fixtures\Circular;

class FixtureC
{
    public function __construct(FixtureA $a) {}
}
