<?php

declare(strict_types=1);

namespace App\Ingredient;

final class Tomato extends AbstractIngredient
{
    public function __construct()
    {
        parent::__construct('Помидор', 18.0);
    }
}
