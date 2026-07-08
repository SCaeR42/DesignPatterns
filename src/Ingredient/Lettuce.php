<?php

declare(strict_types=1);

namespace App\Ingredient;

final class Lettuce extends AbstractIngredient
{
    public function __construct()
    {
        parent::__construct('Салат', 15.0);
    }
}
