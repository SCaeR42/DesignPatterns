<?php

declare(strict_types=1);

namespace App\Cooking\Utensil;

use App\Product\ProductInterface;

final class Steamer implements CookingUtensilInterface
{
    public function process(ProductInterface $product): void
    {
        // Обработка паром не меняет состав продукта.
    }

    public function getName(): string
    {
        return 'пароварка';
    }
}
