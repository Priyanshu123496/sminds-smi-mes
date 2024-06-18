<?php
// $host="localhost";
// $user="root";
// $password="adminadmin";
// $db = "lara_database";
 
// $con = mysqli_connect($host,$user,$password,$db);
 
// // Check connection
// if (mysqli_connect_errno())
//   {
//   echo "Failed to connect to MySQL: " . mysqli_connect_error();
//   }else{  //echo "Connect"; 
  
   
//    }

$host="localhost";
$user="root";
$password="larsminds@786";
$db = "lara_database";

$con = mysqli_connect($host,$user,$password,$db);

// Check connection
if (mysqli_connect_errno())
  {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
  }else{  //echo "Connect"; 


   }
 
?>