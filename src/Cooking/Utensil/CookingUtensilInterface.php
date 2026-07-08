<?php

declare(strict_types=1);

namespace App\Cooking\Utensil;

use App\Product\ProductInterface;

interface CookingUtensilInterface
{
    /** Термически обрабатывает продукт (жарит, парит, запекает — по типу инвентаря). */
    public function process(ProductInterface $product): void;

    public function getName(): string;
}
