<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Confirmação de pagamento</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="container">
        <h3>Confirmação de pagamento</h3>
        <?php
            $n = $_GET["num"];
            @$op = $_GET["oper"];
            if ($n == null || empty($op)) {
                echo "Falta alguma informação no formulário <br>";
            } else {
                echo "O valor total da compra = $n <br><br>";
                switch ($op) {
                    case 1:
                        $r = $n - ($n * 0.1);
                        echo "O valor total com pagamento à vista e desconto de 10% = $r";
                        break;
                    case 2:
                        $r = $n + ($n * 0.05);
                        echo "O valor total com pagamento em 30 dias e juros de 5% = $r";
                        break;
                    case 3:
                        $r = $n + ($n * 0.1);
                        echo "O valor total com pagamento em 60 dias e juros de 10% = $r";
                        break;
                    default:
                        echo "Não foi selecionada uma forma de pagamento";
                }
            }
        ?>
        <br><br>
        <a href="./switch.html"><button type="button">Voltar</button></a>
        <br><br>
        <a href="../index.php"><button type="button">Menu Principal</button></a>
    </div>
</body>
</html>
