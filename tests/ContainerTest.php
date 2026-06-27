<?php

namespace Tests;

use Core\Container;
use Core\Exceptions\CircularDependencyException;
use PHPUnit\Framework\TestCase;
use Tests\Fixtures\Circular\FixtureA as CircularA;
use Tests\Fixtures\CircularComplex\FixtureA as CircularComplexA;
use Tests\Fixtures\NonCircular\FixtureA as NonCircularA;
use Tests\Fixtures\Singleton\FixtureA as SingletonFixtureA;
use Tests\Fixtures\Singleton\FixtureB as SingletonFixtureB;
use Tests\Fixtures\Singleton\Singleton;
use Tests\Fixtures\Singleton\SingletonInterface;

class ContainerTest extends TestCase
{
    private Container $container;

    protected function setUp(): void
    {
        $this->container = new Container([]);
    }

    public function test_throws_on_simple_circular_dependency(): void
    {
        // A → B → C → A
        $this->expectException(CircularDependencyException::class);
        $this->container->make(CircularA::class);
    }

    public function test_throws_on_deep_circular_dependency(): void
    {
        // A → B → D → C → E → B (nested cycle, does not return to root)
        $this->expectException(CircularDependencyException::class);
        $this->container->make(CircularComplexA::class);
    }

    public function test_singleton_shared_across_dependants(): void
    {
        $container = new Container([], [SingletonInterface::class => Singleton::class]);

        $a = $container->make(SingletonFixtureA::class);
        $b = $container->make(SingletonFixtureB::class);

        $this->assertSame($a->singleton->getHash(), $b->singleton->getHash());
    }

    public function test_resolves_diamond_dependency_without_exception(): void
    {
        // A → B, C; C → B (same B appears via two paths — that is fine)
        $instance = $this->container->make(NonCircularA::class);
        $this->assertInstanceOf(NonCircularA::class, $instance);
    }
}
