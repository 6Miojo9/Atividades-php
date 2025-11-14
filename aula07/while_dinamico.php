<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title>While Dinâmico</title>
</head>
<body>
    <div class="container">
        <h3>While Dinâmico</h3>
        <form method="get" action="while_dinamico_mostra.php">
            <?php
                $c = 1;
                while ($c <= 5) {
                    echo "<p>$c º valor: <input type='number' name='v$c'/></p>";
                    $c++;
                }
            ?>
            <input type="submit" value="Enviar"/>
        </form>
        <br><br>
        <a href="../index.php"><button type="button">Menu Principal</button></a>
    </div>
</body>
</html>