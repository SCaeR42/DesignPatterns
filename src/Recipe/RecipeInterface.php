<?php

declare(strict_types=1);

namespace App\Recipe;

use App\Ingredient\IngredientInterface;
use Iterator;

/**
 * Рецепт — это одновременно и коллекция ингредиентов, и Итератор по ней.
 * Процесс готовки не знает, стандартный это рецепт или собранный по
 * пожеланию клиента — он просто обходит его в foreach.
 *
 * @extends Iterator<int, IngredientInterface>
 */
interface RecipeInterface extends Iterator
{
    public function getName(): string;

    public function addIngredient(IngredientInterface $ingredient): void;

    /** @return IngredientInterface[] */
    public function getIngredients(): array;
}
