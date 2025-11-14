<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Operadores Lógicos</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="container">
        <h3>Operadores lógicos</h3>
        <?php
            $ano = 2000;
            $idade = 2018 - $ano;
            echo "Quem nasceu em $ano tem idade de $idade anos.";
            $tipo = ($idade >= 18 && $idade < 65) ? "é obrigatório" : "não é obrigatório";
            echo "<br>Seu voto $tipo";
        ?>
        <br><br>
        <a href="../index.php">
            <button type="button">Menu Principal</button>
        </a>
    </div>
</body>
</html>
