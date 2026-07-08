<?php

declare(strict_types=1);

namespace App\Factory;

use App\Product\ProductInterface;
use App\Recipe\RecipeInterface;

/**
 * Абстрактная фабрика: для каждого типа фастфуда порождает семейство
 * связанных объектов — "пустой" базовый продукт-прототип и его
 * стандартный рецепт.
 */
interface ProductFactoryInterface
{
    public function createProduct(): ProductInterface;

    public function createRecipe(): RecipeInterface;
}
