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

//             $stmt = $pdo->query("SELECT * FROM melting_batch_wt WHERE status = 'started' ORDER BY melting_ba_wid DESC LIMIT 1"); // Replace 'your_table' with your actual table name
//             $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

//             echo json_encode(['success' => true, 'melting' => $results]);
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
        $provided_id = isset($_GET['local_batch_no']) ? $_GET['local_batch_no'] : null;
        

        // Query to get the current record with status 'started'
        $stmt = $pdo->query("SELECT * FROM melting_batch_wt WHERE status = 'started' ORDER BY melting_ba_wid DESC LIMIT 1");
        $current_record = $stmt->fetch(PDO::FETCH_ASSOC);

        $current_record['batch_no'];
        // Check if the provided id matches the current melting_ba_wid
        if ($current_record && $current_record['batch_no'] == $provided_id) {
            // If the provided id matches, do not send any response
            exit;
        } else {
            // If the provided id does not match, send the data
            echo json_encode(['success' => true, 'melting' => $current_record ? [$current_record] : []]);
        }
    } catch (PDOException $e) {
        // Handle database errors by simply exiting
        exit;
    }
}

?>