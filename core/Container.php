<?php

namespace Core;

use Exception;
use ReflectionClass;
use ReflectionException;
use ReflectionParameter;

final class Container
{
    private array $bindings;

    public function __construct()
    {
        $this->bindings = require_once './bindings.php';
    }

    public function make(string $class): object
    {
        $className = $this->resolveConcreteClassName($class);
        $reflection = new ReflectionClass($className);

        $constructor = $reflection->getConstructor();
        $constructorParameters = $constructor ? $constructor->getParameters() : [];

        if (count($constructorParameters) === 0) {
            return $reflection->newInstance();
        }

        return $reflection->newInstanceArgs(array_map(function (ReflectionParameter $parameter) {
            if ($parameter->getType()->isBuiltin()) {
                return $parameter->isDefaultValueAvailable()
                    ? $parameter->getDefaultValue()
                    : throw new Exception("No default value found for {$parameter->getName()} parameter.");
            } else {
                return $this->make($parameter->getType()->getName());
            }
        }, $constructorParameters));
    }

    protected function resolveConcreteClassName(string $abstract): string
    {
        try {
            $reflection = new ReflectionClass($abstract);
        } catch (Exception $e) {
            throw new ReflectionException("Class {$abstract} not found.");
        }

        if ($reflection->isInterface()) {
            if (!isset($this->bindings[$abstract])) {
                throw new Exception("No binding found for {$abstract} interface.");
            }

            return $this->bindings[$abstract];
        }

        return $abstract;
    }
}
