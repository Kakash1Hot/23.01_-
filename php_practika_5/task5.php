<?php
declare(strict_types=1);

$orders = [
    ['id' => 1, 'customer' => 'Иван', 'total' => 1200, 'status' => 'done'],
    ['id' => 2, 'customer' => 'Мария', 'total' => 800, 'status' => 'new'],
    ['id' => 3, 'customer' => 'Пётр', 'total' => 3500, 'status' => 'done'],
    ['id' => 4, 'customer' => 'Анна', 'total' => 600, 'status' => 'cancelled'],
    ['id' => 5, 'customer' => 'Олег', 'total' => 2100, 'status' => 'done'],
];

// 1) Выручка по выполненным заказам (статус done): сначала фильтруем, потом суммируем
$doneOrders = array_filter($orders, fn(array $o): bool => $o['status'] === 'done');
$revenue = array_reduce($doneOrders, fn(int|float $sum, array $o): int|float => $sum + $o['total'], 0);

// 2) Список заказов на сумму свыше 1000 руб. в виде строк
$bigOrders = array_filter($orders, fn(array $o): bool => $o['total'] > 1000);
$bigOrderLines = array_map(
    fn(array $o): string => "Заказ №{$o['id']} — {$o['total']} руб. ({$o['customer']})",
    $bigOrders
);

// 3) Самый дорогой выполненный заказ: сортируем копию выполненных заказов по убыванию суммы и берём [0]
$sortedDone = array_values($doneOrders);
usort($sortedDone, fn(array $a, array $b): int => $b['total'] <=> $a['total']);
$topOrder = $sortedDone[0] ?? null;

// 4) Массив имён всех клиентов без дубликатов
$allCustomers = array_map(fn(array $o): string => $o['customer'], $orders);
$uniqueCustomers = array_values(array_unique($allCustomers));

// 5) Подсчёт отменённых заказов для итоговой статистики
$cancelledOrders = array_filter($orders, fn(array $o): bool => $o['status'] === 'cancelled');

// --- Вывод отчёта ---
echo "=== ОТЧЁТ ПО ЗАКАЗАМ ===" . PHP_EOL . PHP_EOL;

echo "1. Заказы дороже 1000 руб.:" . PHP_EOL;
foreach ($bigOrderLines as $line) {
    echo "   - $line" . PHP_EOL;
}
echo PHP_EOL;

if ($topOrder) {
    echo "2. Самый дорогой выполненный заказ: №{$topOrder['id']} на сумму {$topOrder['total']} руб. ({$topOrder['customer']})" . PHP_EOL . PHP_EOL;
}

echo "3. Уникальные клиенты: " . implode(', ', $uniqueCustomers) . PHP_EOL . PHP_EOL;

echo "4. Итоговая статистика:" . PHP_EOL;
echo "   - Всего заказов: " . count($orders) . PHP_EOL;
echo "   - Выполнено (done): " . count($doneOrders) . PHP_EOL;
echo "   - Отменено (cancelled): " . count($cancelledOrders) . PHP_EOL;
echo "   - Общая выручка (по выполненным): {$revenue} руб." . PHP_EOL;
