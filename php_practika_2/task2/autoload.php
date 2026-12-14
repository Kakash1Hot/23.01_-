<?php
declare(strict_types=1);

// Регистрируем свою функцию-автозагрузчик.
// PHP сам вызовет её, когда встретит неизвестный класс (например, new Customer).
spl_autoload_register(function (string $class): void {
    $prefix = 'Shop\\';           // Какой префикс пространства имён мы обслуживаем
    $baseDir = __DIR__ . '/src/';  // В какой реальной папке лежат файлы

    // Если класс начинается не с 'Shop\', выходим — это не наш класс
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    // Отрезаем 'Shop\' от полного имени класса: остаётся 'Models\Customer'
    $relativeClass = substr($class, strlen($prefix));

    // Меняем обратные слеши \ на прямые / и добавляем '.php':
    // получаем путь 'C:/.../pr2/src/Models/Customer.php'
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    // Если файл существует на диске — подключаем его
    if (is_file($file)) {
        // Отладочный вывод по пункту 4 задания (показывает, в какой момент грузится класс)
        echo "Загружен класс: $class" . PHP_EOL;
        require $file;
    }
});
