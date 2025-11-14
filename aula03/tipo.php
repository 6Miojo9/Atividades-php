<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Tipo de Variáveis</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="container">
        <h3>Tipo da variável</h3>
        <?php
            $var1 = 10;
            $var2 = 35.86;
            $var3 = "PHP Hypertext Preprocessor";
            $var4 = false;
            $var5 = null;
            echo "var1 é do tipo: " . gettype($var1) . "<br>";
            echo "var2 é do tipo: " . gettype($var2) . "<br>";
            echo "var3 é do tipo: " . gettype($var3) . "<br>";
            echo "var4 é do tipo: " . gettype($var4) . "<br>";
            echo "var5 é do tipo: " . gettype($var5) . "<br>";
        ?>
        <br><br>
        <a href="../index.php">
            <button type="button">Menu Principal</button>
        </a>
    </div>
</body>
</html>
