<?php
declare(strict_types=1);

// PSR-4 автозагрузчик для пространства имён App -> папка src/
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/src/';

    if (str_starts_with($class, $prefix)) {
        $relative = substr($class, strlen($prefix));
        $file = $baseDir . str_replace('\\', '/', $relative) . '.php';
        if (is_file($file)) {
            require $file;
        }
    }
});

use App\Product;
use App\Book;
use App\Electronics;

$catalog = [
    new Book('Чистый код (Р. Мартин)', 1200),
    new Book('PHP 8 в действии', 1800),
    new Electronics('Смартфон Samsung', 30000, 10),   // +20% налог и +10% гарантия
    new Electronics('Наушники Sony', 8000, 5),       // +20% налог и +5% гарантия
    new Electronics('Ноутбук ASUS', 60000, 15),      // +20% налог и +15% гарантия
];

$totalCatalogSum = 0.0;

echo "=== Каталог товаров ===" . PHP_EOL;
foreach ($catalog as $item) {
    echo $item->getInfo() . PHP_EOL;
    $totalCatalogSum += $item->getFinalPrice();
}

echo str_repeat('-', 65) . PHP_EOL;
echo "Всего товаров в каталоге: " . Product::getCount() . PHP_EOL;
echo "Общая стоимость всех товаров: " . round($totalCatalogSum, 2) . " руб." . PHP_EOL;
