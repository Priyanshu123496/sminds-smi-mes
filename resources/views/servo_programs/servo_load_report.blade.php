@extends('layouts.dashboard')

@section('section')
<style>
    label {
    font-weight: normal;
    font-size: 13px;
}
th{
    width:50px;
}
</style>

<form method="post" action="{{action('servoprogramsController@servo_load_report')}}" class="form form-inline">
<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<center>
<font size='5px'><b>Servo Load List</b></font>
</center><br>

<?php // print_r($servo_qry) ;
//echo $qry_txt;
?>

<div class="userflex-container">
        <div>
            <label for="from">From Date:</label>
            <input type="date" class="form-control input-sm" name="from" id="from"  value='{{ $fromdate }}' >
        </div>

        <div>
            <label for="from">To Date:</label>
            <input type="date" class="form-control input-sm" name="to" id='to'  value='{{ $todate }}' >
        </div>

        <div>
            <label for="from">Switch 1:</label>
            <input type="number" id="newswitch1text" name="newswitch1text"  value="<?php echo $New_switch1;?>"  class='form-control input-sm'   min="1" max="3" />
        </div>

        <div>
            <label for="from">Switch 2:</label>
            <input type="number" id="newswitch2text" name="newswitch2text"  value="<?php echo $New_switch2;?>"  class='form-control input-sm'   min="1" max="3" />
        </div>

        <div>                             
            <input type="submit" id="submit" name='submit' class="btn btn-primary"  value='Display'  style='margin-top:0px'  onclick="return validateServoLoadReport();"> 
        </div>
        
        
        <div>
            <a href="{{url('/servo_programs/servo_load_report')}}" style='margin-top:0px' class="btn btn-primary clear" >Clear Selection</a>  
        </div>

</div>  
<hr>    

<div class="tableFixHead" style='padding:0px;margin:0px;'>
      <table> 
        <thead>
                <th>Date</th>
                <th>Switch1</th>
                <th>Switch2</th>
                <th>Composition</th>
                <th>Size</th>
                <th>Min_temp</th>
                <th>Max_temp</th>
               
        </thead>
        <tbody>
               <?php 
               if(count($servo_qry) > 0) {
               foreach($servo_qry as  $key => $value) { ?>
               <tr>
                   <td><?php echo $servo_qry[$key]->created_at; ?></td>
                   <td><?php echo $servo_qry[$key]->switch1; ?></td>
                   <td><?php echo $servo_qry[$key]->switch2; ?></td>
                   <td><?php echo $servo_qry[$key]->composition ;?></td>
                   <td><?php echo $servo_qry[$key]->size; ?></td>
                   <td><?php echo $servo_qry[$key]->min_temp; ?></td>
                   <td><?php echo $servo_qry[$key]->max_temp; ?></td>
                  
               </tr>
               <?php } 
               }
               else
               {
                   ?>
                    <tr>
                        <td colspan='7' style='text-align:center'><font style='color:red'>No Records found!</font></td>  
                    </tr>
                   <?php
               }
               
               ?>
        </tbody>
     </table>
</div>        

</form>

<script>
function validateServoLoadReport()
{
    var vfromdate       = document.getElementById('from').value;//alert(vfromdate);
    var vtodate         = document.getElementById('to').value;//alert(vtodate);
    var vnewswitch1text = document.getElementById('newswitch1text').value;
    var vnewswitch2text = document.getElementById('newswitch2text').value;

    if((vfromdate == '' &&  vtodate != '') || (vfromdate !='' &&  vtodate == ''))
      {
        alert('Please select both from date');
        return false;
      }
    else
      {
        var d1 = new Date(document.getElementById('from').value);  //alert(d1);
        var d2 = new Date(document.getElementById('to').value);  //alert(d2);

        var tempfromdate    =  d1.getDate();     //alert(d1.getDate());
        var tempfrommonth   =  d1.getMonth();    //alert(d1.getMonth());
        var tempfromyear    =  d1.getFullYear(); //alert(d1.getFullYear());
                                                                        
                                                                
        var temptodate     = d2.getDate();       //alert(d2.getDate());
        var temptomonth    = d2.getMonth();      //alert(d2.getMonth());
        var temptoyear     = d2.getFullYear();   //alert(d2.getFullYear()); 

        if((tempfromyear >  temptoyear)   ||   ((tempfromyear  ==  temptoyear) &&  (tempfrommonth > temptomonth))  || ((tempfromyear  ==  temptoyear ) &&  (tempfrommonth == temptomonth) &&  (tempfromdate > temptodate))) 
                  {
                    alert('From date must be less than or equal to To date');
                    document.getElementById("from").focus();
                    return false;
                  }   
                else
                  {
                    return true;
                  } 

      }  
}
</script>


@endsection