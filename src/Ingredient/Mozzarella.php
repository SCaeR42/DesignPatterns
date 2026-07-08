<?php

declare(strict_types=1);

namespace App\Ingredient;

final class Mozzarella extends AbstractIngredient
{
    public function __construct()
    {
        parent::__construct('Моцарелла', 30.0);
    }
}
