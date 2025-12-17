<?php
    include 'utilities.php';
    check2();
    if(isset($_POST["update"]))
    {
        $x = $_POST["x"];//the value of the primary-key field
	    $y = $_POST["y"];
	    $z = $_POST["z"];
	    
	    $con = dbconnect();
	    
        $sql1 = "select * from Project where Written = '$x'";
	    $res = $con->query($sql1);
	    if($res -> num_rows==0)
	    {       die("Written does NOT exist");}
	    
       	$sql2 = "Update Project Set Bullion ='$y',Hostile = '$z'  Where Written ='$x'";

        if ($con->query($sql2) == TRUE)
    	{  echo "Record updated successfully"; }
    	else
	    {   echo "Error Updating file"; }
	    $con->close();
     }    
?>
