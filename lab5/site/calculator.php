<?php
$result = null;
$num1 = '';
$num2 = '';
$operator = '+';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Фильтруем полученные значения
    $num1 = trim(strip_tags($_POST['num1'] ?? ''));
    $num2 = trim(strip_tags($_POST['num2'] ?? ''));
    $operator = trim(strip_tags($_POST['operator'] ?? '+'));

    // Проверяем, что введены именно числа
    if (is_numeric($num1) && is_numeric($num2)) {
        $n1 = (float) $num1;
        $n2 = (float) $num2;

        switch ($operator) {
            case '+':
                $result = "$n1 + $n2 = " . ($n1 + $n2);
                break;
            case '-':
                $result = "$n1 - $n2 = " . ($n1 - $n2);
                break;
            case '*':
                $result = "$n1 * $n2 = " . ($n1 * $n2);
                break;
            case '/':
                if ($n2 == 0) {
                    $result = 'Ошибка: на ноль делить нельзя!';
                } else {
                    $result = "$n1 / $n2 = " . ($n1 / $n2);
                }
                break;
            default:
                $result = 'Неизвестный оператор';
        }
    } else {
        $result = 'Ошибка: введите корректные числовые значения!';
    }
}
?>

<?php if ($result !== null): ?>
    <p><strong>Результат: <?= htmlspecialchars($result, ENT_QUOTES, 'UTF-8') ?></strong></p>
<?php endif; ?>

<form action="<?= htmlspecialchars($_SERVER['REQUEST_URI'], ENT_QUOTES, 'UTF-8') ?>" method="post">
    <p>
        <label for="num1">Число 1</label><br>
        <input type="number" step="any" name="num1" id="num1" value="<?= htmlspecialchars($num1, ENT_QUOTES, 'UTF-8') ?>" required>
    </p>

    <p>
        <label for="operator">Оператор</label><br>
        <select name="operator" id="operator">
            <option value="+" <?= $operator === '+' ? 'selected' : '' ?>>+</option>
            <option value="-" <?= $operator === '-' ? 'selected' : '' ?>>-</option>
            <option value="*" <?= $operator === '*' ? 'selected' : '' ?>>*</option>
            <option value="/" <?= $operator === '/' ? 'selected' : '' ?>>/</option>
        </select>
    </p>

    <p>
        <label for="num2">Число 2</label><br>
        <input type="number" step="any" name="num2" id="num2" value="<?= htmlspecialchars($num2, ENT_QUOTES, 'UTF-8') ?>" required>
    </p>

    <button type="submit">Считать!</button>
</form>
