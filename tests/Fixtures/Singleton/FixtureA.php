<?php

namespace Tests\Fixtures\Singleton;

class FixtureA
{
    public function __construct(public SingletonInterface $singleton) {}
}
