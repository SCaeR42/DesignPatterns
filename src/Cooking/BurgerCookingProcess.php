<?php

declare(strict_types=1);

namespace App\Cooking;

use App\Cooking\Utensil\CookingUtensilInterface;
use App\Cooking\Utensil\Grill;

final class BurgerCookingProcess extends AbstractCookingProcess
{
    public function __construct(private readonly Grill $grill)
    {
    }

    protected function createUtensil(): CookingUtensilInterface
    {
        return $this->grill;
    }
}
