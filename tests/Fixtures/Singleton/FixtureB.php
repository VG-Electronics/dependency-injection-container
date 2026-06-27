<?php

namespace Tests\Fixtures\Singleton;

class FixtureB
{
    public function __construct(public SingletonInterface $singleton) {}
}
