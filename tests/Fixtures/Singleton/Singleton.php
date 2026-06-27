<?php

namespace Tests\Fixtures\Singleton;

class Singleton implements SingletonInterface
{
    private string $hash;

    public function __construct()
    {
        $this->hash = bin2hex(random_bytes(8));
    }

    public function getHash(): string
    {
        return $this->hash;
    }
}
