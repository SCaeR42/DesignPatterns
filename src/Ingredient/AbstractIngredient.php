<?php

declare(strict_types=1);

namespace App\Ingredient;

abstract class AbstractIngredient implements IngredientInterface
{
    public function __construct(
        private readonly string $name,
        private readonly float $price,
    ) {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPrice(): float
    {
        return $this->price;
    }
}
