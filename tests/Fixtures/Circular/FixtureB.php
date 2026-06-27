<?php

namespace Tests\Fixtures\Circular;

class FixtureB
{
    public function __construct(FixtureC $c) {}
}
