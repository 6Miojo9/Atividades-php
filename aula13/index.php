<!DOCTYPE html>
<html lang="pt-br">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
	<title>POO</title>
</head>
<body>
	<div class="container">
		<pre>
			<?php
				require_once 'Veiculo.php';

				$carro = new Veiculo;
				$carro->nome = "Gol";
				$carro->cor = "branco";
				$carro->ano = 2015;
				$carro->botao = true;

				echo "<h3>Mostrar o objeto carro com var_dump</h3>";
				var_dump($carro);

				echo "<h3>Mostrar o objeto carro com print_r</h3>";
				print_r($carro);

				echo "<h3>Mostrando os método</h3>";
				$carro->acelerar();
				$carro->desligar();
				$carro->acelerar();
				$carro->ligar();
				$carro->acelerar();
			?>
		</pre>
		<br><br>
        <a href="../index.php"><button type="button">Menu Principal</button></a>
	</div>
</body>
</html>