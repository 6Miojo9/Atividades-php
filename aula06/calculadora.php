<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Calcular</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="container">
        <h3>Resultado:</h3>
        <?php
            $a = $_GET["a"];
            $b = $_GET["b"];
            @$op = $_GET["oper"];
            if ($a == null || $b == null || empty($op)) {
                echo "Falta alguma informação no formulário <br>";
            } else {
                switch ($op) {
                    case "+":
                        echo "Resultado: $a + $b = " . ($a + $b);
                        break;
                    case "-":
                        echo "Resultado: $a - $b = " . ($a - $b);
                        break;
                    case "x":
                        echo "Resultado: $a x $b = " . ($a * $b);
                        break;
                    case "/":
                        echo "Resultado: $a / $b = " . ($a / $b);
                        break;
                    default:
                        echo "Operação inválida";
                }
            }
        ?>
        <br><br>
        <a href="./calculadora.html"><button type="button">Voltar</button></a>
        <br><br>
        <a href="../index.php"><button type="button">Menu Principal</button></a>
    </div>
</body>
</html>
