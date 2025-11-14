<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title>Verificar Número Primo</title>
</head>
<body>
    <div class="container">
        <a href=""></a>
        <?php
            $num = $_GET["numero"];
            $cont = 0;
            echo "<h3>Analisando o número " . $num . "<h3>";
            echo "Valores multiplos: ";

            for ($i = 2; $i < $num; $i++) {
                if ($num % $i == 0) {
                    echo $i . " ";
                    $cont++;
                }
            }
            echo "<br>";
            echo "Total de múltiplos: ". $cont . "<br>";
            echo "Resultado: ";
            if ($cont = 0) {
                echo $num . " é PRIMO!";
            } else {
                echo $num . " não é PRIMO!";
            }
        ?>
        <br><br>
        <a href="primo.html"><button type="button">Voltar</button></a>
        <br><br>
        <a href="../index.php"><button type="button">Menu Principal</button></a>
    </div>
</body>
</html>