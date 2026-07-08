<?php

declare(strict_types=1);

namespace App\Product;

final class HotDog extends AbstractProduct
{
    public function __construct()
    {
        parent::__construct('Хот-дог', 55.0);
    }
}
