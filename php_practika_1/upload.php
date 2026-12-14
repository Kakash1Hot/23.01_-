<?php
$uploadDir = __DIR__ . '/uploads/';

// Вспомогательная функция: перенаправляет обратно на index.php с параметром ?msg=... или ?error=...
function back(string $param, string $text): void {
    header('Location: index.php?' . $param . '=' . urlencode($text));
    exit; // Обязательно останавливаем скрипт после header(), чтобы код ниже не выполнялся
}

// Задание 3.3: Проверка превышения post_max_size.
// Если файл слишком большой (больше post_max_size), PHP просто очищает массивы $_POST и $_FILES.
// Но метод запроса всё равно POST, и длина запроса (CONTENT_LENGTH) больше нуля. По этим двум признакам и ловим ошибку.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_FILES) && ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    back('error', 'Запрос слишком большой! Превышен post_max_size (' . ini_get('post_max_size') . ')');
}

// Достаём информацию о загруженном файле из суперглобального массива $_FILES
$file = $_FILES['userfile'] ?? null;

// Задание 3.1 и 3.2: Проверяем системные коды ошибок загрузки PHP
if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
    // Код 4: пользователь нажал "Загрузить", не выбрав файл
    back('error', 'Файл не выбран');
}

if ($file['error'] === UPLOAD_ERR_INI_SIZE) {
    // Код 1: файл превысил лимит upload_max_filesize из файла php.ini
    back('error', 'Файл больше лимита сервера upload_max_filesize (' . ini_get('upload_max_filesize') . ')');
}

if ($file['error'] !== UPLOAD_ERR_OK) {
    // Любая другая техническая ошибка (код не равен 0)
    back('error', 'Ошибка при загрузке файла. Код ошибки: ' . $file['error']);
}

// Задание 3.4: Проверка максимального размера в самом скрипте (5 МБ)
// 5 МБ = 5 * 1024 КБ * 1024 байт = 5 242 880 байт
$maxSize = 5 * 1024 * 1024;
if ($file['size'] > $maxSize) {
    back('error', 'Файл слишком большой! Максимум 5 МБ');
}

// Задание 3.5: Проверка расширения файла
$allowed = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'txt', 'docx', 'xlsx', 'zip'];
// pathinfo(..., PATHINFO_EXTENSION) вырезает расширение (например, 'PDF'), strtolower() переводит в нижний регистр ('pdf')
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

if (!in_array($ext, $allowed)) {
    back('error', 'Недопустимый тип файла: .' . $ext);
}

// Задание 2: Формируем безопасное имя файла и сохраняем его
// 1) basename() отрезает возможные пути (защита от подделки имени)
$name = basename($file['name']);
// 2) preg_replace() заменяет все странные символы и пробелы на нижнее подчёркивание '_'
// Оставляем только буквы/цифры (\w), точки (.) и дефисы (\-)
$name = preg_replace('/[^\w.\-]/u', '_', $name);

// Если папка uploads вдруг не создана — создаём её автоматически
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Если файл с таким именем уже лежит в папке, добавляем в начало текущее время в секундах (time()), чтобы не затереть старый
if (file_exists($uploadDir . $name)) {
    $name = time() . '_' . $name;
}

// Перемещаем файл из временной папки сервера ($file['tmp_name']) в нашу папку uploads
// Используем именно move_uploaded_file(), потому что она проверяет, что файл реально загружен через форму, а не подсунут хакерским скриптом
if (move_uploaded_file($file['tmp_name'], $uploadDir . $name)) {
    back('msg', 'Файл успешно загружен');
} else {
    back('error', 'Не удалось сохранить файл на сервере');
}
