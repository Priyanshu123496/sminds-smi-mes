@extends('layouts.dashboard')
@section('section')



</style>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

<?php 
?>

<form method="post" action="{{action('process_alarmsController@index')}}" class="form form-inline" >
<input type="hidden"  name="_token" value="{{ csrf_token() }}">
</div>
<center>   
<div class="tableFixHead" style='width:99%;margin:0.5%;padding:0px;'>     
<table class="table-responsive table-bordered table-condensed" style="color:white;word-wrap:break-word;table-layout:fixed;">
    <thead>
            <tr>
            <th colspan='10' style='text-align:center;color:#000'>Alarms</th>
            </tr>            
    </thead>
    <tbody>
   
    <?php foreach($alarms_process_data AS $key => $value){ 
                $temp                     =  $alarms_process_data[$key]->id;
                $temp_process             =  $alarms_process_data[$key]->process_name;
                $temp_process_alarm_name  =  $alarms_process_data[$key]->process_alarm_name;
                
                ?>
                <tr>
                <td colspan="10" style="text-align:center;color:#000"><?php echo $alarms_process_data[$key]->process_name;?></td>
                </tr> 
                <tr>
                <?php
                 $counter = 0; $alarm_msg_str = ''; $lineno = 0;
                foreach($alarms_mrs_data as $adata => $avalue)
                {
                    $al_id                  =  $alarms_mrs_data[$adata]->mid;
                    $al_process             =  $alarms_mrs_data[$adata]->mprocess;
                    $al_process_alarm_name  =  $alarms_mrs_data[$adata]->malarm;
                    $al_param1              =  $alarms_mrs_data[$adata]->mparam1;
                    $al_param2              =  $alarms_mrs_data[$adata]->mparam2;
                    $temp_trs_id            =  $alarms_mrs_data[$adata]->id;
                    $trs_program_input      =  $alarms_mrs_data[$adata]->program_input;
                    $hindi_process_name     =  $alarms_mrs_data[$adata]->hindi_process_name;

                    if($temp_trs_id == '')
                      {
                        $temp_trs_id = '-1';
                      }
                    $COLORCODE              =  $alarms_mrs_data[$adata]->COLORCODE;

                    if($al_process == $temp_process)
                    {
                        $counter = $counter + 1;  

                        if($al_id == 1 || $al_id == 9 || $al_id == 17)
                          {
                            $lineno = 1;
                          }
                        else if($al_id == 2 || $al_id == 10 || $al_id == 18)
                          {
                            $lineno = 2;
                          } 
                        else if($al_id == 3 || $al_id == 11 || $al_id == 19)
                          {
                            $lineno = 3;
                          } 
                        else if($al_id == 4 || $al_id == 12 || $al_id == 20)
                          {
                            $lineno = 4;
                          } 
                        else if($al_id == 5 || $al_id == 13 || $al_id == 21)
                          {
                            $lineno = 5;
                          } 
                        else if($al_id == 6 || $al_id == 14 || $al_id == 22)
                          {
                            $lineno = 6;
                          }
                        else if($al_id == 7 || $al_id == 15 || $al_id == 23)
                          {
                            $lineno = 7;
                          } 
                        else if($al_id == 8 || $al_id == 16 || $al_id == 24)
                          {
                            $lineno = 8;
                          }              

                        if($al_id >=1 && $al_id <=8)
                            {                            
                                $alarm_msg_str = "लाइन ". $lineno." का पानी जाने का टेम्प्रेचर ";

                                if((float)$trs_program_input < (float)$al_param1)
                                    {
                                        $alarm_msg_str.= "'".$al_param1."' से निचे है।" ;
                                    }
                                if((float)$trs_program_input > (float)$al_param2)
                                    {
                                        $alarm_msg_str.= "'".$al_param2."' से  ज्यादा है। " ;
                                    }    
                            }
                        if($al_id >=9 && $al_id <=16)    
                            {
                                if((float)$trs_program_input > (float)$al_param2)
                                {
                                    $alarm_msg_str = "आवक और जावक पानी का पानी के टेम्प्रेचर का फर्क (लाइन ". $lineno.")".$al_param2." से ज्यादा है। ";
                                }
                                 
                            }     

                      ?>
                        <td style="text-align:left;vertical-align:top;background:<?php echo $COLORCODE; ?>"  <?php if($COLORCODE == 'red') { ?>  title="<?php echo $alarm_msg_str;?>" <?php } ?> > 
                                 
                        <?php if($COLORCODE == 'red' || $COLORCODE == 'orange') { ?>      
                            <blink><?php echo $alarm_msg_str ;?></blink><br>
                        <?php } 
                        if($COLORCODE == 'red'){
                        ?>          
                        <button class="btn-xs btn-default"  type="submit" value='<?php echo $temp_trs_id; ?>'  name='submit[<?php echo $temp_trs_id; ?>]' id='submit<?php echo $temp_trs_id; ?>' onclick="alert('<?php echo $alarm_msg_str;?>');"   style="word-wrap:break-word;background:#ccc;color:#fff">दर्ज करे  !</button> 
                        <?php }
                        if($COLORCODE == 'green'){
                          echo $hindi_process_name;
                         }?>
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
