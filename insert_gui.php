<?php
    include 'utilities.php';
    check2();
?>
<html>
	<body>
		<h2> Insert New Record </h2>
		<form action = "insert.php" method="post">
			Bullion: <input name="x" required/><br><br>
			Written: <input name="y" /><br><br>
			Hostile: <input name="z" /><br><br>
			<input type="submit" name = "insert"/>
		</form>
	</body>
</html>
