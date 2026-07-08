<?php

declare(strict_types=1);

namespace App\Product;

final class Burger extends AbstractProduct
{
    public function __construct()
    {
        parent::__construct('Бургер', 80.0);
    }
}
