@extends('layouts.dashboard')
@section('section')



</style>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<center><h2>Process Alarms </h2></center><br>

<?php //print_r($process_data) ?>

<form method="post" action="{{action('process_alarmsController@process_alarms_m')}}" class="form form-inline" >
<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<div class="userflex-container">

  <div>
   <label for="processcmb" style="font-weight:normal;font-size:14px">Alarm Process : &nbsp;</label> 
   <select name="processcmb" id="processcmb" class="form-control input-sm">
            <option value="">Select</option>
            <?php foreach($process_data as $key=>$value) { ?>
            <option value="<?php echo $process_data[$key]->process_name; ?>"  <?php if($Process_Name == $process_data[$key]->process_name) { ?>selected = "selected" <?php } ?> ><?php echo $process_data[$key]->process_name; ; ?></option>  
            <?php } ?>
   </select> 
  </div>  

  <div> 
  <input type="submit" id="submit" name='submit' class="btn btn-primary"  value='Display' style='margin-top:0px'>
  </div>

  <div>
          <a href="{{url('/process_alarms/process_alarms_m')}}" class="btn btn-primary" style="margin-top:0">Clear Selection</a>
    </div>

</div> 




</div>


<center>   
<div class="tableFixHead" style='overflow-x:scroll;width:99%;margin:0.5%;padding:0px;'>
<table  class='table table-bordered' style='padding:0px;margin-left:0px;word-wrap:break-word' id='sotable'>
        <thead>
                <tr>
                <th>Alarm ID</th>
                <th>Process Name</th>
                <th>Alarm Name</th>
                <th>Param 1</th>
                <th>Param 2</th>
                
                </tr>
                
        </thead>
        <tbody>
        <?php 
        $index  = 0;
        foreach($list_data AS $key => $value)
        {
               $index = $index +1; 
               $fetched_alarmid             = $list_data[$key]->id;
               $fetched_process_name        = $list_data[$key]->process_name;
               $fetched_process_alarm_name  = $list_data[$key]->process_alarm_name;
               $fetched_param1              = $list_data[$key]->param1;
               if($fetched_param1 == '')
               {
                $fetched_param1 = 'NA';
               }
               $fetched_param2              = $list_data[$key]->param2; //
               if($fetched_param2 == '')
               {
                $fetched_param2 = 'NA';
               }
               $fetched_alarm_msg           = $list_data[$key]->alarm_msg;
              ?>
                <tr>
                    <td><?php echo $fetched_alarmid; ?></td>
                    <td><?php echo $fetched_process_name; ?></td>
                    <td><?php echo $fetched_process_alarm_name; ?></td>
                    <td>
                        <input type='hidden' name='alarmidArr[<?php echo $index;?>]' value='<?php echo $fetched_alarmid; ?>' />
                        <input type='text' name="param1[<?php echo $index;?>]" id='param1<?php echo $index;?>' <?php if ($fetched_param1 == 'NA') { ?>readOnly <?php } ?> <?php if ($fetched_param1 != 'NA') { ?>required <?php } ?> value='<?php echo $fetched_param1; ?>' class='form-control input-sm' />
                    </td>
                    <td><input type='text' name="param2[<?php echo $index;?>]" id='param2<?php echo $index;?>' <?php if ($fetched_param2 == 'NA') { ?>readOnly <?php } ?> <?php if ($fetched_param1 != 'NA') { ?>required <?php } ?> value='<?php echo $fetched_param2; ?>' class='form-control input-sm' /></td>
                    
                </tr>

        <?php } ?>    
        </tbody>
        </table> 
        
</div>
<div>
<input type="submit" id="submit" name='submit' class="btn btn-primary save"  value='Save'  onclick="return validateSetVal();">
</div>      

</center>
</form>

@stop
@section('js')
@endsection
