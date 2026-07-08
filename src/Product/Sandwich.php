<?php

declare(strict_types=1);

namespace App\Product;

final class Sandwich extends AbstractProduct
{
    public function __construct()
    {
        parent::__construct('Сэндвич', 60.0);
    }
}
