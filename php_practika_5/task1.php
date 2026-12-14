<?php
declare(strict_types=1);

// Стрелочная функция fn — это короткая запись анонимной функции в одну строчку.
// Слово return писать не нужно: PHP сам вернёт результат выражения после стрелки =>.

// 1) Квадрат числа
$square = fn(int|float $n): int|float => $n * $n;

// 2) Проверка на чётность (остаток от деления на 2 равен 0 -> true, иначе false)
$isEven = fn(int $n): bool => $n % 2 === 0;

// 3) Приветствие
$greet = fn(string $name): string => "Привет, {$name}!";

// 4) Максимум из двух чисел через тернарный оператор (условие ? если_да : если_нет)
$max = fn(int|float $a, int|float $b): int|float => ($a > $b) ? $a : $b;

// --- Вызываем каждую функцию минимум дважды ---
echo "Квадрат 4: " . $square(4) . PHP_EOL;
echo "Квадрат 7: " . $square(7) . PHP_EOL . PHP_EOL;

echo "Число 10 чётное? " . ($isEven(10) ? 'true' : 'false') . PHP_EOL;
echo "Число 15 чётное? " . ($isEven(15) ? 'true' : 'false') . PHP_EOL . PHP_EOL;

echo $greet('Роберт') . PHP_EOL;
echo $greet('Анна') . PHP_EOL . PHP_EOL;

echo "Максимум из 12 и 25: " . $max(12, 25) . PHP_EOL;
echo "Максимум из 100 и 42: " . $max(100, 42) . PHP_EOL;

/*
 * СРАВНЕНИЕ ОБЪЁМА КОДА (классическая анонимная функция vs fn):
 *
 * Классический вариант занимает 3 строки, требует слово function, фигурные скобки и return:
 * $squareClassic = function (int|float $n): int|float {
 *     return $n * $n;
 * };
 *
 * Стрелочный вариант занимает всего 1 короткую строку:
 * $square = fn(int|float $n): int|float => $n * $n;
 */
