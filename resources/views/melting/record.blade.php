@guest

@else
@extends('layouts.dashboard')
@section('css')
<!-- melting record -->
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

<form method="post" action="{{url('/melting/record')}}" name="myform">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<!--<div class="container">
--><div class="float-left">
    &nbsp;&nbsp;&nbsp;
    <input type="submit" id="submit" name='submit' class="btn btn-primary" style="color: white" value='OK'>
<!--
  </div>
<div class="float-left">
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

    <font size='5px'><b>Melting Record</b></font>
        </div>



  <div class="float-right">
  -->  <input type="submit" id="submit" name="submit" class="btn btn-primary" style="color: white" value="Clear Selection">
<?php
error_reporting(0);
$year=date('Y');
//echo $cruci;
?>
  </div>
<div class="float-right">
<h5>From : <input type="date" name="from" style="font-size:20px;height:5%;"  value='<?php echo $from;?>'>
  				To : <input type="date" name="to" style="font-size:20px;height:5%;" value='<?php echo $to;?>'>&nbsp; <b>OR</b> &nbsp;
          Crucible No : <input list='crucible' name='crucible' id='cruci' value='{{$cruci}}' style="width:10%;height:5%;">
          <datalist name="crucible" id='crucible' style="width:20%;height:5%;">
  					<?php
  					foreach ($crucible_uni as $key => $value)
  					{
  						echo "<option value=".$value." >".$value."</option>";
  					}
  					?>
          </datalist>
  					Batch No <input type="number" name="batch" style="font-size:20px;height:5%;width:10%"  value='<?php echo $batch;?>'>

            <br>
            <br>
          </div>
          <div class="table-responsive">
              <table id="example2" class="table table-bordered table-fixed-header table-hover table-responsive">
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
                <th>D/C die Size 1</th>
                <th>D/C No 1</th>
                <th>New Die added 1</th>
                <th>D/C die Size 2</th>
                <th>D/C No 2</th>
                <th>New Die added 2</th>
                <th>D/C die Size 3</th>
                <th>D/C No 3</th>
                <th>New Die added 3</th>
                <th>D/C die Size 4</th>
                <th>D/C No 4</th>
                <th>New Die added 4</th>
                <th>D/C die Size 5</th>
                <th>D/C No 5</th>
                <th>New Die added 5</th>
                <th>D/C die Size 6</th>
                <th>D/C No 5</th>
                <th>New Die added 6</th>
                <th>D/C die Size 7</th>
                <th>D/C No 7</th>
                <th>New Die added 7</th>
                <th>D/C die Size 8</th>
                <th>D/C No 8</th>
                <th>New Die added 8</th>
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
                      $b=0;
											$c=0;
											$e=0;
											$f=0;
											$g=0;
											$h=0;
											$i=0;
											$j=0;
											$k=0;
											$l=0;
              foreach($record as $key=>$value)
              {
                  $count=count($record);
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
                  echo "<td><font color='RED'><b>".$record[$key]->die_Size_1."</b></font></td>";
                  echo "<td><font color='RED'><b>".$record[$key]->D_C_No_1."</b></font></td>";
                  echo "<td><font color='RED'><b>".$record[$key]->New_Die_added_1."</b></font></td>";
                  echo "<td><font color='RED'><b>".$record[$key]->die_Size_2."</b></font></td>";
                  echo "<td><font color='RED'><b>".$record[$key]->D_C_No_2."</b></font></td>";
                  echo "<td><font color='RED'><b>".$record[$key]->New_Die_added_2."</b></font></td>";
                  echo "<td><font color='RED'><b>".$record[$key]->die_Size_3."</b></font></td>";
                  echo "<td><font color='RED'><b>".$record[$key]->D_C_No_3."</b></font></td>";
                  echo "<td><font color='RED'><b>".$record[$key]->New_Die_added_3."</b></font></td>";
                  echo "<td><font color='RED'><b>".$record[$key]->die_Size_4."</b></font></td>";
                  echo "<td><font color='RED'><b>".$record[$key]->D_C_No_4."</b></font></td>";
                  echo "<td><font color='RED'><b>".$record[$key]->New_Die_added_4."</b></font></td>";
                  echo "<td><font color='RED'><b>".$record[$key]->die_Size_5."</b></font></td>";
                  echo "<td><font color='RED'><b>".$record[$key]->D_C_No_5."</b></font></td>";
                  echo "<td><font color='RED'><b>".$record[$key]->New_Die_added_5."</b></font></td>";
                  echo "<td><font color='RED'><b>".$record[$key]->die_Size_6."</b></font></td>";
                  echo "<td><font color='RED'><b>".$record[$key]->D_C_No_6."</b></font></td>";
                  echo "<td><font color='RED'><b>".$record[$key]->New_Die_added_6."</b></font></td>";
                  echo "<td><font color='RED'><b>".$record[$key]->die_Size_7."</b></font></td>";
                  echo "<td><font color='RED'><b>".$record[$key]->D_C_No_7."</b></font></td>";
                  echo "<td><font color='RED'><b>".$record[$key]->New_Die_added_7."</b></font></td>";
                  echo "<td><font color='RED'><b>".$record[$key]->die_Size_8."</b></font></td>";
                  echo "<td><font color='RED'><b>".$record[$key]->D_C_No_8."</b></font></td>";
                  echo "<td><font color='RED'><b>".$record[$key]->New_Die_added_8."</b></font></td>";
                  $c = $c + $record[$key]->Total_Kg_Melted;
									$e= $e + $record[$key]->New_Die_added_1;
									$f= $f + $record[$key]->New_Die_added_2;
                  $g= $g + $record[$key]->New_Die_added_3;
                  $h=$h+$record[$key]->New_Die_added_4;
                  $i=$i+$record[$key]->New_Die_added_5;
                  $j=$j+$record[$key]->New_Die_added_6;
                  $k=$k+$record[$key]->New_Die_added_7;
                  $l=$l+$record[$key]->New_Die_added_8;
									$d=$e+$f+$g+$h+$i+$j+$k+$l;

                echo "</tr>";

              }
              $htmml = "<tr><td>Total</td><td><font color='RED'><b>".$count."</b></font></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td><font color='RED'><b>".$c."</b></font></td><td></td><td></td><td><font color='RED'><b>".$e."</b></font></td><td></td><td></td><td><font color='RED'><b>".$f."</b></font></td><td></td><td></td><td><font color='RED'><b>".$g."</b></font></td><td></td><td></td><td><font color='RED'><b>".$h."</b></font></td><td></td><td></td><td><font color='RED'><b>".$i."</b></font></td><td></td><td></td><td><font color='RED'><b>".$j."</b></font></td><td></td><td></td><td><font color='RED'><b>".$k."</b></font></td><td></td><td></td><td><font color='RED'><b>".$l."</b></font></td></tr>";
											$htmml .= "<tr><td colspan='12'><center><font color='RED'><b>Total Dies Added</center></b></font></td><td colspan='22'><font color='RED'><b>".$d."</b></font></td></tr>";
											$htmml.= "</table>";
											echo $htmml;
            }
            else
            {
              echo "<script>alert('Please Select Valid Date or crucible No or batch no')
                    window.location.replace('/melting/record');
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
