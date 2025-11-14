<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Operadores Relacionais</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="container">
        <h3>Operadores relacionais</h3>
        <?php
            $num1 = 5;
            $num2 = 3;
            $tipo = "s";
            $r = $tipo == "s" ? $num1 + $num2 : $num1 - $num2;
            echo "O resultado = $r";
        ?>
        <br><br>
        <a href="../index.php">
            <button type="button">Menu Principal</button>
        </a>
    </div>
</body>
</html>
