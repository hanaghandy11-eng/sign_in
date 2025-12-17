<?php
    include 'utilities.php';
    check2();
?>
<html>
	<body>
		<h2> Update an existing record </h2>
		<form action = "update.php" method="post">
			Enter Written: <input name="x" required/> <br><br>
			Enter new value for Bullion: <input name="y"/>   <br><br>
            Enter new value for Hostile: <input name="z"/><br><br>
			<input type="submit" value = 'update' name = "update"/>
		</form>
	</body>
</html>
