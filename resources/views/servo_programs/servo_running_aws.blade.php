@extends('layouts.dashboard')
@section('section')

<div class='container-fluid'>
<form method="post"  name="myform" class="form-inline" autocomplete='off'>
<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<center>
<font size='5px'><b>Servo Running Parameters</b></font>
</center>
<br>

<?php 
//print_r($output);


$parameters = explode(",",$output);
$msg = NULL;
if($output == 3000 || $output == 2000)
{
	$msg = "Machine is down";
	echo "<script type='text/javascript'>alert('$msg');</script>";
	$cycle_time = 0;
	$req_length = 0;
	$fwd_stroke = 0;
	$fwd_time = 0;
	$fwd_dwell_time = 0;
	$acc_time = 0;
	$cycle_no = 0;
	$rev_1 = 0;
	$rev_1_dwell = 0;
	$rev_1_stroke = 0;
	$rev_2 = 0;
	$rev_2_dwell = 0;
	$rev_2_stroke = 0;
	$running_status = "OFF";
}
else
{
	$cycle_time = ltrim($parameters[0], '[');
	$req_length = $parameters[1];
	$fwd_stroke = $parameters[2];
	$fwd_time = $parameters[3];
	$fwd_dwell_time = $parameters[4];
	$acc_time = $parameters[5];
	$cycle_no = $parameters[6];
	$rev_1 = $parameters[7];
	$rev_1_dwell = $parameters[8];
	$rev_1_stroke = $parameters[9];
	$rev_2 = $parameters[10];
	$rev_2_dwell = $parameters[11];
	$rev_2_stroke = $parameters[12];
	$running_status = rtrim($parameters[13], ']');
}
//Display $output starts here
?>

<section class="content">
			<div class="row">
				<div class="col-xs-12">
					<div class="box">
				        <div class="box-body">
							<div style="overflow-x:auto">
							<form>
								<table id='example2' class='table table-bordered table-condensed table-fixed-header table-hover table-responsive ' >
								<tr>
									<td></td>
									<td>PARAMETER VALUES</td>
								</tr>
								<tr>
									<td>Servo 2 is </td>
									<td><label><?php echo $running_status;?></label></td>
								</tr>
								<tr>
									<td>CYCLE NUMBER</td>
									<td><label><?php echo $cycle_no;?></label></td>
								</tr>
								<tr>
									<td>CYCLE TIME</td>
									<td><label><?php echo $cycle_time;?></label></td>
									<td></td>
								</tr>
								<tr>
									<td>REQ LENGTH</td>
									<td><label><?php echo $req_length;?></label></td>
								</tr>
								<tr>
									<td>FORWARD STROKE</td>
									<td><label><?php echo $fwd_stroke;?></label></td>
								</tr>
								<tr>
									<td>FORWARD TIME</td>
									<td><label><?php echo $fwd_time;?></label></td>
								</tr>
								<tr>
									<td>FORWARD DWELL TIME</td>
									<td><label><?php echo $fwd_dwell_time;?></label></td>
								</tr>
								<tr>
									<td>REVERSE 1</td>
									<td><label><?php echo $rev_1;?></label></td>
								</tr>
								<tr>
									<td>REVERSE 1 DWELL</td>
									<td><label><?php echo $rev_1_dwell;?></label></td>
								</tr>
								<tr>
									<td>REVERSE 1 STROKE</td>
									<td><label><?php echo $rev_1_stroke; ?>
								</tr>
								<tr>
									<td>REVERSE 2</td>
									<td><label><?php echo $rev_2;?></label></td>
								</tr>
								<tr>
									<td>REVERSE 2 DWELL</td>
									<td><label><?php echo $rev_2_dwell;?></label></td>
								</tr>
								<tr>
									<td>REVERSE 2 STROKE</td>
									<td><label><?php echo $rev_2_stroke; ?>
								</tr>
								<tr>
									<td>ACCELERATION TIME</td>
									<td><label><?php echo $acc_time;?></label></td>
								</tr>
								</table>
							</form>
						</div>
						</div>
					</div>
				</div>
	        </div>
		</section>










<?php
//display $output ends here






?>





</form>
</div>
@stop





