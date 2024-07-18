<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "lara_database";

$method = $_SERVER['REQUEST_METHOD'];

// if ($method === 'GET') {
//     try {
//         $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
//         $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

//         $stmt = $pdo->query('SELECT id, Batch_No, die_Size_1, die_Size_2, die_Size_3, die_Size_4, die_Size_5, die_Size_6, die_Size_7, die_Size_8, Pulley_dia, Density, status  FROM melting ORDER BY id DESC LIMIT 1'); // Replace 'your_table' with your actual table name
//         $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

//         echo json_encode(['success' => true, 'casting' => $results]);
//     } catch (PDOException $e) {
//         echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
//     }
// }
if ($method === 'GET') {
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Get the provided local_casting_id from the query parameters
        $provided_id = isset($_GET['local_casting_id']) ? $_GET['local_casting_id'] : null;

        // Query to get the current record
        $stmt = $pdo->query('SELECT id, Batch_No, die_Size_1, die_Size_2, die_Size_3, die_Size_4, die_Size_5, die_Size_6, die_Size_7, die_Size_8, Pulley_dia, Density, status FROM melting ORDER BY id DESC LIMIT 1');
        $current_record = $stmt->fetch(PDO::FETCH_ASSOC);

        // Check if the provided local_casting_id matches the current id
        if ($current_record && $current_record['id'] == $provided_id) {
            // If the provided local_casting_id matches, do not send any response
            exit;
        } else {
            // If the provided local_casting_id does not match, send the data
            echo json_encode(['success' => true, 'casting' => $current_record ? [$current_record] : []]);
        }
    } catch (PDOException $e) {
        // Handle database errors by simply exiting
        exit;
    }
}

?>