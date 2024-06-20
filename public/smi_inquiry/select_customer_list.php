<?php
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
[root@ip-172-31-30-74 smi_inquiry]# cat select_customer_list.php
<?php

$servername = "localhost";
        $username = "root";
        $password = "larsminds@786";
        $dbname = "lara_database";
        $conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
        if ($conn->connect_error)
        {
                die("Connection not established");
        }


$sql = "SELECT party_name FROM sundry_debtors";
//echo $sql;
$result = $conn->query($sql);


if ($result->num_rows > 0)
                                        {
                                                while($row[] = $result->fetch_assoc())
                                                {
                                                        $tem = $row;

                                                        $json = json_encode($tem);
                                                }
                                        }
echo $json;
//print(json_encode(array('customer_list' => $array)));

mysqli_close($conn);
?>
