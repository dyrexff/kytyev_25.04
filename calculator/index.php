<?php
$result = "";
$error = "";

$num1 = "";
$num2 = "";
$operation = "+";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $num1 = trim($_POST["num1"] ?? "");
    $num2 = trim($_POST["num2"] ?? "");
    $operation = $_POST["operation"] ?? "+";

    if ($num1 === "" || $num2 === "") {
        $error = "Ошибка: заполните оба поля.";
    } elseif (!is_numeric($num1) || !is_numeric($num2)) {
        $error = "Ошибка: необходимо ввести только числа.";
    } else {
        $a = (float)$num1;
        $b = (float)$num2;

        switch ($operation) {
            case "+":
                $result = $a + $b;
                break;

            case "-":
                $result = $a - $b;
                break;

            case "*":
                $result = $a * $b;
                break;

            case "/":
                if ($b == 0) {
                    $error = "Ошибка: деление на 0 невозможно.";
                } else {
                    $result = $a / $b;
                }
                break;

            case "%":
                if ($b == 0) {
                    $error = "Ошибка: остаток от деления на 0 найти невозможно.";
                } else {
                    $result = (int)$a % (int)$b;
                }
                break;

            case "^":
                $result = pow($a, $b);
                break;

            default:
                $error = "Ошибка: неизвестная операция.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Мини-калькулятор</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #dbeafe, #eff6ff);
            color: #222;
        }

        .container {
            max-width: 500px;
            margin: 60px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 18px;
            border: 2px solid #d7e2f0;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #1f3c88;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            margin-bottom: 18px;
            border: 1px solid #b7c7dc;
            border-radius: 10px;
            font-size: 16px;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #1f7ae0;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #1f7ae0;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #155bb0;
        }

        .result {
            margin-top: 20px;
            padding: 15px;
            border-radius: 10px;
            background: #e8f5e9;
            color: #1b5e20;
            font-size: 18px;
            font-weight: bold;
            text-align: center;
        }

        .error {
            margin-top: 20px;
            padding: 15px;
            border-radius: 10px;
            background: #fdecea;
            color: #b71c1c;
            font-size: 17px;
            font-weight: bold;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Мини-калькулятор</h1>

    <form method="POST">
        <label for="num1">Первое число:</label>
        <input type="text" id="num1" name="num1" value="<?= htmlspecialchars($num1) ?>">

        <label for="operation">Операция:</label>
        <select id="operation" name="operation">
            <option value="+" <?= $operation === "+" ? "selected" : "" ?>>+</option>
            <option value="-" <?= $operation === "-" ? "selected" : "" ?>>-</option>
            <option value="*" <?= $operation === "*" ? "selected" : "" ?>>*</option>
            <option value="/" <?= $operation === "/" ? "selected" : "" ?>>/</option>
            <option value="%" <?= $operation === "%" ? "selected" : "" ?>>%</option>
            <option value="^" <?= $operation === "^" ? "selected" : "" ?>>^</option>
        </select>

        <label for="num2">Второе число:</label>
        <input type="text" id="num2" name="num2" value="<?= htmlspecialchars($num2) ?>">

        <button type="submit">Вычислить</button>
    </form>

    <?php if ($error !== ""): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($result !== "" && $error === ""): ?>
        <div class="result">
            Результат: <?= htmlspecialchars($num1) ?> <?= htmlspecialchars($operation) ?> <?= htmlspecialchars($num2) ?> = <?= htmlspecialchars($result) ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>