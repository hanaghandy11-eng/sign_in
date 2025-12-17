<?php
    include 'utilities.php';
    check1();
    
    $con = dbconnect();     	
    $sql = "Select * from Project";     	
    $res = $con -> query($sql);
    if($res -> num_rows > 0)
    {
            echo "<table border='1'>";
            echo "<th>Bullion</th><th>Written</th><th>Hostile</th>";
            while($row = $res->fetch_assoc())
            {
                    $x = $row["x"];
                    $y = $row["y"];
                    $z = $row["z"];
                    echo "<tr><td>$x</td><td>$y</td><td>$z</td></tr>";
            }
            echo "</table>";
    }
    else
    {
        echo "No data found";
    }
    $con -> close();     
?>
