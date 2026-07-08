<?php

declare(strict_types=1);

namespace App\Ingredient;

final class Cheese extends AbstractIngredient
{
    public function __construct()
    {
        parent::__construct('Сыр', 25.0);
    }
}
