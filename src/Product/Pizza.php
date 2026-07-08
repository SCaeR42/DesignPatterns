<?php

declare(strict_types=1);

namespace App\Product;

/**
 * В отличие от остальных продуктов, у пиццы имя и базовая цена приходят
 * от стороннего вендора через Адаптер (см. App\Adapter\PizzaFactoryAdapter),
 * поэтому конструктор принимает их параметрами, а не фиксирует внутри класса.
 */
final class Pizza extends AbstractProduct
{
    public function __construct(string $name, float $basePrice)
    {
        parent::__construct($name, $basePrice);
    }
}
