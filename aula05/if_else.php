<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>If e Else</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="container">
        <h3>Resultado</h3>
        <?php
            $i = $_GET["idade"];
            if ($i == null) {
                echo "Volte e digite a idade";
            } elseif ($i >= 18) {
                echo "Você tem $i anos <br>";
                echo "Com essa idade você pode tirar habilitação";
            } else {
                echo "Você tem $i anos <br>";
                echo "Com essa idade você não pode tirar habilitação";
            }
        ?>
        <br><br> 
        <a href="./if_else.html"><button type="button">Voltar</button></a>
        <br><br>
        <a href="../index.php">
            <button type="button">Menu Principal</button>
        </a>
    </div>
</body>
</html>
