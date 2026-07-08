<?php

declare(strict_types=1);

namespace App\Cooking;

use App\Cooking\Utensil\CookingUtensilInterface;
use App\Cooking\Utensil\Toaster;

final class SandwichCookingProcess extends AbstractCookingProcess
{
    public function __construct(private readonly Toaster $toaster)
    {
    }

    protected function createUtensil(): CookingUtensilInterface
    {
        return $this->toaster;
    }
}
