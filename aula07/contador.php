<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title>Contador</title>
</head>
<body>
    <div class="container">
        <h3>Contador</h3>
        <form method="get" action="contador_mostra.php">
            Número inicial: <input type="number" name="inicial"> <br> <br>
            Número final: <input type="number" name="final"><br><br>
            Incremento/Decremento: <select name="contador">
            <?php
                $i = 1;
                while ($i <= 5) {
                    echo "<option value=\"$i\">$i</option>";
                    $i++;
                }
            ?>
            </select><br><br>
            <input type="submit" value="Enviar">
        </form>
        <br><br>
        <a href="../index.php"><button type="button">Menu Principal</button></a>
    </div>
</body>
</html>