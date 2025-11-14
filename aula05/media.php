<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Média</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="container">
        <h3>Relatório da média do aluno</h3>
        <?php
            $nome = $_GET["nome"];
            $n1 = $_GET["nota1"];
            $n2 = $_GET["nota2"];
            $n3 = $_GET["nota3"];
            $n4 = $_GET["nota4"];

            if ($nome != "" && $n1 != "" && $n2 != "" && $n3 != "" && $n4 != "") {
                $media = ($n1 + $n2 + $n3 + $n4) / 4;
                echo "O aluno $nome obteve a média = $media <br>";
                if ($media >= 6) {
                    echo "$nome está aprovado";
                } else {
                    echo "$nome está reprovado";
                }
            } else {
                echo "Existem campos vazios";
            }
        ?>
        <br><br> 
        <a href="./media.html"><button type="button">Voltar</button></a>
        <br><br>
        <a href="../index.php">
            <button type="button">Menu Principal</button>
        </a>
    </div>
</body>
</html>
