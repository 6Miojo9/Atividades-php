<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../style.css">
        <title>Função com parametro</title>
    </head>
    <body>
        <div class="container">
            <?php
                function soma($a, $b){
                    $s = $a + $b;
                    echo "<p>A soma = $s</p>";
                }
                soma(3, 4);
                soma(8,2);
                $x = 9;
                $y = 15;
                soma($x, $y);
            ?>
            <br><br>
            <a href="../index.php"><button type="button">Menu Principal</button></a>
        </div>
    </body>
</html>