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


<script src="https://cdnjs.cloudflare.com/ajax/libs/hammer.js/2.0.8/hammer.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.6.0/Chart.min.js"></script>
<script src='https://npmcdn.com/Chart.Zoom.js@0.3.0/Chart.Zoom.min.js'></script>

<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/chance/1.0.18/chance.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script> -->
<?php
 
  $last_Total_Kg_Melted =  $sql_melting[0]->total_kg;               
  $batch_last           =  $sql_melting[0]->batch_no;    
  $last_compo           =  $sql_melting[0]->compo;    


  $CASTING_STATUS    = $sql6[0]->CASTING_STATUS;
  $reset             = $sql6[0]->RESET_STATUS;
  //$ANNEALING_PROFILE = $sql6[0]->ANNEALING_PROFILE;

 $FURNACE_SV              = $sql3[0]->FURNACE_SV;
 $FURNACE_PV_TOP          = $sql3[0]->FURNACE_PV;
 $MOLTEN_SV               = $sql3[0]->MOLTEN_SV;
 $FURNACE_PV_BOTTOM       = $sql3[0]->MOLTEN_PV;
 $ANNEALING_SV            = $sql3[0]->ANNEALING_SV;
 $ANNEALING_PV            = $sql3[0]->ANNEALING_PV;
 $ANNEALING_OBIT          = $sql3[0]->ANNEALING_OBIT;

 //echo $AnnealingStatus;

 if($AnnealingStatus == 'started' || $AnnealingStatus == 'Started')
 {
  $AnnealingStatus = 1;
 }
 else
 {
  $AnnealingStatus = 0;
 }


  //Anjali Omkar : 06-06-2022 : SMI -142 : Display binary form of annealing obit column

   $temp_ANNEALING_OBIT    =  decbin($ANNEALING_OBIT);           // convert obit decimal value to binary
  
  $finalbinarynumber      = (string)$temp_ANNEALING_OBIT;       // typecast to string
 
  $temp_ANNEALING_OBIT2   = str_split($temp_ANNEALING_OBIT);    // find no.of no of bits in binary number 
 
  $zerostring = '';

  //echo  sizeof($temp_ANNEALING_OBIT2);

  $noofzeros_to_append    = 16 - sizeof($temp_ANNEALING_OBIT2);  // find no of zeros to append to binary number
  
  for($m=0 ; $m < $noofzeros_to_append ; $m++)
     {
        $zerostring.= "0";
     }

  $finalbinarynumber2    = $zerostring.$finalbinarynumber;    //append calculated zeros

  $binarynumber_arr      = str_split($finalbinarynumber2);

  //print_r(sizeof($binarynumber_arr)); //echo exit;


  /*  for($n=0 ; $n < sizeof($binarynumber_arr) ; $n++)
   {
     echo $n.'_'.$binarynumber_arr[$n]; echo "<br>";
   }  */

 $time_stamp              = $sql3[0]->TIME_MTD;
 $WATER_INLET_TEMPERATURE = $sql3[0]->WATER_INLET_TEMP_PV;    

//$ANNEALING_PROFILE = $sql6[0]->ANNEALING_PROFILE;
//    $fetch_annealing_profile[0]->profile_id;

  $Hardness =   $fetch_annealing_profile[0]->hardness;

  if($Hardness == 'R')
  {
    $ANNEALING_PROFILE = 'Raw';
  }
  else if($Hardness == 'S')
  {
    $ANNEALING_PROFILE = 'Semi-Final';
  }
  else if($Hardness == 'D')
  {
    $ANNEALING_PROFILE = 'Dead Soft';
  }
 

?>

<div class='container-fluid'>
<form method="post"  name="myform" class="form-inline" autocomplete='off' style='min-height:1500px'>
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
<br>

<div  class='table-responsive' style='width:100%;margin:0;padding:0;overflow-x:auto;overflow-y:auto;border:1px solid #ddd;padding:0px'>
    <table id='example2' class='table-condensed table-bordered table-fixed-header table-hover table-responsive ' style="border:1px solid #ddd;">
								<tr>
									
									<td colspan="2">An_no - <?php echo $annealing_data[0]->An_no ; ?> &nbsp;&nbsp; Time - <?php echo $FetchMaxRecTime[0]->TIME_MTD ;?>  &nbsp;&nbsp; ANNEALING PROFILE - <?php echo $ANNEALING_PROFILE;?></td>
								</tr>
								<tr>
								
									<td>Annealing SV</td>
									<td>Annealing PV</td>
									<!-- <td>Annealing OBIT</td> -->

								</tr>
								<tr>
								
									<td><label><?php echo $ANNEALING_SV;?></label></td>
									<td><label><?php echo $ANNEALING_PV;?></label></td>
									<!-- <td><label><?php //echo $ANNEALING_OBIT;?></label></td> -->
									
							
								</tr>
	</table>
</div>  
<br><br>
<div class="container-fluid" >
<canvas id="myChart" ></canvas>
</div> 

<br><br>
<div class="container">
<!-- <div class="flex-item-left" > -->


    <table id='example2' class='table-condensed table-bordered table-hover table-responsive' >
                  <?php if ($binarynumber_arr[15] == 1) {  ?>
                  <tr>
									<td style="width:15%">out1_led_bit0</td>                                             
									<td style="width:75%;vertical-align:top">OUT1 LED is ON</td>
                  </tr> 
                  <?php } ?>

                  <?php if ($binarynumber_arr[14] == 1) {  ?>
                  <tr>
									<td style="width:15%">out2_led_bit1</td>                                        
									<td style="width:75%;vertical-align:top">OUT2 LED is ON</td>
                  </tr> 
                  <?php } ?>

                  <?php if ($binarynumber_arr[13] == 1) {  ?>
                  <tr>
									<td style="width:15%">AT_led_bit2</td>                                                 
									<td style="width:75%;vertical-align:top">Auto tuning LED is ON</td>
                  </tr> 
                  <?php } ?>
                 
                  <?php if ($binarynumber_arr[12] == 1) {  ?>
                  <tr>
									<td style="width:15%">al1_led_bit3</td>                                                 
									<td style="width:75%;vertical-align:top">Alarm 1 LED is ON</td>
                  </tr> 
                  <?php } ?>

                  <?php if ($binarynumber_arr[11] == 1) {  ?>
                  <tr>
									<td style="width:15%">al2_led_bit4</td>                                                
									<td style="width:75%;vertical-align:top">Alarm 1 LED is ON</td>
                  </tr> 
                  <?php } ?>

                  <?php if ($binarynumber_arr[10] == 1) {  ?>
                  <tr>
									<td style="width:15%">al3_led_bit5</td>                                                
									<td style="width:75%;vertical-align:top">Alarm 3 LED is ON</td>
                  </tr> 
                  <?php } ?>

                  <?php if ($binarynumber_arr[9] == 1) {  ?>
                  <tr>
									<td style="width:15%">pro_led_bit6</td>                                                
									<td style="width:75%;vertical-align:top">Program LED is ON</td>
                  </tr> 
                  <?php } ?>

                  <?php if ($binarynumber_arr[8] == 1) {  ?>
                  <tr>
									<td style="width:15%">MAN_led_bit7</td>                                                
									<td style="width:75%;vertical-align:top">MAN LED is ON</td>
                  </tr> 
                  <?php } ?>


                  <?php if ($binarynumber_arr[7] == 1) {  ?>
                  <tr>
									<td style="width:15%">Message IN1E_led_bit8</td>                                                
									<td style="width:75%;vertical-align:top">Message IN1E LED is ON</td>
                  </tr> 
                  <?php } ?>

                  <?php if ($binarynumber_arr[6] == 1) {  ?>
                  <tr>
									<td style="width:15%">Message ADCF_led_bit9</td>                                                
									<td style="width:75%;vertical-align:top">Message IN1E LED is ON</td>
                  </tr> 
                  <?php } ?>

                  <?php if ($binarynumber_arr[5] == 1) {  ?>
                  <tr>
									<td style="width:15%">Message ADCF_led_bit9</td>                                                
									<td style="width:75%;vertical-align:top">Message ADCF LED is ON</td>
                  </tr> 
                  <?php } ?>

                  <?php if ($binarynumber_arr[4] == 1) {  ?>
                  <tr>
									<td style="width:15%">Message CJCE_led_bit10</td>                                                
									<td style="width:75%;vertical-align:top">Message CJCE LED is ON</td>
                  </tr> 
                  <?php } ?>

                  <?php if ($binarynumber_arr[3] == 1) {  ?>
                  <tr>
									<td style="width:15%">uuu1_bit12</td>                                                
									<td style="width:75%;vertical-align:top">uuu1 LED is ON. PV exceeded Upper Set Point Limit</td>
                  </tr> 
                  <?php } ?>

                  <?php if ($binarynumber_arr[2] == 1) {  ?>
                  <tr>
									<td style="width:15%">nnn1_bit13</td>                                                
									<td style="width:75%;vertical-align:top">nnn1 LED is ON . PV is under Lower Set Point Limit</td>
                  </tr> 
                  <?php } ?>

                  <?php if ($binarynumber_arr[1] == 1) {  ?>
                  <tr>
									<td style="width:15%">uuu2_bit14</td>                                                
									<td style="width:75%;vertical-align:top">uuu2 LED is ON . </td>
                  </tr> 
                  <?php } ?>

                  <?php if ($binarynumber_arr[0] == 1) {  ?>
                  <tr>
									<td style="width:15%">nnn2_bit15</td>                                                
									<td style="width:75%;vertical-align:top">nnn2 LED is ON . </td>
                  </tr> 
                  <?php } ?>



</table>     
</div>  

<!-- </div> -->
</form>
</div>
<script>

  //AnnealingSVQry','TimeStampQry
let AnnealingSVArr =   JSON.parse('<?php echo json_encode($AnnealingSVQry); ?>');
let TimeStampArr   =   JSON.parse('<?php echo json_encode($TimeStampQry); ?>');

let AnnealingPvarr = JSON.parse('<?php echo json_encode($AnnealingPvarr); ?>');
let xValues        = JSON.parse('<?php echo json_encode($xaxisvals); ?>');
var difference    =  <?php echo json_encode($difference); ?>;
let temp_timeframearr =  JSON.parse('<?php echo json_encode($temp_timeframearr); ?>');

let AnnealingStatus = JSON.parse(<?php echo $AnnealingStatus; ?>);

console.log(AnnealingStatus);

var vborderColor = '';
var textStatus = '';
if(AnnealingStatus == 1)
{
vborderColor = 'green';
textStatus   = 'Started';
}
else
{
vborderColor = 'red';
textStatus   = 'Completed';
}

//============================================================================================

var  labels = [];
Object.keys(AnnealingPvarr).forEach(function(key) {
  labels.push(key); // copy all annealing numbers
})

var  labels2 = [];
Object.keys(AnnealingSVArr).forEach(function(key) {
  labels2.push(key); // copy all annealing numbers
})

var labels3  = [];
Object.keys(TimeStampArr).forEach(function(key) {
  labels3.push(key); // copy all annealing numbers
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
    var differencelabel = 'Annealing No.' + labels[0] + ' : ' + difference + ' Status : ' + textStatus  ;    // make label for relevent an no and assign it to obj property
  }
  else
  {
    var differencelabel = 'Annealing No.' + labels[0] + ' : ' + difference + ' Status : ' + textStatus  ; 
  }



ctx = document.getElementById("myChart").getContext("2d"); 


var myLineChart = new Chart(ctx,{                         // draw the graph
    type: 'line',
    data: {
    labels: temp_timeframearr,
    datasets: [{  
      label:differencelabel,   
      data: k,
      borderColor: vborderColor,
      fill: true
    }]
  },
  options: {
    legend: {display: true 
    
    },
    tooltips: {
        callbacks: {
            label: function(tooltipItem) {
                console.log(tooltipItem);
                return "Annealing PV : " + Number(tooltipItem.yLabel);
            }
        }
    },
    
    scales: {
                   
                    yAxes: [{
                            display: true,
                            ticks: {
                                beginAtZero: true,
                                stepSize: 25                           
                               // max: 600
                            }
                        }]
                },
          pan: {
         enabled: true,
         mode: 'xy',
      },
      zoom: {
         enabled: true,
         mode: 'xy',
      }

              
  }
});

</script>

@stop
@section('js')




@endsection