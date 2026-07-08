<?php

declare(strict_types=1);

namespace App\Cooking\Utensil;

use App\Product\ProductInterface;

final class Toaster implements CookingUtensilInterface
{
    public function process(ProductInterface $product): void
    {
        // Подрумянивание в тостере не меняет состав продукта.
    }

    public function getName(): string
    {
        return 'тостер';
    }
}
