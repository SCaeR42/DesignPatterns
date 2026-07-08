<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\DI\Container;
use App\DI\ContainerFactory;
use App\Event\EventDispatcherInterface;
use App\Factory\ProductFactoryInterface;
use App\Ingredient\Pepper;
use App\Ingredient\Pickle;
use App\Product\ProductInterface;
use App\Recipe\CustomRecipe;
use App\Recipe\RecipeInterface;

$container = ContainerFactory::create();

/** @var EventDispatcherInterface $events */
$events = $container->get(EventDispatcherInterface::class);

/** @var list<array{type: string, text: string}> $log */
$log = [];

$events->addListener('cooking.before', static function (array $ctx) use (&$log): void {
    /** @var ProductInterface $product */
    $product = $ctx['product'];
    /** @var RecipeInterface $recipe */
    $recipe = $ctx['recipe'];
    $log[] = ['type' => 'pre', 'text' => sprintf('PRE — начинаем готовить «%s» (рецепт: «%s»)', $product->getName(), $recipe->getName())];
});
$events->addListener('cooking.after', static function (array $ctx) use (&$log): void {
    /** @var ProductInterface $product */
    $product = $ctx['product'];
    $status = $product->isDisposed() ? 'контроль НЕ пройден' : 'контроль пройден';
    $log[] = ['type' => 'post', 'text' => sprintf('POST — «%s» готово: %s', $product->getName(), $status)];
});
$events->addListener('cooking.disposed', static function (array $ctx) use (&$log): void {
    /** @var ProductInterface $product */
    $product = $ctx['product'];
    $log[] = ['type' => 'disposed', 'text' => sprintf('POST — «%s» не соответствует стандарту — утилизировано ♻', $product->getName())];
});

/**
 * Прогоняет продукт через полный конвейер: Абстрактная фабрика создаёт
 * продукт-прототип и достаёт эталонный рецепт, затем прокси-обёрнутый
 * процесс готовки (Прокси + Фабричный метод + Итератор) собирает продукт
 * либо по стандартному рецепту, либо по пожеланию клиента.
 *
 * @return array{product: ProductInterface, recipeUsed: RecipeInterface, standardRecipe: RecipeInterface}
 */
function cookScenario(Container $container, string $pipeline, ?RecipeInterface $recipeOverride = null): array
{
    /** @var ProductFactoryInterface $factory */
    $factory = $container->get("{$pipeline}.factory");
    $cookingProcess = $container->get("{$pipeline}.cooking");

    $product = $factory->createProduct();
    $standardRecipe = $factory->createRecipe();
    $recipeUsed = $recipeOverride ?? $factory->createRecipe();

    /** @var ProductInterface $cooked */
    $cooked = $cookingProcess->cook($product, $recipeUsed);

    return ['product' => $cooked, 'recipeUsed' => $recipeUsed, 'standardRecipe' => $standardRecipe];
}

$hotDogFactory = $container->get('hotdog.factory');
$hotDogStandardIngredients = $hotDogFactory->createRecipe()->getIngredients();

$scenarios = [
    [
        'title' => 'Бургер по стандартному рецепту',
        'note' => 'Абстрактная фабрика создаёт продукт и рецепт, Итератор наполняет бургер по рецепту.',
        'result' => cookScenario($container, 'burger'),
    ],
    [
        'title' => 'Сэндвич по стандартному рецепту',
        'note' => 'Тот же конвейер, другая фабрика и другой инвентарь (тостер вместо гриля) — за счёт Фабричного метода.',
        'result' => cookScenario($container, 'sandwich'),
    ],
    [
        'title' => 'Хот-дог с пожеланием клиента: доп. перец',
        'note' => 'Итератор обходит не стандартный рецепт, а рецепт, собранный по пожеланию клиента (стандарт + перец). Прокси признаёт продукт годным — все обязательные ингредиенты на месте.',
        'result' => cookScenario(
            $container,
            'hotdog',
            new CustomRecipe('Хот-дог + доп. перец', [...$hotDogStandardIngredients, $container->get(Pepper::class)]),
        ),
    ],
    [
        'title' => 'Хот-дог с пожеланием клиента: без стандартных добавок',
        'note' => 'Клиент попросил только огурец, без лука и соуса. Прокси сверяет результат с эталонным рецептом фабрики и по пост-событию утилизирует несоответствующий стандарту продукт.',
        'result' => cookScenario(
            $container,
            'hotdog',
            new CustomRecipe('Хот-дог только с огурцом', [$container->get(Pickle::class)]),
        ),
    ],
    [
        'title' => 'Пицца через Адаптер',
        'note' => 'PizzaFactoryAdapter приводит несовместимый LegacyPizzaVendor к ProductFactoryInterface — пицца готовится тем же конвейером (Итератор, Прокси, события) без единой правки существующего кода.',
        'result' => cookScenario($container, 'pizza'),
    ],
];

/**
 * @param ProductInterface $product
 */
function money(float $value): string
{
    return number_format($value, 2, ',', ' ') . ' ₽';
}

?><!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<title>Фастфуд-кухня — демонстрация паттернов проектирования</title>
<style>
    :root {
        color-scheme: light dark;
        --bg: #0f1220;
        --panel: #171b2e;
        --panel-2: #1e2338;
        --border: #2a3050;
        --text: #e7e9f5;
        --muted: #9aa3c7;
        --accent: #6ea8fe;
        --ok: #3ecf8e;
        --bad: #ff6b6b;
        --pre: #f2c14e;
    }
    * { box-sizing: border-box; }
    body {
        margin: 0;
        font-family: -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif;
        background: linear-gradient(180deg, var(--bg), #0b0e19);
        color: var(--text);
        padding: 32px 20px 64px;
    }
    .wrap { max-width: 1080px; margin: 0 auto; }
    h1 { font-size: 1.8rem; margin-bottom: 4px; }
    p.lead { color: var(--muted); margin-top: 0; }
    .legend {
        background: var(--panel);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 18px 22px;
        margin: 24px 0;
    }
    .legend h2 { margin-top: 0; font-size: 1.1rem; }
    .legend ol { margin: 0; padding-left: 20px; color: var(--muted); }
    .legend li { margin-bottom: 6px; }
    .legend code { color: var(--accent); }
    .grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
        gap: 18px;
        margin: 28px 0;
    }
    .card {
        background: var(--panel);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 18px 20px;
        display: flex;
        flex-direction: column;
    }
    .card h3 { margin: 0 0 6px; font-size: 1.05rem; }
    .card .note { color: var(--muted); font-size: 0.85rem; margin-bottom: 12px; }
    .badge {
        display: inline-block;
        align-self: flex-start;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 999px;
        margin-bottom: 12px;
    }
    .badge.ok { background: rgba(62, 207, 142, 0.15); color: var(--ok); }
    .badge.bad { background: rgba(255, 107, 107, 0.15); color: var(--bad); }
    .ingredients { list-style: none; margin: 0 0 12px; padding: 0; font-size: 0.9rem; }
    .ingredients li {
        display: flex;
        justify-content: space-between;
        padding: 4px 0;
        border-bottom: 1px dashed var(--border);
        color: var(--muted);
    }
    .totals { margin-top: auto; padding-top: 10px; border-top: 1px solid var(--border); font-size: 0.9rem; }
    .totals .total { font-weight: 700; color: var(--text); font-size: 1.05rem; }
    .log {
        background: var(--panel-2);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 18px 22px;
        margin: 28px 0;
        font-family: "Cascadia Code", Consolas, monospace;
        font-size: 0.85rem;
    }
    .log h2 { font-family: -apple-system, Segoe UI, Roboto, sans-serif; font-size: 1.1rem; margin-top: 0; }
    .log .entry { padding: 3px 0; }
    .log .pre { color: var(--pre); }
    .log .post { color: var(--ok); }
    .log .disposed { color: var(--bad); }
    footer { color: var(--muted); font-size: 0.8rem; margin-top: 40px; text-align: center; }
</style>
</head>
<body>
<div class="wrap">
    <h1>🍔 Фастфуд-кухня: демонстрация паттернов проектирования</h1>
    <p class="lead">Каждый заказ ниже проходит один и тот же конвейер: Абстрактная фабрика → Итератор рецепта → Фабричный метод готовки → Прокси с событиями. Пицца добавлена в конвейер через Адаптер.</p>

    <div class="legend">
        <h2>Где какой паттерн</h2>
        <ol>
            <li><b>Абстрактная фабрика</b> — <code>App\Factory\ProductFactoryInterface</code> и её реализации создают семейство "продукт-прототип + рецепт" для бургера, сэндвича и хот-дога.</li>
            <li><b>Итератор</b> — <code>App\Recipe\RecipeInterface</code> (расширяет <code>Iterator</code>); <code>AbstractCookingProcess::applyRecipe()</code> обходит его в <code>foreach</code>, добавляя ингредиенты как по стандартному рецепту, так и по рецепту, собранному по пожеланию клиента (<code>CustomRecipe</code>).</li>
            <li><b>Фабричный метод</b> — <code>App\Cooking\AbstractCookingProcess::cook()</code> задаёт неизменный порядок готовки, а метод <code>createUtensil()</code> в наследниках подставляет нужный инвентарь (гриль/тостер/пароварка/печь).</li>
            <li><b>Прокси</b> — <code>App\Proxy\CookingProcessProxy</code> оборачивает реальный процесс готовки, рассылает пре- и пост-события и утилизирует продукт, если он не прошёл проверку на соответствие стандарту.</li>
            <li><b>Адаптер</b> — <code>App\Adapter\PizzaFactoryAdapter</code> приводит несовместимый <code>LegacyPizzaVendor</code> к <code>ProductFactoryInterface</code>, позволяя пицце использовать тот же конвейер.</li>
            <li><b>DI</b> — <code>App\DI\Container</code> самостоятельно связывает зависимости через Reflection; <code>App\DI\ContainerFactory</code> — единственное место с ручной сборкой (композиционный корень).</li>
        </ol>
    </div>

    <div class="grid">
    <?php foreach ($scenarios as $scenario): ?>
        <?php
        /** @var ProductInterface $product */
        $product = $scenario['result']['product'];
        $disposed = $product->isDisposed();
        ?>
        <div class="card">
            <h3><?= htmlspecialchars($scenario['title']) ?></h3>
            <div class="note"><?= htmlspecialchars($scenario['note']) ?></div>
            <span class="badge <?= $disposed ? 'bad' : 'ok' ?>">
                <?= $disposed ? 'Утилизировано ♻' : 'Стандарт пройден ✓' ?>
            </span>
            <ul class="ingredients">
                <?php foreach ($product->getIngredients() as $ingredient): ?>
                    <li><span><?= htmlspecialchars($ingredient->getName()) ?></span><span><?= money($ingredient->getPrice()) ?></span></li>
                <?php endforeach; ?>
            </ul>
            <div class="totals">
                <div>База «<?= htmlspecialchars($product->getName()) ?>»: <?= money($product->getBasePrice()) ?></div>
                <div class="total">Итого: <?= money($product->getTotalPrice()) ?></div>
            </div>
        </div>
    <?php endforeach; ?>
    </div>

    <div class="log">
        <h2>Журнал событий Прокси</h2>
        <?php foreach ($log as $entry): ?>
            <div class="entry <?= htmlspecialchars($entry['type']) ?>"><?= htmlspecialchars($entry['text']) ?></div>
        <?php endforeach; ?>
    </div>

    <footer>Learn PHP — Design Patterns · демонстрационная кухня фастфуд-ресторана</footer>
</div>
</body>
</html>
