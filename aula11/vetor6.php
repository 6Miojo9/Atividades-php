<html>
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
    	<link rel="stylesheet" href="../style.css">
		<title>Vetor 06</title>
	</head>
	<body>
		<div class="container">
			<pre>
				<?php
					$clientes[0]['nome'] = 'José da Silva';
					$clientes[0]['sexo'] = 'Masculino';
					$clientes[0]['cidade'] = 'Jales/SP';

					$clientes[1]['nome'] = 'Maria Souza';
					$clientes[1]['sexo'] = 'Feminino';
					$clientes[1]['cidade'] = 'Urânia/SP';

					echo "<h3>Mostrando com print_r</h3>";
					print_r($clientes);
					echo "<h3>Percorrendo um array com foreach mostrando suas chaves</h3>";
					foreach ($clientes as $chaveA => $linha) {
						echo "--> Linha: $chaveA <br/>";
						foreach ($linha as $chaveB => $coluna) {
							echo "--> Coluna: $chaveB: $coluna | ";
						}
						echo "<br/>";
					}
				?>
			</pre>
			<br><br>
        	<a href="../index.php"><button type="button">Menu Principal</button></a>
		</div>
	</body>
</html>