<?php

declare(strict_types=1);

namespace App\DI;

use Closure;
use ReflectionClass;
use ReflectionNamedType;
use RuntimeException;

/**
 * Минимальный DI-контейнер с автосвязыванием (autowiring) через Reflection.
 *
 * Если для идентификатора не зарегистрирована явная фабрика (set()),
 * контейнер пытается сам построить класс, рекурсивно разрешая типы его
 * конструктора. Явные фабрики нужны только там, где неоднозначно (интерфейсы
 * с несколькими реализациями) или требуются не-объектные аргументы (массивы).
 * Все объекты, полученные через контейнер, кешируются как одиночки.
 */
final class Container
{
    /** @var array<string, Closure(self): object> */
    private array $factories = [];

    /** @var array<string, object> */
    private array $instances = [];

    /** @param Closure(self): object $factory */
    public function set(string $id, Closure $factory): void
    {
        $this->factories[$id] = $factory;
        unset($this->instances[$id]);
    }

    public function get(string $id): object
    {
        if (isset($this->instances[$id])) {
            return $this->instances[$id];
        }

        $object = isset($this->factories[$id])
            ? ($this->factories[$id])($this)
            : $this->autowire($id);

        $this->instances[$id] = $object;

        return $object;
    }

    private function autowire(string $className): object
    {
        if (!class_exists($className)) {
            throw new RuntimeException("Невозможно разрешить зависимость: {$className}");
        }

        $reflection = new ReflectionClass($className);
        $constructor = $reflection->getConstructor();

        if ($constructor === null) {
            return new $className();
        }

        $arguments = [];
        foreach ($constructor->getParameters() as $parameter) {
            $type = $parameter->getType();

            if (!$type instanceof ReflectionNamedType || $type->isBuiltin()) {
                if ($parameter->isDefaultValueAvailable()) {
                    $arguments[] = $parameter->getDefaultValue();
                    continue;
                }

                throw new RuntimeException(
                    "Невозможно автоматически внедрить параметр \"{$parameter->getName()}\" в {$className}. "
                    . 'Зарегистрируйте явную фабрику через Container::set().',
                );
            }

            $arguments[] = $this->get($type->getName());
        }

        return $reflection->newInstanceArgs($arguments);
    }
}
