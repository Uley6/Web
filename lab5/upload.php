<?php
declare(strict_types=1);

$message = '';
$uploadDir = __DIR__ . '/upload';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $file = $_FILES['file'] ?? $_FILES['userfile'] ?? $_FILES['myfile'] ?? null;

    if (!is_array($file)) {
        $message = 'Файл не выбран.';
    } elseif (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        $errors = [
            UPLOAD_ERR_INI_SIZE => 'Файл превышает максимальный размер, разрешённый сервером.',
            UPLOAD_ERR_FORM_SIZE => 'Файл превышает допустимый размер.',
            UPLOAD_ERR_PARTIAL => 'Файл загружен частично.',
            UPLOAD_ERR_NO_FILE => 'Файл не выбран.',
            UPLOAD_ERR_NO_TMP_DIR => 'Отсутствует временная папка.',
            UPLOAD_ERR_CANT_WRITE => 'Не удалось записать файл на диск.',
            UPLOAD_ERR_EXTENSION => 'Загрузка файла остановлена расширением PHP.',
        ];
        $code = (int) $file['error'];
        $message = $errors[$code] ?? 'Ошибка загрузки файла.';
    } elseif ((int) ($file['size'] ?? 0) > 5 * 1024 * 1024) {
        $message = 'Размер файла не должен превышать 5 МБ.';
    } elseif (!is_uploaded_file((string) ($file['tmp_name'] ?? ''))) {
        $message = 'Некорректный временный файл.';
    } else {
        $tmpName = (string) $file['tmp_name'];
        $originalName = basename((string) ($file['name'] ?? ''));

        $allowedMime = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
        ];
        $allowedImageTypes = [
            IMAGETYPE_JPEG => 'jpg',
            IMAGETYPE_PNG => 'png',
            IMAGETYPE_GIF => 'gif',
            IMAGETYPE_WEBP => 'webp',
        ];

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = $finfo !== false ? (string) finfo_file($finfo, $tmpName) : '';
        if ($finfo !== false) {
            finfo_close($finfo);
        }

        $imageInfo = @getimagesize($tmpName);
        $imageType = is_array($imageInfo) ? (int) ($imageInfo[2] ?? 0) : 0;

        if (!isset($allowedMime[$mime]) || !isset($allowedImageTypes[$imageType])) {
            $message = 'Можно загружать только изображения (jpg, jpeg, png, gif, webp).';
        } else {
            $extension = $allowedImageTypes[$imageType];
            $baseName = pathinfo($originalName, PATHINFO_FILENAME);
            $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', $baseName);
            if ($safeName === null || $safeName === '' || $safeName === '.' || $safeName === '..') {
                $safeName = 'image';
            }
            $fileName = $safeName . '.' . $extension;
            $destination = $uploadDir . '/' . $fileName;

            if (file_exists($destination)) {
                $fileName = $safeName . '_' . date('YmdHis') . '.' . $extension;
                $destination = $uploadDir . '/' . $fileName;
            }

            if (move_uploaded_file($tmpName, $destination)) {
                $encodedName = rawurlencode($fileName);
                $message = 'Файл успешно загружен: <a href="upload/' . $encodedName . '">'
                    . htmlspecialchars($fileName, ENT_QUOTES, 'UTF-8') . '</a>';
            } else {
                $message = 'Не удалось переместить загруженный файл.';
            }
        }
    }
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Загрузка файла на сервер</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>

<h1>Загрузка файла на сервер</h1>

<?php if ($message !== ''): ?>
    <p><?= $message ?></p>
<?php endif; ?>

<form action="upload.php" method="post" enctype="multipart/form-data">
    <label for="file">Выберите файл:</label><br>
    <input type="file" name="file" id="file" accept="image/*" required><br>
    <br>
    <input type="submit" value="Загрузить">
</form>


</body>
</html>
