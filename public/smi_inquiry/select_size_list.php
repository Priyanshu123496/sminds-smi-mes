<?php
$servername = "localhost";
$username = "root";
$password = "larsminds@786";
$dbname = "lara_database";

$json="[";
$tem= new \stdClass();
try {
        $conn_php = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn_php->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
catch(PDOException $e)
    {
        die("OOPs something went wrong");
    }

//$sql1 = "SELECT size_mm FROM size_lists";
//$sql2 = "SELECT size_th FROM size_lists";

//nagashree: 100522 - choose size_type to display strip sizes
$sql1 = "SELECT size_mm FROM size_lists";
$sql2 = "SELECT size_th FROM size_lists";

$sth = $conn_php->prepare($sql1);
$sth->execute();
$result = $sth->fetchAll();
foreach( $result as $row ) 
{

                $tem->size= $row['size_mm'];
                //$tem = $row;
                $json .= json_encode($tem);
                $json .= ",";
}
$sth = $conn_php->prepare($sql2);
$sth->execute();
$result = $sth->fetchAll();
foreach( $result as $row ) 
{

        $tem->size= $row['size_th'];
                //$tem = $row;

                $json .= json_encode($tem);
                $json .= ",";
}
$json = rtrim($json,",");
$json .= "]";
echo $json;
//print(json_encode(array('customer_list' => $array)));

?>
