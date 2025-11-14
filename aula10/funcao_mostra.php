<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../style.css">
        <title>Testando função</title> 
    </head>
    <body>
        <div class="container">
            <?php
                include "funcoes.php";
                echo "<h1>Testando funções </h1>";
                texto();
                mostraValor(5);
            ?>
            <br><br>
            <a href="../index.php"><button type="button">Menu Principal</button></a>
        </div>
    </body>
</html>