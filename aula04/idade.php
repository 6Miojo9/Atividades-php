<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Idade</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="container">
        <?php
            $nome = $_GET["nome"];
            $ano = $_GET["ano"];
            $sexo = $_GET["sexo"];
            $idade = date("Y") - $ano;
            echo "<h3>Recebendo dados do Formulário 2</h3>";
            echo "$nome é do sexo $sexo e tem $idade anos </br>";
        ?>
        <br>
        <a href="./form2.html"> <button type="button">Voltar</button></a>
        <br><br>
        <a href="../index.php">
            <button type="button">Menu Principal</button>
        </a>
    </div>
</body>
</html>
