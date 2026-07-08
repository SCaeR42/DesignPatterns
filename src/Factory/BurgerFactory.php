<?php

declare(strict_types=1);

namespace App\Factory;

use App\Product\Burger;
use App\Product\ProductInterface;
use App\Recipe\BurgerRecipe;
use App\Recipe\RecipeInterface;

final class BurgerFactory implements ProductFactoryInterface
{
    public function __construct(private readonly BurgerRecipe $recipe)
    {
    }

    public function createProduct(): ProductInterface
    {
        return new Burger();
    }

    public function createRecipe(): RecipeInterface
    {
        return $this->recipe;
    }
}
