<html>
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
    	<link rel="stylesheet" href="../style.css">
		<title>Vetor 02</title>
	</head>
	<body>
		<div class="container">
			<pre>
				<?php
					$bandas[] = "Queen";
					$bandas[] = "Scorpions";
					$bandas[] = "Dire Straits";
					$bandas[] = "U2";
					echo "<h3>Mostrando com print_r</h3>";
					print_r($bandas);
					echo "<h3>Mostrando com var_dump</h3>";
					var_dump($bandas);
					echo "<h3>Percorrendo um array com for</h3>";
					for ($i = 0; $i <= count($bandas) - 1; $i++){
						echo "$bandas[$i] <br/>";
					}
					echo "<h3>Percorrendo um array com foreach</h3>";
					foreach ($bandas as $valor) {
						echo "$valor <br/>";
					}
				?>
			</pre>
			<br><br>
        	<a href="../index.php"><button type="button">Menu Principal</button></a>
		</div>
	</body>
</html>