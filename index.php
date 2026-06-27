<?php

require __DIR__ . '/vendor/autoload.php';

use Contracts\UsersRepositoryInterface;
use Core\Container;

try {
    $container = new Container();

    /** @var UsersRepositoryInterface $repository */
    $repository = $container->make(UsersRepositoryInterface::class);

    $user = $repository->getById(1);

    echo "User name: {$user->getName()}<br>User email: {$user->getEmail()}";

} catch (Throwable $e) {
    echo $e->getMessage();
}
