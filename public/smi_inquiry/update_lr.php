<?php
$servername = "localhost";
$username = "root";
$password = "larsminds@786";
$dbname = "lara_database";

try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }
catch(PDOException $e)
    {
        die("OOPs something went wrong");
    }

     //Check if name is set
             if(isset($_POST['lr_no']))
             {
                  // Initialize Variable
                          $result='';
                          $inv_no = $_POST['inv_no'];
                  $lr_no = $_POST['lr_no'];

                          // Update database
                  $sql = "UPDATE invoice_det SET lr = '$lr_no' WHERE inv_no = '$inv_no'";

                  $stmt = $conn->prepare($sql);
                  $stmt->execute();
                          
                          $sql1="Select sundry_debtor.party_name,sundry_debtor.email_id,sundry_debtor.Mobile,invoice_det.quantity,invoice_det.compo,invoice_det.size,invoice_det.total_bundle,invoice_det.date,invoice_det.transport from invoice_det,sundry_debtor where invoice_det.party_name=sundry_debtor.party_name && invoice_det.inv_no = '$inv_no'  ";
                          $stmt1 = $conn->prepare($sql1);
                          $stmt1->execute();
                          $result1 = $stmt1->fetchAll(PDO::FETCH_ASSOC);
                          foreach( $result1 as $row )
                          {
                                $party_name = $row['party_name'];
                                $email = $row['email_id'];
                                $mobile =  $row['Mobile'];
                                $quanty = $row['quantity'];
                                $compo =  $row['compo'];
                                $size = $row['size'];
                                $bundle =  $row['total_bundle'];
                                $date = $row['date'];
                                $trans =  $row['transport'];
                         }
                         
                                                                $size1 = explode("/", $size);
                                                                //$size2 = $size1[0];
                                                                if($size > 13)
                                                                                {

                                                                                        $size =  $size1[0] / 39.37 ;
                                                                                        $sizem = $size + 0.03;
                                                                                        $final_s = round($size,2)."/".round($sizem,2);
                                                                                }
                                                                                else
                                                                                {
                                                                                        $final_s = $size;
                                                                                }
                         
                         $comment = "Dear Madam/Sir,

Your ".$quanty." Kgs of Grade ".$compo." of Size ".$final_s." MM having total Bundles ".$bundle." with following details has been dispatched on  ".$date.".

1)Invoice No. = ".$inv_no."
2)LR No. = ".$lr_no."
3)TC No. = ".$inv_no."

Transport = ".$trans.".
Please contact us in case you need any further information.

Best regards
SMI CRM Team 
Super Metal Industries 
B114/115, Akshar Industrial Park, Vasna Chacharwadi,Ahmedabad
Web :- www.supermetalind.com 
Mob:- +91 99794 47790

Note:- This reminder mail is being sent automatically.";

                                                                                $subject = "Post Dispatch Details";
                                                                                $headers = "From: crmteam.smi@gmail.com" . "\r\n";
                                                                                mail($email, $subject, $comment, $headers);
                                                                        //      echo $comment."<br>";
                                                                        //      echo $admin_email."<br>";
                                                                                $message = urlencode("M/s. ".$party_name."
                                                                                Dispatched Details: 
                                                                                Comp:".$compo."
                                                                                Qty:".$quanty."
                                                                                Size:".$final_s ."MM
                                                                                Bdl:".$bundle."
                                                                                Trans:".$trans."
                                                                                Inv:".$inv_no."
                                                                                Lr:".$lr_no."
                                                                                Date:".$date."
                                                                                - CRM Team, Super Metal Industries");
                                                                                $authKey = "146145A1YlBoqWCeb58d4a322";
                                                                                $senderId = "SuMeIn";
                                                                                $route = "4";
                                                                                $mobileNo=$mobile." 9979447790";
                                                                                        $postData = array(
                                                                                                'authkey' => $authKey,
                                                                                                'mobiles' => $mobileNo,
                                                                                                'message' => $message,
                                                                                                'sender' => $senderId,
                                                                                                'route' => $route,
                                                                                                'country'=>'0'
                                                                                        );
                                                                                        $url="https://control.msg91.com/api/sendhttp.php";
                                                                                        $ch = curl_init();
                                                                                                curl_setopt_array($ch, array(
                                                                                                CURLOPT_URL => $url,
                                                                                                CURLOPT_RETURNTRANSFER => true,
                                                                                                CURLOPT_POST => true,
                                                                                                CURLOPT_POSTFIELDS => $postData
                                                                                        ));
                                                                                        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
                                                                                        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
                                                                                        $output = curl_exec($ch);
                                                                                        //echo"done<br>";
                                                                                        $sql2 = "Update invoice_det set post_status = 'yes'  where inv_no = ".$inv_no;
                                                                                        //echo $sql1."<br>";
                                                                                        $result2 = $conn->prepare($sql2);
                                                                                        $result2->execute();
                         
                          
                           
                }

                else
                {
                        echo "false";


                }

?>