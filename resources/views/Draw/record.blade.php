
@extends('layouts.dashboard')
@section('section')
      <style>

        input[type='number']
        {
          -moz-appearance:textfield;
        }

        input[type='number']::-webkit-outer-spin-button,
        input[type='number']::-webkit-inner-spin-button
        {
          -webkit-appearance: none;
        }


    label {
    font-weight: normal;
    font-size: 13px;
}


    </style>


<form method="post" action="{{url('/Draw/record')}}" name="myform" class='form form-inline'>

<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<div class="userflex-container">



<div>
<label for="from">From Date:</label>
<input type="date" class="form-control input-sm" name="from" id="from" value='<?php echo $from;?>'  >
</div>

<div>
<label for="from">To Date:</label>
<input type="date" class="form-control input-sm" name="to" value='<?php echo $to;?>'>&nbsp;
</div>

<div>
<select name="draw" class="form-control input-sm" >
        						<option value="no">Select Draw</option>
        						<option value="1">Draw 1</option>
        						<option value="2">Draw 2</option>
        						<option value="3">Draw 3</option>
        						<option value="4">Draw 4</option>
        						<option value="5">Draw 5</option>
                    <option value="6">Draw 6</option>
        						<option value="7">Draw 7</option>
</select>
</div>

<div>
<input type="submit" id="submit" name="submit" class="btn btn-primary" style="margin-top:0px" value="OK">

<a href="{{url('/Draw/record')}}"><input type="button" name="submit" value="Clear Selection"  class="btn btn-primary" style='margin-top:0'></a>
</div>

</div>

<?php //echo $qry_txt;

//print_r($record);
?>

<!-- <div class="container">
<div class="float-right">
    &nbsp;&nbsp;&nbsp;
    <input type="submit" id="submit" name='submit' class="btn btn-primary" style="color: white" value='OK'>

  </div>
<div class="float-left">
  <font size='5px'><b>Draw Record</b></font>

</div>
<div class="float-right">
<input type="submit" id="submit" name="submit" class="btn btn-primary" style="color: white" value="Clear Selection">
    </div>-->
      <?php
      //error_reporting(0);
      // $year=date('Y');
?>
<!-- <center>
<h4>From : <input type="date" name="from" style="font-size:20px;height:6%;" " value='<?php //echo $from;?>'>
  				To : <input type="date" name="to" style="font-size:20px;height:6%;" value='<?php //echo $to;?>'>

</h4>
</center> -->

<center>
<div  class='table-responsive' style='width:98%;margin:1%;max-height:35em;padding:0px'>
  <table class='table-bordered table-condensed' style='width:100%;border:1px solid #ddd;line-height:12px;' cellpadding='0' cellspacing='0' style='text-align:right;padding:0px;margin:0px'>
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
                    <th>Time</th>

									</tr>

								</thead>
								<tbody>
            <?php

            error_reporting(0);


            if($flag != 1 && $n == 0)
            {

                if(empty($record[0]))
                {

                  echo "<tr><td colspan='16'><center><br><br><br><font color='red'><h2><b>No Data Found</b></h2></font></center></td></tr>";
                }

                for($i=1;$i<=8;$i++)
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

                                 if(($record[$key]->Start_Time) == '0' &&  ($record[$key]->End_Time) =='0')
                                 {
                                 $timespan_txt = 'Not Started yet';
                                 }
                                 else if(($record[$key]->Start_Time) != '0' &&  ($record[$key]->End_Time) =='0')
                                 {
                                 $timespan_txt = 'Not finished';
                                 }
                                 else if($record[$key]->End_Time !='' &&  $record[$key]->End_Time !='0')
                                 {
                                   $Fetched_Start_Time  ='';
                                   $Fetched_Stop_Time   ='';

                                   $Fetched_Start_Time    = ($record[$key]->Start_Time); //echo '<br>';
                                    $Fetched_Stop_Time     = ($record[$key]->End_Time);

                                     $position1 =  strpos($Fetched_Start_Time ,"am");
                                     $position2 =  strpos($Fetched_Start_Time ,"pm");
                                     $position3 =  strpos($Fetched_Stop_Time ,"am");
                                     $position4 =  strpos($Fetched_Stop_Time ,"pm");

                                    if($position1 !='' || $position2 !='')
                                      {
                                        $old_time_format =  1;
                                      }
                                    else {
                                        $old_time_format = 0;
                                    }

                                    error_reporting(0);

                                    if($old_time_format == 1)  // with am pm format
                                      {



                                              $Start_Time_arr =  explode(":",$Fetched_Start_Time);
                                              if($Start_Time_arr[0] > 12)
                                                {
                                                  $Start_Time_arr[0]  = $Start_Time_arr[0]-12;
                                                }
                                              if($Start_Time_arr[0] ==0)
                                                  {
                                                    $Start_Time_arr[0]  = 12;
                                                  }
                                              $Fetched_Start_Time = implode(":",$Start_Time_arr);

                                              $Stop_Time_arr =  explode(":",$Fetched_Stop_Time );
                                              if( $Stop_Time_arr[0] > 12)
                                                {
                                                  $Stop_Time_arr[0]  =  $Stop_Time_arr[0]-12;
                                                }
                                              if($Stop_Time_arr[0] ==0)
                                                    {
                                                      $Stop_Time_arr[0]  = 12;
                                                    }

                                              $Fetched_Stop_Time = implode(":", $Stop_Time_arr);

                                            if($position3 > 0 && $position2 > 0)
                                            {
                                              $Fetched_Start_Time = str_replace("pm","am",$Fetched_Start_Time);
                                              $Fetched_Stop_Time  = str_replace("am","pm",$Fetched_Stop_Time);
                                              $datetime1 = new DateTime($Fetched_Stop_Time);
                                              $datetime2 = new DateTime($Fetched_Start_Time);
                                              $interval  = $datetime1->diff($datetime2);
                                              $timespan_txt = $interval->format('%hhour(s) %iminute(s)');

                                              //$timespan_txt  = 'odd time format';
                                            }
                                            else
                                            {
                                              $datetime1 = new DateTime($Fetched_Start_Time);
                                              $datetime2 = new DateTime($Fetched_Stop_Time);
                                              $interval  = $datetime1->diff($datetime2);
                                              $timespan_txt = $interval->format('%hhour(s) %iminute(s)');
                                            }



                                      }
                                      else // new format with H:m:s 24 hrs format
                                      {
                                        $datetime1 = new DateTime($record[$key]->Start_Time);
                                        $datetime2 = new DateTime($record[$key]->End_Time);
                                        $interval  = $datetime1->diff($datetime2);
                                        $timespan_txt = $interval->format('%hhour(s) %iminute(s)');

                                        // $Fetched_Start_Time  = strtotime($record[$key]->Start_Time);
                                        // $Fetched_Stop_Time   = strtotime($record[$key]->End_Time);
                                        //
                                        //   $difference  = round(abs($Fetched_Stop_Time - $Fetched_Start_Time) / 3600,2);
                                        //
                                        //   $position =  strpos($difference ,".");
                                        //
                                        //   if($position !='')
                                        //   {
                                        //     $diffarr = explode(".",$difference);
                                        //     $hour    = $diffarr[0];
                                        //     $minutes = $diffarr[1] - 2;
                                        //   }
                                        //   else {
                                        //     $hour = $difference;
                                        //     $minutes = '00';
                                        //   }
                                        //
                                        //
                                        //
                                        //   $timespan_txt = $hour. ' hour(s) '.$minutes.' minutes(s)';
                                      }

                                }


                                echo "<td>". $timespan_txt."</td>";

          											$qty=$record[$key]->WT;
          											if($qty != "")
          											{
          												$sum = $sum + $qty;
          											}
          										  echo "</tr>";
                                echo "<tr class='normalRow'>";
                                echo "<td colspan='5'><center>Total QTY on MAchine no. ".$i."</center></td>";
                                echo "<td><center>".$sum."</center></td>";
                                echo "<td><center></center></td>";
                                echo "</tr>";
          									} //end if
      								}//end foreach
                      /* if($record[$key]->Machine_no == $i)
                      {
      								echo "<tr class='normalRow'>";
      								echo "<td colspan='5'><center>Total QTY on MAchine no. ".$i."</center></td>";
      								echo "<td><center>".$sum."</center></td>";
      								echo "<td><center></center></td>";
      								echo "</tr>";
                    } */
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
@endsection
