<?php
declare(strict_types=1);

/**
 * Фильтрует введённые пользователем данные.
 *
 * @param string $value Входная строка.
 * @return string Отфильтрованная строка.
 */
function filterInput(string $value): string
{
    return htmlspecialchars(strip_tags(trim($value)), ENT_QUOTES, 'UTF-8');
}

/**
 * Сохраняет запись в гостевую книгу.
 *
 * @param string $filename Путь к файлу.
 * @param string $fname Имя.
 * @param string $lname Фамилия.
 * @return bool true при успешной записи, false в противном случае.
 */
function saveGuest(string $filename, string $fname, string $lname): bool
{
    $line = $fname . ' ' . $lname . PHP_EOL;
    return file_put_contents($filename, $line, FILE_APPEND | LOCK_EX) !== false;
}

/**
 * Выводит список гостей из файла.
 *
 * @param string $filename Путь к файлу.
 * @return void
 */
function renderGuestList(string $filename): void
{
    if (!file_exists($filename)) {
        echo '<p>Пока нет записей.</p>';
        return;
    }

    $lines = file($filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        echo '<p>Ошибка чтения файла.</p>';
        return;
    }

    echo '<ol>';
    foreach ($lines as $line) {
        echo '<li>' . htmlspecialchars($line, ENT_QUOTES, 'UTF-8') . '</li>';
    }
    echo '</ol>';

    $size = filesize($filename);
    echo '<p>Размер файла: ' . $size . ' байт.</p>';
}

// Константа для хранения имени файла
define('GUESTBOOK_FILE', __DIR__ . '/db/guestbook.txt');

// Проверка отправки формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fname = filterInput($_POST['fname'] ?? '');
    $lname = filterInput($_POST['lname'] ?? '');

    if ($fname !== '' && $lname !== '') {
        // Создаём директорию db, если её нет (для надёжности)
        if (!is_dir(__DIR__ . '/db')) {
            mkdir(__DIR__ . '/db', 0755, true);
        }
        saveGuest(GUESTBOOK_FILE, $fname, $lname);
    }

    // Перезапрос страницы для предотвращения повторной отправки
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Гостевая книга</title>
</head>
<body>
<h1>Заполните форму</h1>
<form method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>">
    Имя: <input type="text" name="fname" required><br>
    Фамилия: <input type="text" name="lname" required><br>
    <br>
    <input type="submit" value="Отправить!">
</form>

<h2>Записи в гостевой книге</h2>
<?php renderGuestList(GUESTBOOK_FILE); ?>
</body>
</html>
