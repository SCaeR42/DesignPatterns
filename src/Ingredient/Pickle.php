<?php

declare(strict_types=1);

namespace App\Ingredient;

final class Pickle extends AbstractIngredient
{
    public function __construct()
    {
        parent::__construct('Маринованный огурец', 14.0);
    }
}
