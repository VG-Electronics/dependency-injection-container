<?php

namespace Contracts;

interface CacheInterface
{
    public function get(string $key): mixed;
}
