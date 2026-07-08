<?php

declare(strict_types=1);

namespace App\Recipe;

use App\Ingredient\IngredientInterface;

/**
 * Рецепт "по пожеланию клиента" — произвольный набор ингредиентов,
 * собранный во время запроса, а не зашитый в класс. Реализует тот же
 * RecipeInterface, поэтому процесс готовки обходит его точно так же,
 * как и стандартный рецепт.
 */
final class CustomRecipe extends AbstractRecipe
{
    /** @param IngredientInterface[] $ingredients */
    public function __construct(string $name, array $ingredients = [])
    {
        parent::__construct($name);

        foreach ($ingredients as $ingredient) {
            $this->addIngredient($ingredient);
        }
    }
}
