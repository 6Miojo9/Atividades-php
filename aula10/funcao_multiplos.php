<html>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title>Função com multiplos parametros</title>
    <body>
        <div class="container">
            <?php
                function soma(){
                    $v = func_get_args();
                    $t = func_num_args();
                    $s = 0;
                    for ($i=0; $i < $t; $i++) { 
                        $s = $s + $v[$i];
                    }
                    return $s;
                }

                echo "<h3>Soma da função com múltipos parâmetros</h3>";
                $r = soma(3, 5, 2, 8, 9, 4);
                echo "A soma = $r";
            ?>
            <br><br>
            <a href="../index.php"><button type="button">Menu Principal</button></a>
        </div>
    </body>
</html>