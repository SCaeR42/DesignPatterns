<?php

declare(strict_types=1);

namespace App\Ingredient;

final class Bacon extends AbstractIngredient
{
    public function __construct()
    {
        parent::__construct('Бекон', 40.0);
    }
}
