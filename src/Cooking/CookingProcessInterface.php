<?php

declare(strict_types=1);

namespace App\Cooking;

use App\Product\ProductInterface;
use App\Recipe\RecipeInterface;

interface CookingProcessInterface
{
    public function cook(ProductInterface $product, RecipeInterface $recipe): ProductInterface;
}
