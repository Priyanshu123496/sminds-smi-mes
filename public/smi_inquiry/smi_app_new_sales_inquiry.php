<?php
         $servername = "localhost";
         $username = "root";
         $password = "larsminds@786";
         $dbname = "lara_database";


         try
         {
         $conn_php = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
         $conn_php->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
         }
         catch(PDOException $e)

{
         die("OOPs something went wrong");
}
         if(isset($_POST['name']))
         {
                                         //collect the post variables
                                         $name=$_POST['name'];
                                         $compo=$_POST['compo'];
                                         $size=$_POST['size'];
                                         $qty=$_POST['quantity'];
                                         $rate=$_POST['rate'];
                                         $partyname =$_POST['partyname'];
                                         $paid=$_POST['freight'];
                                         $note=$_POST['note'];
                                         $note = $note." days";

                                         /*//This code is for testing purposes
                                         $name='super';
                                         $compo='CuSiMn1|CuZn40';
                                         $size='101|12';
                                         $qty='100|200';
                                         $rate='1|2';
                                                                                                         $partyname = 'SUPER METAL INDUSTRIES';
                                                                                                         $booking='dared';
                                                                                                         $paid='Paid';
                                         $note='note';
                                         */
                                         if(empty($compo) || empty($size) || empty($quantity)|| empty($rate))
                                         {
                                                           echo $result = "empty values passed";
                                         }
                                         //if PO number is not entered through the mobile app
                                         $ponumber="0";

                                         //Based on the login names select the company id
                                         /*$sql_name="SELECT * FROM customerlogin WHERE name='".$name."'";
                                         $sth = $conn_php->prepare($sql_name);
                                         $sth->execute();
                                         $result = $sth->fetchAll();
                                         foreach( $result as $row ) {
                                           $companyid = $row['companyname'];
                                         }*/

                                         //Based on the company id fetch party name, email id and mobile number of the logged in party
                                         $sql_cname="SELECT * FROM sundry_debtors WHERE party_name='".$partyname."'";
                                         $sth = $conn_php->prepare($sql_cname);
                                         $sth->execute();
                                         $result = $sth->fetchAll();
                                         foreach( $result as $row )
                                         {
                                                                         $companyname =$partyname;
                                                                         //$emailid = $row['email_id'];
                                                                         $mobile = $row['Mobile'];
                                         }

                                         if($paid == "")
                                         {
                                                                         //From old sales order get booking and freight details
                                                                         $sql_so_bf="SELECT * FROM sales_orders WHERE name ='".$companyname."' ORDER BY id DESC LIMIT 1";
                                                                         $sth = $conn_php->prepare($sql_so_bf);
                                                                         $sth->execute();
                                                                         $result = $sth->fetchAll();
                                                                         $count_oldso = 0;
                                                                         foreach( $result as $row ) 
                                                                         {
                                                                                                                                         $count_oldso++;
                                                                                                                                         if($paid == "")
                                                                                                                                                                  $paid = $row['paid'];
                                                                         }
                                                                         //if no previous entry exists in the sales order table for this party for the composition given, initialize the variables
                                                                         if($count_oldso ==0 )
                                                                         {
                                                                                                         if($paid == "")
                                                                                                                                         $paid = "To_Pay";
                                                                         }
                                         }

                                         //Each of the row which includes, compostion, size and quantity is fetched from the concatenated string
                                         $explode_composition = explode('|',$compo);
                                         $count = count($explode_composition);
                                         $explode_size =  explode('|',$size);
                                         //$explode_semisize = explode('|',$request->totsemifinalsize);
                                         $explode_quantity =  explode('|',$qty);
                                         $explode_rate =  explode('|',$rate);
                                         $date = date("Y-m-d");
                                         $date_with_time = date('Y-m-d H:i:s');

                                         $concat_hmr_no = "";
                                         $concat_hardness = "";
                                         //For each distinct composition, size and quantity, make an entry into sales order individually
                                         for($i=0;$i<$count;$i++)
                                         {

                                                                         //old sales_order detail
                                                                         /*$sql_oldso="SELECT * FROM sales_orders WHERE name='". $companyname."' AND composition='".$explode_composition[$i]."' AND size='".$explode_size[$i]."' ORDER BY id DESC limit 1";

                                                                         $sth = $conn_php->prepare($sql_oldso);
                                                                         $sth->execute();
                                                                         $result = $sth->fetchAll();
                                                                         $count_oldso=0;

                                                                         foreach( $result as $row )
                                                                         {
                                                                                                         $count_oldso++;
                                                                                                         //$booking =$row['booking'];
                                                                                                         $hardness = $row['hardness'];
                                                                                                         //$paid = $row['paid'];
                                                                         }

                                                                         //if no previous entry exists in the sales order table for this party for the composition given, initialize the variables
                                                                         if($count_oldso == 0 )
                                                                         {
                                                                                                         //$booking ="none";
                                                                                                         $hardness = 0;
                                                                                                         //$paid = 0;
                                                                         }*/

                                                                         //fetch hmr number from hardness master record table
                                                                         $sql_hmr="SELECT * FROM mst_rcd_uts WHERE party_name='".$companyname."' AND composition='".$explode_composition[$i]."' AND size='".$explode_size[$i]."' limit 1";
                                                                         $sth = $conn_php->prepare($sql_hmr);
                                                                         $sth->execute();
                                                                         $result = $sth->fetchAll();

                                                                         $hmr_count = 0;
                                                                         foreach( $result as $row )
                                                                         {
                                                                           $hmr_no=$row['id'];
                                                                           $hardness = $row['semi_final'];
                                                                           $hmr_count++;
                                                                         }
                                                                         //if entry does not exist then create a new entry with the partyname, composition and size
                                                                         if($hmr_count == 0)
                                                                         {
                                                                                                         $hmr_maxid="SELECT max(id) FROM mst_rcd_uts";
                                                                                                         $sth = $conn_php->prepare($hmr_maxid);
                                                                                                         $sth->execute();
                                                                                                         $result = $sth->fetchAll();
                                                                                                         foreach( $result as $row )
                                                                                                         {
                                                                                                                                         $hmrid = $row['max(id)'];
                                                                                                         }
                                                                                                         $hmr_no = ($hmrid + 1);
                                                                                                         $hardness = 0;
                                                                                                         $hmr_insert = "INSERT INTO `mst_rcd_uts`(`modified`, `party_name`, `composition`, `size`, `semi_final`, `min_uts`, `max_uts`, `min_elog`, `max_elog`, `Note`) VALUES ('$date_with_time','$companyname','$explode_composition[$i]','$explode_size[$i]',0,0,0,0,0,0)";
                                                                                                         $stmt = $conn_php->prepare($hmr_insert);
                                                                                                         $stmt->execute();
                                                                         }

                                                                         $concat_hmr_no .= $hmr_no.'|';
                                                                         $concat_hardness .= $hardness.'|';


                                         }
                                         $concat_hmr_no = rtrim($concat_hmr_no,'|');
                                         $concat_hardness = rtrim($concat_hardness,'|');
                         $SO_status ='pending';
                                         $abc = '('.$note.')';
           
                        try{
                        $salesorder_insert = "INSERT INTO `main_sales_inquiry`( `name`,`po_number`,`po_date`,`shippingto`,`so_date`,`composition`, `size`, `hardness`,`quantity`,`rate`,`paid`,`SO_status`, `hmr_no`,`note`,`username`)
                                                                                                                                                                   VALUES ('$companyname','$ponumber','$date','$companyname','$date','$compo','$size','$concat_hardness','$qty','$rate','$paid','pending','$concat_hmr_no','$abc','$name')";
                        $stmt = $conn_php->prepare($salesorder_insert);
                           }
                        catch(PDOException $e) {
                                                                                                                                         // Handle any PDO exceptions
                                                                                                                                          echo 'Error: ' . $e->getMessage();
                                                                                                           }
                                         if($stmt->execute() == TRUE)
                                         {
                                                                         $result="true";
                                         }
                                         else
                                         {
                                                                         $result="false";
                                         }
                                                                         // send result back to android
                                         echo $result;
                                         //if($emailid == '')
                                         ///{
                                         //$emailid = 'nagashree.iyer@gmail.com';
                                         ///}
                                         $concat_size = "";
                                         for($j=0;$j<$count;$j++)
                                         {
                                                                         if($j < $count-1)
                                                                         {
                                                                           if($explode_size[$j] <= 12)
                                                                                                         {
                                                                                                           $concat_size.=$explode_size[$j]."MM".'|';
                                                                                                         }
                                                                                                         else
                                                                                                         {
                                                                                                           $concat_size.=$explode_size[$j]."TH".'|';
                                                                                                         }
                                                                         }
                                                                         else
                                                                         {
                                                                                                         if($explode_size[$j] <= 12)
                                                                                                         {
                                                                                                           $concat_size.=$explode_size[$j]."MM";
                                                                                                         }
                                                                                                         else
                                                                                                         {
                                                                                                           $concat_size.=$explode_size[$j]."TH";
                                                                                                         }
                                                                         }

                                         }
                                         /*$comment = "Greetings!
                                         M/s. ".$companyname."
                                         We confirm your following purchase order:
                                         Compo : ".$compo."
                                         Size : ".$size."
                                         Qty : ".$qty." Kgs
                                         Rate : ".$rate." Kgs
                                         Booking : ".$booking."
                                         Note : ".$note."
                                         Revert back for any query.
                                         Thank You
                                         CRM Team
                                         Super Metal Industries";

                                         $subject = "Purchase order confirmation";
                                         $headers = "From: crmteam.smi@gmail.com" . "\r\n";
                                         $data=array(
                                           'to_email'=>$emailid,
                                           'messages'=>$comment,
                                           'subject'=>$subject

                                         );
                                         mail($emailid, $subject, $comment, $headers);*/
         }
         else
         {
                                         echo "false";
         }
?>

 {
         die("OOPs something went wrong");
 }
         if(isset($_POST['name']))
         {
                         //collect the post variables
                         $name=$_POST['name'];
                         $compo=$_POST['compo'];
                         $size=$_POST['size'];
                         $qty=$_POST['quantity'];
                         $rate=$_POST['rate'];
                         $partyname =$_POST['partyname'];
                         $paid=$_POST['freight'];
                         $note=$_POST['note'];
                         $note = $note." days";

                         /*//This code is for testing purposes
                         $name='super';
                         $compo='CuSiMn1|CuZn40';
                         $size='101|12';
                         $qty='100|200';
                         $rate='1|2';
                                                         $partyname = 'SUPER METAL INDUSTRIES';
                                                         $paid='Paid';
                         $note='note';
                         */
                         if(empty($compo) || empty($size) || empty($quantity)|| empty($rate))
                         {
                                   echo $result = "empty values passed";
                         }
                         //if PO number is not entered through the mobile app
                         $ponumber="0";

                         //Based on the login names select the company id
                         /*$sql_name="SELECT * FROM customerlogin WHERE name='".$name."'";
                         $sth = $conn_php->prepare($sql_name);
                         $sth->execute();
                         $result = $sth->fetchAll();
                         foreach( $result as $row ) {
                           $companyid = $row['companyname'];
                         }*/

                         //Based on the company id fetch party name, email id and mobile number of the logged in party
                         $sql_cname="SELECT * FROM sundry_debtors WHERE party_name='".$partyname."'";
                         $sth = $conn_php->prepare($sql_cname);
                         $sth->execute();
                         $result = $sth->fetchAll();
                         foreach( $result as $row )
                         {
                                         $companyname =$partyname;
                                         //$emailid = $row['email_id'];
                                         $mobile = $row['Mobile'];
                         }

                         if($booking == "" || $paid == "")
                         {
                                         //From old sales order get booking and freight details
                                         $sql_so_bf="SELECT * FROM sales_orders WHERE name ='".$companyname."' ORDER BY id DESC LIMIT 1";
                                         $sth = $conn_php->prepare($sql_so_bf);
                                         $sth->execute();
                                         $result = $sth->fetchAll();
                                         $count_oldso = 0;
                                         foreach( $result as $row ) 
                                         {
                                                                         $count_oldso++;
                                                                         if($paid == "")
                                                                                         $paid = $row['paid'];
                                         }
                                         //if no previous entry exists in the sales order table for this party for the composition given, initialize the variables
                                         if($count_oldso ==0 )
                                         {
                                                         if($paid == "")
                                                                         $paid = "To_Pay";
                                         }
                         }

                         //Each of the row which includes, compostion, size and quantity is fetched from the concatenated string
                         $explode_composition = explode('|',$compo);
                         $count = count($explode_composition);
                         $explode_size =  explode('|',$size);
                         //$explode_semisize = explode('|',$request->totsemifinalsize);
                         $explode_quantity =  explode('|',$qty);
                         $explode_rate =  explode('|',$rate);
                         $date = date("Y-m-d");
                         $date_with_time = date('Y-m-d H:i:s');

                         $concat_hmr_no = "";
                         $concat_hardness = "";
                         //For each distinct composition, size and quantity, make an entry into sales order individually
                         for($i=0;$i<$count;$i++)
                         {

                                         //old sales_order detail
                                         /*$sql_oldso="SELECT * FROM sales_orders WHERE name='". $companyname."' AND composition='".$explode_composition[$i]."' AND size='".$explode_size[$i]."' ORDER BY id DESC limit 1";

                                         $sth = $conn_php->prepare($sql_oldso);
                                         $sth->execute();
                                         $result = $sth->fetchAll();
                                         $count_oldso=0;

                                         foreach( $result as $row )
                                         {
                                                         $count_oldso++;
                                                         $hardness = $row['hardness'];
                                                         //$paid = $row['paid'];
                                         }

                                         //if no previous entry exists in the sales order table for this party for the composition given, initialize the variables
                                         if($count_oldso == 0 )
                                         {
                                                         $hardness = 0;
                                                         //$paid = 0;
                                         }*/

                                         //fetch hmr number from hardness master record table
                                         $sql_hmr="SELECT * FROM mst_rcd_uts WHERE party_name='".$companyname."' AND composition='".$explode_composition[$i]."' AND size='".$explode_size[$i]."' limit 1";
                                         $sth = $conn_php->prepare($sql_hmr);
                                         $sth->execute();
                                         $result = $sth->fetchAll();

                                         $hmr_count = 0;
                                         foreach( $result as $row )
                                         {
                                           $hmr_no=$row['id'];
                                           $hardness = $row['semi_final'];
                                           $hmr_count++;
                                         }
                                         //if entry does not exist then create a new entry with the partyname, composition and size
                                         if($hmr_count == 0)
                                         {
                                                         $hmr_maxid="SELECT max(id) FROM mst_rcd_uts";
                                                         $sth = $conn_php->prepare($hmr_maxid);
                                                         $sth->execute();
                                                         $result = $sth->fetchAll();
                                                         foreach( $result as $row )
                                                         {
                                                                         $hmrid = $row['max(id)'];
                                                         }
                                                         $hmr_no = ($hmrid + 1);
                                                         $hardness = 0;
                                                         $hmr_insert = "INSERT INTO `mst_rcd_uts`(`modified`, `party_name`, `composition`, `size`, `semi_final`, `min_uts`, `max_uts`, `min_elog`, `max_elog`, `Note`) VALUES ('$date_with_time','$companyname','$explode_composition[$i]','$explode_size[$i]',0,0,0,0,0,0)";
                                                         $stmt = $conn_php->prepare($hmr_insert);
                                                         $stmt->execute();
                                         }

                                         $concat_hmr_no .= $hmr_no.'|';
                                         $concat_hardness .= $hardness.'|';


                         }
                         $concat_hmr_no = rtrim($concat_hmr_no,'|');
                         $concat_hardness = rtrim($concat_hardness,'|');
                 $SO_status ='pending';
                         $abc = '('.$note.')';
           
                try{
                $salesorder_insert = "INSERT INTO `main_sales_inquiry`( `name`,`po_number`,`po_date`,`shippingto`,`so_date`,`composition`, `size`, `hardness`,`quantity`,`rate`,`paid`,`SO_status`, `hmr_no`,`note`,`username`)
                                                                                                                                                                  VALUES ('$companyname','$ponumber','$date','$companyname','$date','$compo','$size','$concat_hardness','$qty','$rate','$paid','pending','$concat_hmr_no','$abc','$name')";
                $stmt = $conn_php->prepare($salesorder_insert);
                   }
                catch(PDOException $e) {
                                                                         // Handle any PDO exceptions
                                                                          echo 'Error: ' . $e->getMessage();
                                                           }
                         if($stmt->execute() == TRUE)
                         {
                                         $result="true";
                         }
                         else
                         {
                                         $result="false";
                         }
                                         // send result back to android
                         echo $result;
                         //if($emailid == '')
                         ///{
                         //$emailid = 'nagashree.iyer@gmail.com';
                         ///}
                         $concat_size = "";
                         for($j=0;$j<$count;$j++)
                         {
                                         if($j < $count-1)
                                         {
                                           if($explode_size[$j] <= 12)
                                                         {
                                                           $concat_size.=$explode_size[$j]."MM".'|';
                                                         }
                                                         else
                                                         {
                                                           $concat_size.=$explode_size[$j]."TH".'|';
                                                         }
                                         }
                                         else
                                         {
                                                         if($explode_size[$j] <= 12)
                                                         {
                                                           $concat_size.=$explode_size[$j]."MM";
                                                         }
                                                         else
                                                         {
                                                           $concat_size.=$explode_size[$j]."TH";
                                                         }
                                         }

                         }
                         /* $comment = "Greetings!
                         M/s. ".$companyname."

                         Please find below the Quotation as per your inquiry

                         Compo : ".$compo."
                         Size : ".$size."
                         Qty : ".$qty." Kgs
                         Rate : ".$rate." Kgs
                         Note : ".$note."
                         
                         Revert back for any query.

                         This quotation is valid till end of day today.

                         Thank You
                         CRM Team
                         Super Metal Industries
                         +91 9979447790
                         info@supermetalind.com
                         www.supermetalind.com";

                         $subject = "Quotation for ".$compo." size - ".%size.;
                         $headers = "From: crmteam.smi@gmail.com" . "\r\n";
                         $data=array(
                           'to_email'=>$emailid,
                           'messages'=>$comment,
                           'subject'=>$subject

                         );
                         mail($emailid, $subject, $comment, $headers); */
         }
         else
         {
                         echo "false";
        }
?> 