<?php
	$servername = "localhost";
	$username = "root";
	$password = "adminadmin";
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
		$partyname = $qty=$_POST['partyname'];
		$booking=$_POST['booking'];
		$paid=$_POST['freight'];
		$note=$_POST['note'];

		//This code is for testing purposes
		/*$name='super';
	$compo='CuSiMn1|CuZn40';
		$size='101/2|12';
	$qty='100|200';
		$ponumber='PO1';
		$note='note';*/
		if(empty($compo) || empty($size) || empty($quantity)|| empty($rate))
		{
			$result = "empty values passed";
		}
		//if PO number is not entered through the mobile app
		if($ponumber == "")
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
			$emailid = $row['email_id'];
			$mobile = $row['Mobile'];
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
		//For each distinct composition, size and quantity, make an entry into sales order individually
		for($i=0;$i<$count;$i++)
		{

			//old sales_order detail
			$sql_oldso="SELECT * FROM sales_orders WHERE name='".$companyname."' AND composition='".$explode_composition[$i]."' AND size='".$explode_size[$i]."' limit 1";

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
			if($count_oldso ==0 )
			{
				//$booking ="none";
				$hardness = 0;
				//$paid = 0;

			}

			//fetch hmr number from hardness master record table
			$sql_hmr="SELECT * FROM mst_rcd_uts WHERE name='".$companyname."' AND composition='".$explode_composition[$i]."' AND size='".$explode_size[$i]."' limit 1";
			$sth = $conn_php->prepare($sql_oldso);
			$sth->execute();
			$result = $sth->fetchAll();
			$hmr_count = 0;
			foreach( $result as $row )
			{
			  $hmr_no=$row['hmr_no'];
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
				$hmr_insert = "INSERT INTO `mst_rcd_uts`(`modified`, `party_name`, `composition`, `size`, `semi_final`, `min_uts`, `max_uts`, `min_elog`, `max_elog`, `Note`) VALUES ('$date_with_time','$companyname','$explode_composition[$i]','$explode_size[$i]',0,0,0,0,0,0)";
				$stmt = $conn_php->prepare($hmr_insert);
				$stmt->execute();
			}

			$concat_hmr_no .= $hmr_no.'|';

		}

		$concat_hmr_no = rtrim($concat_hmr_no,'|');
	    $SO_status ='pending';
		$abc = '('.$note.')';

	   $salesorder_insert = "INSERT INTO `main_sales_orders`( `name`,`po_number`,`po_date`,`shippingto`,`booking`,`so_date`,`composition`, `size`, `hardness`,`quantity`,`rate`,`paid`,`SO_status`, `hmr_no`,`note`,`username`) VALUES ('$companyname','$ponumber','$date','$companyname','$booking','$date','$compo','$size','$hardness','$qty',0,'$paid','pending','$hmr_no','$abc','$name')";
			$stmt = $conn_php->prepare($salesorder_insert);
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
		///if($emailid == '')
		///{
		$emailid = 'info@supermetalind.com' ;//'crmteam.smi@gmail.com';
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
		$comment = "Greetings!
		<br>M/s. ".$companyname."
		<br>We confirm your following purchase order:
		<br>Compo : ".$compo."
		<br>Size : ".$size."
		<br>Qty : ".$qty." Kgs
		<br>Qty : ".$rate." Kgs
		<br>Booking : ".$booking."
		<br>Note : ".$note."
		<br>Revert back for any query.
		<br>Thank You
		<br>CRM Team
		<br>Super Metal Industries";

		$subject = "Purchase order confirmation";
		$headers = "From: info@supermetalind.com" . "\r\n";
		$data=array(
		  'to_email'=>$emailid,
		  'messages'=>$comment,
		  'subject'=>$subject

		);
	}
	else
	{
		echo "false";
	}
?>