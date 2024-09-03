<?php
 $servername = "localhost";
 $username = "root";
 //$password = "";
 $password = "larsminds@786";
 $dbname = "lara_database";

 try {
  $conn_php = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  $conn_php->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
  die("Didnt get connected with db !");
}


$rate_master_id_arr = [];
$raw_material_rate_id_arr = [];
$diff_rate_id_arr = [];
$amount_arr = [];
$ratecalculation_data ='';
// Hardcoded test values
// $_GET = [
//     'name' => 'TestName',
//     'partyname' => 'ABHI METALS',
//     'compo' => 'CuZn40|CuZn40',
//     'size' => '12|7',
//     'quantity' => '41|35',
//     'product_form' => 'wire|wire',
//     'hardness' => 'HARD|HH'
// ];
// Receive posted data
if ($_SERVER['REQUEST_METHOD'] === 'GET') 
{
    // Capture and explode posted data
    $compo = isset($_GET['compo']) ? explode('|', $_GET['compo']) : [];
    $size = isset($_GET['size']) ? explode('|', $_GET['size']) : [];
    $quantity = isset($_GET['quantity']) ? explode('|', $_GET['quantity']) : [];
    $product_form = isset($_GET['product_form']) ? explode('|', $_GET['product_form']) : [];
    $hardness = isset($_GET['hardness']) ? explode('|', $_GET['hardness']) : [];
    $party_name = isset($_GET['partyname']) ? $_GET['partyname'] : '';
    $name = isset($_GET['name']) ? $_GET['name'] : '';

    // Fetch data from database
    $sql_compositions = "SELECT * FROM compositions";
    $sth_compositions = $conn_php->prepare($sql_compositions);
    $sth_compositions->execute();
    $compositions = $sth_compositions->fetchAll(PDO::FETCH_ASSOC);

    $sql_sundry = "SELECT * FROM sundry_debtors WHERE party_name = '$party_name'";
    $sth_sundry = $conn_php->prepare($sql_sundry);    
    $sth_sundry->execute();
    
    $rate_consideration = $sth_sundry->fetchAll(PDO::FETCH_ASSOC);

    //print_r($rate_consideration);

    $sql_compo_rate_data = "SELECT * FROM raw_material_rate ORDER BY id DESC LIMIT 1";
    $sth_compo_rate_data = $conn_php->prepare($sql_compo_rate_data);
    $sth_compo_rate_data->execute();
    $compo_rate_data = $sth_compo_rate_data->fetchAll(PDO::FETCH_ASSOC);

    $sql_compo_rate_diff_data = "SELECT * FROM raw_material_rate_difference ORDER BY id DESC LIMIT 1";
    $sth_compo_rate_diff_data = $conn_php->prepare($sql_compo_rate_diff_data);
    $sth_compo_rate_diff_data->execute();
    $compo_rate_diff_data = $sth_compo_rate_diff_data->fetchAll(PDO::FETCH_ASSOC);

    $final_array = [];

    $temp_index = 0;

    $name_data = '';
    $party_name_data ='';              
    $temp_compo_data = ''; // Replace with your actual column names
    $temp_product_form_data = '';           // Replace with your actual column names
    $temp_size_data = '';            // Replace with your actual column names
    $temp_quantity_data = '';
    $temp_hardness_data ='';
 
    $temp_rate_data ='';
    $temp_compo_rate_diff_id_data ='';
    $temp_compo_rate_id_data ='';
    $temp_raw_material_rate_id_data ='';

    $rate_master_id_data = '';
   
   $dd =0;
    foreach ($compo as $ckey => $cvalue) {
      // echo $dd; echo '<br>';
       $dd++;
        $temp_compo = $compo[$ckey]; 
        $temp_product_form = isset($product_form[$ckey]) ? $product_form[$ckey] : '';
        $temp_size = isset($size[$ckey]) ? $size[$ckey] : '';
        $temp_quantity = isset($quantity[$ckey]) ? $quantity[$ckey] : '';
        $temp_hardness = isset($hardness[$ckey]) ? $hardness[$ckey] : '';

        // Fetch composition master data
        $sql_compo_master = "SELECT * FROM compositions WHERE compo_name = :compo_name";
        $sth_compo_master = $conn_php->prepare($sql_compo_master);
        $sth_compo_master->bindParam(':compo_name', $temp_compo);
        $sth_compo_master->execute();
        $compo_master_data = $sth_compo_master->fetchAll(PDO::FETCH_ASSOC);

        // Fetch rate calculation data
        $sql_rate = "SELECT * FROM rate_master
                     WHERE compo = :compo
                     AND product_form = :product_form
                     AND min_size <= :size
                     AND max_size >= :size
                     AND min_qty <= :quantity
                     AND max_qty >= :quantity
                     AND hardness = :hardness";
        $sth_rate = $conn_php->prepare($sql_rate);
        $sth_rate->bindParam(':compo', $temp_compo);
        $sth_rate->bindParam(':product_form', $temp_product_form);
        $sth_rate->bindParam(':size', $temp_size);
        $sth_rate->bindParam(':quantity', $temp_quantity);
        $sth_rate->bindParam(':hardness', $temp_hardness);
        $sth_rate->execute();
        $ratecalculation_data = $sth_rate->fetchAll(PDO::FETCH_ASSOC);

        //print_r($ratecalculation_data); echo '<br><br>';

        //'count($ratecalculation_data)'.count($ratecalculation_data);echo '<br><br>';

        if (count($ratecalculation_data) > 0) 
        {
            // Extract data
            $ratecalculation_data = $ratecalculation_data[0];
            $compo_master_data = $compo_master_data[0] ?? [];

            // Rates and differences
            $cu_rate = $compo_rate_data[0]['cu_rate'] ?? 0;
            $cu_diff = $compo_rate_diff_data[0]['cu_rate_diff'] ?? 0;
            $zn_rate = $compo_rate_data[0]['zn_rate'] ?? 0;
            $zn_diff = $compo_rate_diff_data[0]['zn_rate_diff'] ?? 0;
            $sn_rate = $compo_rate_data[0]['sn_rate'] ?? 0;
            $sn_diff = $compo_rate_diff_data[0]['sn_rate_diff'] ?? 0;
            $pb_rate = $compo_rate_data[0]['pb_rate'] ?? 0;
            $pb_diff = $compo_rate_diff_data[0]['pb_rate_diff'] ?? 0;
            $ni_rate = $compo_rate_data[0]['ni_rate'] ?? 0;
            $ni_diff = $compo_rate_diff_data[0]['ni_rate_diff'] ?? 0;
            $fe_rate = $compo_rate_data[0]['fe_rate'] ?? 0;
            $fe_diff = $compo_rate_diff_data[0]['fe_rate_diff'] ?? 0;
            $p_rate = $compo_rate_data[0]['p_rate'] ?? 0;
            $p_diff = $compo_rate_diff_data[0]['p_rate_diff'] ?? 0;
            $al_rate = $compo_rate_data[0]['al_rate'] ?? 0;
            $al_diff = $compo_rate_diff_data[0]['al_rate_diff'] ?? 0;
            $mn_rate = $compo_rate_data[0]['mn_rate'] ?? 0;
            $mn_diff = $compo_rate_diff_data[0]['mn_rate_diff'] ?? 0;
            $bi_rate = $compo_rate_data[0]['bi_rate'] ?? 0;
            $bi_diff = $compo_rate_diff_data[0]['bi_rate_diff'] ?? 0;
            $si_rate = $compo_rate_data[0]['si_rate'] ?? 0;
            $si_diff = $compo_rate_diff_data[0]['si_rate_diff'] ?? 0;
            $Ars_rate = $compo_rate_data[0]['Ars_rate'] ?? 0;
            $Ars_diff = $compo_rate_diff_data[0]['Ars_rate_diff'] ?? 0;
            $s_rate = $compo_rate_data[0]['s_rate'] ?? 0;
            $s_diff = $compo_rate_diff_data[0]['s_rate_diff'] ?? 0;

            // Elements
            $elements = [
                'Copper' => ['per' => $compo_master_data['cu'] ?? 0, 'required' => $compo_master_data['cu_required'] ?? 0, 'rate' => $cu_rate , 'diff' => $cu_diff],
                'Zinc' => ['per' => $compo_master_data['zn_per'] ?? 0, 'required' => $compo_master_data['zn_required'] ?? 0, 'rate' => $zn_rate , 'diff' => $zn_diff],
                'Tin' => ['per' => $compo_master_data['sn_per'] ?? 0, 'required' => $compo_master_data['sn_required'] ?? 0, 'rate' => $sn_rate , 'diff' => $sn_diff],
                'Lead' => ['per' => $compo_master_data['pb_per'] ?? 0, 'required' => $compo_master_data['pb_required'] ?? 0, 'rate' => $pb_rate , 'diff' => $pb_diff],
                'Nickel' => ['per' => $compo_master_data['ni_per'] ?? 0, 'required' => $compo_master_data['ni_required'] ?? 0, 'rate' => $ni_rate , 'diff' => $ni_diff],
                'Iron' => ['per' => $compo_master_data['fe_per'] ?? 0, 'required' => $compo_master_data['fe_required'] ?? 0, 'rate' => $fe_rate , 'diff' => $fe_diff],
                'Phosphorus' => ['per' => $compo_master_data['p_per'] ?? 0, 'required' => $compo_master_data['p_required'] ?? 0, 'rate' => $p_rate , 'diff' => $p_diff],
                'Aluminium' => ['per' => $compo_master_data['al_per'] ?? 0, 'required' => $compo_master_data['al_required'] ?? 0, 'rate' => $al_rate , 'diff' => $al_diff],
                'Manganese' => ['per' => $compo_master_data['mn_per'] ?? 0, 'required' => $compo_master_data['mn_required'] ?? 0, 'rate' => $mn_rate , 'diff' => $mn_diff],
                'Bismuth' => ['per' => $compo_master_data['bi_per'] ?? 0, 'required' => $compo_master_data['bi_required'] ?? 0, 'rate' => $bi_rate , 'diff' => $bi_diff],
                'Silicon' => ['per' => $compo_master_data['si_per'] ?? 0, 'required' => $compo_master_data['si_required'] ?? 0, 'rate' => $si_rate , 'diff' => $si_diff],
                'Arsenic' => ['per' => $compo_master_data['Ars_per'] ?? 0, 'required' => $compo_master_data['Ars_required'] ?? 0, 'rate' => $Ars_rate , 'diff' => $Ars_diff],
                'Sulphur' => ['per' => $compo_master_data['s_per'] ?? 0, 'required' => $compo_master_data['s_required'] ?? 0, 'rate' => $s_rate , 'diff' => $s_diff]
            ];

            // Compute totals
           // Initialize BASIC_AMOUNT
                    $BASIC_AMOUNT = 0;

                    // Counter to count valid elements
                    $counter = 0;

                    // Loop through elements to count those with required > 0
                    foreach ($elements as $element => $data) {
                        if ($data['required'] > 0) {
                            $counter++;
                        }
                    }

                        // If there are valid elements
                        if ($counter > 0)
                        {
                            // Loop through elements to calculate BASIC_AMOUNT
                            foreach ($elements as $element => $data) {
                                if ($data['required'] > 0) {
                                    // Calculate total rate and BASIC_AMOUNT
                                    $total_rate = (float)$data['rate'] + (float)$data['diff'];
                                    $calculation = ((float)$data['per'] / 100) * (float)$total_rate;
                                    $BASIC_AMOUNT += $calculation;
                                }
                            }
                        } 
                        else
                        {
                            $BASIC_AMOUNT = 0;
                        }

                        //echo 'BASIC_AMOUNT'.$BASIC_AMOUNT; echo '<br>';

                                        // Ensure ratecalculation_data is available
                                        if (($ratecalculation_data)) 
                                            {
                                                //    echo 'yesset';echo '<br>';
                                                $rate_data = $ratecalculation_data;

                                                $finalTotal = 0;
                                                $BASIC_AMOUNT = round($BASIC_AMOUNT , 2);

                                                if ($BASIC_AMOUNT - floor($BASIC_AMOUNT) >= 0.5)
                                                {
                                                    $BASIC_AMOUNT = ceil($BASIC_AMOUNT);
                                                } 
                                                else 
                                                {
                                                    $BASIC_AMOUNT = floor($BASIC_AMOUNT);
                                                }
                                                

                                                // Melting loss calculation
                                                $melting_loss_per = isset($rate_data['melting_loss_per']) ? $rate_data['melting_loss_per'] : 0;
                                                $melting_loss_amt = $melting_loss_per > 0 ? round(($melting_loss_per / 100) * $BASIC_AMOUNT, 2) : 0;
                                                $melting_loss_amt = round($melting_loss_amt , 2);

                                                // Other amounts from ratecalculation_data
                                                 $vtotal_fabrication_amt = isset($rate_data['total_fabrication_amt']) ? $rate_data['total_fabrication_amt'] : 0;
                                                 $vindirect_expenses = isset($rate_data['indirect_expenses']) ? $rate_data['indirect_expenses'] : 0;

                                                // Calculate subtotal                                               

                                                 $subtotal = $BASIC_AMOUNT + $vtotal_fabrication_amt + $melting_loss_amt + $vindirect_expenses;
                                               
                                                // Premiums and other considerations
                                                $vspecial_alloy_premium = isset($rate_data['special_alloy_premium']) ? $rate_data['special_alloy_premium'] : 0;
                                                $vquantity_based_premium = isset($rate_data['quantity_based_premium']) ? $rate_data['quantity_based_premium'] : 0;
                                                $vsize_premium = isset($rate_data['size_premium']) ? $rate_data['size_premium'] : 0;
                                                $vhardness_based_premium = isset($rate_data['hardness_based_premium']) ? $rate_data['hardness_based_premium'] : 0;
                                                $vmics = isset($rate_data['mics']) ? $rate_data['mics'] : 0;

                                                // Rate consideration amount
                                                $rate_consideration_amt = isset($rate_consideration[0]['rate_consideration']) ? $rate_consideration[0]['rate_consideration'] : 0;

                                                // Calculate final total
                                                
                                                $subtotal + $vspecial_alloy_premium + $vquantity_based_premium + $vsize_premium + $vhardness_based_premium + $vmics;
                                               
                                                 $finalTotal = $subtotal + $vspecial_alloy_premium + $vquantity_based_premium + $vsize_premium + $vhardness_based_premium + $vmics + $rate_consideration_amt;
                                                 //$finalTotal_rounded = round($finalTotal, 2);

                                                if($finalTotal - floor($finalTotal) >= 0.5)
                                                {
                                                    $finalTotal_rounded = ceil($finalTotal);
                                                } 
                                                else 
                                                {
                                                    $finalTotal_rounded = floor($finalTotal);
                                                }

                                                // Add finalTotal to amount_arr
                                                //array_push($amount_arr, $finalTotal);

                                                $name_data.=$name.'|';
                                                $party_name_data.=$party_name.'|';
                                                $temp_compo_data.=$temp_compo.'|';
                                                $temp_product_form_data.=$temp_product_form.'|';
                                                $temp_size_data.= $temp_size.'|';
                                                $temp_quantity_data.=$temp_quantity.'|';
                                                $temp_hardness_data.=$temp_hardness.'|';
                                                $temp_rate_data.=$finalTotal_rounded.'|';
                                                $temp_compo_rate_diff_id_data.= $compo_rate_diff_data[0]['id'].'|';                                                
                                                $temp_raw_material_rate_id_data.= $compo_rate_data[0]['id'].'|';  
                                                $rate_master_id_data.= $rate_data['id'].'|';                                            


                                                
                                               
                                                

                                            }
                                            else 
                                            {
                                                // If ratecalculation_data is not available, set finalTotal to 0
                                                $finalTotal = 0;

                                                $name_data.=$name.'|';
                                                $party_name_data.=$party_name.'|';
                                                $temp_compo_data.=$temp_compo.'|';
                                                $temp_product_form_data.=$temp_product_form.'|';
                                                $temp_size_data.= $temp_size.'|';
                                                $temp_quantity_data.=$temp_quantity.'|';
                                                $temp_hardness_data.=$temp_hardness.'|';
                                                $temp_rate_data.='0|';
                                                $temp_compo_rate_diff_id_data.= '-1|';                                               
                                                $temp_raw_material_rate_id_data.= '-1|';
                                                $rate_master_id_data.= '-1|';

                                                                                            

                                            
                                            }


            //ends here
        }
        else 
        {
            // If ratecalculation_data is not available, set finalTotal to 0
            $finalTotal = 0;
           
            $name_data.=$name.'|';
            $party_name_data.=$party_name.'|';
            $temp_compo_data.=$temp_compo.'|';
            $temp_product_form_data.=$temp_product_form.'|';
            $temp_size_data.= $temp_size.'|';
            $temp_quantity_data.=$temp_quantity.'|';
            $temp_hardness_data.=$temp_hardness.'|';
            $temp_rate_data.='0|';
            $temp_compo_rate_diff_id_data.= '-1|';                                               
            $temp_raw_material_rate_id_data.= '-1|';
            $rate_master_id_data.= '-1|';


           
        }

    }

    $name_data = rtrim($name_data, '|');
    $party_name_data =rtrim($party_name_data, '|');             
    $temp_compo_data = rtrim($temp_compo_data, '|'); // Replace with your actual column names
    $temp_product_form_data = rtrim($temp_product_form_data, '|');        // Replace with your actual column names
    $temp_size_data = rtrim($temp_size_data, '|');            // Replace with your actual column names
    $temp_quantity_data = rtrim($temp_quantity_data, '|');
    $temp_hardness_data = rtrim($temp_hardness_data, '|');   
    $temp_rate_data = rtrim($temp_rate_data, '|');
  
   
    $temp_compo_rate_diff_id_data = rtrim($temp_compo_rate_diff_id_data, '|');
    $temp_raw_material_rate_id_data =rtrim($temp_raw_material_rate_id_data, '|');
    $rate_master_id_data = rtrim($rate_master_id_data, '|');
    
   
    // // Send data in JSON format
    $response = [      
       
        'name' => $name,
        'party_name' => $party_name,
        'composition' => $temp_compo_data,
        'size' => $temp_size_data,
        'hardness' => $temp_hardness_data,
        'quantity' => $temp_quantity_data,
        'product_form' => $temp_product_form_data, 
        'rate' => $temp_rate_data,
        'rate_master_id' =>  $rate_master_id_data,
        'diff_master_id' => $temp_compo_rate_diff_id_data,
        'raw_material_rate_id' => $temp_raw_material_rate_id_data
        
    ];

   
   echo json_encode($response);
}


?>
