<html>
    <head>
        <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../style.css">
        <title>Função que retorn parâmetro</title>
    </head>
    <body>
        <div class="container">
            <?php
                function valor($x){
                    $x = $x + 2;
                    echo "<p>O valor de x = $x</p>";
                }
                echo "<h3>Função de retorna parâmetro por valor</h3>";
                $a = 3;
                valor($a);
                echo "<p>O valor de a = $a</p>";
            ?>
            <br><br>
            <a href="../index.php"><button type="button">Menu Principal</button></a>
        </div>
    </body>
</html>