<?php

declare(strict_types=1);

namespace App\Event;

interface EventDispatcherInterface
{
    /** @param callable(array<string, mixed>): void $listener */
    public function addListener(string $eventName, callable $listener): void;

    /** @param array<string, mixed> $context */
    public function dispatch(string $eventName, array $context = []): void;
}
