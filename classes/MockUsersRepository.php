<?php

namespace Classes;

use Contracts\CacheInterface;
use Contracts\UserInterface;
use Contracts\UsersRepositoryInterface;

final readonly class MockUsersRepository implements UsersRepositoryInterface
{
    public function __construct(private CacheInterface $cache)
    {
    }

    public function getById(int $id): UserInterface
    {
        return $this->cache->get("users:$id");
    }
}
