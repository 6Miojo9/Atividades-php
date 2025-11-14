<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../style.css">
        <title>Função com Retorno</title>
    </head>
    <body>
        <div class="container">
            <?php
                function soma($a, $b){
                    $s = $a + $b;
                    return $s;
                }

                echo "<h3>Função com retorno</h3>";
                $x = 20;
                $y = 30;
                $r = soma($x, $y);
                echo "A soma entre $x e $y = $r";
            ?>
            <br><br>
            <a href="../index.php"><button type="button">Menu Principal</button></a>
        </div>
    </body>
</html>