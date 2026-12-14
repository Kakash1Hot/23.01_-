<?php
declare(strict_types=1);

$products = [
    ['title' => 'Книга', 'price' => 500],
    ['title' => 'Рюкзак', 'price' => 2500],
    ['title' => 'Кружка', 'price' => 350],
    ['title' => 'Наушники', 'price' => 4200],
    ['title' => 'Блокнот', 'price' => 150],
];

// 1) array_map(функция, массив) — превращает каждый элемент массива в новую строку
$formattedList = array_map(
    fn(array $p): string => "{$p['title']} — {$p['price']} руб.",
    $products
);
echo "=== 1. Список товаров ===" . PHP_EOL;
echo implode(PHP_EOL, $formattedList) . PHP_EOL . PHP_EOL;

// 2) array_filter(массив, функция) — оставляет только те элементы, где функция вернула true
$expensive = array_filter(
    $products,
    fn(array $p): bool => $p['price'] > 1000
);
// Вытаскиваем только названия дорогих товаров через array_map
$expensiveTitles = array_map(fn(array $p): string => $p['title'], $expensive);
echo "=== 2. Товары дороже 1000 руб. ===" . PHP_EOL;
echo implode(', ', $expensiveTitles) . PHP_EOL . PHP_EOL;

// 3) array_reduce(массив, функция, начальное_значение) — сворачивает массив в одно число (сумму)
// $sum — накопленный итог, $p — текущий товар, 0 — стартовое значение суммы
$totalSum = array_reduce(
    $products,
    fn(int|float $sum, array $p): int|float => $sum + $p['price'],
    0
);
echo "=== 3. Общая стоимость всех товаров ===" . PHP_EOL;
echo $totalSum . " руб." . PHP_EOL . PHP_EOL;

// 4) Скидка 15% (умножаем цену на 0.85) — возвращаем новый массив с обновлённой ценой
$discountedProducts = array_map(
    fn(array $p): array => ['title' => $p['title'], 'price' => $p['price'] * 0.85],
    $products
);
echo "=== 4. Товары со скидкой 15% ===" . PHP_EOL;
print_r($discountedProducts);
