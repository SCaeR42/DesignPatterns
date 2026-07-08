<?php

declare(strict_types=1);

namespace App\Adapter;

use App\Factory\ProductFactoryInterface;
use App\Ingredient\IngredientInterface;
use App\Product\Pizza;
use App\Product\ProductInterface;
use App\Recipe\CustomRecipe;
use App\Recipe\RecipeInterface;

/**
 * Адаптер приводит несовместимый интерфейс LegacyPizzaVendor к
 * ProductFactoryInterface. Благодаря этому пицца включается в общий
 * конвейер (Итератор рецепта, Фабричный метод готовки, Прокси с
 * событиями) без единой правки существующего кода — это и есть
 * "быстрый старт" нового продукта через Адаптер.
 */
final class PizzaFactoryAdapter implements ProductFactoryInterface
{
    /** @param IngredientInterface[] $standardToppings */
    public function __construct(
        private readonly LegacyPizzaVendor $vendor,
        private readonly array $standardToppings,
    ) {
    }

    public function createProduct(): ProductInterface
    {
        $baked = $this->vendor->bake(array_map(
            static fn (IngredientInterface $topping): string => $topping->getName(),
            $this->standardToppings,
        ));

        return new Pizza($baked['title'], $baked['cost']);
    }

    public function createRecipe(): RecipeInterface
    {
        return new CustomRecipe('Стандартная пицца', $this->standardToppings);
    }
}
