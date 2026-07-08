<?php

declare(strict_types=1);

namespace App\Recipe;

use App\Ingredient\IngredientInterface;

abstract class AbstractRecipe implements RecipeInterface
{
    /** @var IngredientInterface[] */
    private array $ingredients = [];

    private int $position = 0;

    public function __construct(private readonly string $name)
    {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addIngredient(IngredientInterface $ingredient): void
    {
        $this->ingredients[] = $ingredient;
    }

    public function getIngredients(): array
    {
        return $this->ingredients;
    }

    public function current(): IngredientInterface
    {
        return $this->ingredients[$this->position];
    }

    public function key(): int
    {
        return $this->position;
    }

    public function next(): void
    {
        $this->position++;
    }

    public function rewind(): void
    {
        $this->position = 0;
    }

    public function valid(): bool
    {
        return isset($this->ingredients[$this->position]);
    }
}
