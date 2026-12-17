<?php
declare(strict_types=1);

/*
ЗАДАНИЕ 3
- Выполните задание 2 используя управляющую конструкцию match. Результат сохраните в файле match.php.
- Выведите форму с календарём, где можно выбрать любой день.
- Рабочие дни: понедельник, вторник, среда, четверг, пятница.
- Нерабочие: суббота, воскресенье.
- Праздничные дни не считаются нерабочими, если это будний день.
*/

$selectedDate = '';
$result = '';

if (isset($_POST['date'])) {
    $dateInput = (string) $_POST['date'];
    $date = DateTime::createFromFormat('Y-m-d', $dateInput);

    if ($date !== false) {
        $selectedDate = $date->format('d.m.Y'); // красиво показываем дату (день.месяц.год)
        $day = (int) $date->format('N'); // 1=понедельник … 7=воскресенье

        $result = match ($day) {
            1, 2, 3, 4, 5 => 'Это рабочий день',
            6, 7 => 'Это выходной день',
            default => 'Неизвестный день',
        };
    } else {
        $result = 'Выберите корректную дату';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Конструкция match</title>
	<style>
		body {
			background-color: #fff0f5;
			font-family: Arial, sans-serif;
		}
		form {
			margin: 20px 0;
		}
		label {
			display: block;
			margin-bottom: 8px;
			font-weight: bold;
		}
		input[type="date"] {
			padding: 6px;
			border: 1px solid #ccc;
			border-radius: 4px;
		}
		button {
			padding: 8px 16px;
			background: #ff69b4;
			color: white;
			border: none;
			border-radius: 4px;
			cursor: pointer;
		}
		button:hover {
			background: #db2b8e;
		}
		.output {
			margin-top: 20px;
			padding: 12px;
			background: white;
			border: 1px solid #ddd;
			border-radius: 6px;
			max-width: 300px;
		}
		.date-display {
			font-size: 1.1em;
			color: #555;
			margin-bottom: 10px;
		}
		.result-display {
			font-weight: bold;
			color: #333;
		}
	</style>
</head>
<body>
	<h1>Конструкция match</h1>

	<form method="post">
		<label for="date">Выберите дату:</label>
		<input type="date" id="date" name="date" required>
		<button type="submit">Проверить</button>
	</form>

	<?php if ($selectedDate !== ''): ?>
		<div class="output">
			<div class="date-display">Вы выбрали дату: <?= htmlspecialchars($selectedDate) ?></div>
			<div class="result-display"><?= htmlspecialchars($result) ?></div>
		</div>
	<?php endif; ?>
</body>
</html>
