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

<?php //print_r($wt_calibrate_qry);?>

<form method="post" action="{{action('WeightCalibrationController@weight_calibration_report')}}" class="form form-inline">
<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<center>
<font size='5px'><b>Weight Calibration Record</b></font>
</center><br>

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
            <input type="submit" id="submit" name='submit' class="btn btn-primary"  value='Display'  style='margin-top:0px'  onclick="return validateServoLoadReport();"> 
        </div>
        
        
        <div>
            <a href="{{url('/weight_calibration/weight_calibration_report')}}" style='margin-top:0px' class="btn btn-primary clear" >Clear Selection</a>  
        </div>


</div>  

<div class="tableFixHead" style='padding:0px;margin:0px;'>
    <table> 
            <thead>
                    <th>Date</th>
                    <th>Device Id</th>
                    <th>Weight On Weighing Scale</th>
                    <th>Weight Before Calibration</th>
                    <th>Tare</th>
                    <th>Weight After Calibration</th>
            </thead>
            <tbody>
                  <?php if(count($wt_calibrate_qry)) {
                      foreach($wt_calibrate_qry as  $key => $value) { ?>
                  <tr>
                  <td><?php echo $wt_calibrate_qry[$key]->timestamp ;?></td>
                  <td><?php echo $wt_calibrate_qry[$key]->deviceid ;?></td>
                  <td><?php echo $wt_calibrate_qry[$key]->weight_on_weighingscale ;?></td>
                  <td><?php echo $wt_calibrate_qry[$key]->weight_beforecalibration ;?></td>
                  <td><?php echo $wt_calibrate_qry[$key]->tare ;?></td>
                  <td><?php echo $wt_calibrate_qry[$key]->weight_aftercalibration ;?></td>
                 </tr>
                 <?php }
                       }
                 else  {
                     ?>
                       <tr>
                           <td colspan='6' style='text-align:center' ><font style='color:red'>No records found ! </font></td>
                       </tr>
                     <?php
                      }
                     ?>
            </tbody>
    </table>  

</form>
<script>
</script>    
@endsection