<?php

namespace Classes;

use Contracts\UserInterface;

final readonly class User implements UserInterface
{
    public function __construct(
        private string $name,
        private string $email
    ) {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }
}
