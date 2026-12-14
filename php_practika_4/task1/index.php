<?php
declare(strict_types=1);

// Регистрируем простой автозагрузчик: ищем файл по имени класса в папке classes/
// Ни одного require/include для User, Product и Order вручную не пишем!
spl_autoload_register(function (string $class): void {
    $path = __DIR__ . '/classes/' . $class . '.php';
    if (is_file($path)) {
        require $path;
    }
});

// При первом обращении к каждому классу PHP сам вызовет функцию выше и подключит нужный файл
$user = new User('Иван', 'ivan@example.com');
$p1 = new Product('Ноутбук', 55000);
$p2 = new Product('Мышка', 1500);

$order = new Order($user, [$p1, $p2]);

echo "Покупатель: " . $order->getUser()->getInfo() . PHP_EOL;
echo "Итоговая сумма заказа: " . $order->getTotal() . " руб." . PHP_EOL;
