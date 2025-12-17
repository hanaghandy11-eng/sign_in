<?php
    function dbconnect()
    {
              $con = new mysqli("sql303.infinityfree.com
", "if0_40702898","JktfizrCoOCM","f0_40702898_db");
              if($con -> connect_error)
              {
                  	die("Connection failed ".$con -> connect_error);
              }
              return $con;
    }
     
    function check1()
	{
	     session_start();
             $name = $_SESSION['username'];
             if($name=="")
             {
                 header("Location:index.php");
                 exit;
             }
	}
	function check2()
	{
	     session_start();
             $name = $_SESSION['username'];
             $type = $_SESSION['usertype'];
             if(($name=="") || ($type!=2))
             {
                 header("Location:index.php");
                 exit;
             }
	}
?>