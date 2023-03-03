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

//print_r($sql_batchno);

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



/* $WEIGHT_1 = round($sql_weight_of_casted_wire[0]->WEIGHT_1,1);
$WEIGHT_2 = round($sql_weight_of_casted_wire[0]->WEIGHT_2,1);
$WEIGHT_3 = round($sql_weight_of_casted_wire[0]->WEIGHT_3,1);
$WEIGHT_4 = round($sql_weight_of_casted_wire[0]->WEIGHT_4,1);
$WEIGHT_5 = round($sql_weight_of_casted_wire[0]->WEIGHT_5,1);
$WEIGHT_6 = round($sql_weight_of_casted_wire[0]->WEIGHT_6,1);
$WEIGHT_7 = round($sql_weight_of_casted_wire[0]->WEIGHT_7,1);
$WEIGHT_8 = round($sql_weight_of_casted_wire[0]->WEIGHT_8,1); */

if($sql_batchno[0]->coiler_no1 == '1')
{
	$WEIGHT_1 = round($sql_weight_of_casted_wire[0]->WEIGHT_1,1);
	$coil_alarm[1] = $sql_alarm[0]->LENGTH_1;

}
if($sql_batchno[0]->coiler_no1 == '2')
{
	$WEIGHT_1 = round($sql_weight_of_casted_wire[0]->WEIGHT_2,1);
	$coil_alarm[1] = $sql_alarm[0]->LENGTH_2;
}
if($sql_batchno[0]->coiler_no1 == '7')
{
	$WEIGHT_1 = round($sql_weight_of_casted_wire[0]->WEIGHT_7,1);
	$coil_alarm[1] = $sql_alarm[0]->LENGTH_7;
}
if($sql_batchno[0]->coiler_no1 == '8')
{
	$WEIGHT_1 = round($sql_weight_of_casted_wire[0]->WEIGHT_8,1);
	$coil_alarm[1] = $sql_alarm[0]->LENGTH_8;
}



if($sql_batchno[0]->coiler_no2 == '1')
{
	$WEIGHT_2 = round($sql_weight_of_casted_wire[0]->WEIGHT_1,1);
	$coil_alarm[2] = $sql_alarm[0]->LENGTH_1;
}
if($sql_batchno[0]->coiler_no2 == '2')
{
	$WEIGHT_2 = round($sql_weight_of_casted_wire[0]->WEIGHT_2,1);
	$coil_alarm[2] = $sql_alarm[0]->LENGTH_2;
}
if($sql_batchno[0]->coiler_no2 == '7')
{
	$WEIGHT_2 = round($sql_weight_of_casted_wire[0]->WEIGHT_7,1);
	$coil_alarm[2] = $sql_alarm[0]->LENGTH_7;
}
if($sql_batchno[0]->coiler_no2 == '8')
{
	$WEIGHT_2 = round($sql_weight_of_casted_wire[0]->WEIGHT_8,1);
	$coil_alarm[2] = $sql_alarm[0]->LENGTH_8;
}


if($sql_batchno[0]->coiler_no7 == '1')
{
	$WEIGHT_7 = round($sql_weight_of_casted_wire[0]->WEIGHT_1,1);
	$coil_alarm[7] = $sql_alarm[0]->LENGTH_7;
}
if($sql_batchno[0]->coiler_no7 == '2')
{
	$WEIGHT_7 = round($sql_weight_of_casted_wire[0]->WEIGHT_2,1);
	$coil_alarm[7] = $sql_alarm[0]->LENGTH_2;
}
if($sql_batchno[0]->coiler_no7 == '7')
{
	$WEIGHT_7 = round($sql_weight_of_casted_wire[0]->WEIGHT_7,1);
	$coil_alarm[7] = $sql_alarm[0]->LENGTH_7;
}
if($sql_batchno[0]->coiler_no7 == '8')
{
	$WEIGHT_7 = round($sql_weight_of_casted_wire[0]->WEIGHT_8,1);
	$coil_alarm[7] = $sql_alarm[0]->LENGTH_8;
}


if($sql_batchno[0]->coiler_no8 == '1')
{
	$WEIGHT_8 = round($sql_weight_of_casted_wire[0]->WEIGHT_1,1);
	$coil_alarm[8] = $sql_alarm[0]->LENGTH_1;
}
if($sql_batchno[0]->coiler_no8 == '2')
{
	$WEIGHT_8 = round($sql_weight_of_casted_wire[0]->WEIGHT_2,1);
	$coil_alarm[8] = $sql_alarm[0]->LENGTH_2;
}
if($sql_batchno[0]->coiler_no8 == '7')
{
	$WEIGHT_8 = round($sql_weight_of_casted_wire[0]->WEIGHT_7,1);
	$coil_alarm[8] = $sql_alarm[0]->LENGTH_7;
}
if($sql_batchno[0]->coiler_no8 == '8')
{
	$WEIGHT_8 = round($sql_weight_of_casted_wire[0]->WEIGHT_8,1);
	$coil_alarm[8] = $sql_alarm[0]->LENGTH_8;
}


if($sql_batchno[0]->coiler_no3 == '3')
{
	$WEIGHT_3 = round($sql_weight_of_casted_wire[0]->WEIGHT_3,1);
	$coil_alarm[3] = $sql_alarm[0]->LENGTH_3;
}
if($sql_batchno[0]->coiler_no3 == '4')
{
	$WEIGHT_3 = round($sql_weight_of_casted_wire[0]->WEIGHT_4,1);
	$coil_alarm[3] = $sql_alarm[0]->LENGTH_4;
}
if($sql_batchno[0]->coiler_no3 == '5')
{
	$WEIGHT_3 = round($sql_weight_of_casted_wire[0]->WEIGHT_5,1);
	$coil_alarm[3] = $sql_alarm[0]->LENGTH_5;
}
if($sql_batchno[0]->coiler_no3 == '6')
{
	$WEIGHT_3 = round($sql_weight_of_casted_wire[0]->WEIGHT_6,1);
	$coil_alarm[3] = $sql_alarm[0]->LENGTH_6;
}

if($sql_batchno[0]->coiler_no4 == '3')
{
	$WEIGHT_4 = round($sql_weight_of_casted_wire[0]->WEIGHT_3,1);
	$coil_alarm[4] = $sql_alarm[0]->LENGTH_3;
}
if($sql_batchno[0]->coiler_no4 == '4')
{
	$WEIGHT_4 = round($sql_weight_of_casted_wire[0]->WEIGHT_4,1);
	$coil_alarm[4] = $sql_alarm[0]->LENGTH_4;
}
if($sql_batchno[0]->coiler_no4 == '5')
{
	$WEIGHT_4 = round($sql_weight_of_casted_wire[0]->WEIGHT_5,1);
	$coil_alarm[4] = $sql_alarm[0]->LENGTH_5;
}
if($sql_batchno[0]->coiler_no4 == '6')
{
	$WEIGHT_4 = round($sql_weight_of_casted_wire[0]->WEIGHT_6,1);
	$coil_alarm[4] = $sql_alarm[0]->LENGTH_6;
}

if($sql_batchno[0]->coiler_no5 == '3')
{
	$WEIGHT_5 = round($sql_weight_of_casted_wire[0]->WEIGHT_3,1);
	$coil_alarm[5] = $sql_alarm[0]->LENGTH_3;
}
if($sql_batchno[0]->coiler_no5 == '4')
{
	$WEIGHT_5 = round($sql_weight_of_casted_wire[0]->WEIGHT_4,1);
	$coil_alarm[5] = $sql_alarm[0]->LENGTH_4;
}
if($sql_batchno[0]->coiler_no5 == '5')
{
	$WEIGHT_5 = round($sql_weight_of_casted_wire[0]->WEIGHT_5,1);
	$coil_alarm[5] = $sql_alarm[0]->LENGTH_5;
}
if($sql_batchno[0]->coiler_no5 == '6')
{
	$WEIGHT_5 = round($sql_weight_of_casted_wire[0]->WEIGHT_6,1);
	$coil_alarm[5] = $sql_alarm[0]->LENGTH_6;
}


if($sql_batchno[0]->coiler_no6 == '3')
{
	$WEIGHT_6 = round($sql_weight_of_casted_wire[0]->WEIGHT_3,1);
	$coil_alarm[6] = $sql_alarm[0]->LENGTH_3;
}
if($sql_batchno[0]->coiler_no6 == '4')
{
	$WEIGHT_6 = round($sql_weight_of_casted_wire[0]->WEIGHT_4,1);
	$coil_alarm[6] = $sql_alarm[0]->LENGTH_4;
}
if($sql_batchno[0]->coiler_no6 == '5')
{
	$WEIGHT_6 = round($sql_weight_of_casted_wire[0]->WEIGHT_5,1);
	$coil_alarm[6] = $sql_alarm[0]->LENGTH_5;
}
if($sql_batchno[0]->coiler_no6 == '6')
{
	$WEIGHT_6 = round($sql_weight_of_casted_wire[0]->WEIGHT_6,1);
	$coil_alarm[6] = $sql_alarm[0]->LENGTH_6;
}

//Anjali Omkar:11-05-2022: Calculate the total weight in blade instead of table column value
//$TOTAL_WEIGHT = round($sql_weight_of_casted_wire[0]->TOTAL_WEIGHT,1 );//

/*
$coil_alarm[1] = $sql_alarm[0]->LENGTH_1;
$coil_alarm[2] = $sql_alarm[0]->LENGTH_2;
$coil_alarm[3] = $sql_alarm[0]->LENGTH_3;
$coil_alarm[4] = $sql_alarm[0]->LENGTH_4;
$coil_alarm[5] = $sql_alarm[0]->LENGTH_5;
$coil_alarm[6] = $sql_alarm[0]->LENGTH_6;
$coil_alarm[7] = $sql_alarm[0]->LENGTH_7;
$coil_alarm[8] = $sql_alarm[0]->LENGTH_8;
*/

for($i = 1;$i<9;$i++)
	{    
		if($coil_alarm[$i] == '1')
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


    <table  id='example2' class='table table-bordered table-fixed-header table-hover table-responsive '>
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

<br>
<!--
						<table id='example3' class='table table-bordered table-fixed-header table-hover table-responsive '  >
								<tr>
									<td></td>
									<td>TEMP. OF OUTLET<br>WATER (°C)</td>
									<td>TOTAL WIRE <br>DRAWN (KG)</td>


								</tr>
								<tr>
									<td>LINE A</td>
									<td><label><?php //echo $WATER_OUTLET_TEMPERATURE_A;?></label></td>
									<td></td>
								</tr>
								<?php //echo $td_bg[1];?>
									<td>LINE 1</td>
									<td><label><?php //echo $WATER_OUTLET_TEMPERATURE_1;?></label></td>
									<td><label><?php //echo $WEIGHT_1;?></label></td>
								</tr>
								<?php //echo $td_bg[2];?>
									<td>LINE 2</td>
									<td><label><?php //echo $WATER_OUTLET_TEMPERATURE_2;?></label></td>
									<td><label><?php //echo $WEIGHT_2;?></label></td>
								</tr>
								<?php //echo $td_bg[3];?>
									<td>LINE 3</td>
									<td><label><?php //echo $WATER_OUTLET_TEMPERATURE_3;?></label></td>
									<td><label><?php //echo $WEIGHT_3;?></label></td>
								</tr>
								<?php //echo $td_bg[4];?>
									<td>LINE 4</td>
									<td><label><?php //echo $WATER_OUTLET_TEMPERATURE_4;?></label></td>
									<td><label><?php //echo $WEIGHT_4;?></label></td>
								</tr>
								<?php //echo $td_bg[5];?>
									<td>LINE 5</td>
									<td><label><?php //echo $WATER_OUTLET_TEMPERATURE_5;?></label></td>
									<td><label><?php //echo $WEIGHT_5;?></label></td>
								</tr>
								<?php //echo $td_bg[6];?>
									<td>LINE 6</td>
									<td><label><?php //echo $WATER_OUTLET_TEMPERATURE_6;?></label></td>
									<td><label><?php //echo $WEIGHT_6;?></label></td>
								</tr>
								<?php //echo $td_bg[7];?>
									<td>LINE 7</td>
									<td><label><?php //echo $WATER_OUTLET_TEMPERATURE_7;?></label></td>
									<td><label><?php //echo $WEIGHT_7;?></label></td>
								</tr>
								<?php echo $td_bg[8];?>
									<td>LINE 8</td>
									<td><label><?php //echo $WATER_OUTLET_TEMPERATURE_8;?></label></td>
									<td><label><?php //echo $WEIGHT_8;?></label></td>
								</tr>
								<tr>
									<td>LINE B</td>
									<td><label><?php //echo $WATER_OUTLET_TEMPERATURE_B; ?>
									</label></label></td>
									<td></td>
								</tr>
								<tr>
								    <td></td>
									<td>TOTAL KG</td>
									<td><label><?php //echo $TOTAL_WEIGHT;?></label></td>
								</tr>
					   </table>  -->

					   <table id='example3' class='table table-bordered table-fixed-header table-hover table-responsive table-condensed' style='text-align:right;padding:0px'  >
								<tr>

									<th style='width:55px;text-align:right'>Position</th>
									<th style='width:70px'>Line No.</th>
									<th>Temp. Of Line</th>
									<th>Coiler No.</th>
									<th>Coiler Weight</th>
									<th>Rod Size</th>
									<th>Die Cooler No</th>
								</tr>

								<?php echo $td_bg[1];?>
 									<td>1</td>
									<td><?php if($sql_batchno[0]->water_line_no_1 == '0') { echo 'Off';} else { echo $sql_batchno[0]->water_line_no_1; } ?></td>
									<td style='text-align:center'>
										<?php
												if($sql_batchno[0]->water_line_no_1 == 'line1')
												{
													$temp1 = $WATER_OUTLET_TEMPERATURE_1 ;
												}
												elseif($sql_batchno[0]->water_line_no_1 == 'line2')
												{
													$temp1 = $WATER_OUTLET_TEMPERATURE_2 ;
												}
												elseif($sql_batchno[0]->water_line_no_1 == 'line3')
												{
													$temp1 = $WATER_OUTLET_TEMPERATURE_3 ;
												}
												elseif($sql_batchno[0]->water_line_no_1 == 'line4')
												{
													$temp1 = $WATER_OUTLET_TEMPERATURE_4 ;
												}
												elseif($sql_batchno[0]->water_line_no_1 == 'line5')
												{
													$temp1 = $WATER_OUTLET_TEMPERATURE_5 ;
												}
												elseif($sql_batchno[0]->water_line_no_1 == 'line6')
												{
													$temp1 = $WATER_OUTLET_TEMPERATURE_6 ;
												}
												elseif($sql_batchno[0]->water_line_no_1 == 'line7')
												{
													$temp1 = $WATER_OUTLET_TEMPERATURE_7 ;
												}
												elseif($sql_batchno[0]->water_line_no_1 == 'line8')
												{
													$temp1 = $WATER_OUTLET_TEMPERATURE_8 ;
												}
												elseif($sql_batchno[0]->water_line_no_1 == 'lineA')
												{
													$temp1 = $WATER_OUTLET_TEMPERATURE_A ;
												}
												elseif($sql_batchno[0]->water_line_no_1 == 'lineB')
												{
													$temp1 = $WATER_OUTLET_TEMPERATURE_B ;
												}
												else
												{
													$temp1 = '-';
												}

												echo $temp1;

										?>
									</td>
									<td><label><?php if($temp1 == '-') { echo '-';} else { echo $sql_batchno[0]->coiler_no1; } ?></label></td>
									<td><label><?php if($temp1 == '-') { $WEIGHT_1 = 0;  echo $WEIGHT_1;} else { echo $WEIGHT_1; } ?></label></td>
									<td><label><?php if($temp1 == '-') { echo '-';} else { echo $sql_batchno[0]->die_Size_1; } ?></label></td>
									<td><label><?php if($temp1 == '-') { echo '-';} else { echo $sql_batchno[0]->D_C_No_1; }?></label></td>

								</tr>

								<?php echo $td_bg[2];?>
 									<td>2</td>
									<td><?php if($sql_batchno[0]->water_line_no_2 == '0') { echo 'Off';} else { echo $sql_batchno[0]->water_line_no_2; } ?></td>
									<td style='text-align:center'>
										<?php
												if($sql_batchno[0]->water_line_no_2 == 'line1')
												{
													$temp2 = $WATER_OUTLET_TEMPERATURE_1 ;
												}
												elseif($sql_batchno[0]->water_line_no_2 == 'line2')
												{
													$temp2 = $WATER_OUTLET_TEMPERATURE_2 ;
												}
												elseif($sql_batchno[0]->water_line_no_2 == 'line3')
												{
													$temp2 = $WATER_OUTLET_TEMPERATURE_3 ;
												}
												elseif($sql_batchno[0]->water_line_no_2 == 'line4')
												{
													$temp2 = $WATER_OUTLET_TEMPERATURE_4 ;
												}
												elseif($sql_batchno[0]->water_line_no_2 == 'line5')
												{
													$temp2 = $WATER_OUTLET_TEMPERATURE_5 ;
												}
												elseif($sql_batchno[0]->water_line_no_2 == 'line6')
												{
													$temp2 = $WATER_OUTLET_TEMPERATURE_6 ;
												}
												elseif($sql_batchno[0]->water_line_no_2 == 'line7')
												{
													$temp2 = $WATER_OUTLET_TEMPERATURE_7 ;
												}
												elseif($sql_batchno[0]->water_line_no_1 == 'line8')
												{
													$temp2 = $WATER_OUTLET_TEMPERATURE_8 ;
												}
												elseif($sql_batchno[0]->water_line_no_2 == 'lineA')
												{
													$temp2 = $WATER_OUTLET_TEMPERATURE_A ;
												}
												elseif($sql_batchno[0]->water_line_no_2 == 'lineB')
												{
													$temp2 = $WATER_OUTLET_TEMPERATURE_B ;
												}
												else
												{
													$temp2 = '-';
												}

												echo $temp2;

										?>
									</td>
									<td><label><?php if($temp2 == '-') { echo '-';} else { echo $sql_batchno[0]->coiler_no2; }?></label></td>
									<td><label><?php if($temp2 == '-') { $WEIGHT_2 = 0 ; echo $WEIGHT_2;} else { echo $WEIGHT_2; } ?></label></td>
									<td><label><?php if($temp2 == '-') { echo '-';} else { echo $sql_batchno[0]->die_Size_2; }?></label></td>
									<td><label><?php if($temp2 == '-') { echo '-';} else { echo $sql_batchno[0]->D_C_No_2; } ?></td>

								</tr>

								<?php echo $td_bg[3];?>
 									<td>3</td>
									<td><?php if($sql_batchno[0]->water_line_no_3 == '0') { echo 'Off';} else { echo $sql_batchno[0]->water_line_no_3; } ?></td>
									<td style='text-align:center'>
										<?php
												if($sql_batchno[0]->water_line_no_3 == 'line1')
												{
													$temp3 = $WATER_OUTLET_TEMPERATURE_1 ;
												}
												elseif($sql_batchno[0]->water_line_no_3 == 'line2')
												{
													$temp3 = $WATER_OUTLET_TEMPERATURE_2 ;
												}
												elseif($sql_batchno[0]->water_line_no_3 == 'line3')
												{
													$temp3 = $WATER_OUTLET_TEMPERATURE_3 ;
												}
												elseif($sql_batchno[0]->water_line_no_3 == 'line4')
												{
													$temp3 = $WATER_OUTLET_TEMPERATURE_4 ;
												}
												elseif($sql_batchno[0]->water_line_no_3 == 'line5')
												{
													$temp3 = $WATER_OUTLET_TEMPERATURE_5 ;
												}
												elseif($sql_batchno[0]->water_line_no_3 == 'line6')
												{
													$temp3 = $WATER_OUTLET_TEMPERATURE_6 ;
												}
												elseif($sql_batchno[0]->water_line_no_3 == 'line7')
												{
													$temp3 = $WATER_OUTLET_TEMPERATURE_7 ;
												}
												elseif($sql_batchno[0]->water_line_no_1 == 'line8')
												{
													$temp3 = $WATER_OUTLET_TEMPERATURE_3 ;
												}
												elseif($sql_batchno[0]->water_line_no_2 == 'lineA')
												{
													$temp3 = $WATER_OUTLET_TEMPERATURE_3 ;
												}
												elseif($sql_batchno[0]->water_line_no_3 == 'lineB')
												{
													$temp3 = $WATER_OUTLET_TEMPERATURE_B ;
												}
												else
												{
													$temp3 = '-';
												}

												echo $temp3;

										?>
									</td>
									<td><label><?php if($temp3 == '-') { echo '-';} else { echo $sql_batchno[0]->coiler_no3; } ?></label></td>
									<td><label><?php if($temp3 == '-') { $WEIGHT_3 = 0; echo $WEIGHT_3;} else { echo $WEIGHT_3; } ?></label></td>
									<td><label><?php if($temp3 == '-') { echo '-';} else { echo $sql_batchno[0]->die_Size_3; } ?></label></td>
									<td><label><?php if($temp3 == '-') { echo '-';} else { echo $sql_batchno[0]->D_C_No_3; } ?></td>

								</tr>

								<?php echo $td_bg[4];?>
 									<td>4</td>
									<td><?php if($sql_batchno[0]->water_line_no_4 == '0') { echo 'Off';} else { echo $sql_batchno[0]->water_line_no_4; } ?></td>
									<td style='text-align:center'>
										<?php
												if($sql_batchno[0]->water_line_no_4 == 'line1')
												{
													$temp4 = $WATER_OUTLET_TEMPERATURE_1 ;
												}
												elseif($sql_batchno[0]->water_line_no_4 == 'line2')
												{
													$temp4 = $WATER_OUTLET_TEMPERATURE_2 ;
												}
												elseif($sql_batchno[0]->water_line_no_4 == 'line3')
												{
													$temp4 = $WATER_OUTLET_TEMPERATURE_3 ;
												}
												elseif($sql_batchno[0]->water_line_no_4 == 'line4')
												{
													$temp4 = $WATER_OUTLET_TEMPERATURE_4 ;
												}
												elseif($sql_batchno[0]->water_line_no_4 == 'line5')
												{
													$temp4 = $WATER_OUTLET_TEMPERATURE_5 ;
												}
												elseif($sql_batchno[0]->water_line_no_4 == 'line6')
												{
													$temp4 = $WATER_OUTLET_TEMPERATURE_6 ;
												}
												elseif($sql_batchno[0]->water_line_no_4 == 'line7')
												{
													$temp4 = $WATER_OUTLET_TEMPERATURE_7 ;
												}
												elseif($sql_batchno[0]->water_line_no_4 == 'line8')
												{
													$temp4 = $WATER_OUTLET_TEMPERATURE_8 ;
												}
												elseif($sql_batchno[0]->water_line_no_2 == 'lineA')
												{
													$temp4 = $WATER_OUTLET_TEMPERATURE_A ;
												}
												elseif($sql_batchno[0]->water_line_no_4 == 'lineB')
												{
													$temp4 = $WATER_OUTLET_TEMPERATURE_B ;
												}
												else
												{
													$temp4 = '-';
												}

												echo $temp4;

										?>
									</td>
									<td><label><?php if($temp4 == '-') { echo '-';} else { echo $sql_batchno[0]->coiler_no4; } ?></label></td>
									<td><label><?php if($temp4 == '-') { $WEIGHT_4 = 0 ;  echo $WEIGHT_4;} else { echo $WEIGHT_4; }?></label></td>
									<td><label><?php if($temp4 == '-') { echo '-';} else { echo $sql_batchno[0]->die_Size_4; } ?></label></td>
									<td><label><?php if($temp4 == '-') { echo '-';} else { echo $sql_batchno[0]->D_C_No_4; }?></td>

								</tr>

								<?php echo $td_bg[5];?>
 									<td>5</td>
									<td><?php if($sql_batchno[0]->water_line_no_5 == '0') { echo 'Off';} else { echo $sql_batchno[0]->water_line_no_5; } ?></td>
									<td style='text-align:center'>
										<?php
												if($sql_batchno[0]->water_line_no_5 == 'line1')
												{
													$temp5 = $WATER_OUTLET_TEMPERATURE_1 ;
												}
												elseif($sql_batchno[0]->water_line_no_5 == 'line2')
												{
													$temp5 = $WATER_OUTLET_TEMPERATURE_2 ;
												}
												elseif($sql_batchno[0]->water_line_no_5 == 'line3')
												{
													$temp5 = $WATER_OUTLET_TEMPERATURE_3 ;
												}
												elseif($sql_batchno[0]->water_line_no_5 == 'line4')
												{
													$temp5 = $WATER_OUTLET_TEMPERATURE_4 ;
												}
												elseif($sql_batchno[0]->water_line_no_5 == 'line5')
												{
													$temp5 = $WATER_OUTLET_TEMPERATURE_5 ;
												}
												elseif($sql_batchno[0]->water_line_no_5 == 'line6')
												{
													$temp5 = $WATER_OUTLET_TEMPERATURE_6 ;
												}
												elseif($sql_batchno[0]->water_line_no_5 == 'line7')
												{
													$temp5 = $WATER_OUTLET_TEMPERATURE_7 ;
												}
												elseif($sql_batchno[0]->water_line_no_5 == 'line8')
												{
													$temp5 = $WATER_OUTLET_TEMPERATURE_8 ;
												}
												elseif($sql_batchno[0]->water_line_no_5 == 'lineA')
												{
													$temp5 = $WATER_OUTLET_TEMPERATURE_A ;
												}
												elseif($sql_batchno[0]->water_line_no_5 == 'lineB')
												{
													$temp5 = $WATER_OUTLET_TEMPERATURE_B ;
												}
												else
												{
													$temp5 = '-';
												}

												echo $temp5;

										?>
									</td>
									<td><label><?php if($temp5 == '-') { echo '-';} else { echo $sql_batchno[0]->coiler_no5; } ?></label></td>
									<td><label><?php if($temp5 == '-') { $WEIGHT_5 = 0; echo $WEIGHT_5;} else { echo $WEIGHT_5; }?></label></td>
									<td><label><?php if($temp5 == '-') { echo '-';} else { echo $sql_batchno[0]->die_Size_5; } ?></label></td>
									<td><label><?php if($temp5 == '-') { echo '-';} else { echo $sql_batchno[0]->D_C_No_5; } ?></td>

								</tr>

								<?php echo $td_bg[6];?>
 									<td>6</td>
									<td><?php if($sql_batchno[0]->water_line_no_6 == '0') { echo 'Off';} else { echo $sql_batchno[0]->water_line_no_6; } ?></td>
									<td style='text-align:center'>
										<?php
												if($sql_batchno[0]->water_line_no_6 == 'line1')
												{
													$temp6 = $WATER_OUTLET_TEMPERATURE_1 ;
												}
												elseif($sql_batchno[0]->water_line_no_6 == 'line2')
												{
													$temp6 = $WATER_OUTLET_TEMPERATURE_2 ;
												}
												elseif($sql_batchno[0]->water_line_no_6 == 'line3')
												{
													$temp6 = $WATER_OUTLET_TEMPERATURE_3 ;
												}
												elseif($sql_batchno[0]->water_line_no_6 == 'line4')
												{
													$temp6 = $WATER_OUTLET_TEMPERATURE_4 ;
												}
												elseif($sql_batchno[0]->water_line_no_6 == 'line5')
												{
													$temp6 = $WATER_OUTLET_TEMPERATURE_5 ;
												}
												elseif($sql_batchno[0]->water_line_no_6 == 'line6')
												{
													$temp6 = $WATER_OUTLET_TEMPERATURE_6 ;
												}
												elseif($sql_batchno[0]->water_line_no_6 == 'line7')
												{
													$temp6 = $WATER_OUTLET_TEMPERATURE_7 ;
												}
												elseif($sql_batchno[0]->water_line_no_6 == 'line8')
												{
													$temp6 = $WATER_OUTLET_TEMPERATURE_8 ;
												}
												elseif($sql_batchno[0]->water_line_no_6 == 'lineA')
												{
													$temp6 = $WATER_OUTLET_TEMPERATURE_A ;
												}
												elseif($sql_batchno[0]->water_line_no_6 == 'lineB')
												{
													$temp6 = $WATER_OUTLET_TEMPERATURE_B ;
												}
												else
												{
													$temp6 = '-';
												}

												echo $temp6;

										?>
									</td>
									<td><label><?php if($temp6 == '-') { echo '-';} else {  echo $sql_batchno[0]->coiler_no6; } ?></label></td>
									<td><label><?php if($temp6 == '-') { $WEIGHT_6 = 0; echo $WEIGHT_6 ;} else {  echo $WEIGHT_6; } ?></label></td>
									<td><label><?php if($temp6 == '-') { echo '-';} else {  echo $sql_batchno[0]->die_Size_6; } ?></label></td>
									<td><label><?php if($temp6 == '-') { echo '-';} else {  echo $sql_batchno[0]->D_C_No_6; } ?></td>

								</tr>

								<?php echo $td_bg[7];?>
 									<td>7</td>
									<td><?php if($sql_batchno[0]->water_line_no_7 == '0') { echo 'Off';} else { echo $sql_batchno[0]->water_line_no_7; } ?></td>
									<td style='text-align:center'>
										<?php
												if($sql_batchno[0]->water_line_no_7 == 'line1')
												{
													$temp7 = $WATER_OUTLET_TEMPERATURE_1 ;
												}
												elseif($sql_batchno[0]->water_line_no_7 == 'line2')
												{
													$temp7 = $WATER_OUTLET_TEMPERATURE_2 ;
												}
												elseif($sql_batchno[0]->water_line_no_7 == 'line3')
												{
													$temp7 = $WATER_OUTLET_TEMPERATURE_3 ;
												}
												elseif($sql_batchno[0]->water_line_no_7 == 'line4')
												{
													$temp7 = $WATER_OUTLET_TEMPERATURE_4 ;
												}
												elseif($sql_batchno[0]->water_line_no_7 == 'line5')
												{
													$temp7 = $WATER_OUTLET_TEMPERATURE_5 ;
												}
												elseif($sql_batchno[0]->water_line_no_7 == 'line6')
												{
													$temp7 = $WATER_OUTLET_TEMPERATURE_6 ;
												}
												elseif($sql_batchno[0]->water_line_no_7 == 'line7')
												{
													$temp7 = $WATER_OUTLET_TEMPERATURE_7 ;
												}
												elseif($sql_batchno[0]->water_line_no_7 == 'line8')
												{
													$temp7 = $WATER_OUTLET_TEMPERATURE_8 ;
												}
												elseif($sql_batchno[0]->water_line_no_7 == 'lineA')
												{
													$temp7 = $WATER_OUTLET_TEMPERATURE_A ;
												}
												elseif($sql_batchno[0]->water_line_no_7 == 'lineB')
												{
													$temp7 = $WATER_OUTLET_TEMPERATURE_B ;
												}
												else
												{
													$temp7 = '-';
												}

												echo $temp7;

										?>
									</td>
									<td><label><?php if($temp7 == '-') { echo '-';} else { echo $sql_batchno[0]->coiler_no7; } ?></label></td>
									<td><label><?php if($temp7 == '-') { $WEIGHT_7 = 0 ; echo $WEIGHT_7;} else { echo $WEIGHT_7; } ?></label></td>
									<td><label><?php if($temp7 == '-') { echo '-';} else { echo $sql_batchno[0]->die_Size_7; } ?></label></td>
									<td><label><?php if($temp7 == '-') { echo '-';} else { echo $sql_batchno[0]->D_C_No_7; } ?></td>

								</tr>

								<?php echo $td_bg[8];?>
 									<td>8</td>
									<td><?php if($sql_batchno[0]->water_line_no_8 == '0') { echo 'Off';} else { echo $sql_batchno[0]->water_line_no_8; } ?></td>
									<td style='text-align:center'>
										<?php
												if($sql_batchno[0]->water_line_no_8 == 'line1')
												{
													$temp8 = $WATER_OUTLET_TEMPERATURE_1 ;
												}
												elseif($sql_batchno[0]->water_line_no_8 == 'line2')
												{
													$temp8 = $WATER_OUTLET_TEMPERATURE_2 ;
												}
												elseif($sql_batchno[0]->water_line_no_8 == 'line3')
												{
													$temp8 = $WATER_OUTLET_TEMPERATURE_3 ;
												}
												elseif($sql_batchno[0]->water_line_no_8 == 'line4')
												{
													$temp8 = $WATER_OUTLET_TEMPERATURE_4 ;
												}
												elseif($sql_batchno[0]->water_line_no_8 == 'line5')
												{
													$temp8 = $WATER_OUTLET_TEMPERATURE_5 ;
												}
												elseif($sql_batchno[0]->water_line_no_8 == 'line6')
												{
													$temp8 = $WATER_OUTLET_TEMPERATURE_6 ;
												}
												elseif($sql_batchno[0]->water_line_no_8 == 'line7')
												{
													$temp8 = $WATER_OUTLET_TEMPERATURE_7 ;
												}
												elseif($sql_batchno[0]->water_line_no_8 == 'line8')
												{
													$temp8 = $WATER_OUTLET_TEMPERATURE_8 ;
												}
												elseif($sql_batchno[0]->water_line_no_8 == 'lineA')
												{
													$temp8 = $WATER_OUTLET_TEMPERATURE_A ;
												}
												elseif($sql_batchno[0]->water_line_no_8 == 'lineB')
												{
													$temp8 = $WATER_OUTLET_TEMPERATURE_B ;
												}
												else
												{
													$temp8 = '-';
												}

												echo $temp8;

										?>
									</td>
									<td><label><?php if($temp8 == '-') {echo ' - ';} else { echo $sql_batchno[0]->coiler_no8; } ?></label></td>
									<td><label><?php if($temp8 == '-') {$WEIGHT_8 = 0 ; echo $WEIGHT_8;} else { echo $WEIGHT_8; } ?></label></td>
									<td><label><?php if($temp8 == '-') {echo ' - ';} else { echo $sql_batchno[0]->die_Size_8; } ?></label></td>
									<td><label><?php if($temp8 == '-') {echo ' - ';} else { echo $sql_batchno[0]->D_C_No_8; } ?></td>

								</tr>

								<tr>
									<td colspan ='4'><label>Total</label></td>
									<td>
									<?php
									$TOTAL_WEIGHT = $WEIGHT_1 + $WEIGHT_2 + $WEIGHT_3 + $WEIGHT_4 + $WEIGHT_5 + $WEIGHT_6 + $WEIGHT_7 + $WEIGHT_8;
									echo $TOTAL_WEIGHT ;
									?>
									</td>
									<td colspan ='2'></td>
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
