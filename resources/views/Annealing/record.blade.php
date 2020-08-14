@guest

@else
@extends('layouts.dashboard')
@section('css')
<!-- Display datewise annealing records -->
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

<form method="post" action="{{url('/Annealing/record')}}" name="myform">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<!--<div class="container">

<div class="float-left">
  <font size='5px'><b>Annealing Record</b></font>

</div>-->
<div class="float-right">
  <input type="submit" id="submit" name="submit" class="btn btn-primary" style="color: white" value="OK">
      </div>
      <?php
      error_reporting(0);
      $year=date('Y');


?>
<center>
<h4>From : <input type="date" name="from" style="font-size:20px;height:6%;"  value='<?php echo $from;?>'>
  				To : <input type="date" name="to" style="font-size:20px;height:6%;"  value='<?php echo $to;?>'>

</h4>
</center>
<center>
  <div class='table-responsive'>
  <table  class="table table-bordered">
  <thead class="header">
								<tr>
                  <th>Annealing No</th>
									<th>Date</th>
									<th>Heat on Time</th>
									<th>AMP reading heat on</th>
									<th>Heat off Time</th>
									<th>AMP reading heat off</th>
									<th>M_O No 1</th>
									<th>Size 1</th>
									<th>WT 1</th>
									<th>M_O No 2</th>
									<th>Size 2</th>
									<th>WT 2</th>
									<th>M_O No 3</th>
									<th>Size 3</th>
									<th>WT 3</th>
									<th>M_O No 4</th>
									<th>Size 4</th>
									<th>WT 5</th>
									<th>M_O No 6</th>
									<th>Size 6</th>
									<th>WT 6</th>
									<th>Total</th>
									<th>Total AMP consumed</th>
									</tr>

								</thead>
								<tbody>
            <?php

            error_reporting(0);


            if($flag != 1 && $n == 0)
            {

                if(empty($record[0]))
                {

                  echo "<tr><td colspan='23'><center><br><br><br><font color='red'><h2><b>No Data Found</b></h2></font></center></td></tr>";
                }

                $sum=0;
                foreach($record as $key=>$value)
                {
                  echo "<tr class='normalRow'>";
                    echo "<td><font color='RED'><center><b>".$record[$key]->An_no."</b></center></font></td>";
                    echo "<td><font color='RED'><center><b>".$record[$key]->date."</b></center></font></td>";
                    echo "<td><font color='RED'><center><b>".$record[$key]->Heat_on_Time."</b></center></font></td>";
                    echo "<td><font color='RED'><center><b>".$record[$key]->AMP_reading_heat_on."</b></center></font></td>";
                    echo "<td><font color='RED'><center><b>".$record[$key]->Heat_off_Time."</b></center></font></td>";
                    echo "<td><font color='RED'><center><b>".$record[$key]->AMP_reading_heat_off."</b></center></font></td>";
                    echo "<td><font color='RED'><center><b>".$record[$key]->M_O_No_1."</b></center></font></td>";
                    echo "<td><font color='RED'><center><b>".$record[$key]->Size_1."</b></center></font></td>";
                    echo "<td><font color='RED'><center><b>".$record[$key]->W_T_1."</b></center></font></td>";
                    echo "<td><font color='RED'><center><b>".$record[$key]->M_O_No_2."</b></center></font></td>";
                    echo "<td><font color='RED'><center><b>".$record[$key]->Size_2."</b></center></font></td>";
                    echo "<td><font color='RED'><center><b>".$record[$key]->W_T_2."</b></center></font></td>";
                    echo "<td><font color='RED'><center><b>".$record[$key]->M_O_No_3."</b></center></font></td>";
                    echo "<td><font color='RED'><center><b>".$record[$key]->Size_3."</b></center></font></td>";
                    echo "<td><font color='RED'><center><b>".$record[$key]->W_T_3."</b></center></font></td>";
                    echo "<td><font color='RED'><center><b>".$record[$key]->M_O_No_4."</b></center></font></td>";
                    echo "<td><font color='RED'><center><b>".$record[$key]->Size_4."</b></center></font></td>";
                    echo "<td><font color='RED'><center><b>".$record[$key]->W_T_4."</b></center></font></td>";
                    echo "<td><font color='RED'><center><b>".$record[$key]->M_O_No_5."</b></center></font></td>";
                    echo "<td><font color='RED'><center><b>".$record[$key]->Size_5."</b></center></font></td>";
                    echo "<td><font color='RED'><center><b>".$record[$key]->W_T_5."</b></center></font></td>";
                    echo "<td><font color='RED'><center><b>".$record[$key]->Total."</b></center></font></td>";
                    echo "<td><font color='RED'><center><b>".$record[$key]->Total_AMP_consumed."</b></center></font></td>";
                    $sum = $sum + $record[$key]->Total;
                  echo "</tr>";
                }
                //total quantity code
                echo "<tr class='normalRow'>";
                    echo "<td><font color='RED'><b>Total Quantity</b></font></td>";
                    echo "<td></td>";
                    echo "<td></td>";
                    echo "<td></td>";
                    echo "<td></td>";
                    echo "<td></td>";
                    echo "<td></td>";
                    echo "<td></td>";
                    echo "<td></td>";
                    echo "<td></td>";
                    echo "<td></td>";
                    echo "<td></td>";
                    echo "<td></td>";
                    echo "<td></td>";
                    echo "<td></td>";
                    echo "<td></td>";
                    echo "<td></td>";
                    echo "<td></td>";
                    echo "<td></td>";
                    echo "<td></td>";
                    echo "<td></td>";
                    echo "<td><font color='RED'><b>".$sum."</b></font></td>";
                    echo "<td></td>";
                    echo "</tr>";

            }

            ?>

          </tbody>
        </table>
        </div>

<hr/>
</div>
</form>
@endguest
@stop
</div>
</div>
