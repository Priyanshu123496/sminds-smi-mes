<?php
$host = "localhost";
 $username = "root";
 $password = "larsminds@786";
 $dbname = "lara_database";

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->query('SELECT id, Batch_No, die_Size_1, die_Size_2, die_Size_3, die_Size_4, die_Size_5, die_Size_6, die_Size_7, die_Size_8, Pulley_dia, Density, status  FROM melting ORDER BY id DESC LIMIT 1'); // Replace 'your_table' with your actual table name
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode(['success' => true, 'casting' => $results]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
    }
}
?>