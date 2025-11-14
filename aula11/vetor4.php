<html>
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
    	<link rel="stylesheet" href="../style.css">
		<title>Vetor 04</title>
	</head>
	<body>
		<div class="container">
			<pre>
				<?php
					$cliente['razaosocial'] = "Jose da Silva - ME";
					$cliente['nomefantasia'] = "JS Soluções e Sistemas";
					$cliente['cidade'] = "Dire Jales";
					echo "<h3>Mostrando com print_r</h3>";
					print_r($cliente);
					echo "<h3>Mostrando com var_dump</h3>";
					var_dump($cliente);
					echo "<h3>Percorrendo um array com foreach</h3>";
					foreach ($cliente as $chave => $valor) {
						echo "$chave: $valor <br/>";
					}
				?>
			</pre>
			<br><br>
        	<a href="../index.php"><button type="button">Menu Principal</button></a>
		</div>
	</body>
</html>