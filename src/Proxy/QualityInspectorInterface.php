<?php

declare(strict_types=1);

namespace App\Proxy;

use App\Product\ProductInterface;
use App\Recipe\RecipeInterface;

interface QualityInspectorInterface
{
    /** Продукт признаётся стандартным, если содержит все ингредиенты эталонного рецепта. */
    public function isStandard(ProductInterface $product, RecipeInterface $standardRecipe): bool;
}
