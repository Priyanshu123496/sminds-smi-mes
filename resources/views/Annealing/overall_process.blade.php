@extends('layouts.dashboard')
@section('section')
<style>
	
    label {
    font-weight: normal;
    font-size: 13px;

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
 
  flex:63%;
  overflow:auto;
  margin-top:1%;
  margin-right:1%;
}

.flex-item-right {
 
  flex: 36%;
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
<?php 
$WATER_OUTLET_TEMPERATURE_1 = $sql_casting_water_parameters[0]->WATER_OUTLET_TEMPERATURE_1;
$WATER_OUTLET_TEMPERATURE_2 = $sql_casting_water_parameters[0]->WATER_OUTLET_TEMPERATURE_2;
$WATER_OUTLET_TEMPERATURE_3 = $sql_casting_water_parameters[0]->WATER_OUTLET_TEMPERATURE_3;
$WATER_OUTLET_TEMPERATURE_4 = $sql_casting_water_parameters[0]->WATER_OUTLET_TEMPERATURE_4;
$WATER_OUTLET_TEMPERATURE_5 = $sql_casting_water_parameters[0]->WATER_OUTLET_TEMPERATURE_5;
$WATER_OUTLET_TEMPERATURE_6 = $sql_casting_water_parameters[0]->WATER_OUTLET_TEMPERATURE_6;
$WATER_OUTLET_TEMPERATURE_7 = $sql_casting_water_parameters[0]->WATER_OUTLET_TEMPERATURE_7;
$WATER_OUTLET_TEMPERATURE_8 = $sql_casting_water_parameters[0]->WATER_OUTLET_TEMPERATURE_8;
$WATER_OUTLET_TEMPERATURE_A = $sql_casting_water_parameters[0]->WATER_OUTLET_TEMPERATURE_A;
$WATER_OUTLET_TEMPERATURE_B = $sql_casting_water_parameters[0]->WATER_OUTLET_TEMPERATURE_B;

$WEIGHT_1 = round($sql_weight_of_casted_wire[0]->WEIGHT_1,1);
$WEIGHT_2 = round($sql_weight_of_casted_wire[0]->WEIGHT_2,1);
$WEIGHT_3 = round($sql_weight_of_casted_wire[0]->WEIGHT_3,1);
$WEIGHT_4 = round($sql_weight_of_casted_wire[0]->WEIGHT_4,1);
$WEIGHT_5 = round($sql_weight_of_casted_wire[0]->WEIGHT_5,1);
$WEIGHT_6 = round($sql_weight_of_casted_wire[0]->WEIGHT_6,1);
$WEIGHT_7 = round($sql_weight_of_casted_wire[0]->WEIGHT_7,1);
$WEIGHT_8 = round($sql_weight_of_casted_wire[0]->WEIGHT_8,1);



//Anjali Omkar:11-05-2022: Calculate the total weight in blade instead of table column value 
//$TOTAL_WEIGHT = round($sql_weight_of_casted_wire[0]->TOTAL_WEIGHT,1 );// 

$TOTAL_WEIGHT = $WEIGHT_1 + $WEIGHT_2 + $WEIGHT_3 + $WEIGHT_4 + $WEIGHT_5 + $WEIGHT_6 + $WEIGHT_7 + $WEIGHT_8;

$coil_alarm[1] = $sql_alarm[0]->LENGTH_1;
$coil_alarm[2] = $sql_alarm[0]->LENGTH_2;
$coil_alarm[3] = $sql_alarm[0]->LENGTH_3;
$coil_alarm[4] = $sql_alarm[0]->LENGTH_4;
$coil_alarm[5] = $sql_alarm[0]->LENGTH_5;
$coil_alarm[6] = $sql_alarm[0]->LENGTH_6;
$coil_alarm[7] = $sql_alarm[0]->LENGTH_7;
$coil_alarm[8] = $sql_alarm[0]->LENGTH_8;

for($i = 1;$i<9;$i++)
	{
		if($coil_alarm[$i] == 1)
		{
			$td_bg[$i] = "<tr style='color: #fff; background: red;'>";
		}
		else{
			$td_bg[$i]  = "<tr style='color: #fff; background: green;'>";
		}
	}

    $FURNACE_SV        = $sql3[0]->FURNACE_SV;
    $FURNACE_PV_TOP    = $sql3[0]->FURNACE_PV;
    $MOLTEN_SV         = $sql3[0]->MOLTEN_SV;
    $FURNACE_PV_BOTTOM = $sql3[0]->MOLTEN_PV;
    $ANNEALING_SV      = $sql3[0]->ANNEALING_SV;
    $ANNEALING_PV      = $sql3[0]->ANNEALING_PV;
    $ANNEALING_OBIT    = $sql3[0]->ANNEALING_OBIT;
    $time_stamp        = $sql3[0]->TIME_MTD;
    $WATER_INLET_TEMPERATURE = $sql3[0]->WATER_INLET_TEMP_PV;    

	$ANNEALING_PROFILE = $sql6[0]->ANNEALING_PROFILE;

	$MoltenSVPV_difference = abs($MOLTEN_SV - $FURNACE_PV_BOTTOM); 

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
<form method="post"  name="myform" class="form-inline" style='min-height:1500px'>
<input type="hidden"  name="_token" value="{{ csrf_token() }}">


<center>
<font size='5px'><b>Overall Production Data</b></font>
</center>
<br>   

<div  class='table-responsive' style='width:100%;margin:0;padding:0;overflow-x:auto;overflow-y:auto;border:1px solid #ddd;padding:0px'>
    <table id='example2' class='table table-bordered table-fixed-header table-hover table-responsive ' style="border:1px solid #ddd;">
								<tr>
									<td><?php echo $status;?><br>Last Batch_No <?php echo $batch_last; ?>(<?php echo $last_compo; ?>) had <br>Total_Kg_Melted <?php echo $last_Total_Kg_Melted; ?> & Total_Kg_Casted <?php echo round($total_casted_wt,2); ?>  </td>
									<td colspan="3">Timestamps :<b>
									<?php echo $time_stamp;?></b></td>
									<td colspan="2">ANNEALING PROFILE - <?php echo $set;?></td>
								</tr>
								<tr>
									<td>MOLTEN <br>TEMP TOP(°C) SV & PV</td>
									<td>MOLTEN <br>TEMP BOTTOM(°C) SV & PV</td>
									<td>WATER <br>INLET TEMP</td>
									<td>Annealing <br>SV</td>
									<td>Annealing <br>PV</td>
									<td>Annealing <br>OBIT</td>

									<!--<td>Furnance <br>Temperature</td>-->
								</tr>
								<tr>
									<td><label><?php echo $FURNACE_SV." | ". $FURNACE_PV_TOP?></label></td>
									<td><label><?php echo $MOLTEN_SV." | ". $FURNACE_PV_BOTTOM;?></label></td>
									<td><label><?php echo $WATER_INLET_TEMPERATURE;?></label></td>
									<td><label><?php echo $ANNEALING_SV;?></label></td>
									<td><label><?php echo $ANNEALING_PV;?></label></td>
									<td><label><?php echo $ANNEALING_OBIT;?></label></td>
									
									<!--<td><label>FT</label></td>-->
								</tr>
	</table>
</div>  
<br>
<div class="flex-container">
                    <div class="flex-item-left" >
						<table id='example2' class='table table-bordered table-fixed-header table-hover table-responsive '  >
								<tr>
									<td></td>
									<td>TEMP. OF OUTLET<br>WATER (°C)</td>
									<td>TOTAL WIRE <br>DRAWN (KG)</td>
									<!--<td>Batch Running status (mm)</td>-->

								</tr>
								<tr>
									<td>LINE A</td>
									<td><label><?php echo $WATER_OUTLET_TEMPERATURE_A;?></label></td>
									<td></td>
								</tr>
								<?php echo $td_bg[1];?>
									<td>LINE 1</td>
									<td><label><?php echo $WATER_OUTLET_TEMPERATURE_1;?></label></td>
									<td><label><?php echo $WEIGHT_1;?></label></td>
								</tr>
								<?php echo $td_bg[2];?>
									<td>LINE 2</td>
									<td><label><?php echo $WATER_OUTLET_TEMPERATURE_2;?></label></td>
									<td><label><?php echo $WEIGHT_2;?></label></td>
								</tr>
								<?php echo $td_bg[3];?>
									<td>LINE 3</td>
									<td><label><?php echo $WATER_OUTLET_TEMPERATURE_3;?></label></td>
									<td><label><?php echo $WEIGHT_3;?></label></td>
								</tr>
								<?php echo $td_bg[4];?>
									<td>LINE 4</td>
									<td><label><?php echo $WATER_OUTLET_TEMPERATURE_4;?></label></td>
									<td><label><?php echo $WEIGHT_4;?></label></td>
								</tr>
								<?php echo $td_bg[5];?>
									<td>LINE 5</td>
									<td><label><?php echo $WATER_OUTLET_TEMPERATURE_5;?></label></td>
									<td><label><?php echo $WEIGHT_5;?></label></td>
								</tr>
								<?php echo $td_bg[6];?>
									<td>LINE 6</td>
									<td><label><?php echo $WATER_OUTLET_TEMPERATURE_6;?></label></td>
									<td><label><?php echo $WEIGHT_6;?></label></td>
								</tr>
								<?php echo $td_bg[7];?>
									<td>LINE 7</td>
									<td><label><?php echo $WATER_OUTLET_TEMPERATURE_7;?></label></td>
									<td><label><?php echo $WEIGHT_7;?></label></td>
								</tr>
								<?php echo $td_bg[8];?>
									<td>LINE 8</td>
									<td><label><?php echo $WATER_OUTLET_TEMPERATURE_8;?></label></td>
									<td><label><?php echo $WEIGHT_8;?></label></td>
								</tr>
								<tr>
									<td>LINE B</td>
									<td><label><?php echo $WATER_OUTLET_TEMPERATURE_B; ?>
									</label></label></td>
									<td></td>
								</tr>
								<tr>
								    <td></td>
									<td>TOTAL KG</td>
									<td><label><?php echo $TOTAL_WEIGHT;?></label></td>
								</tr>
					   </table>
                     </div>
                     <div class="flex-item-right" >
                     <table id='example2' class='table-condensed table-bordered table-hover table-responsive' >
								<tr>
									<td style="width:15%">out1_led_bit0</td>
                                    <td style="width:10%">{{ $annealing_bit_data[0]->out1_led }} </td>
									<td style="width:75%;vertical-align:top">OUT1 lamp - Lights when OUT1 is activated</td>
                                </tr> 
                                <tr>   
									<td>out2_led_bit1</td>
                                    <td>{{ $annealing_bit_data[0]->out2_led }} </td>
									<td  style="vertical-align:top">OUT2 lamp - Lights when OUT2 is activated</td>
                                </tr>
                                <tr>       
									<td>al1_led_bit3</td>
                                    <td>{{ $annealing_bit_data[0]->al1_led }} </td>
									<td style="vertical-align:top">Alarm 1 lamp - Lights when Alarm 1 is activated</td>
                                </tr>  
                                <tr>  
									<td>al2_led_bit4</td>
                                    <td>{{ $annealing_bit_data[0]->al2_led }} </td>
									<td style="vertical-align:top">Alarm 2 lamp - Lights when Alarm 2 is activated</td>
                                </tr>  
                                <tr>    
                                    <td>pro_led_bit6</td>
                                    <td>{{ $annealing_bit_data[0]->pro_led }} </td>
									<td style="vertical-align:top">Program running lamp - Flashes when program is running</td>
                                </tr>
                                <tr>    
                                    <td>uuu1_bit12</td>
                                    <td>{{ $annealing_bit_data[0]->uuu1 }} </td>
									<td style="vertical-align:top">PV exceeds Upper Set Point Limit</td>
                                </tr> 
                                <tr>    
                                    <td>nnn1_bit13</td>
                                    <td>{{ $annealing_bit_data[0]->nnn1 }} </td>
									<td style="vertical-align:top"> PV under Lower Set Point Limit</td>
								</tr>
                     </table>  <br>
                     
					 <?php
					  if($CASTING_STATUS == 1  &&  $MoltenSVPV_difference > 20) 
						{
							?>
						<div class='alert-danger' style='font-size:15px'>MOLTEN TEMP BOTTOM SV & PV difference has exceeded than 20</div>
							<?php		
						}
						?>
                    


                     
                    
                     </div> 
                     
					  
 
</form>   


@stop
@section('js')

@endsection
