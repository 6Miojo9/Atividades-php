<html>
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
    	<link rel="stylesheet" href="../style.css">
		<title>exe 01 - inputs</title>
	</head>
	<body>
		<div class="container">
			<pre>
				<?php
					for ($i=0; $i <= 4; $i++) { 
						$vetor[] = $_GET["vetor"][$i];
					}
					echo "<h3>Recebendo os dados e mostrando com echo</h3>";
					echo "$vetor[0] <br/>";
					echo "$vetor[1] <br/>";
					echo "$vetor[2] <br/>";
					echo "$vetor[3] <br/>";
					echo "$vetor[4] <br/>";

					echo "<h3>Percorrendo um array com foreach</h3>";
					foreach ($vetor as $chave => $valor) {
						echo "Coluna $chave: $valor <br/>";
					}
					echo "<h3>Mostrando com print_r</h3>";
					print_r($vetor);

					echo "<h3>Mostrando com var_dump</h3>";
					var_dump($vetor);
				?>
			</pre>
			<br><br>
        	<a href="exe01.php"><button type="button">Voltar</button></a>
        	<br><br>
        	<a href="../index.php"><button type="button">Menu Principal</button></a>
		</div>
	</body>
</html>