<?php

// $servername = "localhost";
// 	$username = "root";
// 	$password = "adminadmin";
// 	$dbname = "lara_database";
// 	$conn = new mysqli($servername, $username, $password, $dbname);
// // Check connection
// 	if ($conn->connect_error)
// 	{
// 		die("Connection not established");
// 	}


// $sql = "SELECT party_name FROM sundry_debtors";
// //echo $sql;
// $result = $conn->query($sql);


// if ($result->num_rows > 0)
// 					{
// 						while($row[] = $result->fetch_assoc())
// 						{
// 							$tem = $row;

//  							$json = json_encode($tem);
// 						}
// 					}
// echo $json;
// //print(json_encode(array('customer_list' => $array)));

// mysqli_close($conn);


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


?>
