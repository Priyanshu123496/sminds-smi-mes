<?php
$host = "localhost";
$username = "root";
$password = "larsminds@786";
$dbname = "lara_database";

$method = $_SERVER['REQUEST_METHOD'];

// if ($method === 'GET') 
// {
//     $annealing_id = $_GET['annealing_id'];
//     try 
//         {
//             $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
//             $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

//             $stmt = $pdo->query("SELECT Heat_on_Time FROM annealing WHERE ANNEALING_ID = '".$annealing_id."'"); // Replace 'your_table' with your actual table name
//             $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

//             echo json_encode(['success' => true, 'annealing' => $results]);
//         } 
//     catch (PDOException $e)
//      {
//         echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
//      }
// }
if ($method === 'GET') 
{
    $annealing_id = isset($_GET['annealing_id']) ? $_GET['annealing_id'] : null;
    try {
        // Connect to the database
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Query to get the Heat_on_Time for the provided annealing_id
        $stmt = $pdo->query("SELECT Heat_on_Time FROM annealing WHERE ANNEALING_ID = '".$annealing_id."'");
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Check if the provided annealing_id matches the current ANNEALING_ID
        if ($results && count($results) > 0) {
            // If the provided annealing_id matches, do not send any response
            exit;
        } else {
            // If the provided annealing_id does not match, send the data
            echo json_encode(['success' => true, 'annealing' => $results]);
        }
    } catch (PDOException $e) {
        // Handle database errors
        echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
    }
}

?>