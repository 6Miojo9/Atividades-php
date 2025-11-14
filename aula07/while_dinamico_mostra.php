<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title>Mostrando os valores</title>
</head>
<body>
    <div class="container">
        <h3>Mostrando os valores</h3>
        <?php
            $i = 1;
            while ($i <= 5) {
                $valor = $_GET["v" . $i];
                if ($valor == null) {
                    echo "<p>Falta digitar o $i º valor</p>";
                } else {
                    echo "<p>$i º valor: $valor</p>";
                }
                $i++;
            }
        ?>
        <br>
        <a href="while_dinamico.php"><button type="button">Voltar</button></a>
        <br><br>
        <a href="../index.php"><button type="button">Menu Principal</button></a>
    </div>
</body>
</html>