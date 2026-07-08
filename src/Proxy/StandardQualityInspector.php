<?php

declare(strict_types=1);

namespace App\Proxy;

use App\Ingredient\IngredientInterface;
use App\Product\ProductInterface;
use App\Recipe\RecipeInterface;

final class StandardQualityInspector implements QualityInspectorInterface
{
    public function isStandard(ProductInterface $product, RecipeInterface $standardRecipe): bool
    {
        $required = array_map(
            static fn (IngredientInterface $ingredient): string => $ingredient->getName(),
            $standardRecipe->getIngredients(),
        );

        $actual = array_map(
            static fn (IngredientInterface $ingredient): string => $ingredient->getName(),
            $product->getIngredients(),
        );

        foreach ($required as $name) {
            if (!in_array($name, $actual, true)) {
                return false;
            }
        }

        return true;
    }
}
