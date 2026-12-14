<?php
declare(strict_types=1);

$students = [
    ['name' => 'Анна', 'grade' => 4.5],
    ['name' => 'Борис', 'grade' => 3.2],
    ['name' => 'Вера', 'grade' => 4.8],
    ['name' => 'Глеб', 'grade' => 2.9],
];

// 1) Сортировка по убыванию оценки: сравниваем $b с $a (именно в таком порядке для убывания!)
// Оператор <=> (космический корабль) возвращает -1, 0 или 1
$byGrade = $students; // Делаем копию массива, чтобы сохранить исходный
usort($byGrade, fn(array $a, array $b): int => $b['grade'] <=> $a['grade']);

echo "=== Рейтинг студентов по оценкам (по убыванию) ===" . PHP_EOL;
foreach ($byGrade as $st) {
    echo "{$st['name']}: {$st['grade']}" . PHP_EOL;
}
echo PHP_EOL;

// 2) Сортировка копии массива по алфавиту (strcmp сравнивает две строки)
$byName = $students;
usort($byName, fn(array $a, array $b): int => strcmp($a['name'], $b['name']));

echo "=== Список студентов по алфавиту ===" . PHP_EOL;
foreach ($byName as $st) {
    echo "{$st['name']}: {$st['grade']}" . PHP_EOL;
}
echo PHP_EOL;

// 3) Вложенная стрелочная функция: внешняя принимает порог $limit, внутренняя проверяет студента
$greaterThan = fn(float $limit): callable => fn(array $student): bool => $student['grade'] > $limit;

// Создаём фильтр с порогом 4.0 и передаём его в array_filter
$goodStudents = array_filter($students, $greaterThan(4.0));

echo "=== Студенты с оценкой выше 4.0 (всего: " . count($goodStudents) . ") ===" . PHP_EOL;
foreach ($goodStudents as $st) {
    echo "{$st['name']} ({$st['grade']})" . PHP_EOL;
}
