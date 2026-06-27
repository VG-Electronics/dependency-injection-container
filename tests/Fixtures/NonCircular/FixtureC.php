<?php

namespace Tests\Fixtures\NonCircular;

class FixtureC
{
    public function __construct(FixtureB $b) {}
}
