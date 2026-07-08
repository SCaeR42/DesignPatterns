<?php

declare(strict_types=1);

namespace App\Cooking;

use App\Cooking\Utensil\CookingUtensilInterface;
use App\Cooking\Utensil\Oven;

/**
 * Единственное, что потребовалось добавить для готовки пиццы на уровне
 * Фабричного метода — это выбор инвентаря (печь). Стандартный порядок
 * шагов из AbstractCookingProcess переиспользуется без изменений.
 */
final class PizzaCookingProcess extends AbstractCookingProcess
{
    public function __construct(private readonly Oven $oven)
    {
    }

    protected function createUtensil(): CookingUtensilInterface
    {
        return $this->oven;
    }
}
