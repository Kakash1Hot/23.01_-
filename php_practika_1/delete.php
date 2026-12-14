<?php
// Задание 5: Удаление выбранного файла

// Получаем имя файла из ссылки вида delete.php?file=photo.jpg
// ВАЖНО: basename() отрезает любые пути вроде '../../'.
// Без неё злоумышленник мог бы передать ?file=../index.php и удалить сам код сайта!
$name = basename($_GET['file'] ?? '');

// Собираем полный путь к файлу в папке uploads
$path = __DIR__ . '/uploads/' . $name;

// Проверяем, что имя не пустое И такой файл реально существует на диске
if ($name !== '' && is_file($path)) {
    // unlink() — стандартная функция PHP для удаления файла
    unlink($path);
    header('Location: index.php?msg=' . urlencode('Файл удалён'));
    exit;
}

// Если файл не найден — возвращаемся с ошибкой
header('Location: index.php?error=' . urlencode('Файл не найден'));
exit;
