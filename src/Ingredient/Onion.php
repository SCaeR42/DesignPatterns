<?php

declare(strict_types=1);

namespace App\Ingredient;

final class Onion extends AbstractIngredient
{
    public function __construct()
    {
        parent::__construct('Лук', 10.0);
    }
}
