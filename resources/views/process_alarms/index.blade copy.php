@extends('layouts.dashboard')
@section('section')



</style>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<center><h2>Process Alarms Ackowledgment</h2></center><br>

<?php //print_r($alarms_trs_data) ?>

<form method="post" action="{{action('process_alarmsController@index')}}" class="form form-inline" >
<input type="hidden"  name="_token" value="{{ csrf_token() }}">
</div>
<center>   
<div class="tableFixHead" style='width:99%;margin:0.5%;padding:0px;'>     
<table class="table-responsive table-bordered table-condensed" style="word-wrap:break-word;table-layout:fixed;">
    <thead>
            <tr>
            <th colspan='10'>Alarms</th>
            </tr>            
    </thead>
    <tbody>
           <?php foreach($alarms_mrs_data AS $key => $value){ 
                $temp                     =  $alarms_mrs_data[$key]->id;
                $temp_process             =  $alarms_mrs_data[$key]->process_name;
                $temp_process_alarm_name  =  $alarms_mrs_data[$key]->process_alarm_name;
                ?>
                <tr>
                <td colspan="10" style="text-align:left"><?php echo $alarms_mrs_data[$key]->process_name;?></td>
                </tr> 
           
                <?php ?>
                           <tr>
                                <?php 
                                 $counter = 0;
                                foreach($alarms_trs_data AS $nkey => $nvalue)
                                {                                     
                                    $temp_trs_id = $alarms_trs_data[$nkey]->id ;
                                    $trs_alarm_name = $alarms_trs_data[$nkey]->process_alarm_name;
                                    $shopfloor_msg  = $alarms_trs_data[$nkey]->shopfloor_msg;
                                    if($alarms_trs_data[$nkey]->process_name == $temp_process) 
                                        {   
                                            $counter = $counter + 1;
                                          ?>
                                          <td style="width:40px;font-size:10px;text-align:left">
                                          <?php
                                              echo $trs_alarm_name; 
                                          ?><br>
                                          <button title="<?php echo $shopfloor_msg; ?>" type="submit" value='<?php echo $temp_trs_id; ?>'  name='submit[<?php echo $temp_trs_id; ?>]' id='submit<?php echo $temp_trs_id; ?>'  class="btn-xs btn-danger"  onclick="return confirm('<?php echo $shopfloor_msg;?>')" style="font-size:8px"> <i class="material-icons">alarm</i> </button>
                                          
                                          </td>
                                          <?php
                                        } 
                                    if($counter == 10)
                                        {
                                            $counter = 0;
                                            ?>
                                             </tr> 
                                            <?php
                                        }   
                                                               
                                }
                                   
                                        $remaining_columns = 10 - $counter;  ;
                                        for($l=0 ; $l <$remaining_columns ; $l++ )
                                         {
                                            ?>
                                            <td></td>
                                            <?php
                                          }
                                    
                                    

                                  
                                    
                                
                                
                                 ?>
                                </tr>     
                        <?php         
                        
                    }
                        ?>
                   
            
            

    </tbody>
</table>
</center>
</div>

</form>


@stop
@section('js')




@endsection
