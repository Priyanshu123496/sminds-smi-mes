@extends('layouts.dashboard')
@section('section')
<style>
    label {
    font-weight: normal;
    font-size: 13px;

}


@media (min-width: 768px)
 {
      form {
               text-align:center;
               margin: 0 auto;
               width:450px;
               min-height:2000px;


               }


      input[type="text"]{

         margin-top:10px;
      }

}

/* styles for browsers less than 768px; */
@media (max-width: 767px)
{
  form {
      text-align:left;
      margin: 0 auto;
      width:auto;
      min-height:2000px;


   }

      #example3{
      width:auto;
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

    $time_stamp        = $sql3[0]->TIME_MTD;
    $WATER_INLET_TEMPERATURE = $sql3[0]->WATER_INLET_TEMP_PV;

	$ANNEALING_PROFILE = $sql6[0]->ANNEALING_PROFILE;

    if($CASTING_STATUS == 1 || $CASTING_STATUS == 2)
	{
		$status = "Casting of batch no:".$Batch_No." is started";
	}
	else
	{
		$status = "Casting of batch no:".$Batch_No." is over";
	}

 if(count($manual_casted_weight) > 0)
 {
 $manual_casted_weight = $manual_casted_weight[0]->total_kg_casted_manual;
}
 else {
   $manual_casted_weight = 0;
 }

	$status.= " and casted weight is ".$manual_casted_weight;

	$MoltenSVPV_difference = abs($MOLTEN_SV - $FURNACE_PV_BOTTOM);


?>
<div class='container-fluid'>
<form method="post"  name="myform" class="form-inline">
<input type="hidden"  name="_token" value="{{ csrf_token() }}">


<center>
<font size='5px'><b>Melting Production Data</b></font><br><br>
<font size='5px'>Timestamps : <?php echo $time_stamp;?></font>
</center>
<br>

<div  class='table-responsive' style='width:100%;margin:0;padding:0;overflow-x:auto;overflow-y:auto;border:1px solid #ddd;padding:0px'>
    <table id='example2' class='table table-bordered table-fixed-header table-hover table-responsive ' style="border:1px solid #ddd;">
								<tr>
									<td colspan='3'><?php echo $status;?><br>Melting Batch_No  <?php echo $batch_last; ?>(<?php echo $last_compo; ?>) has Total_Kg_Melted <?php echo $last_Total_Kg_Melted; ?> . </td>


								</tr>
								<tr>
									<td>MOLTEN <br>TEMP TOP(°C) SV & PV</td>
									<td>MOLTEN <br>TEMP BOTTOM(°C) SV & PV</td>
									<td>WATER <br>INLET TEMP</td>
								</tr>
								<tr>
									<td><label><?php echo $FURNACE_SV." | ". $FURNACE_PV_TOP?></label></td>
									<td><label><?php echo $MOLTEN_SV." | ". $FURNACE_PV_BOTTOM;?></label></td>
									<td><label><?php echo $WATER_INLET_TEMPERATURE;?></label></td>


									<!--<td><label>FT</label></td>-->
								</tr>
	</table>
</div>
<br>

						<table id='example3' class='table table-bordered table-fixed-header table-hover table-responsive '  >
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

					   <?php
					  if($CASTING_STATUS == 1  &&  $MoltenSVPV_difference > 20)
						{
							?>
						<div class='alert-danger' style='font-size:15px'>MOLTEN TEMP BOTTOM SV & PV difference has exceeded than 20</div>
							<?php
						}
						?>

</form>
</div>

@stop
@section('js')

@endsection
