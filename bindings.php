<?php

use Classes\MockCache;
use Classes\MockUsersRepository;
use Contracts\CacheInterface;
use Contracts\UsersRepositoryInterface;

return [
    UsersRepositoryInterface::class => MockUsersRepository::class,
    CacheInterface::class => MockCache::class,
];