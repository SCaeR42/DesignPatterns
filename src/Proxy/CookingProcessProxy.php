<?php

declare(strict_types=1);

namespace App\Proxy;

use App\Cooking\CookingProcessInterface;
use App\Event\EventDispatcherInterface;
use App\Factory\ProductFactoryInterface;
use App\Product\ProductInterface;
use App\Recipe\RecipeInterface;

/**
 * Прокси оборачивает реальный процесс готовки и навешивает на него
 * пре- и пост-события, не меняя сам процесс:
 *  - "cooking.before" — до начала готовки;
 *  - "cooking.after" — после готовки;
 *  - "cooking.disposed" — пост-событие, которое срабатывает, если готовый
 *    продукт не соответствует стандарту (сверяется с эталонным рецептом
 *    фабрики, а не с тем рецептом, что реально использовался) — в этом
 *    случае продукт помечается как утилизированный.
 */
final class CookingProcessProxy implements CookingProcessInterface
{
    public function __construct(
        private readonly CookingProcessInterface $realProcess,
        private readonly ProductFactoryInterface $factory,
        private readonly EventDispatcherInterface $events,
        private readonly QualityInspectorInterface $inspector,
    ) {
    }

    public function cook(ProductInterface $product, RecipeInterface $recipe): ProductInterface
    {
        $this->events->dispatch('cooking.before', [
            'product' => $product,
            'recipe' => $recipe,
        ]);

        $cooked = $this->realProcess->cook($product, $recipe);

        $standardRecipe = $this->factory->createRecipe();
        if (!$this->inspector->isStandard($cooked, $standardRecipe)) {
            $cooked->markDisposed();
            $this->events->dispatch('cooking.disposed', ['product' => $cooked]);
        }

        $this->events->dispatch('cooking.after', ['product' => $cooked]);

        return $cooked;
    }
}
