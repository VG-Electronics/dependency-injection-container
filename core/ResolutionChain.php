<?php

namespace Core;

class ResolutionChain
{
    private array $resolutionChain = [];

    public function addToChain(string $class): void
    {
        $this->resolutionChain[] = $class;
    }

    public function removeFromChain(string $class): void
    {
        $this->resolutionChain = array_filter($this->resolutionChain, fn($item) => $item !== $class);
    }

    public function isResolving(string $class): bool
    {
        return in_array($class, $this->resolutionChain);
    }

    public function clearChain(): void
    {
        $this->resolutionChain = [];
    }
}
