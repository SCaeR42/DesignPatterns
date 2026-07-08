<?php

declare(strict_types=1);

namespace App\Ingredient;

final class Pepper extends AbstractIngredient
{
    public function __construct()
    {
        parent::__construct('Перец', 12.0);
    }
}
