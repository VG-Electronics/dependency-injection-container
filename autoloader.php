<?php

spl_autoload_register(function ($class) {
    $firstCharacter = substr($class, 0, 1) |> strtolower(...);

    $rawPath = $firstCharacter . substr($class, 1);

    $path = __DIR__ . "\\" . str_replace('\\', '\\', $rawPath) . ".php";

    if (!file_exists($path)) {
        throw new Exception("Class {$path} not found.");
    }

    require_once $path;
});
