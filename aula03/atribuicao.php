<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Operadores de Atribuição</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="container">
        <h3>Operadores de atribuição</h3>
        <?php
            $var1 = 2;
            $var1 += 10; echo "Após += 10: $var1 <br>";
            $var1 *= 10; echo "Após *= 10: $var1 <br>";
            $var1 /= 10; echo "Após /= 10: $var1 <br>";
            $var1 -= 10; echo "Após -= 10: $var1 <br>";
        ?>
        <br><br>
        <a href="../index.php">
            <button type="button">Menu Principal</button>
        </a>
    </div>
</body>
</html>