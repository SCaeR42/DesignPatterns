<?php

declare(strict_types=1);

namespace App\Cooking;

use App\Cooking\Utensil\CookingUtensilInterface;
use App\Cooking\Utensil\Steamer;

final class HotDogCookingProcess extends AbstractCookingProcess
{
    public function __construct(private readonly Steamer $steamer)
    {
    }

    protected function createUtensil(): CookingUtensilInterface
    {
        return $this->steamer;
    }
}
