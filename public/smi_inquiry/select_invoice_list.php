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

        $yesterdayDate = date("Y-m-d", strtotime("-7 day"));
        $sql = "SELECT `inv_no`,`date`,`party_name`,`transport`, `booking`, `total_bundle`, `final_qty` FROM `invoice_det` WHERE `lr` = '0' AND `date` > '".$yesterdayDate."'";
        //echo $sql;
        $r = $conn->query($sql);


        $result = array();

        while($row = mysqli_fetch_array($r)){
                array_push($result,array(
                        'inv_no'=>$row['inv_no'],
                        'date'=>$row['date'],
                        'party_name'=>$row['party_name'],
                        'transport'=>$row['transport'],
                        'booking'=>$row['booking'],
                        'total_bundle'=>$row['total_bundle'],
                        'final_qty'=>$row['final_qty'],
                ));




        }

        echo json_encode(array('result'=>$result));

        mysqli_close($conn);

?>