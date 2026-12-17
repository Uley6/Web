<?php
declare(strict_types=1);

/**
 * Обрабатывает загруженный файл.
 *
 * @param array $file Массив $_FILES['fupload'].
 * @return string Сообщение о результате обработки.
 */
function processUpload(array $file): string
{
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return 'Ошибка загрузки файла. Код ошибки: ' . $file['error'];
    }

    $info = 'Имя файла: ' . htmlspecialchars($file['name'], ENT_QUOTES, 'UTF-8') . '<br>';
    $info .= 'Размер: ' . $file['size'] . ' байт<br>';
    $info .= 'Временный файл: ' . htmlspecialchars($file['tmp_name'], ENT_QUOTES, 'UTF-8') . '<br>';
    $info .= 'Тип: ' . htmlspecialchars($file['type'], ENT_QUOTES, 'UTF-8') . '<br>';
    $info .= 'Код ошибки: ' . $file['error'] . '<br>';

    // Проверка MIME-типа
    $mime = mime_content_type($file['tmp_name']);
    $info .= 'MIME-тип (mime_content_type): ' . htmlspecialchars($mime, ENT_QUOTES, 'UTF-8') . '<br>';

    if ($mime === 'image/jpeg') {
        $hash = hash_file('sha256', $file['tmp_name']);
        $uploadDir = __DIR__ . '/upload';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $destination = $uploadDir . '/' . $hash . '.jpg';
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            $info .= 'Файл успешно загружен в ' . htmlspecialchars($destination, ENT_QUOTES, 'UTF-8') . '<br>';
        } else {
            $info .= 'Ошибка при перемещении файла.<br>';
        }
    } else {
        $info .= 'Файл не является изображением JPEG, перемещение не выполнено.<br>';
    }

    return $info;
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['fupload'])) {
    $message = processUpload($_FILES['fupload']);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Загрузка файла на сервер</title>
</head>
<body>
<div>
    <?= $message ?>
</div>
<form enctype="multipart/form-data" action="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>" method="post">
    <p>
        <input type="hidden" name="MAX_FILE_SIZE" value="10485760">
        <input type="file" name="fupload"><br>
        <button type="submit">Загрузить</button>
    </p>
</form>
</body>
</html>
