<?php

declare(strict_types=1);

namespace App\Product;

use App\Ingredient\IngredientInterface;

interface ProductInterface
{
    public function getName(): string;

    public function addIngredient(IngredientInterface $ingredient): void;

    /** @return IngredientInterface[] */
    public function getIngredients(): array;

    public function getBasePrice(): float;

    public function getTotalPrice(): float;

    public function isDisposed(): bool;

    public function markDisposed(): void;
}
