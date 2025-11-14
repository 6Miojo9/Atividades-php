<html>
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
    	<link rel="stylesheet" href="../style.css">
		<title>exe 01 - inputs</title>
	</head>
	<body>
		<div class="container">
			<form action="exe02_mostra.php" method="get">
			<?php
				for ($i=0; $i <= 1; $i++) {
					for ($e=0; $e <= 3; $e++) { 
						echo "<label for='vetor [$i,$e]'>Vetor [$i,$e]: </label>";
						echo "<input type='number' name='vetor[$i][$e]'> <br/> <br/>";
					}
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