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

<form method="post" action="{{url('/melting/record')}}" name="myform" class="form-inline">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">


<center>
<font size='5px'><b>Casting Record</b></font>
</center>
<br>

  

<?php
error_reporting(0);

//echo '$batch_no'.$batch_no;

//echo count($record);
$year=date('Y');

?>

<div class="userflex-container">
 
 
      <div>
          <label for="from">From Date:</label>
          <input type="date" class="form-control input-sm" name="from" id="from" value='<?php echo $from;?>' onchange='getBatchNos();' >&nbsp;&nbsp;
      </div>
  
      <div>
          <label for="from">To Date:</label>
          <input type="date" class="form-control input-sm" name="to" id="to" value='<?php echo $to;?>'  onchange='getBatchNos();' >&nbsp; &nbsp;
      </div>

     <!--  <div>
      <label for="CrucibleNo"> Crucible No : </label>
      <input list='crucible' name='crucible' class="form-control input-sm" id='cruci' value='{{$cruci}}' style ='width:135px' >
                <datalist name="crucible" id='crucible' >
                  <?php
                 /*  foreach ($crucible_uni as $key => $value)
                  {
                    echo "<option value=".$value." >".$value."</option>";
                  } */
                  ?>
                </datalist>
      </div> 

      
      <div><label for="CrucibleNo"> Batch No  : </label>
      <input type="number" name="batch"   value='<?php //echo $batch;?>' class="form-control input-sm" onchange='getBatchNos();'style ='width:135px'>
      </div> -->

      <div>
            <label for="batchnocmb">Casting Batch No :</label>
            <select name="batch" id="batch"  class="form-control input-sm" >
                <option value=''>Select</option>
                <?php
                foreach ($batchno_data as $key => $value)
                    {
                   ?>
                    <option value='<?php echo $batchno_data[$key]->MELTING_ID; ?>' <?php if($batch_no == $batchno_data[$key]->MELTING_ID)  { ?> selected = "selected"<?php } ?> ><?php echo $batchno_data[$key]->MELTING_ID; ?></option>
                    <?php
                    }
                ?>
            </select>
     </div>

      <div>
      <input type="submit" id="submit" name='submit' class="btn btn-primary"  value='OK' style='margin-top:0px'>
      </div>
      
      <div>
      <input type="submit" id="submit" name="submit" class="btn btn-primary"  value="Clear Selection" style='margin-top:0px'>
      </div>

      </div>

                </div>
      <br>

      
     
  
      <div class="tableFixHead" style='overflow-x:scroll;width:96%;margin:2%;padding:0px;border:1px solid #ddd'>
    <table  class='table table-bordered' style='padding:0px;margin-left:0px;vertical-align:top;padding:0px;margin:0px;verical-align:top'>
              
              <thead>
              <tr>
                <th style='vertical-align:top'><div style='width:60px;'>Melting Batch No</div></th>
                <th style='vertical-align:top'><div style='width:60px;'>Casting Batch No</div></th>
                <th style='vertical-align:top'><div style='width:70px;'>Melting Start time</div></th>
               <!--  <th style='vertical-align:top'><div style='width:90px;'>Gas reading Melting Start time</div></th> -->
                <th style='vertical-align:top'><div style='width:70px;'>Grade</div></th>
                <th style='vertical-align:top'><div style='width:90px;'>M/C Start time</div></th>
               <!--  <th style='vertical-align:top'><div style='width:90px;'>Gas Reading On M/C Start time</div></th> -->
                <th style='vertical-align:top'><div style='width:90px;'>M/C Stop time</div></th>
                <!-- <th style='vertical-align:top'><div style='width:90px;'>Gas Reading On M/C STOP time</div></th> -->
                <th style='vertical-align:top'><div style='width:90px;text-align:right'>Total Kg Casted</div></th>
                <th style='vertical-align:top'><div style='width:90px;text-align:right'>Casting Start Reading</div></th>
                <th style='vertical-align:top'><div style='width:90px;text-align:right'>Casting Stop Reading</div></th>
                <th style='vertical-align:top'><div style='width:90px;text-align:right'>Melting Start Reading</div></th>
                <th style='vertical-align:top'><div style='width:90px;text-align:right'>Melting Stop Reading</div></th>

                <th style='vertical-align:top'><div style='width:70px;'>D/C die Size 1</div></th>
                <th style='vertical-align:top'><div style='width:40px;'>D/C No 1</div></th>
                <th style='vertical-align:top'><div style='width:60px;'>New Die added 1</div></th>
                <th style='vertical-align:top'><div style='width:60px;'>D/C die Size 2</div></th>
                <th style='vertical-align:top'><div style='width:40px;'>D/C No 2</div></th>
                <th style='vertical-align:top'><div style='width:60px;'>New Die added 2</div></th>
                <th style='vertical-align:top'><div style='width:60px;'>D/C die Size 3</div></th>
                <th style='vertical-align:top'><div style='width:40px;'>D/C No 3</div></th>
                <th style='vertical-align:top'><div style='width:60px;'>New Die added 3</div></th>
                <th style='vertical-align:top'><div style='width:60px;'>D/C die Size 4</div></th>
                <th style='vertical-align:top'><div style='width:40px;'>D/C No 4</div></th>
                <th style='vertical-align:top'><div style='width:60px;'>New Die added 4</div></th>
                <th style='vertical-align:top'><div style='width:60px;'>D/C die Size 5</div></th>
                <th style='vertical-align:top'><div style='width:40px;'>D/C No 5</div></th>
                <th style='vertical-align:top'><div style='width:60px;'>New Die added 5</div></th>
                <th style='vertical-align:top'><div style='width:60px;'>D/C die Size 6</div></th>
                <th style='vertical-align:top'><div style='width:40px;'>D/C No 6</div></th>
                <th style='vertical-align:top'><div style='width:60px;'>New Die added 6</div></th>
                <th style='vertical-align:top'><div style='width:70px;'>D/C die Size 7</div></th>
                <th style='vertical-align:top'><div style='width:40px;'>D/C No 7</div></th>
                <th style='vertical-align:top'><div style='width:60px;'>New Die added 7</div></th>
                <th style='vertical-align:top'><div style='width:60px;'>D/C die Size 8</div></th>
                <th style='vertical-align:top'><div style='width:40px;'>D/C No 8</div></th>
                <th style='vertical-align:top; border-right: 1px solid #ddd;'><div style='width:60px;'>New Die added 8</div></th>
                </tr>
              </thead>
              <tbody>
            <?php

           // error_reporting(0);


           // if($flag != 1)
            {

              if(empty($record[0]))
              {

                echo "<tr><td colspan='31'><center><br><br><br><font color='red'><h2><b>No Data Found</b></h2></font></center></td></tr>";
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
                      $count=count($record);
                      $new_counter = 0;
              foreach($record as $key=>$value)
              {
                  
                  echo "<tr class='normalRow'>";
                  echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->Batch_No."</b></font></td>";
                  echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->id."</b></font></td>";
                  echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->Melting_Start_time."</b></font></td>";
                 /*  echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->Gas_reading_Melting_Start_time."</b></font></td>"; */
                  echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->Grade."</b></font></td>";
                  echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->M_C_Start_time."</b></font></td>";
                /*   echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->Gas_Reading_On_M_C_Start_time."</b></font></td>"; */
                  echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->M_C_Stop_time."</b></font></td>";
                 /*  echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->Gas_Reading_On_M_C_STOP_time."</b></font></td>"; */
                  echo "<td style='vertical-align:top;;text-align:right;padding-right:4px'><font color='RED'><b>".$record[$key]->Total_Kg_Casted_Manual."</b></font></td>";
                  ?>
                
                <td style='vertical-align:top'>
                  <input type='number' step='1' name='start_reading[<?php echo $record[$key]->id;?>]' id='start_reading<?php echo $new_counter;?>' value=<?php echo $record[$key]->start_reading; ?> class='form-control input-sm' style='width:80px' />
                   
                  </td>
                  <td style='vertical-align:top'>
                  <input type='number' step='1' name='stop_reading[<?php echo $record[$key]->id;?>]' id='stop_reading<?php echo $new_counter;?>' value=<?php echo $record[$key]->stop_reading; ?> class='form-control input-sm' style='width:80px'/>
                  </td>

                  <td style='vertical-align:top'>
                  <input type='number' step='1' name='melting_start_reading[<?php echo $record[$key]->Batch_No;?>]' id='melting_start_reading<?php echo $new_counter;?>' value=<?php echo $record[$key]->melting_start_reading; ?> class='form-control input-sm' style='width:80px' />
                   
                  </td>
                  <td style='vertical-align:top'>
                  <input type='number' step='1' name='melting_stop_reading[<?php echo $record[$key]->Batch_No?>]' id='melting_stop_reading<?php echo $new_counter;?>' value=<?php echo $record[$key]->melting_stop_reading; ?> class='form-control input-sm' style='width:80px'/>
                  </td>

                 

                  <?php
                   echo "<td>";
                   if((float)$record[$key]->stop_reading <=0 || (float)$record[$key]->stop_reading =='') { echo 0 ;  } else { echo (float)$record[$key]->stop_reading - (float)$record[$key]->start_reading; }
                   echo "</td>";
                  echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->die_Size_1."</b></font></td>";
                  echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->D_C_No_1."</b></font></td>";
                  echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->New_Die_added_1."</b></font></td>";
                  echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->die_Size_2."</b></font></td>";
                  echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->D_C_No_2."</b></font></td>";
                  echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->New_Die_added_2."</b></font></td>";
                  echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->die_Size_3."</b></font></td>";
                  echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->D_C_No_3."</b></font></td>";
                  echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->New_Die_added_3."</b></font></td>";
                  echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->die_Size_4."</b></font></td>";
                  echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->D_C_No_4."</b></font></td>";
                  echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->New_Die_added_4."</b></font></td>";
                  echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->die_Size_5."</b></font></td>";
                  echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->D_C_No_5."</b></font></td>";
                  echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->New_Die_added_5."</b></font></td>";
                  echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->die_Size_6."</b></font></td>";
                  echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->D_C_No_6."</b></font></td>";
                  echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->New_Die_added_6."</b></font></td>";
                  echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->die_Size_7."</b></font></td>";
                  echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->D_C_No_7."</b></font></td>";
                  echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->New_Die_added_7."</b></font></td>";
                  echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->die_Size_8."</b></font></td>";
                  echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->D_C_No_8."</b></font></td>";
                  echo "<td style='vertical-align:top'><font color='RED'><b>".$record[$key]->New_Die_added_8."</b></font></td>";
                  $c = $c + $record[$key]->Total_Kg_Casted_Manual;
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
              $htmml = "<tr>
                      <td>Total</td>
                      <td><font color='RED'><b>".$count."</b></font></td>
                      <td></td><td></td>
                      <td></td>                      
                      <td></td><td style='text-align:right'><font color='RED'><b>".$c."</b></font></td>
                      <td></td><td></td>
                      <td><font color='RED'><b>".$e."</b></font></td>
                      <td></td><td></td>
                      <td><font color='RED'><b>".$f."</b></font></td>
                      <td></td><td></td>
                      <td><font color='RED'><b>".$g."</b></font></td>
                      <td></td><td></td>
                      <td><font color='RED'><b>".$h."</b></font></td>
                      <td></td><td></td>
                      <td><font color='RED'><b>".$i."</b></font></td>
                      <td></td><td></td>
                      <td><font color='RED'><b>".$j."</b></font></td>
                      <td></td><td></td>
                      <td><font color='RED'><b>".$k."</b></font></td>
                      <td></td><td></td>
                      <td><font color='RED'><b>".$l."</b></font></td>
                      </tr>";
											$htmml .= "<tr><td colspan='9'><center><font color='RED'><b>Total Dies Added</center></b></font></td><td colspan='22'><font color='RED'><b>".$d."</b></font></td></tr>";
											$htmml.= "</table>";
											echo $htmml;
            }
           /*  else
            {
              echo "<script>alert('Please Select Valid Date or crucible No or batch no')
                    window.location.replace('/melting/record');
              </script>";
            } */
            ?>

          </tbody>
        </table>
        </div>
        <div>&nbsp;&nbsp;&nbsp;&nbsp;
        <input type='submit' name='submit' id='submit' value='Save Reading' class='btn btn-primary'  />
        </div>
        
    
</form>
<script>
$(document).ready(function(){
  getBatchNos();
});
//======================================================================================================
function getBatchNos()
{

var vfromdate = document.getElementById('from').value;
var vtodate   = document.getElementById('to').value; //fromtime totime
var vfromtime = '-1';
var vtotime   = '-1';

if(vfromtime == '')
{
  vfromtime = '-1';
}
if(vtotime == '')
{
  vtotime = '-1';
}


if (vfromdate == "" && vtodate == '')
	 {
      return;
   }
if (window.XMLHttpRequest) {
    // code for IE7+, Firefox, Chrome, Opera, Safari
    xmlhttp=new XMLHttpRequest();
		} else { // code for IE6, IE5
			xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
		}

if(vfromdate !='' || vtodate !='')
   {
   
        xmlhttp.onreadystatechange=function() {
              if (this.readyState == 4 && this.status == 200) 
              {
                 console.log(this.responseText);
                 var temp       = this.responseText;
                 var tempobject = JSON.parse(temp);
				         var x = document.getElementById('batch');

                 while(x.length != 0) // remove old
                 {
                  x.remove(x.length-1);
                 }

                 var tempoption       = document.createElement('option');
                 tempoption.innerHTML = 'Select';
                 tempoption.value     = '';
                 x.appendChild(tempoption);

                // alert(tempobject.length);

                 for(var ancounter = 0 ; ancounter < tempobject.length ; ancounter++)
                  { 
                      var MELTING_ID  =  tempobject[ancounter].MELTING_ID ; //convertDate(po_data[ancounter].date);
                                      var option = document.createElement('option');
                                        option.innerHTML = tempobject[ancounter].MELTING_ID ;
                                        option.value = tempobject[ancounter].MELTING_ID ;
                      x.appendChild(option);
                  } 



              }
        }

   }
     
	 
		xmlhttp.open("GET","/melting/getBatchNos/?vfromdate=" + vfromdate + "&vtodate=" + vtodate + "&vfromtime=" + vfromtime + "&vtotime=" + vtotime ,true);
		xmlhttp.send();

}

</script>
@endguest
@stop
</div>
