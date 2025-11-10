<?php
$host = "localhost";
$username = "root";
$password = "larsminds@786";
$dbname = "lara_database";


$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    
        // Connect to the database
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Get the provided id from the query parameters
        $party_name =$_GET['partyname'];
        

        // Query to get the current record with status 'started'
        $stmt = $pdo->query("SELECT * FROM main_sales_inquiry WHERE name = '".$party_name."' ORDER BY id DESC LIMIT 1");
        $current_record = $stmt->fetch(PDO::FETCH_ASSOC);

        echo json_encode($current_record);
    
}

?>
