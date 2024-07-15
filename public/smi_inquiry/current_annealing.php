<?php
$host = "localhost";
 $username = "root";
 $password = "larsminds@786";
 $dbname = "lara_database";

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') 
{
    try 
        {
            $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $pdo->query("SELECT * FROM annealing WHERE status = 'started' ORDER BY an_id DESC LIMIT 1"); // Replace 'your_table' with your actual table name
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode(['success' => true, 'annealing' => $results]);
        } 
    catch (PDOException $e)
     {
        echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
     }
}
?>