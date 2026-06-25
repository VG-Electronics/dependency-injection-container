<?php

namespace Contracts;

interface UserInterface
{
    public function getName(): string;
    public function getEmail(): string;
}
