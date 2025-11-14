<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title>Tabuada</title>
</head>
<body>
    <div class="container">
        <form method="POST" action="tabuada_mostra.php">
            <h3>Selecione um número para fazer a tabuada:</h3>
            Número: <select name="numero">
                <?php
                    for ($i = 1; $i <= 10; $i++) {
                        echo "<option value=\"$i\">$i</option>";
                    }
                ?>
            </select>
            <input type="submit" value="Tabuada">
        </form>
        <br><br>
        <a href="../index.php"><button type="button">Menu Principal</button></a>
    </div>
</body>
</html>