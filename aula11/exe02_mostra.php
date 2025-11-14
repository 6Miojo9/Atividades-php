<html>
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
    	<link rel="stylesheet" href="../style.css">
		<title>exe 02 - inputs</title>
	</head>
	<body>
		<div class="container">
			<pre>
				<?php
					for ($i=0; $i <= 1; $i++) {
						for ($e=0; $e <= 3; $e++) { 
							$vetor[$i][$e] = $_GET["vetor"][$i][$e];
						}
					}

					echo "<h3>Recebendo os dados e mostrando com echo</h3>";
					echo "Matriz [0] [0] = " . $vetor[0][0] . " <br/>";
					echo "Matriz [0] [1] = " . $vetor[0][1] . " <br/>";
					echo "Matriz [0] [2] = " . $vetor[0][2] . " <br/>";
					echo "Matriz [0] [3] = " . $vetor[0][3] . " <br/>";
					echo "Matriz [1] [0] = " . $vetor[1][0] . " <br/>";
					echo "Matriz [1] [1] = " . $vetor[1][1] . " <br/>";
					echo "Matriz [1] [2] = " . $vetor[1][2] . " <br/>";
					echo "Matriz [1] [3] = " . $vetor[1][3] . " <br/>";

					echo "<h3>Percorrendo um array com foreach</h3>";
					foreach ($vetor as $chaveA => $linha) {
						echo "--> Linha: $chaveA <br/>";
						foreach ($linha as $chaveB => $valor) {
							echo "Coluna $chaveB: $valor <br/>";
						}
						
					}

					echo "<h3>Mostrando com print_r</h3>";
					print_r($vetor);

					echo "<h3>Mostrando com var_dump</h3>";
					var_dump($vetor);
				?>
			</pre>
			<br><br>
			<a href="exe02.php"><button type="button">Voltar</button></a>
			<br><br>
			<a href="../index.php"><button type="button">Menu Principal</button></a>
		</div>
	</body>
</html>