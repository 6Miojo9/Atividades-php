<html>
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
    	<link rel="stylesheet" href="../style.css">
		<title>exe 01 - inputs</title>
	</head>
	<body>
		<div class="container">
			<form action="exe01_mostra.php" method="get">
			<?php
				for ($i=0; $i <= 4; $i++) { 
					echo "<label for='vetor [$i]'>Vetor [$i]: </label>";
					echo "<input type='number' name='vetor[$i]'> <br/>";
				}
			?>
			<br>
			<input type="submit">
			</form>
			<br><br>
        	<a href="../index.php"><button type="button">Menu Principal</button></a>
		</div>
	</body>
</html>