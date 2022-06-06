@extends('layouts.dashboard')
@section('section')
<style>
    label {
    font-weight: normal;
    font-size: 13px;

}
* {
  box-sizing: border-box;
}

.flex-container {
  display: flex;
  flex-wrap: wrap;
  font-size: 30px;
  text-align: center;
  padding-top:0px;
  margin:0px 
}

.flex-item-left {
 
  flex:36%;
  overflow:auto;
  margin-top:1%;
  margin-right:1%;
}

.flex-item-right {
 
  flex:63%;
  overflow:auto;
  margin-top:1%;
}

/* Responsive layout - makes a one column-layout instead of a two-column layout */
@media (max-width: 800px) {
  .flex-item-right, .flex-item-left {
    flex: 100%;
  }
  .flex-item-left {
	margin-right:0px  
  }
}

</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script>
<?php
 
  $last_Total_Kg_Melted =  $sql_melting[0]->total_kg;               
  $batch_last           =  $sql_melting[0]->batch_no;    
  $last_compo           =  $sql_melting[0]->compo;    


  $CASTING_STATUS    = $sql6[0]->CASTING_STATUS;
  $reset             = $sql6[0]->RESET_STATUS;
  $ANNEALING_PROFILE = $sql6[0]->ANNEALING_PROFILE;

 $FURNACE_SV              = $sql3[0]->FURNACE_SV;
 $FURNACE_PV_TOP          = $sql3[0]->FURNACE_PV;
 $MOLTEN_SV               = $sql3[0]->MOLTEN_SV;
 $FURNACE_PV_BOTTOM       = $sql3[0]->MOLTEN_PV;
 $ANNEALING_SV            = $sql3[0]->ANNEALING_SV;
 $ANNEALING_PV            = $sql3[0]->ANNEALING_PV;
 $ANNEALING_OBIT          = $sql3[0]->ANNEALING_OBIT;


  //Anjali Omkar : 06-06-2022 : SMI -142 : Display binary form of annealing obit column

  $temp_ANNEALING_OBIT    =  decbin($ANNEALING_OBIT);           // convert obit decimal value to binary
  
  $finalbinarynumber      = (string)$temp_ANNEALING_OBIT;       // typecast to string
 
  $temp_ANNEALING_OBIT2   = str_split($temp_ANNEALING_OBIT);    // find no.of no of bits in binary number 
 
  $zerostring = '';

  $noofzeros_to_append    = 8 - sizeof($temp_ANNEALING_OBIT2);  // find no of zeros to append to binary number
  
  for($m=0 ; $m < $noofzeros_to_append ; $m++)
     {
        $zerostring.= "0";
     }

  $finalbinarynumber2    = $zerostring.$finalbinarynumber;    //append calculated zeros

  $binarynumber_arr      = str_split($finalbinarynumber2);



  /* for($n=0 ; $n < sizeof($binarynumber_arr) ; $n++)
   {
     echo $binarynumber_arr[$n]; echo "<br>";
   } */

 $time_stamp              = $sql3[0]->TIME_MTD;
 $WATER_INLET_TEMPERATURE = $sql3[0]->WATER_INLET_TEMP_PV;    

$ANNEALING_PROFILE = $sql6[0]->ANNEALING_PROFILE;

 if($CASTING_STATUS == 1 || $CASTING_STATUS == 2)
{
 $status = "Casting of batch no:".$Batch_No."(". $Grade.") is ON";
}
else
{
 $status = "Melting of batch no:".$Batch_No."(". $Grade.") is ON";
}

if($ANNEALING_PROFILE== "0")
{
 $set = "60/40";
}
elseif($ANNEALING_PROFILE== "1")
{
 $set = "Raw";
}
elseif($ANNEALING_PROFILE== "2")
{
 $set = "63/37";
}
elseif($ANNEALING_PROFILE== "3")
{
 $set = "63/37 thin";
}
elseif($ANNEALING_PROFILE== "4")
{
 $set = "PB-5%";
}
elseif($ANNEALING_PROFILE== "5")
{
 $set = "Not Set";
}
elseif($ANNEALING_PROFILE== "6")
{
 $set = "Not Set";
}
elseif($ANNEALING_PROFILE== "7")
{
 $set = "Not Set";
}
else
{
 $set = "OFF";
}
?>

<div class='container-fluid'>
<form method="post"  name="myform" class="form-inline" autocomplete='off' style='min-height:1000px'>
<div class="tableFixHead" style='padding:0px;margin:0px;'>
      <table  style='padding:0px;margin:0px;'>
          <thead>
  			<tr>
        <th>An no<br>(तपाई न)</th>
				<th>Date<br>(तारीख)</th>
			  <th>Heat on Time<br>(तपाई शुरू टाइम )</th>
				<th>Heat off Time<br>(तपाई ख़तम टाइम )</th>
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
  			</tr>
</thead>
<tbody>

  				<?php
          if($flag==1)
           {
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
                echo "<td>".$annealing_data[$key]->date."</td>";
                echo "<td>".$annealing_data[$key]->Heat_on_Time."</td>";
                echo "<td>".$annealing_data[$key]->Heat_off_Time."</td>";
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
                echo "</font>";
                echo "</tr>";
                //if($annealing_data[$key]->status == "mis-comp" || $annealing_data[$key]->status == "mis-hardness" || $annealing_data[$key]->status == "mis-profile")
                //{


                //}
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

</div>
<br>

<div  class='table-responsive' style='width:100%;margin:0;padding:0;overflow-x:auto;overflow-y:auto;border:1px solid #ddd;padding:0px'>
    <table id='example2' class='table table-bordered table-fixed-header table-hover table-responsive ' style="border:1px solid #ddd;">
								<tr>
									
									<td colspan="3">ANNEALING PROFILE - <?php echo $set;?></td>
								</tr>
								<tr>
								
									<td>Annealing SV</td>
									<td>Annealing PV</td>
									<td>Annealing OBIT</td>

								</tr>
								<tr>
								
									<td><label><?php echo $ANNEALING_SV;?></label></td>
									<td><label><?php echo $ANNEALING_PV;?></label></td>
									<td><label><?php echo $ANNEALING_OBIT;?></label></td>
									
							
								</tr>
	</table>
</div>  
<br>

<div class="flex-container">
<div class="flex-item-left" >
<!-- 
<table id='example2' class='table-condensed table-bordered table-hover table-responsive' >
								<tr>
									<td style="width:15%">out1_led_bit0</td>
                                    <td style="width:10%">//{{ $annealing_bit_data[0]->out1_led }} </td>
									<td style="width:75%;vertical-align:top">OUT1 lamp - Lights when OUT1 is activated</td>
                                </tr> 
                                <tr>   
									<td>out2_led_bit1</td>
                                    <td>//{{ $annealing_bit_data[0]->out2_led }} </td>
									<td  style="vertical-align:top">OUT2 lamp - Lights when OUT2 is activated</td>
                                </tr>
                                <tr>       
									<td>al1_led_bit3</td>
                                    <td>//{{ $annealing_bit_data[0]->al1_led }} </td>
									<td style="vertical-align:top">Alarm 1 lamp - Lights when Alarm 1 is activated</td>
                                </tr>  
                                <tr>  
									<td>al2_led_bit4</td>
                                    <td>//{{ $annealing_bit_data[0]->al2_led }} </td>
									<td style="vertical-align:top">Alarm 2 lamp - Lights when Alarm 2 is activated</td>
                                </tr>  
                                <tr>    
                                    <td>pro_led_bit6</td>
                                    <td>//{{ $annealing_bit_data[0]->pro_led }} </td>
									<td style="vertical-align:top">Program running lamp - Flashes when program is running</td>
                                </tr>
                                <tr>    
                                    <td>uuu1_bit12</td>
                                    <td>//{{ $annealing_bit_data[0]->uuu1 }} </td>
									<td style="vertical-align:top">PV exceeds Upper Set Point Limit</td>
                                </tr> 
                                <tr>    
                                    <td>nnn1_bit13</td>
                                    <td>//{{ $annealing_bit_data[0]->nnn1 }} </td>
									<td style="vertical-align:top"> PV under Lower Set Point Limit</td>
								</tr>
</table> 
    -->

    <table id='example2' class='table-condensed table-bordered table-hover table-responsive' >
								<tr>
									<td style="width:15%">out1_led_bit0</td>
                                    <td style="width:10%">{{ $binarynumber_arr[1]}} </td>
                                    <td style="width:10%">{{ $binarynumber_arr[7]}} </td>
									<td style="width:75%;vertical-align:top">OUT1 lamp - Lights when OUT1 is activated</td>
                                </tr> 
                                <tr>   
									<td>out2_led_bit1</td>
                                    <td>{{ $binarynumber_arr[2]}}  </td>
                                    <td>{{ $binarynumber_arr[6]}}  </td>
									<td  style="vertical-align:top">OUT2 lamp - Lights when OUT2 is activated</td>
                                </tr>
                                <tr>       
									<td>al1_led_bit3</td>
                                    <td>{{ $binarynumber_arr[3]}}  </td>
                                    <td>{{ $binarynumber_arr[5]}}  </td>
									<td style="vertical-align:top">Alarm 1 lamp - Lights when Alarm 1 is activated</td>
                                </tr>  
                                <tr>  
									<td>al2_led_bit4</td>
                                    <td>{{ $binarynumber_arr[4]}}  </td>
                                    <td>{{ $binarynumber_arr[4]}}  </td>
									<td style="vertical-align:top">Alarm 2 lamp - Lights when Alarm 2 is activated</td>
                                </tr>  
                                <tr>    
                                    <td>pro_led_bit6</td>
                                    <td>{{ $binarynumber_arr[5]}}  </td>
                                    <td>{{ $binarynumber_arr[3]}}  </td>
									<td style="vertical-align:top">Program running lamp - Flashes when program is running</td>
                                </tr>
                                <tr>    
                                    <td>uuu1_bit12</td>
                                    <td>{{ $binarynumber_arr[6]}}  </td>
                                    <td>{{ $binarynumber_arr[2]}}  </td>
									<td style="vertical-align:top">PV exceeds Upper Set Point Limit</td>
                                </tr> 
                                <tr>    
                                    <td>nnn1_bit13</td>
                                    <td>{{ $binarynumber_arr[7]}}  </td>
                                    <td>{{ $binarynumber_arr[1]}}  </td>
									<td style="vertical-align:top"> PV under Lower Set Point Limit</td>
								</tr>
</table>     
</div>  
<div class="flex-item-right" >
<canvas id="myChart" ></canvas>
</div> 

</div>
</form>
</div>
<script>

let AnnealingPvarr = JSON.parse('<?php echo json_encode($AnnealingPvarr); ?>');
let xValues        = JSON.parse('<?php echo json_encode($xaxisvals); ?>');
var difference    =  <?php echo json_encode($difference); ?>;


//============================================================================================

var  labels = [];
Object.keys(AnnealingPvarr).forEach(function(key) {
  labels.push(key); // copy all annealing numbers
})

var y = [];
var k = [];

Object.keys(AnnealingPvarr).forEach(function(key) {
  y.push(AnnealingPvarr[key]); // copy all annealing numbers
})


  for(j=0; j< y[0].length ; j++)   // copy all annealingpv values  in array
  {
    k.push(y[0][j]);
  }

  
if(difference != 'NA')
  {
    var differencelabel = 'Annealing No.' + labels[0] + ' : ' + difference + 'minutes';    // make label for relevent an no and assign it to obj property
  }
  else
  {
    var differencelabel = 'Annealing No.' + labels[0] + ' : ' + difference + 'minutes' ; 
  }



ctx = document.getElementById("myChart").getContext("2d"); 


var myLineChart = new Chart(ctx,{                         // draw the graph
    type: 'line',
    data: {
    labels: xValues,
    datasets: [{  
      label:differencelabel,   
      data: k,
      borderColor: "red",
      fill: true
    }]
  },
  options: {
    legend: {display: true}
  }
});

</script>

@stop
@section('js')




@endsection