<?php
declare(strict_types=1);

// Простой автозагрузчик из текущей папки
spl_autoload_register(function (string $class): void {
    $file = __DIR__ . '/' . $class . '.php';
    if (is_file($file)) {
        require $file;
    }
});

$shapes = [
    new Circle(5),
    new Rectangle(4, 6),
    new Triangle(3, 4, 5),
];

foreach ($shapes as $shape) {
    echo $shape->describe() . PHP_EOL;
}

// Если раскомментировать строку ниже, PHP выдаст ошибку:
// Fatal error: Uncaught Error: Cannot instantiate abstract class Shape
// $s = new Shape();

/*
 * ОТВЕТ НА ВОПРОС В ЗАДАНИИ:
 * Почему попытка написать new Shape() приводит к ошибке?
 * Потому что класс Shape объявлен как abstract (абстрактный). Это только общий шаблон
 * для всех фигур, в котором не реализованы методы area(), perimeter() и getName().
 * Создавать объекты можно только от конкретных классов-наследников (Circle, Rectangle, Triangle).
 */
