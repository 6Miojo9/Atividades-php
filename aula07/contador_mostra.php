<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title>Resultado da contagem</title>
</head>
<body>
    <div class="container">
        <h3>Resultado da contagem</h3>
        <?php
            $inicial = $_GET['inicial'];
            $final = $_GET['final'];
            $contador = $_GET['contador'];

            if ($inicial == null || $final == null || $contador == null) {
                echo "<p>Por favor, preencha todos os campos.</p>";
            } else if ($inicial < $final) {
                for ($i = $inicial; $i <= $final; $i += $contador) {
                    echo "<p>Contando: $i</p>";
                }
            } else {
                for ($i = $inicial; $i >= $final; $i -= $contador) {
                    echo "<p>Contando: $i</p>";
                }
            }
        ?>
        <a href="contador.php"><button type="button">Voltar</button></a>
        <br><br>
        <a href="../index.php"><button type="button">Menu Principal</button></a>
    </div>
</body>
</html>