<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Valor</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="container">
        <?php
            $valor = $_GET["v"];
            $pi = intval($valor);
            echo "<h3>Recebendo dados do Formulário 1</h3>";
            echo "A parte inteira de $valor = $pi</br>";
        ?>
        <br>
        <a href="./form1.html"><button type="button">Voltar</button></a>
        <br><br>
        <a href="../index.php">
            <button type="button">Menu Principal</button>
        </a>
    </div>
</body>
</html>
