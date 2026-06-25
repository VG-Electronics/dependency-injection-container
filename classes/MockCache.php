<?php

namespace Classes;

use Contracts\CacheInterface;

final readonly class MockCache implements CacheInterface
{
    public function get(string $key): mixed
    {
        return new User('John', 'john@example.com');
    }

    public function set(string $key, mixed $value, int $ttl): void
    {

    }
}
