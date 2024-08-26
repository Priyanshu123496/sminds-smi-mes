<?php
 $servername = "localhost";
 $username = "root";
 $password = "larsminds@786";
 $dbname = "lara_database";

 try {
  $conn_php = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  $conn_php->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
  die("OOPs something went wrong");
}



// Receive posted data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Capture the posted data
    $name = $_POST['name'];
    $partyname = $_POST['partyname'];
    $compo = $_POST['compo'];
    $size = $_POST['size'];
    $quantity = $_POST['quantity'];
    $product_form = $_POST['product_form'];
    $rate = $_POST['rate'];
    $hardness = $_POST['hardness'];
    $diff_master_id = $_POST['diff_master_id'];
    $rate_master_id = $_POST['rate_master_id'];
    $raw_material_rate_id = $_POST['raw_material_rate_id'];
    $freight = $_POST['freight'];
    $payment_days = $_POST['payment_days'];
    $note = $_POST['note'];

    $melting_casting_fabrication = $_POST['melting_casting_fabrication'];
    $melting_casting_fabrication_weightage = $_POST['melting_casting_fabrication_weightage'];
    $draw_fabrication_data = $_POST['draw_fabrication_data'];
    $draw_weightage_data = $_POST['draw_weightage_data'];
    $annealing_fabrication = $_POST['annealing_fabrication'];
    $annealing_weightage = $_POST['annealing_weightage'];
    $rolling_fabrication = $_POST['rolling_fabrication'];
    $rolling_weightage = $_POST['rolling_weightage'];
    $special_alloy_premium = $_POST['special_alloy_premium'];
    $quantity_based_premium = $_POST['quantity_based_premium'];
    $size_premium = $_POST['size_premium'];
    $hardness_based_premium = $_POST['hardness_based_premium'];
    $mics = $_POST['mics'];

    

    $sql = "INSERT INTO main_sales_inquiry (
                username , name,  composition, size, quantity, product_form, rate, hardness, 
                diff_master_id,  raw_material_rate_id, paid, payment_days, note, 
                melting_casting_fabrication, melting_casting_fabrication_weightage, draw_fabrication, draw_weightage, 
                annealing_fabrication, annealing_weightage, rolling_fabrication, rolling_weightage, 
                special_alloy_premium, quantity_based_premium, size_premium, hardness_based_premium, mics
            ) VALUES (
                '$name', '$partyname', '$compo', '$size', '$quantity', '$product_form', '$rate', '$hardness', 
                '$diff_master_id', '$raw_material_rate_id', '$freight', '$payment_days', '$note', 
                '$melting_casting_fabrication', '$melting_casting_fabrication_weightage', '$draw_fabrication_data', '$draw_weightage_data', 
                '$annealing_fabrication', '$annealing_weightage', '$rolling_fabrication', '$rolling_weightage', 
                '$special_alloy_premium', '$quantity_based_premium', '$size_premium', '$hardness_based_premium', '$mics'
            )";

     // Execute the query
     if ($conn_php->exec($sql)) {
      echo "Data inserted successfully.";
    } else {
      echo "Failed to insert data.";
  }

  

    // Send back a response with the received data for confirmation
    //echo json_encode($_POST);
} else {
    echo "No data received.";
}
