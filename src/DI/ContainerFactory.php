<?php

declare(strict_types=1);

namespace App\DI;

use App\Adapter\LegacyPizzaVendor;
use App\Adapter\PizzaFactoryAdapter;
use App\Cooking\BurgerCookingProcess;
use App\Cooking\CookingProcessInterface;
use App\Cooking\HotDogCookingProcess;
use App\Cooking\PizzaCookingProcess;
use App\Cooking\SandwichCookingProcess;
use App\Event\EventDispatcherInterface;
use App\Event\SimpleEventDispatcher;
use App\Factory\BurgerFactory;
use App\Factory\HotDogFactory;
use App\Factory\ProductFactoryInterface;
use App\Factory\SandwichFactory;
use App\Ingredient\Mozzarella;
use App\Ingredient\Mushroom;
use App\Ingredient\Tomato;
use App\Proxy\CookingProcessProxy;
use App\Proxy\QualityInspectorInterface;
use App\Proxy\StandardQualityInspector;

/**
 * Композиционный корень приложения: единственное место, где сущности
 * связываются вручную. Всё остальное дерево зависимостей контейнер
 * достраивает автосвязыванием (см. Container::autowire()).
 */
final class ContainerFactory
{
    public static function create(): Container
    {
        $container = new Container();

        $container->set(
            EventDispatcherInterface::class,
            static fn (Container $c): object => $c->get(SimpleEventDispatcher::class),
        );

        $container->set(
            QualityInspectorInterface::class,
            static fn (Container $c): object => $c->get(StandardQualityInspector::class),
        );

        // У PizzaFactoryAdapter есть конструкторный параметр-массив (топпинги),
        // который автосвязывание в принципе не может угадать — это единственное
        // место, где сборка семейства "продукт + рецепт" для пиццы описана явно.
        $container->set(
            PizzaFactoryAdapter::class,
            static fn (Container $c): object => new PizzaFactoryAdapter(
                $c->get(LegacyPizzaVendor::class),
                [$c->get(Mozzarella::class), $c->get(Mushroom::class), $c->get(Tomato::class)],
            ),
        );

        foreach (self::pipelines() as $key => [$factoryClass, $processClass]) {
            $container->set(
                "{$key}.factory",
                static fn (Container $c): object => $c->get($factoryClass),
            );

            $container->set(
                "{$key}.cooking",
                static function (Container $c) use ($factoryClass, $processClass): CookingProcessProxy {
                    /** @var CookingProcessInterface $realProcess */
                    $realProcess = $c->get($processClass);
                    /** @var ProductFactoryInterface $factory */
                    $factory = $c->get($factoryClass);

                    return new CookingProcessProxy(
                        $realProcess,
                        $factory,
                        $c->get(EventDispatcherInterface::class),
                        $c->get(QualityInspectorInterface::class),
                    );
                },
            );
        }

        return $container;
    }

    /** @return array<string, array{0: class-string, 1: class-string}> */
    private static function pipelines(): array
    {
        return [
            'burger' => [BurgerFactory::class, BurgerCookingProcess::class],
            'sandwich' => [SandwichFactory::class, SandwichCookingProcess::class],
            'hotdog' => [HotDogFactory::class, HotDogCookingProcess::class],
            'pizza' => [PizzaFactoryAdapter::class, PizzaCookingProcess::class],
        ];
    }
}
