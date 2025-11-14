<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Variáveis</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="container">
        <h3>Variáveis</h3>
        <?php
            $var1 = 40;
            $var2 = 45;
            $var3 = "Aprendendo PHP!";
            echo $var1 . "<br>";
            echo $var2 . "<br>";
            echo $var3 . "<br>";
            $var2 = "Variáveis dinâmicas!";
            echo $var2;
        ?>
        <br><br>
        <a href="../index.php">
            <button type="button">Menu Principal</button>
        </a>
    </div>
</body>
</html>