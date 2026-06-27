<?php

namespace Core;

use Exception;
use ReflectionClass;
use ReflectionException;
use ReflectionParameter;
use Core\Exceptions\CircularDependencyException;

class Container
{
    private array $bindings;
    private array $singletons;
    private array $singletonInstances = [];
    private ResolutionChain $resolutionChain;

    public function __construct(?array $bindings = null, ?array $singletons = null)
    {
        $this->bindings = $bindings ?? require __DIR__ . '/../bindings.php';
        $this->singletons = $singletons ?? require __DIR__ . '/../singletons.php';
        $this->resolutionChain = new ResolutionChain();
    }

    public function make(string $class): object
    {
        $className = $this->resolveConcreteClassName($class);

        if (isset($this->singletonInstances[$className])) {
            return $this->singletonInstances[$className];
        }

        $reflection = new ReflectionClass($className);

        if ($this->resolutionChain->isResolving($className)) {
            $this->resolutionChain->clearChain();
            throw new CircularDependencyException("Circular dependency detected for {$className} class.");
        }

        $this->resolutionChain->addToChain($className);

        $constructor = $reflection->getConstructor();
        $constructorParameters = $constructor ? $constructor->getParameters() : [];

        if (count($constructorParameters) === 0) {
            $this->resolutionChain->removeFromChain($className);

            return $this->setIfSingletonInstance($className, $reflection->newInstance());
        }

        $instance = $reflection->newInstanceArgs(array_map(function (ReflectionParameter $parameter) {
            if ($parameter->getType()->isBuiltin()) {
                if (!$parameter->isOptional() && !$parameter->isDefaultValueAvailable()) {
                    $this->resolutionChain->clearChain();
                    throw new Exception("No default value found for {$parameter->getName()} parameter.");
                }
                return $parameter->getDefaultValue();
            } else {
                return $this->make($parameter->getType()->getName());
            }
        }, $constructorParameters));

        $this->resolutionChain->removeFromChain($className);

        return $this->setIfSingletonInstance($className, $instance);
    }

    private function setIfSingletonInstance(string $className, object $instance): object
    {
        if (in_array($className, $this->singletons, true)) {
            $this->singletonInstances[$className] = $instance;
        }

        return $instance;
    }

    protected function resolveConcreteClassName(string $abstract): string
    {
        try {
            $reflection = new ReflectionClass($abstract);
        } catch (Exception $e) {
            throw new ReflectionException("Class {$abstract} not found.");
        }

        if ($reflection->isInterface()) {
            if (isset($this->bindings[$abstract])) {
                return $this->bindings[$abstract];
            }

            if (isset($this->singletons[$abstract])) {
                return $this->singletons[$abstract];
            }

            throw new Exception("No binding found for {$abstract} interface.");
        }

        return $abstract;
    }
}
