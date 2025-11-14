<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title>Mostrar</title>
</head>
<body>
    <div class="container">
        <?php
            $numero = intval($_POST['numero']);
            echo "<h3>Tabuada do $numero</h3>";
            $i = 1;
            do {
                $resultado = $numero * $i;
                echo "$numero x $i = $resultado<br>";
                $i++;
            } while ($i <= 10);
        ?>
        <br>
        <a href="tabuada.php"><button type="button">Voltar</button></a>
        <br><br>
        <a href="../index.php"><button type="button">Menu Principal</button></a>
    </div>
</body>
</html>