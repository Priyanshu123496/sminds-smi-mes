@guest

@else
@extends('layouts.dashboard')
@section('css')
  <!-- For Display Draw Record -->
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

<form method="post" action="{{url('/Draw/record')}}" name="myform">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<!--<div class="container">
--><div class="float-right">
    &nbsp;&nbsp;&nbsp;
    <input type="submit" id="submit" name='submit' class="btn btn-primary" style="color: white" value='OK'>
<!--
  </div>
<div class="float-left">
  <font size='5px'><b>Draw Record</b></font>

</div>
<div class="float-right">
--><input type="submit" id="submit" name="submit" class="btn btn-primary" style="color: white" value="Clear Selection">
    </div>
      <?php
      error_reporting(0);
       $year=date('Y');
?>
<center>
<h4>From : <input type="date" name="from" style="font-size:20px;height:6%;" min="<?php echo $year?>-04-01" max="<?php echo $year+1?>-03-31" value='<?php echo $from;?>'>
  				To : <input type="date" name="to" style="font-size:20px;height:6%;" min="<?php echo $year?>-04-01" max="<?php echo $year+1?>-03-31" value='<?php echo $to;?>'>

</h4>
</center>

<center>
  <table  class='table table-borderd'>
  <thead class="header">
								<tr>
                  <th>Machine No</th>
										<th>Date</th>
										<th>Wo/Batch No</th>
										<th>Inlet Wire Size</th>
										<th>Die Size</th>
										<th>WT</th>
										<th>Start Time</th>
										<th>End Time</th>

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

                for($i=1;$i<=7;$i++)
  							{
      								$sum=0;
      								foreach($record as $key=>$value)
      								{
        									if($record[$key]->Machine_no == $i)
          									{
          										  echo "<tr class='normalRow'>";
          											echo "<td><center>".$record[$key]->Machine_no."</center></td>";
          											echo "<td><center>".date('d-m-Y:h:m',strtotime($record[$key]->Time))."</center></td>";
          											$round_wo1 = (int)$record[$key]->wo_no % 1000;
          											echo "<td><center>".$round_wo1.$record[$key]->Melting_Batch_No."</center></td>";
          											echo "<td><center>".$record[$key]->Inlet_wire_size."</center></td>";
          											echo "<td><center>".$record[$key]->Die_size."</center></td>";
          											echo "<td><center>".$record[$key]->WT."</center></td>";
          											echo "<td><center>".$record[$key]->Start_Time."</center></td>";
          											echo "<td><center>".$record[$key]->End_Time."</center></td>";
          											$qty=$record[$key]->WT;
          											if($qty != "")
          											{
          												$sum = $sum + $qty;
          											}
          										  echo "</tr>";
          									} //end if
      								}//end foreach
                      if(!empty($record[0]))
                      {
      								echo "<tr class='normalRow'>";
      								echo "<td colspan='5'><center>Total QTY on MAchine no. ".$i."</center></td>";
      								echo "<td><center>".$sum."</center></td>";
      								echo "<td><center></center></td>";
      								echo "</tr>";
                    }
  								}//endif
            }
            else
            {
              echo "<script>alert('Please Select Valid Date ');
              window.location.replace('/Draw/record');</script>";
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
