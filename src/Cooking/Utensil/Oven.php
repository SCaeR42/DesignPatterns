<?php

declare(strict_types=1);

namespace App\Cooking\Utensil;

use App\Product\ProductInterface;

final class Oven implements CookingUtensilInterface
{
    public function process(ProductInterface $product): void
    {
        // Запекание в печи не меняет состав продукта.
    }

    public function getName(): string
    {
        return 'печь';
    }
}
