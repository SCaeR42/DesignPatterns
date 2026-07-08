<?php

declare(strict_types=1);

namespace App\Adapter;

/**
 * Представим, что это готовый сторонний класс поставщика пиццы со своим,
 * несовместимым с ProductFactoryInterface интерфейсом. Мы не можем (и не
 * должны) его менять — вместо этого напишем адаптер (PizzaFactoryAdapter).
 */
final class LegacyPizzaVendor
{
    /**
     * @param string[] $toppingNames
     * @return array{title: string, toppings: string[], cost: float}
     */
    public function bake(array $toppingNames): array
    {
        return [
            'title' => 'Пицца от стороннего вендора',
            'toppings' => $toppingNames,
            'cost' => 150.0,
        ];
    }
}
