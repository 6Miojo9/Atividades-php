<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title>Contagem de 1 a 10</title>
</head>
<body>
    <div class="container">
        <?php
            echo "<h3>Contagem de 1 a 10</h3>";
            $contador = 1;
            do {
                echo $contador . "<br>";
                $contador++;
            } while ($contador <= 10);
        ?>
        <br><br>
        <a href="../index.php"><button type="button">Menu Principal</button></a>
    </div>
</body>
</html>