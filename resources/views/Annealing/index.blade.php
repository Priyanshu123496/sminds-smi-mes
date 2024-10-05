@extends ('shopfloor.Shopfloorhome')
@section('section')
<form method="post" id="annealingForm" action="{{action('AnnealingController@index')}}" class="form" enctype='multipart/form-data'>

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<div class="container-fluid">

    <font size='5px'><b>तपाई डेटा</b></font>
        
  <hr/>

    </div>
    <center>
  		

      <?php  //date("h:i");?>

  			<table class='table-bordered table-condensed' style='width:100%'>
        <thead>
  			<tr>
        <th >An no<br>(तपाई न)</th>
				<th>Date<br>(तारीख)</th>
			  <th>Heat on Time<br>(तपाई शुरू टाइम )</th>
        <th>Start Reading<br>(तपाइ<br>चालू<br>रीडिंग)</th>
				<th>Heat off Time<br>(तपाई ख़तम टाइम )</th>
        <th>Stop Reading<br>(तपाइ ख़तम रीडिंग)</th>
        <th>Total Amp<br>(टोटल रीडिंग)</th>
        <th>Annealing Type<br>(तपाइ प्रकार)</th>
				<th>WO 1<br>(वर्क आर्डर 1)</th>
			  <th>Size 1<br>(साइज 1)</th>
				<th>WT 1<br>(वजन 1)</th>
				<th>WO 2<br>(वर्क आर्डर न.2)</th>
				<th>Size 2<br>(साइज 2)</th>
				<th>WT 2<br>(वजन 2)</th>
				<th>WO 3<br>(वर्क आर्डर न.3)</th>
				<th>Size 3<br>(साइज 3)</th>
				<th>WT 3<br>(वजन 3)</th>
				<th>WO 4<br>(वर्क आर्डर न.4)</th>
				<th>Size 4<br>(साइज 4)</th>
			  <th>WT 4<br>(वजन 4)</th>
				<th>WO 5<br>(वर्क आर्डर न.5)</th>
				<th>Size 5<br>(साइज 5)</th>
				<th>WT 5<br>(वजन 5)</th>
				<th>Total<br>(टोटल वजन)</th>
        <th>Status<br>(तपाई शुरू)</th>
        <th>Note</th>
        <th></th>
  			</tr>
</thead>
<tbody>

  				<?php
          if($flag==1)
           {
            $i = 0;
             foreach($annealing_data AS $key => $value)
             {
               if($annealing_data[$key]->status == "mis-comp" || $annealing_data[$key]->status == "mis-hardness" || $annealing_data[$key]->status == "mis-profile" || $annealing_data[$key]->status == "mis-size")
               {
                echo "<tr style='color: #fff; background: red;'>";
              }
              else {
                echo "<tr>";
              }
                echo "<td>".$annealing_data[$key]->An_no."</td>";
                echo "<td>".date('d-m-Y' , strtotime($annealing_data[$key]->date))."</td>";
                echo "<td>".$annealing_data[$key]->Heat_on_Time."</td>";?>
                <td><input type='number' step='1' name='start_reading[<?php echo $annealing_data[$key]->an_id;?>]' id='start_reading<?php echo $i;?>' value=<?php echo $annealing_data[$key]->start_reading; ?> class='form-control input-sm' style='width:50px' /></td><?php
                echo "<td>".$annealing_data[$key]->Heat_off_Time."</td>";?>
                <td><input type='number' step='1' name='stop_reading[<?php echo $annealing_data[$key]->an_id;?>]' id='stop_reading<?php echo $i;?>' value=<?php echo $annealing_data[$key]->stop_reading; ?> class='form-control input-sm' style='width:50px'/></td>
                <td><?php if((float)$annealing_data[$key]->stop_reading <=0 || (float)$annealing_data[$key]->stop_reading =='') { ?>0 <?php } else { echo (float)$annealing_data[$key]->stop_reading - (float)$annealing_data[$key]->start_reading; } ?></td>
                <td><?php if($annealing_data[$key]->annealing_type == 'NA') { echo 'तपाइ  मास्टर  में नाम एंटर करे , नाम उपलब्ध नहीं है ';}else {  echo $annealing_data[$key]->annealing_type;  } ?></td>
                
                <?php
                
                
                if($annealing_data[$key]->M_O_No_1 != "")
                {
                  $an = $annealing_data[$key]->M_O_No_1;
                  $an_arr = explode ("--", $an);
                  echo "<td>".($an_arr[0]%1000)."--".$an_arr[1]."</td>";
                }
                else {
                  echo "<td></td>";
                }
                echo "<td>".$annealing_data[$key]->Size_1."</td>";
                echo "<td>".$annealing_data[$key]->W_T_1."</td>";
                if($annealing_data[$key]->M_O_No_2 != "")
                {
                  $an = $annealing_data[$key]->M_O_No_2;
                  $an_arr = explode ("--", $an);
                  echo "<td>".($an_arr[0]%1000)."--".$an_arr[1]."</td>";
                }
                else {
                  echo "<td></td>";
                }
                echo "<td>".$annealing_data[$key]->Size_2."</td>";
                echo "<td>".$annealing_data[$key]->W_T_2."</td>";
                if($annealing_data[$key]->M_O_No_3 != "")
                {
                  $an = $annealing_data[$key]->M_O_No_3;
                  $an_arr = explode ("--", $an);
                  echo "<td>".($an_arr[0]%1000)."--".$an_arr[1]."</td>";
                }
                else {
                  echo "<td></td>";
                }
                echo "<td>".$annealing_data[$key]->Size_3."</td>";
                echo "<td>".$annealing_data[$key]->W_T_3."</td>";
                if($annealing_data[$key]->M_O_No_4 != "")
                {
                  $an = $annealing_data[$key]->M_O_No_4;
                  $an_arr = explode ("--", $an);
                  echo "<td>".($an_arr[0]%1000)."--".$an_arr[1]."</td>";
                }
                else {
                  echo "<td></td>";
                }
                echo "<td>".$annealing_data[$key]->Size_4."</td>";
                echo "<td>".$annealing_data[$key]->W_T_4."</td>";
                if($annealing_data[$key]->M_O_No_5 != "")
                {
                  $an = $annealing_data[$key]->M_O_No_5;
                  $an_arr = explode ("--", $an);
                  echo "<td>".($an_arr[0]%1000)."--".$an_arr[1]."</td>";
                }
                else {
                  echo "<td></td>";
                }
                echo "<td>".$annealing_data[$key]->Size_5."</td>";
                echo "<td>".$annealing_data[$key]->W_T_5."</td>";
                echo "<td>".$annealing_data[$key]->Total."</td>";
                echo "<td>".$annealing_data[$key]->status."</td>";
                echo "<td style='width:110px'>";
                $note =  '';
               
                $semi_final_array = [];
                $size_array = [];
                $wo_array = [];

                if($annealing_data[$key]->status == 'mis-size')
                {
                  foreach($annnealing_wos_data as $pk => $pval)
                  {     
                   if($annnealing_wos_data[$pk]->an_id == $annealing_data[$key]->an_id)
                      {                         
                          //$semi_final_array[] = $annnealing_wos_data[$pk]->semi_final;
                          //$size_array[] = $annnealing_wos_data[$pk]->size;
                         
                          if((float)$annnealing_wos_data[$pk]->size < (float)$annnealing_wos_data[$pk]->semi_final)
                          {
                            $wo_array[] = $annnealing_wos_data[$pk]->WO;
                            
                          }
                          
                      }
                  }
                  $wo_list = implode(', ', $wo_array);
                  $note = "वर्क आर्डर न. $wo_list में अभी की साइज वर्क आर्डर के सेमीफइनल साइज से काम नहीं होनी चाहिए ";
                }

                if($annealing_data[$key]->status == 'mis-comp')
                {
                  $note = "कॉपर पीतल और ब्रोंज में से कोई एक मटेरियल की ही तपाई एक साथ हो सकती है। ";
                }
                if($annealing_data[$key]->status == 'mis-hardness')
                {
                  $note = "Two different types of hardness combination compositions entered together";
                }
                echo $note;
                echo "</td>";
                echo "<td style='width:85px'>";

                if($annealing_data[$key]->status == 'created')
                {
                  ?>
                   <button type='submit' name='start[]' id="submit" class='btn-success btn-xs' value="<?php echo $annealing_data[$key]->an_id;?>" >START</button> 
                  <button type='submit' name='delete[]' id="submit" class='btn-danger btn-xs' value="<?php echo $annealing_data[$key]->an_id;?>" ><i class="fa fa-trash-o"></i></button>
                  
                  <?php
                }
                if($annealing_data[$key]->status == 'started')
                {
                  ?>
                   <button type='submit' name='stop[]' id="submit"  class='btn-danger btn-xs'  value="<?php echo $annealing_data[$key]->an_id;?>" >STOP</button>
                  <!-- <input type='submit' name='submit' id="submit" value='STOP' > -->
                  <input type='hidden' name='anidhidden[]' id='anidhidden' value="<?php echo $annealing_data[$key]->an_id;?>" />
                  <?php
                }
                echo "</td>";
                echo "</font>";
                echo "</tr>";
                $i++;
             }//endforeach
           }//end if flag
           else
         		{
         			echo "<tr>";
         			echo "<td colspan='20'>";
         			echo "<center>Database is empty</center>";
         			echo "</td>";
         			echo "</tr>";
         		}
?>
  			</tr>
      </tbody>
    </table>
    <br>

    <input type='submit' name='submit' id='submit' value='Save Reading' class='btn btn-primary' onclick='return validate_savereading();' />
    <br><br><br>
    <div style="color:#0000FF">
      <center>
        तपाई न.<br>(An no)<br>
        <select  name="tapai_no" id="tapai_no" onchange="showUser(this)" style="width:110px; height:50px; font-size:24;">
           <option value="">Select</option>
            <?php

                // Iterating through the  array
                foreach($annealing_data_created AS $key => $value)
                {
                  ?>
                  <option value="<?php echo $annealing_data_created[$key]->An_no; ?>"><?php echo $annealing_data_created[$key]->An_no; ?></option>
                  <?php
                }
             ?>
             <option value="<?php echo $ann_id_max; ?>"><?php echo $ann_id_max; ?></option>
           </select>
      </center>
      </div>
      <br><br>
      <div id="txtHint" style="color:#0000FF"></div>
  </form>

@stop
</div>
<!-- after entering annealing number display the data -->
<script>
  /**
     $sensor_weight = $request->weight;
   $deviceid      = $request->devid;
   $screen        = $request->screen;
   $pinv_id       = $request->tapai_no;
   $poid         = $request->woid;
   $table_name    = $request->table_name;
   
   function insert_weight_entry(weight , deviceid , screen_name , vtapai_no ,  woid , vempty_param )
{
	//alert(weight);
	if (window.XMLHttpRequest)
	{
		// code for IE7+, Firefox, Chrome, Opera, Safari
		xmlhttp=new XMLHttpRequest();
	} 
	else 
	{ // code for IE6, IE5
		xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
	}

	xmlhttp.onreadystatechange=function() 
	{
		if (this.readyState==4 && this.status==200)
		{
			alert(this.responseText);
			console.log('data inserted');
		}
	}
	xmlhttp.open("GET","/Inward/insert_weight_entry?weight=" + weight + "&devid=" + deviceid + "&screen=" + screen_name + "&tapai_no=" + tapai_no + "&woid=" + woid + "&table_name=" + 'annealing'  ,true);
	xmlhttp.send();
}  
   
   */
//===========================================================================================================
function validate_savereading()
{
  
  var isValid = 0;
    var index = 1;

    for(i=0 ; i<3 ; i++) 
    {
          id1 = 'start_reading' + i;
          id2 = 'stop_reading' + i;
          var startReading = document.getElementById(id1).value;
          var stopReading = document.getElementById(id2).value;
          
          if ((startReading > 0) || (stopReading > 0) )
           {
            //alert(isValid);
            isValid = 1;
            break;
           }

        
    }

    if (isValid == 0) {
        alert('At least one textbox must be filled with a non-zero number.');
        return false; // Prevent form submission
    }
   else
   {
       return true; // Allow form submission
   }
   
}



//============================================================================================================ 

	function showUser(str) {
    //var maxid =document.getElementById("ann_max").value;
  if (str.value=="" || str.value=="no") {
    document.getElementById("txtHint").innerHTML="";
    return;
  }
  
  if (window.XMLHttpRequest) {
    // code for IE7+, Firefox, Chrome, Opera, Safari
    xmlhttp=new XMLHttpRequest();
  } else { // code for IE6, IE5
    xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }
  xmlhttp.onreadystatechange=function() {
    if (this.readyState==4 && this.status==200) {
      document.getElementById("txtHint").innerHTML=this.responseText;
    }
  }
  xmlhttp.open("GET","Annealing/data?q="+str.value,true);
  xmlhttp.send();
}
//===============================================================================================================

</script>

<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.4.4/jquery.min.js"></script>
  <!-- For total weight -->
<script type="text/javascript">
function sum() {
       var t1 = document.getElementById('txt1').value;
       var t2 = document.getElementById('txt2').value;
       var t3 = document.getElementById('txt3').value;
       var t4 = document.getElementById('txt4').value;
       var t5 = document.getElementById('txt5').value;


       if (t1 == "")
           t1 = 0;
       if (t2 == "")
           t2 = 0;
	   if (t3 == "")
           t3 = 0;
       if (t4 == "")
           t4 = 0;
	    if (t5 == "")
           t5 = 0;

       var result = parseFloat(t1) + parseFloat(t2) + parseFloat(t3) + parseFloat(t4) + parseFloat(t5);
       if (!isNaN(result)) {
           document.getElementById('total').value = result;
       }
   }
   </script>
  <!-- For total AMP data -->
   <script>

   function sub() {
       var t1 = document.getElementById('read_start').value;
       var t2 = document.getElementById('read_stop').value;
       var result = parseFloat(t2) - parseFloat(t1);
       if (!isNaN(result)) {
           document.getElementById('total_a').value = result;
       }
   }
</script>
