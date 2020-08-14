@guest

@else
@extends('layouts.dashboard')
@section('css')
<!-- melting gas record -->
    <style>
        .loading {
            background: lightgrey;
            padding: 15px;
            position: fixed;
            border-radius: 4px;
            left: 50%;
            top: 50%;
            text-align: center;
            margin: -40px 0 0 -50px;
            z-index: 2000;
            display: none;
        }

        a, a:hover {
            color: white;
        }

        .form-group.required label:after {
            content: " *";
            color: red;
            font-weight: bold;
        }

        input[type='number']
        {
          -moz-appearance:textfield;
        }

        input[type='number']::-webkit-outer-spin-button,
        input[type='number']::-webkit-inner-spin-button
        {
          -webkit-appearance: none;
        }

    </style>
@endsection
@section('section')

<form method="post" action="{{url('/melting/gasrecord')}}" name="myform">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<div class="container">

<div class="float-left">
  <font size='5px'><b>Melting Gas Record</b></font>

</div>
<div class="float-right">
  <input type="submit" id="submit" name="submit" class="btn btn-primary" style="color: white" value="OK">
      </div>
      <?php
      error_reporting(0);
       $year=date('Y');
?>
<div class="float-right">
<h5>From : <input type="date" name="from" style="font-size:20px;height:5%;" min="<?php echo $year?>-04-01" max="<?php echo $year+1?>-03-31" value='<?php echo $from;?>'>
  				To : <input type="date" name="to" style="font-size:20px;height:5%;" min="<?php echo $year?>-04-01" max="<?php echo $year+1?>-03-31" value='<?php echo $to;?>'>&nbsp; <b>OR</b> &nbsp;
          Crucible No : <select name="crucible" style="width:20%">
  					<option value="no">Select Crucible No</option>
  					<?php
  					foreach ($crucible_uni as $key => $value)
  					{
  						echo "<option value=".$value." >".$value."</option>";
  					}
  					?>
  					</select>
  					Batch No <input type="number" name="batch" style="font-size:20px;height:5%;width:10%"  value='<?php echo $batch;?>'>

            <br>
            <br>
            <div class="container">
                <table style="width:105%">
								<thead class="header">
								<tr>
									<th>Crucible No</th>
									<th>Batch No</th>
									<th>Melting Start time</th>
									<th>Gas reading Melting Start time</th>
									<th>Grade</th>
									<th>M/C Start time</th>
									<th>Gas Reading On M/C Start time</th>
									<th>M/C Stop time</th>
									<th>Gas Reading On M/C STOP time</th>
									<th>Total Kg Melted</th>
									<th>Melting Time<br>(Kg/min)</th>
									<th>Casting Time<br>(Kg/min)</th>
									<th>Melting Gas Reading<br>(Gas/100 kg)</th>
									<th>Casting Gas Reading<br>(Gas/100 kg)</th>
									<th>Total Consumption</th>

									</tr>
									<tr>
									<th>a</th>
									<th>b</th>
									<th>c</th>
									<th>d</th>
									<th>e</th>
									<th>f</th>
									<th>g</th>
									<th>h</th>
									<th>i</th>
									<th>j</th>
									<th>k/l</th>
									<th>m/n</th>
									<th>o/p</th>
									<th>q/r</th>
									<th>s/t</th>

									</tr>
								</thead>
								<tbody>
            <?php

            error_reporting(0);


            if($flag != 1 && $n == 0)
            {

              if(empty($record[0]))
              {

                echo "<tr><td colspan='15'><center><br><br><br><font color='red'><h2><b>No Data Found</b></h2></font></center></td></tr>";
              }

              foreach($record as $key=>$value)
              {

                  echo "<tr class='normalRow'>";
                  echo "<td><font color='RED'><b>".$record[$key]->Crucible_No."</b></font></td>";
                  echo "<td><font color='RED'><b>".$record[$key]->Batch_No."</b></font></td>";
                  echo "<td><font color='RED'><b>".$record[$key]->Melting_Start_time."</b></font></td>";
                  echo "<td><font color='RED'><b>".$record[$key]->Gas_reading_Melting_Start_time."</b></font></td>";
                  echo "<td><font color='RED'><b>".$record[$key]->Grade."</b></font></td>";
                  echo "<td><font color='RED'><b>".$record[$key]->M_C_Start_time."</b></font></td>";
                  echo "<td><font color='RED'><b>".$record[$key]->Gas_Reading_On_M_C_Start_time."</b></font></td>";
                  echo "<td><font color='RED'><b>".$record[$key]->M_C_Stop_time."</b></font></td>";
                  echo "<td><font color='RED'><b>".$record[$key]->Gas_Reading_On_M_C_STOP_time."</b></font></td>";
                  echo "<td><font color='RED'><b>".$record[$key]->Total_Kg_Melted."</b></font></td>";

                  $mc_start= strtotime($record[$key]->M_C_Start_time);
                  $mel_start= strtotime($record[$key]->Melting_Start_time);
                  $mc_stop= strtotime($record[$key]->M_C_Stop_time);

                  //echo $mel_start."<br>";
                  $h = date("H",$mel_start);
                  $m = date("i",$mel_start);
                  $h = $h * 60;
                  $a = $h + $m;

                  $h1 = date("H",$mc_start);
                  $m1 = date("i",$mc_start);
                  $h1 = $h1 * 60;
                  $a1 = $h1 + $m1;

                  $h2 = date("H",$mc_stop);
                  $m2 = date("i",$mc_stop);
                  $h2 = $h2 * 60;
                  $a2 = $h2 + $m2;

                  if($a1 < $a)
                  {
                    $a1 = $a1 + 1440;
                  }

                  if($a2 < $a1)
                  {
                    $a2 = $a2 + 1440;
                  }

                  //echo $a."<br>".$a1."<br>";

                  $melttime = $a1 - $a;
                  $casttime = $a2 - $a1;

                  $gas_stat= (float)$record[$key]->Gas_Reading_On_M_C_Start_time;
                  $gas_mel_start= (float)$record[$key]->Gas_reading_Melting_Start_time;
                  $gas_mc_stop= (float)$record[$key]->Gas_Reading_On_M_C_STOP_time;
                  $total = (float)$record[$key]->Total_Kg_Melted;
                  $melt_gas_read = $gas_stat - $gas_mel_start;
                  $casting_gas_read = $gas_mc_stop  - $gas_stat;
                  if($melt_gas_read < 0)
                  {
                    $melt_gas_read = $melt_gas_read + 1000;
                  }
                  if($casting_gas_read < 0)
                  {
                    $casting_gas_read = $casting_gas_read + 1000;
                  }
                  $melt_gas_read = round($melt_gas_read,2);
                  $casting_gas_read = round($casting_gas_read,2);
                  if($gas_mc_stop != "")
                  {
                    $melt_time1 = $total /$melttime;
                    $cast_time1 = $total /$casttime;
                    $melt_gas_read1 = ($melt_gas_read * 100)/$total;
                    $casting_gas_read1 = ($casting_gas_read*100)/$total;
                    $melt_time1 = round($melt_time1,2);
                    $cast_time1 = round($cast_time1,2);
                    $melt_gas_read1 = round($melt_gas_read1,3);
                    $casting_gas_read1 = round($casting_gas_read1,3);
                    $t_m = $melt_gas_read+$casting_gas_read;
                    $t_m2 = $melt_gas_read1+$casting_gas_read1;
                    $t_m = round($t_m,3);
                    $t_m2 = round($t_m2,3);

                  }
                  else
                  {
                    $melt_time1 = 0;
                    $cast_time1 = 0;
                    $melt_gas_read1 = 0;
                    $casting_gas_read1 = 0;
                  }
                  echo "<td><font color='RED'><b>".$melttime."(".$melt_time1.")</b></font></td>";
                  echo "<td><font color='RED'><b>".$casttime."(".$cast_time1.")</b></font></td>";
                  echo "<td><font color='RED'><b>".$melt_gas_read."(".$melt_gas_read1.")</b></font></td>";
                  echo "<td><font color='RED'><b>".$casting_gas_read."(".$casting_gas_read1.")</b></font></td>";
                  echo "<td><font color='RED'><b>".$t_m."(".$t_m2.")</b></font></td>";
                echo "</tr>";
                $t_m = 0;
                $t_m2 = 0;
              }
            }
            else
            {
              echo "<script>alert('Please Select Valid Date or crucible No or batch no')
                    window.location.replace('/melting/gasrecord');
              </script>";
            }
            ?>

          </tbody>
        </table>
        </div>
    </div>
<hr/>
</div>
</form>
@endguest
@stop
</div>
