<?php

declare(strict_types=1);

namespace App\Ingredient;

interface IngredientInterface
{
    public function getName(): string;

    public function getPrice(): float;
}
