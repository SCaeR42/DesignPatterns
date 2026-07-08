<?php

declare(strict_types=1);

namespace App\Ingredient;

final class Sauce extends AbstractIngredient
{
    public function __construct()
    {
        parent::__construct('Соус', 8.0);
    }
}
