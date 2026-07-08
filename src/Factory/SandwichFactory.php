<?php

declare(strict_types=1);

namespace App\Factory;

use App\Product\ProductInterface;
use App\Product\Sandwich;
use App\Recipe\RecipeInterface;
use App\Recipe\SandwichRecipe;

final class SandwichFactory implements ProductFactoryInterface
{
    public function __construct(private readonly SandwichRecipe $recipe)
    {
    }

    public function createProduct(): ProductInterface
    {
        return new Sandwich();
    }

    public function createRecipe(): RecipeInterface
    {
        return $this->recipe;
    }
}
