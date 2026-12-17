<!-- Область основного контента -->
<?php
$num1 = '';
$num2 = '';
$operator = '+';
$result = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $num1 = trim($_POST['num1'] ?? '');
    $num2 = trim($_POST['num2'] ?? '');
    $operator = trim(strip_tags($_POST['operator'] ?? '+'));

    if (is_numeric($num1) && is_numeric($num2)) {
        $n1 = (float)$num1;
        $n2 = (float)$num2;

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
                    $result = 'Деление на ноль запрещено!';
                } else {
                    $result = "$n1 / $n2 = " . ($n1 / $n2);
                }
                break;
            default:
                $result = 'Неизвестный оператор! Используйте +, -, * или /';
        }
    } else {
        $result = 'Введите числа!';
    }
}

if ($result !== '') {
    echo "<h3>Результат: $result</h3>";
}
?>

<form action="<?=htmlspecialchars($_SERVER['REQUEST_URI'])?>" method="POST">
  <label>Число 1:</label>
  <br>
  <input name='num1' type='number' step='any' required value="<?=htmlspecialchars($num1)?>">
  <br>
  <label>Оператор: </label>
  <br>
  <select name='operator'>
    <option value='+' <?=$operator === '+' ? 'selected' : ''?>>+</option>
    <option value='-' <?=$operator === '-' ? 'selected' : ''?>>-</option>
    <option value='*' <?=$operator === '*' ? 'selected' : ''?>>*</option>
    <option value='/' <?=$operator === '/' ? 'selected' : ''?>>/</option>
  </select>
  <br>
  <label>Число 2:</label>
  <br>
  <input name='num2' type='number' step='any' required value="<?=htmlspecialchars($num2)?>">
  <br>
  <br>
  <input type='submit' value='Считать'>
</form>
<!-- Область основного контента -->
