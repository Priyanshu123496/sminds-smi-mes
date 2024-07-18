<?php
$host = "localhost";
 $username = "root";
 $password = "larsminds@786";
 $dbname = "lara_database";

$method = $_SERVER['REQUEST_METHOD'];

// if ($method === 'GET') 
// {
//     try 
//         {
//             $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
//             $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

//             $stmt = $pdo->query("SELECT * FROM annealing WHERE status = 'started' ORDER BY an_id DESC LIMIT 1"); // Replace 'your_table' with your actual table name
//             $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

//             echo json_encode(['success' => true, 'annealing' => $results]);
//         } 
//     catch (PDOException $e)
//      {
//         echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
//      }
// }

if ($method === 'GET') {
    try {
        // Connect to the database
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Get the provided id from the query parameters
        $provided_id = isset($_GET['local_an_id']) ? $_GET['local_an_id'] : null;

        // Query to get the current annealing record with status 'started'
        $stmt = $pdo->query("SELECT * FROM annealing WHERE status = 'started' ORDER BY an_id DESC LIMIT 1");
        $current_record = $stmt->fetch(PDO::FETCH_ASSOC);

        // Check if the provided id matches the current annealing id
        if ($current_record && $current_record['an_id'] == $provided_id) {
            // If the provided id matches, do not send any response
            exit;
        } else {
            // If the provided id does not match, send the data
            echo json_encode(['success' => true, 'annealing' => $current_record ? [$current_record] : []]);
        }
        }
    catch (PDOException $e) {       
        exit;
    }
}

?>