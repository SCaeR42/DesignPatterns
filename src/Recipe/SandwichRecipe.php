<?php

declare(strict_types=1);

namespace App\Recipe;

use App\Ingredient\Cheese;
use App\Ingredient\Lettuce;
use App\Ingredient\Pickle;
use App\Ingredient\Tomato;

final class SandwichRecipe extends AbstractRecipe
{
    public function __construct(Tomato $tomato, Lettuce $lettuce, Cheese $cheese, Pickle $pickle)
    {
        parent::__construct('Стандартный сэндвич');

        $this->addIngredient($tomato);
        $this->addIngredient($lettuce);
        $this->addIngredient($cheese);
        $this->addIngredient($pickle);
    }
}
