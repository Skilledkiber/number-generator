<!DOCTYPE html>
<html lang="uk">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
    <title>Генератор чисел</title>
</head>

<body>
      <h1 class="nazva">Генератор чисел</h1> <br>
        <div class="generator">
            <form action="index.php" method="post">
                <input type="number" name="number1" placeholder="Перше число" required> <br>
                <input type="number" name="number2" placeholder="Друге число" required> <br>
                <button type="submit" class="btn" name="btn"><span class="text">Згенерувати</span></button>
            </form>
        <?php
        if (isset($_POST['btn'])) {
            $n1 = $_POST['number1'];
            $n2 = $_POST['number2'];
            if ($n1 > $n2) {
                echo "<h3 class='result-error'>Перше число не може бути більшим за друге!</h3>";
            } else {
                $rand = rand($n1, $n2);
                echo "<h3 class='result'>Згенероване число: $rand</h3>";
            }
        }
        ?>
        </div>

</body>

</html>