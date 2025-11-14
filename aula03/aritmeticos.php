<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Operadores Aritméticos</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="container">
        <h3>Operadores aritméticos</h3>
        <?php
            $n1 = 3;
            $n2 = 2;
            echo "A soma de $n1 + $n2 = " . ($n1 + $n2);
            echo "<br> A subtração de $n1 - $n2 = " . ($n1 - $n2);
            echo "<br> A multiplicação de $n1 * $n2 = " . ($n1 * $n2);
            echo "<br> A divisão de $n1 / $n2 = " . ($n1 / $n2);
            echo "<br> O módulo de $n1 % $n2 = " . ($n1 % $n2);
            $n3 = "10";
            echo "<br> A soma de $n1 + $n3 = " . ($n1 + $n3);
        ?>
        <br><br>
        <a href="../index.php">
            <button type="button">Menu Principal</button>
        </a>
    </div>
</body>
</html>
