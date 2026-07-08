<?php

declare(strict_types=1);

namespace App\Event;

final class SimpleEventDispatcher implements EventDispatcherInterface
{
    /** @var array<string, callable[]> */
    private array $listeners = [];

    public function addListener(string $eventName, callable $listener): void
    {
        $this->listeners[$eventName][] = $listener;
    }

    public function dispatch(string $eventName, array $context = []): void
    {
        foreach ($this->listeners[$eventName] ?? [] as $listener) {
            $listener($context);
        }
    }
}
