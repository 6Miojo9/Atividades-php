<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>GET</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="container">
        <h3>Personalizando os valores inseridos</h3>
        <?php
            $n1 = $_GET["a"];
            $n2 = $_GET["b"];
            echo "A soma = " . ($n1 + $n2);
        ?>
        <p>Exemplo de uso: <code>?a=10&b=20</code></p>
        <br><br>
        <a href="../index.php">
            <button type="button">Menu Principal</button>
        </a>
    </div>
</body>
</html>
