@extends('layouts.dashboard')
@section('section')
<style>
    label {
    font-weight: normal;
    font-size: 13px;
}
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script>
<form method="post"  name="myform" class="form-inline">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">


<center>
<font size='5px'><b>Melting Energy Graph</b></font>
</center>
<br>
<?php

//echo $mqry; 
//echo $timeslotid;

?>
<div class="userflex-container">
        <div>
            <label for="from">From Date:</label>
            <input type="date" class="form-control input-sm" name="from" id="from" value='{{ $fromdate }}'  >
        </div>

        <div>
            <label for="from">Time (Hr:Min ).:</label>
            <input type="time" class="form-control input-sm" name="fromtime" id="fromtime" value='<?php echo $fromtime;?>'  >
        </div>

       
    
        <div>
            <label for="from">To Date:</label>
            <input type="date" class="form-control input-sm" name="to" id='to' value='{{ $todate }}'   >
        </div>

        <div>
            <label for="from">Time (Hr:Min ).:</label>
            <input type="time" class="form-control input-sm" name="totime" id="totime" value='<?php echo $totime;?>'  >
        </div>

       

        <div>
            <label for="from">Batch No:</label> 
            <input onfocus="this.select();" list="batchno" name="batchno" id='batchno1'  value="{{ $batch_no }}" class="form-control input-sm"  style='width:50px'>
            <datalist id="batchno" name="batchno">
                     <?php
                            foreach($meltingBatchNo as $temp)
                            {
                            ?>
                            <option value='<?php echo $temp->MELTING_BATCH_NO ; ?>'>
                            <?php    
                            }
                     ?>
            </datalist>

        </div>


        <div>
        <label >Time slot:</label> 
              <select name='timecmb' id='timecmb' class="form-control input-sm"  style='width:80px'>
                       
                            <option value='1' <?php if($timeslotid=='' || $timeslotid== 1) { ?>selected='selected'<?php }  ?> >10 minutes</option>
                            <option value='2' <?php if($timeslotid== 2) { ?>selected='selected'<?php }  ?> >15 minutes</option>
                            <option value='3' <?php if($timeslotid== 3) { ?>selected='selected'<?php }  ?> >30 Minutes</option>
                            <option value='4' <?php if($timeslotid== 4) { ?>selected='selected'<?php }  ?>>1 hour</option>
              </select>
        </div>

       

       
       
</div>



<div class="userflex-container">
           

        

        <div>   
                           
        <input type="submit" id="submit" name='submit' class="btn btn-primary"  value='Display' onclick="return validateEnergyValue();" style='margin-top:0px'>
        </div>
        
        
        <div>
        <a href="{{url('/menergy')}}" style='margin-top:0px' class="btn btn-primary clear" >Clear Selection</a>  
        </div>
</div>        

<hr>
<?php

$timeframarr = array(); // save all start time and save time vals here

if($flag > 0  && $flag !='')            
{   // if starts
   
    // convert the difference between two dates in minutes 
   $start_date = new DateTime($FROMTIME);
   $since_start = $start_date->diff(new DateTime($TOTIME));
   
   $minutes = $since_start->days * 24 * 60;
   $minutes += $since_start->h * 60;
   $minutes += $since_start->i;   
   
   //echo $timeslotid;
   
   if($timeslotid == 1)
      {
        $mintsdiff = 10;   
      }
   if($timeslotid == 2)
      {
        $mintsdiff = 15;   
      } 
    if($timeslotid == 3)
      {
        $mintsdiff = 30;   
      }    
    if($timeslotid == 4)
      {
       $mintsdiff = 60;   
      }   
   
   // find the no.of slots for first for loop
   $noofslots =  (int)($minutes / $mintsdiff); 

   for($iterator = 0 ; $iterator < $noofslots ; $iterator++)
      {
           if($iterator == 0)                                           //time samples
           {
             $starttime =  $mqry[0]->TIME_MTD;                           //12.00   
                    
                if($timeslotid == 1) 
                {
                  $newtimestamp =  date('Y-m-d H:i:s', strtotime('+10 minutes', strtotime($starttime)));  //12.10
                } 
                if($timeslotid == 2) 
                {
                  $newtimestamp =  date('Y-m-d H:i:s', strtotime('+15 minutes', strtotime($starttime)));  //12.15
                } 
                if($timeslotid == 3) 
                {
                  $newtimestamp =  date('Y-m-d H:i:s', strtotime('+30 minutes', strtotime($starttime)));  //12.30
                } 
                if($timeslotid == 4) 
                {
                  $newtimestamp =  date('Y-m-d H:i:s', strtotime('+60 minutes', strtotime($starttime)));  //12.45
                } 
             
           }
           else
           {
             $starttime    = date('Y-m-d H:i:s', strtotime('+1 seconds', strtotime($newtimestamp)));       //12.11   
               
               if($timeslotid == 1) 
                {
                  $newtimestamp = date('Y-m-d H:i:s', strtotime('+9 minutes', strtotime($starttime)));      //12.20   
                }
                if($timeslotid == 2) 
                {
                  $newtimestamp = date('Y-m-d H:i:s', strtotime('+14 minutes', strtotime($starttime)));      //12.25   
                }
                if($timeslotid == 3) 
                {
                  $newtimestamp = date('Y-m-d H:i:s', strtotime('+29 minutes', strtotime($starttime)));      //12.40   
                }
                if($timeslotid == 4) 
                {
                  $newtimestamp = date('Y-m-d H:i:s', strtotime('+59 minutes', strtotime($starttime)));      //00.01   
                }
            
           }

           $row = array();
           $row['starttime'] = $starttime;
           $row['endtime']   = $newtimestamp;
           $timeframarr[$iterator] = $row;     // save timeframe start and end values here     
          
      }
   // if ends

      ?>
      <div class="tableFixHead" style='padding:0px;margin:0px;'>
      <table> 
        <thead>
                <th>Start Time</th>
                <th>End Time</th>
                <th>Melting Batch No</th>
                <th>Energy Value</th>
        </thead>
        <tbody>
        <?php  
           for($i = 0; $i < $noofslots ; $i++)
              {  
                $tempcounter =0 ; 
                foreach($mqry as $key => $value)
                    {
                      if(($mqry[$key]->TIME_MTD >= $timeframarr[$i]['starttime'] &&  $mqry[$key]->TIME_MTD <= $timeframarr[$i]['endtime']  ))
                      {
                        $tempcounter++; // counts no of recs per slot
                        $duptempcounter =  $tempcounter ; 
                        $meltingbatchnoarr[] = $mqry[$key]->MELTING_BATCH_NO;
                        $meltingbatchnoarr = array_unique($meltingbatchnoarr);
                      }  
                    }
                  foreach($mqry as $key => $value)
                    {
                      
                        if(($mqry[$key]->TIME_MTD >= $timeframarr[$i]['starttime'] &&  $mqry[$key]->TIME_MTD <= $timeframarr[$i]['endtime']  ))
                           {
                               $maxrec_energyval = $mqry[$key]->ENERGY_VALUE;
                               if($duptempcounter == $tempcounter)
                               {
                                $minrec_energyval =  $mqry[$key]->ENERGY_VALUE;
                               }

                               $finaldiff = abs($maxrec_energyval - $minrec_energyval);
                               if($duptempcounter == 1)
                               {
                               ?>
                               <tr>
                               <td><?php echo $timeframarr[$i]['starttime']; ?> </td> 
                               <td><?php echo $timeframarr[$i]['endtime']; ?> </td> 	
                               <td>
                                 <?php //print_r($meltingbatchnoarr);
                                       
                                       for($m = 0 ; $m < sizeof($meltingbatchnoarr) ; $m++)
                                        {
                                          $fetchedmeltinbatchno = '';
                                           if($m > 0)
                                           {
                                            $fetchedmeltinbatchno.= ' , ';
                                           }
                                           echo $fetchedmeltinbatchno.=  $meltingbatchnoarr[$m];

                                        }
                                 ?> 
                                </td>
                               <td>
                                 <?php 
                                 //echo $maxrec_energyval.'__'.$minrec_energyval.'__'.$finaldiff ;
                                   echo $finaldiff;
                                 ?> 
                              </td> 
                               
                               <?php 
                               }
                                ?>
                               
                                <tr>
                                  <?php
                               $duptempcounter--;
                           }
                    }
              }
              ?>
       </tbody>  
       </table>
       </div>

       <?php
      //print_r($temparr); echo '<br><br>';
}
else
{
  ?>
  <div class="tableFixHead" style='padding:0px;margin:0px'>
      <table> 
        <thead>
                <th>Start Time</th>
                <th>End Time</th>
                <th>Melting Batch No</th>
                <th>Energy Value</th>
        </thead>
        <tbody>
         <tr><td style="font-size:18px;text-align:center;color:red;height:30px" colspan='4'>No Records Found</td></tr> 
        </tbody>
        </table>
  </div>         
  <?php        
}

?>

<script>
  function validateEnergyValue()
  {
    //alert('in');
      var vfromdate     = document.getElementById('from').value;//alert(vfromdate);
      var vtodate       = document.getElementById('to').value;//alert(vtodate);
      var vbatchno      = document.getElementById('batchno1').value;//alert(vbatchno);

    if(vfromdate == '' &&  vbatchno == '')
      {
        alert('Please select from date');
        document.getElementById('from').focus();
        return false;
      }
     else if(vfromdate != '' &&  vtodate == '')
      {
                var d1 = new Date(document.getElementById('from').value);  //alert(d1);
                var d2 = new Date();  //alert(d2);

                //alert(d1);alert(d2);

                var tempfromdate    =  d1.getDate();     //alert(d1.getDate());
                var tempfrommonth   =  d1.getMonth();    //alert(d1.getMonth());
                var tempfromyear    =  d1.getFullYear(); //alert(d1.getFullYear());
                                                                        
                                                                
                var temptodate     = d2.getDate();       //alert(d2.getDate());
                var temptomonth    = d2.getMonth();      //alert(d2.getMonth());
                var temptoyear     = d2.getFullYear();   //alert(d2.getFullYear()); 

                if((tempfromyear >  temptoyear)   ||   ((tempfromyear  ==  temptoyear) &&  (tempfrommonth > temptomonth))  || ((tempfromyear  ==  temptoyear ) &&  (tempfrommonth == temptomonth) &&  (tempfromdate > temptodate))) 
                  {
                    alert('From must be less than or equal to current date (todate blank is set to current date)');
                    document.getElementById("from").focus();
                    return false;
                  }   
                else
                  {
                    return true;
                  } 
               
      } 
     else if(vfromdate != '' &&  vtodate !='')
      {
               // alert('in');         
                var d1 = new Date(document.getElementById('from').value);  //alert(d1);
                var d2 = new Date(document.getElementById('to').value);  //alert(d2);

               // alert(d1);alert(d2);
                var tempfromdate    =  d1.getDate();     //alert(d1.getDate());
                var tempfrommonth   =  d1.getMonth();    //alert(d1.getMonth());
                var tempfromyear    =  d1.getFullYear(); //alert(d1.getFullYear());
                                                                        
                                                                
                var temptodate     = d2.getDate();       //alert(d2.getDate());
                var temptomonth    = d2.getMonth();      //alert(d2.getMonth());
                var temptoyear     = d2.getFullYear();   //alert(d2.getFullYear()); 

                if((tempfromyear >  temptoyear)   ||   ((tempfromyear  ==  temptoyear) &&  (tempfrommonth > temptomonth))  || ((tempfromyear  ==  temptoyear ) &&  (tempfrommonth == temptomonth) &&  (tempfromdate > temptodate))) 
                  {
                    alert('Please select a to date greater than or equal to current date');
                    document.getElementById("to").focus();
                    return false;
                  }   
                else
                  {
                    return true;
                  }  
         
      }    

  }

</script>  

@stop
@section('js')

@endsection
