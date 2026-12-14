<?php
declare(strict_types=1);

// Автозагрузчик по стандарту PSR-4: связывает префикс App\ с папкой src/
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/src/';

    // Проверяем, относится ли класс к нашему пространству имён App\
    if (str_starts_with($class, $prefix)) {
        // Отрезаем 'App\' -> остаётся, например, 'Models\Product'
        $relative = substr($class, strlen($prefix));
        // Меняем обратные слеши на прямые и приклеиваем .php -> 'src/Models/Product.php'
        $file = $baseDir . str_replace('\\', '/', $relative) . '.php';

        if (is_file($file)) {
            require $file;
        }
    }
});

use App\Models\Product;
use App\Services\PriceFormatter;

$product = new Product('Монитор 27"', 24500.5);

echo "Товар: " . $product->title . PHP_EOL;
echo "Цена: " . PriceFormatter::format($product->price) . PHP_EOL;
