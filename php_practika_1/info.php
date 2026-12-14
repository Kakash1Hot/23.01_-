<?php
// Задание 6: Проверка текущих настроек загрузки из php.ini
$keys = [
    'file_uploads',        // Разрешена ли загрузка файлов вообще (1 = да)
    'upload_max_filesize', // Макс. размер одного файла
    'post_max_size',       // Макс. размер всего POST-запроса
    'max_file_uploads',    // Макс. количество файлов за один раз
    'memory_limit',        // Сколько оперативной памяти выделено скрипту
    'max_execution_time'   // Макс. время работы скрипта в секундах
];

echo '<h2>Текущие настройки php.ini</h2><ul>';
foreach ($keys as $k) {
    // ini_get() читает значение конкретной директивы из php.ini
    echo "<li><b>$k</b>: " . ini_get($k) . '</li>';
}
echo '</ul>';

// php_ini_loaded_file() показывает, какой именно файл php.ini сейчас использует PHP
echo 'Используемый файл настроек: <b>' . php_ini_loaded_file() . '</b>';
