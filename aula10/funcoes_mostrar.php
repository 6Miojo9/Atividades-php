<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../style.css">
        <title>Mostrar Medias</title>
    </head>
    <body>
        <div class="container">
            <?php
                include "funcoes_desa.php";
                echo "<h3>Mostar médias</h3>";

                MediaSemParSemRet(3, 4, 5, 6);
                echo MediaSemParComRet(7, 9, 10, 3);
                MediaComParSemRet([2, 3, 5, 10]);
                echo MediaComParComRet([10, 9, 5, 10]);
            ?>
            <br><br>
            <a href="../index.php"><button type="button">Menu Principal</button></a>
        </div>
    </body>
</html>