<?php
declare(strict_types=1);

spl_autoload_register(function (string $class): void {
    $file = __DIR__ . '/' . $class . '.php';
    if (is_file($file)) {
        require $file;
    }
});

$staff = [
    new Manager('Ольга', 50000),
    new Manager('Сергей', 70000),
    new Developer('Роберт', 80000, 2),
    new Developer('Екатерина', 95000, 5),
    new Developer('Стажёр Андрей', 2000, 0), // 15% от 2000 = 300 руб., сработает защита MIN_BONUS (500 руб.)
];

$totalPayout = 0.0;

foreach ($staff as $person) {
    echo $person->getInfo() . PHP_EOL;
    $totalPayout += $person->getTotalPay();
}

echo str_repeat('-', 55) . PHP_EOL;
echo "Всего сотрудников: " . Employee::getEmployeeCount() . PHP_EOL;
echo "Общая сумма выплат (оклад + премия): {$totalPayout} руб." . PHP_EOL;
