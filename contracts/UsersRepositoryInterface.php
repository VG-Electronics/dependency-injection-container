<?php

namespace Contracts;

interface UsersRepositoryInterface
{
    public function getById(int $id): UserInterface;
}
