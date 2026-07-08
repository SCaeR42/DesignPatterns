<?php

declare(strict_types=1);

namespace App\Product;

use App\Ingredient\IngredientInterface;

/**
 * Базовый продукт-прототип, который выпускает Абстрактная фабрика.
 * Дальше он "обрастает" ингредиентами через Итератор рецепта.
 */
abstract class AbstractProduct implements ProductInterface
{
    /** @var IngredientInterface[] */
    private array $ingredients = [];

    private bool $disposed = false;

    public function __construct(
        private readonly string $name,
        private readonly float $basePrice,
    ) {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addIngredient(IngredientInterface $ingredient): void
    {
        $this->ingredients[] = $ingredient;
    }

    public function getIngredients(): array
    {
        return $this->ingredients;
    }

    public function getBasePrice(): float
    {
        return $this->basePrice;
    }

    public function getTotalPrice(): float
    {
        return array_reduce(
            $this->ingredients,
            static fn (float $sum, IngredientInterface $ingredient): float => $sum + $ingredient->getPrice(),
            $this->basePrice,
        );
    }

    public function isDisposed(): bool
    {
        return $this->disposed;
    }

    public function markDisposed(): void
    {
        $this->disposed = true;
    }
}
