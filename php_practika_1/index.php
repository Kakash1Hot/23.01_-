<?php
// ===== PHP-часть: подготовка данных =====

// __DIR__ — это встроенная константа PHP, она хранит путь к текущей папке с проектом.
// Приклеиваем к ней '/uploads/', чтобы получить точный путь к папке загрузок.
$uploadDir = __DIR__ . '/uploads/';

// Задание 6: читаем текущие настройки ограничений из файла php.ini
$maxFile = ini_get('upload_max_filesize'); // Макс. размер одного файла (например, 2M или 20M)
$maxPost = ini_get('post_max_size');       // Макс. размер всего запроса целиком

// Ловим сообщения об успехе (?msg=...) или ошибке (?error=...) из адресной строки браузера.
// Оператор ?? '' означает: если в $_GET ничего нет, просто запиши пустую строку.
$msg = $_GET['msg'] ?? '';
$error = $_GET['error'] ?? '';

// Задание 4: получаем список всех файлов из папки uploads
$files = [];
if (is_dir($uploadDir)) {
    // scandir() читает содержимое папки, но всегда добавляет две служебные папки: '.' (текущая) и '..' (на уровень выше).
    // array_diff() выкидывает эти точки из списка.
    // array_values() заново нумерует оставшийся массив с нуля (0, 1, 2...), чтобы индексы шли ровно.
    $files = array_values(array_diff(scandir($uploadDir), ['.', '..']));
}

// Задание 4: функция для красивого перевода байтов в КБ, МБ, ГБ
function formatSize(int $bytes): string {
    $units = ['Б', 'КБ', 'МБ', 'ГБ'];
    $i = 0; // Индекс текущей единицы измерения (0 = Б, 1 = КБ и т.д.)
    
    // Пока размер больше или равен 1024 и мы не дошли до ГБ — делим на 1024
    while ($bytes >= 1024 && $i < count($units) - 1) {
        $bytes /= 1024;
        $i++;
    }
    
    // Округляем до 1 знака после запятой и приписываем единицу измерения
    return round($bytes, 1) . ' ' . $units[$i];
}

// Считаем общий размер всех файлов для вывода под таблицей
$totalSize = 0;
foreach ($files as $f) {
    $fullPath = $uploadDir . $f;
    // is_file() проверяет, что это именно файл, а не случайно попавшая вложенная папка
    if (is_file($fullPath)) {
        $totalSize += filesize($fullPath);
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Файловый менеджер</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header>
        <h1>Файловый менеджер</h1>
        <p class="subtitle">Практическая работа: работа с файлами в PHP</p>
    </header>

    <!-- Блок вывода сообщений. htmlspecialchars() защищает страницу, превращая спецсимволы в безопасный текст -->
    <?php if ($msg): ?>
        <div class="alert success"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Форма загрузки -->
    <section class="card">
        <h2>Загрузка файла</h2>
        <div class="limits">
            Ограничения сервера: один файл до <b><?= htmlspecialchars($maxFile) ?></b>,
            весь запрос до <b><?= htmlspecialchars($maxPost) ?></b>
        </div>
        <!-- Атрибут enctype="multipart/form-data" обязателен! Без него браузер не отправит сам файл, а передаст только его имя -->
        <form action="upload.php" method="post" enctype="multipart/form-data" class="upload-form">
            <input type="file" name="userfile" required>
            <button type="submit">Загрузить</button>
        </form>
        <p class="hint">Разрешены: jpg, jpeg, png, gif, pdf, txt, docx, xlsx, zip. Не более 5 МБ.</p>
    </section>

    <!-- Список файлов -->
    <section class="card">
        <h2>Загруженные файлы</h2>
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>№</th>
                    <th>Имя файла</th>
                    <th>Размер</th>
                    <th>Дата загрузки</th>
                    <th>Действие</th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($files)): ?>
                    <tr><td colspan="5" class="empty">Файлов пока нет</td></tr>
                <?php else: ?>
                    <?php foreach ($files as $i => $name): ?>
                        <?php $filePath = $uploadDir . $name; ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td>
                                <!-- rawurlencode() правильно кодирует пробелы и русские буквы в ссылке для скачивания -->
                                <a href="uploads/<?= rawurlencode($name) ?>" download>
                                    <?= htmlspecialchars($name) ?>
                                </a>
                            </td>
                            <td><?= formatSize(filesize($filePath)) ?></td>
                            <!-- filemtime() возвращает время последнего изменения файла в секундах, date() переводит в привычный вид -->
                            <td><?= date('d.m.Y H:i', filemtime($filePath)) ?></td>
                            <td>
                                <a class="btn-delete"
                                   href="delete.php?file=<?= urlencode($name) ?>"
                                   onclick="return confirm('Удалить этот файл?')">Удалить</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <p class="total">
            Всего файлов: <?= count($files) ?>, общий размер: <?= formatSize($totalSize) ?>
        </p>
    </section>

    <footer>Выполнил(а): Кобалян Роберт | Группа: 3 курс</footer>
</div>
</body>
</html>
