<?php

declare(strict_types=1);

namespace App\Recipe;

use App\Ingredient\Onion;
use App\Ingredient\Pickle;
use App\Ingredient\Sauce;

final class HotDogRecipe extends AbstractRecipe
{
    public function __construct(Onion $onion, Sauce $sauce, Pickle $pickle)
    {
        parent::__construct('Стандартный хот-дог');

        $this->addIngredient($onion);
        $this->addIngredient($sauce);
        $this->addIngredient($pickle);
    }
}
