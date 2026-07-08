<?php

declare(strict_types=1);

namespace App\Factory;

use App\Product\HotDog;
use App\Product\ProductInterface;
use App\Recipe\HotDogRecipe;
use App\Recipe\RecipeInterface;

final class HotDogFactory implements ProductFactoryInterface
{
    public function __construct(private readonly HotDogRecipe $recipe)
    {
    }

    public function createProduct(): ProductInterface
    {
        return new HotDog();
    }

    public function createRecipe(): RecipeInterface
    {
        return $this->recipe;
    }
}
