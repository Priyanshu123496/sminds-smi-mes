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
<style>



label {
    font-weight: normal;
    font-size: 13px;
   
}



</style>

<form method="post" action="{{url('/melting/gasrecord')}}" name="myform"  class="form form-inline">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<center>
 <font size='5px'><b>Melting Gas Record</b></font>
</center>

<div class="userflex-container">

</div>
<br>
<br>

<div class="userflex-container">
<?php
     
       $year=date('Y');
       $from = '';
       $to = '';
       $batch = '';
?>

<div>
<label for="from">From Date:</label>
<input type="date" class="form-control input-sm" name="from" id="from"  min="<?php echo $year;?>-04-01" max="<?php echo $year+1?>-03-31" value='<?php echo $from;?>'  >&nbsp;&nbsp;
</div>
  
<div>
<label for="to">To Date:</label>
<input type="date" class="form-control input-sm" name="to" min="<?php echo $year;?>-04-01" max="<?php echo $year+1?>-03-31" value='<?php echo $to;?>'>&nbsp; <label>OR</label> &nbsp;
</div>

<div>
      <label for="CrucibleNo"> Crucible No : </label>
      <select name="crucible" class="form-control input-sm" style ='width:150px'>
  					<option value="no">Select Crucible No</option>
  					<?php
  					foreach ($crucible_uni as $key => $value)
  					{
  						echo "<option value=".$value." >".$value."</option>";
  					}
  					?>
  					</select>
</div>

<div>
<label for="CrucibleNo"> Batch No  : </label>
<input type="number" name="batch" class="form-control input-sm"  value='<?php echo $batch;?>' style ='width:150px'>
</div>


<div>
<input type="submit" id="submit" name="submit" class="btn btn-primary" value="OK" style='margin-top:0px'>
</div>


<div>
<?php
      error_reporting(0);
     
?>
</div>

</div>


            <br>

            <style>
        .tableFixHead {
        overflow-y: auto;
        overflow-x: scroll;
        max-height:40em;
        border-right: 1px solid #ddd;
        border-left: 1px solid #ddd
      }

      .tableFixHead thead th {
        position: sticky;
        top: 0;
        background:#fff;
        z-index:1999;
      }
      table {
        border-collapse: collapse;
        width: 100%;
      }

      td > div > label {
        font-weight:normal;
        font-size:13px;
      }
      th ,
      td {
        padding: 8px;
        font-size:13px;
        
       
      }
      th {
        background: #fff;
      }
      .tableFixHead,
      .tableFixHead td {
        box-shadow: inset 1px -1px #ddd; 
        
       
      }
      .tableFixHead th {
         box-shadow: inset 1px 1px #ddd, inset 0 -2px 0 #ddd;
      }

      .tableFixHead thead th:nth-child(1){
        position:sticky;
        left:0;
        z-index:2000;
        background:#fff;  
    }



 .tableFixHead tbody td:nth-child(1){
  position:sticky;
  left:0;
  z-index:1000;
  background:#fff;
  
  
 }

      </style>




      
      <div class="tableFixHead"  >
              
              <table >
								<thead >
								<tr>
									<th style='vertical-align:top'><div style='width:120px;'>Crucible No</div></th>
									<th style='vertical-align:top'><div style='width:120px;'>Batch No</div></th>
									<th style='vertical-align:top'><div style='width:120px;'>Melting Start time</div></th>
									<th style='vertical-align:top'><div style='width:120px;'>Gas reading Melting Start time</div></th>
									<th style='vertical-align:top'><div style='width:120px;'>Grade</div></th>
									<th style='vertical-align:top'><div style='width:120px;'>M/C Start time</div></th>
									<th style='vertical-align:top'><div style='width:120px;'>Gas Reading On M/C Start time</div></th>
									<th style='vertical-align:top'><div style='width:120px;'>M/C Stop time</div></th>
									<th style='vertical-align:top'><div style='width:120px;'>Gas Reading On M/C STOP time</div></th>
									<th style='vertical-align:top'><div style='width:120px;'>Total Kg Melted</div></th>
									<th style='vertical-align:top'><div style='width:120px;'>Melting Time<br>(Kg/min)</div></th>
									<th style='vertical-align:top'><div style='width:120px;'>Casting Time<br>(Kg/min)</div></th>
									<th style='vertical-align:top'><div style='width:120px;'>Melting Gas Reading<br>(Gas/100 kg)</div></th>
									<th style='vertical-align:top'><div style='width:120px;'>Casting Gas Reading<br>(Gas/100 kg)</div></th>
									<th style='vertical-align:top'><div style='width:120px;'>Total Consumption</div></th>

									</tr>
									<tr>
									<td style='vertical-align:top'><div style='width:120px;'>a</div></td>
									<td style='vertical-align:top'><div style='width:120px;'>b</div></td>
									<td style='vertical-align:top'><div style='width:120px;'>c</div></td>
									<td style='vertical-align:top'><div style='width:120px;'>d</div></td>
									<td style='vertical-align:top'><div style='width:120px;'>e</div></td>
									<td style='vertical-align:top'><div style='width:120px;'>f</div></td>
									<td style='vertical-align:top'><div style='width:120px;'>g</div></td>
									<td style='vertical-align:top'><div style='width:120px;'>h</div></td>
									<td style='vertical-align:top'><div style='width:120px;'>i</div></td>
									<td style='vertical-align:top'><div style='width:120px;'>j</div></td>
									<td style='vertical-align:top'><div style='width:120px;'>k/l</div></td>
									<td style='vertical-align:top'><div style='width:120px;'>m/n</div></td>
									<td style='vertical-align:top'><div style='width:120px;'>o/p</div></td>
									<td style='vertical-align:top'><div style='width:120px;'>q/r</div></td>
									<td style='vertical-align:top'><div style='width:120px;'>s/t</div></td>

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
    
</form>
@endguest
@stop
</div>
