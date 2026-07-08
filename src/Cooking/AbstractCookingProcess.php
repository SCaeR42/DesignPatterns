<?php

declare(strict_types=1);

namespace App\Cooking;

use App\Cooking\Utensil\CookingUtensilInterface;
use App\Product\ProductInterface;
use App\Recipe\RecipeInterface;

/**
 * Задаёт стандартный, неизменный порядок приготовления для любого продукта:
 * 1) наполнить продукт ингредиентами по рецепту (через Итератор),
 * 2) термически обработать нужным инвентарём,
 * 3) финально собрать.
 *
 * Какой именно инвентарь использовать на шаге 2 — решает фабричный метод
 * createUtensil(), который реализуют конкретные наследники (бургер жарится
 * на гриле, хот-дог готовится на пару и т.д.). Сам порядок шагов при этом
 * остаётся общим для всех типов продукта.
 */
abstract class AbstractCookingProcess implements CookingProcessInterface
{
    final public function cook(ProductInterface $product, RecipeInterface $recipe): ProductInterface
    {
        $this->applyRecipe($product, $recipe);
        $this->createUtensil()->process($product);
        $this->assemble($product);

        return $product;
    }

    private function applyRecipe(ProductInterface $product, RecipeInterface $recipe): void
    {
        // Итератор перебирает ингредиенты — не важно, стандартный это
        // рецепт или собранный по пожеланию клиента — и добавляет их в продукт.
        foreach ($recipe as $ingredient) {
            $product->addIngredient($ingredient);
        }
    }

    protected function assemble(ProductInterface $product): void
    {
        // Точка расширения для финальной сборки; по умолчанию ничего не делает.
    }

    /** Фабричный метод: конкретный процесс выбирает инвентарь для тепловой обработки. */
    abstract protected function createUtensil(): CookingUtensilInterface;
}
