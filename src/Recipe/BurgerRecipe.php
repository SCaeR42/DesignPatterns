<?php

declare(strict_types=1);

namespace App\Recipe;

use App\Ingredient\Cheese;
use App\Ingredient\Lettuce;
use App\Ingredient\Onion;
use App\Ingredient\Sauce;

/**
 * Стандартный набор ингредиентов для бургера. Сами ингредиенты
 * приходят через конструктор — DI-контейнер соберёт их автоматически.
 */
final class BurgerRecipe extends AbstractRecipe
{
    public function __construct(Lettuce $lettuce, Onion $onion, Cheese $cheese, Sauce $sauce)
    {
        parent::__construct('Стандартный бургер');

        $this->addIngredient($lettuce);
        $this->addIngredient($onion);
        $this->addIngredient($cheese);
        $this->addIngredient($sauce);
    }
}
