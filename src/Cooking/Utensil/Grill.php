<?php

declare(strict_types=1);

namespace App\Cooking\Utensil;

use App\Product\ProductInterface;

final class Grill implements CookingUtensilInterface
{
    public function process(ProductInterface $product): void
    {
        // Обжарка на гриле не меняет состав продукта — это тепловая обработка.
    }

    public function getName(): string
    {
        return 'гриль';
    }
}
