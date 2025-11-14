<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../style.css">
        <title>Função sem parametro</title>
    </head>
    <body>
        <div class="container">
            <?php
                function bemVindo() {
                    echo "<p align='center'> Olá, seja bem vindo! </p>";
                }

                echo "<h3>Invocando a função bemVindo() </h3>";
                bemVindo();

                echo "<h3>Função bemVindo() dentro do laço For </h3>";

                for ($i=1; $i < 5; $i++) { 
                    bemVindo();
                }
            ?>
            <br><br>
            <a href="../index.php"><button type="button">Menu Principal</button></a>
        </div>
    </body>
</html>