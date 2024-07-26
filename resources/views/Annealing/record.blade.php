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

<style>


table.print {
    table-layout: fixed;
}
table.print td,table.print th
{
    border: 1px solid black;
    word-wrap:break-word;
    width: 90px;
    height: 1.4em;
    white-space: nowrap;
}

/******************** flex csss **************************** */

 .flex-container {
  display: flex;
  flex-direction: row;
}

.flex-container > div {
		margin:5px;
    margin-top:0px
		text-align: center;
	  }

    table{
      font-size:14px;
    }

.flex-container > div a {
    border: none;
    outline: none;
    padding: 5px 8px;  
    cursor: pointer;
    font-size: 13px;
}


.flex-container > div .btn {
    border: none;
    outline: none;
    padding: 5px 8px;
    margin-top:0;
    cursor: pointer;
    font-size: 14px;
}

label {
    font-weight: normal;
    font-size: 13px;
   
}

/* Style the active class, and buttons on mouse-over */


/* Responsive layout - makes a one column layout instead of a two-column layout */
@media (max-width: 500px) {
  .flex-container {
    flex-direction: column;
  }
}

 
 

</style>

<form method="post" action="{{url('/Annealing/record')}}" name="myform" class='form form-inline'>

<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<?php
      error_reporting(0);
      $year=date('Y');


?>


<center>
 <font size='5px'><b>Annealing Record</b></font>
</center>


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
<input type="submit" id="submit" name="submit" class="btn btn-primary" style="margin-top:0px" value="OK">
</div>


</div><br>



  
<div class="tableFixHead" style='overflow-x:scroll;width:96%;margin:2%;padding:0px;border:1px solid #ddd'>
    <table  class='table table-bordered' style='padding-left:0px;margin-left:0px'>
  <thead>
								<tr>
                   <th style='vertical-align:top'><div style='width:90px;'>Annealing No</div></th>
									 <th style='vertical-align:top'><div style='width:90px;'>Date</div></th>
									 <th style='vertical-align:top'><div style='width:90px;'>Heat on Time</div></th>
                   <th style='vertical-align:top'><div style='width:90px;'>Start Reading</div></th>
									<!--  <th style='vertical-align:top'><div style='width:90px;'>AMP reading heat on</div></th> -->
									 <th style='vertical-align:top'><div style='width:90px;'>Heat off Time</div></th>
                   <th style='vertical-align:top'><div style='width:90px;'>Stop Reading</div></th>
                   <th style='vertical-align:top'><div style='width:90px;'>Total Amp</div></th>
                   <th style='vertical-align:top'><div style='width:90px;'>Annealing Type</div></th>
									<!--  <th style='vertical-align:top'><div style='width:90px;'>AMP reading heat off</div></th> -->
									<th style='vertical-align:top'><div style='width:90px;'>Total</div></th> 
                  <th style='vertical-align:top'><div style='width:90px;'>M_O No 1</div></th>
									 <th style='vertical-align:top'><div style='width:90px;'>Size 1</div></th>
									 <th style='vertical-align:top'><div style='width:90px;'>WT 1</div></th>
									 <th style='vertical-align:top'><div style='width:90px;'>M_O No 2</div></th>
									 <th style='vertical-align:top'><div style='width:90px;'>Size 2</div></th>
									 <th style='vertical-align:top'><div style='width:90px;'>WT 2</div></th>
									 <th style='vertical-align:top'><div style='width:90px;'>M_O No 3</div></th>
									 <th style='vertical-align:top'><div style='width:90px;'>Size 3</div></th>
									 <th style='vertical-align:top'><div style='width:90px;'>WT 3</div></th>
									 <th style='vertical-align:top'><div style='width:90px;'>M_O No 4</div></th>
									 <th style='vertical-align:top'><div style='width:90px;'>Size 4</div></th>
									 <th style='vertical-align:top'><div style='width:90px;'>WT 5</div></th>
									 <th style='vertical-align:top'><div style='width:90px;'>M_O No 6</div></th>
									 <th style='vertical-align:top'><div style='width:90px;'>Size 6</div></th>
									 <th style='vertical-align:top'><div style='width:90px;'>WT 6</div></th>
									 
								<!-- 	 <th style='vertical-align:top'><div style='width:90px;'>Total AMP consumed</div></th> -->
									</tr>

								</thead>
								<tbody>
            <?php

            error_reporting(0);


            if($flag != 1 && $n == 0)
            {

                if(empty($record[0]))
                {

                  echo "<tr><td colspan='25'><center><br><br><br><font color='red'><h2><b>No Data Found</b></h2></font></center></td></tr>";
                }

                $sum=0;
                foreach($record as $key=>$value)
                {
                  echo "<tr class='normalRow'>";
                    echo "<td><font color='RED'><center><b>".$record[$key]->An_no."</b></center></font></td>";
                    echo "<td><font color='RED'><center><b>".$record[$key]->date."</b></center></font></td>";
                    echo "<td><font color='RED'><center><b>".$record[$key]->Heat_on_Time."</b></center></font></td>";
                    echo "<td><font color='RED'><center>";?>
                    <input type='number' step='1' name='start_reading[<?php echo $record[$key]->an_id;?>]' id='start_reading<?php echo $i;?>' value=<?php echo $record[$key]->start_reading; ?> class='form-control input-sm' style='width:80px' />
                   
                    <?php
                    echo "</center></font></td>";
                
                    echo "<td><font color='RED'><center><b>".$record[$key]->Heat_off_Time."</b></center></font></td>";
                       
                   
                    
                  
                  
                   

                    echo "<td><font color='RED'><center>";?>
                    <input type='number' step='1' name='stop_reading[<?php echo $record[$key]->an_id;?>]' id='stop_reading<?php echo $i;?>' value=<?php echo $record[$key]->stop_reading; ?> class='form-control input-sm' style='width:80px'/>
                    <?php
                    echo "</center></font></td>";

                    echo "<td>";
                    if((float)$record[$key]->stop_reading <=0 || (float)$record[$key]->stop_reading =='') { echo 0 ;  } else { echo (float)$record[$key]->stop_reading - (float)$record[$key]->start_reading; }
                    echo "</td>";

                    echo "<td>";
                    if($record[$key]->annealing_type == 'NA') { echo 'तपाइ  मास्टर  में नाम एंटर करे , नाम उपलब्ध नहीं है ';}else {  echo $record[$key]->annealing_type;  } 
                    echo "</td>";
 
                    echo "<td><font color='RED'><center><b>".$record[$key]->Total."</b></center></font></td>";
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
                   
                    /* echo "<td><font color='RED'><center><b>".$record[$key]->Total_AMP_consumed."</b></center></font></td>"; */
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
                   /*  echo "<td></td>"; */
                   
                    echo "<td><font color='RED'><b>".$sum."</b></font></td>";
                    echo "<td></td>";
                  /*   echo "<td></td>"; */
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
                   
                   /*  echo "<td></td>"; */
                    echo "</tr>";

            }

            ?>

          </tbody>
        </table>
        </div>
        <input type='submit' name='submit' id='submit' value='Save Reading' class='btn btn-primary'  />


</form>
@endguest
@stop
</div>
</div>
