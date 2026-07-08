<?php

declare(strict_types=1);

namespace App\Ingredient;

final class Mushroom extends AbstractIngredient
{
    public function __construct()
    {
        parent::__construct('Грибы', 20.0);
    }
}
