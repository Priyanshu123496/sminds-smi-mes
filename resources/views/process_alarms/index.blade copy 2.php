@extends('layouts.dashboard')
@section('section')
<style>
  .order-card {
    color: #fff;
}

.bg-c-blue {
    background: linear-gradient(45deg,#4099ff,#73b4ff);
}

.bg-c-green {
    background: linear-gradient(45deg,#2ed8b6,#59e0c5);
}

.bg-c-yellow {
    background: linear-gradient(45deg,#FFB64D,#ffcb80);
}

.bg-c-pink {
    background: linear-gradient(45deg,#FF5370,#ff869a);
}


.card {
    border-radius: 5px;
    -webkit-box-shadow: 0 1px 2.94px 0.06px rgba(4,26,55,0.16);
    box-shadow: 0 1px 2.94px 0.06px rgba(4,26,55,0.16);
    border: none;
    margin-bottom: 30px;
    -webkit-transition: all 0.3s ease-in-out;
    transition: all 0.3s ease-in-out;
}

.card .card-block {
    padding: 25px;
}

.order-card i {
    font-size: 26px;
}

.f-left {
    float: left;
}

.f-right {
    float: right;
}
</style>

<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet">
<div class="container">
    <div class="row">
                
        <div class="col-md-4 col-xl-3">
            <div class="card bg-c-green order-card">
                <div class="card-block">
                    <h6 class="m-b-20">Orders Received</h6>
                    <h2 class="text-right"><i class="fa fa-rocket f-left"></i><span>486</span></h2>
                    <p class="m-b-0">Completed Orders<span class="f-right">351</span></p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 col-xl-3">
            <div class="card bg-c-yellow order-card">
                <div class="card-block">
                    <h6 class="m-b-20">Orders Received</h6>
                    <h2 class="text-right"><i class="fa fa-refresh f-left"></i><span>486</span></h2>
                    <p class="m-b-0">Completed Orders<span class="f-right">351</span></p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 col-xl-3">
            <div class="card bg-c-pink order-card">
                <div class="card-block">
                    <h6 class="m-b-20">Orders Received</h6>
                    <h2 class="text-right"><i class="fa fa-credit-card f-left"></i><span>486</span></h2>
                    <p class="m-b-0">Completed Orders<span class="f-right">351</span></p>
                </div>
            </div>
        </div>
	</div>
</div>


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
            <th colspan='8' style='text-align:center;color:#000'>Alarms</th>
            </tr>
    </thead>
    <tbody>

    <?php foreach($alarms_process_data AS $key => $value){
                $temp                     =  $alarms_process_data[$key]->id;
                $temp_process             =  $alarms_process_data[$key]->process_name;
                $temp_process_alarm_name  =  $alarms_process_data[$key]->process_alarm_name;

                ?>
                <tr>
                <td colspan="8" style="text-align:center;color:#000"><?php echo $alarms_process_data[$key]->process_name;?></td>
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
                    $temp_trs_id            =  $alarms_mrs_data[$adata]->mid1;
                    $trs_program_input      =  $alarms_mrs_data[$adata]->program_input;
                    $hindi_process_name     =  $alarms_mrs_data[$adata]->hindi_process_name;



                    if($temp_trs_id == '')
                      {
                        $temp_trs_id = '-1';
                      }
                    $COLORCODE              =  $alarms_mrs_data[$adata]->alarm_status;

                    if($COLORCODE == 'alarm_raised')
                      {
                        $COLORCODE = 'red';
                      }
                    elseif ($COLORCODE == 'alarm_acknowledged') {
                        $COLORCODE = 'orange';
                    }
                    else {
                          $COLORCODE = 'green';
                    }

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
                        elseif($al_id >=9 && $al_id <=16)
                            {
                                if((float)$trs_program_input > (float)$al_param2)
                                {
                                    $alarm_msg_str = "आवक और जावक (लाइन ". $lineno.") पानी का पानी के टेम्प्रेचर का फर्क ".$al_param2." से ज्यादा है। ";
                                }

                            }
                      /* elseif($al_id >=17 && $al_id <=24)
                            {
                               $alarm_msg_str = "जावक (लाइन ". $lineno.") पानी का टेम्प्रेचर ".$al_param2." से ज्यादा है। ";
                            } */
                      elseif($al_id == 25)
                            {
                              $alarm_msg_str = "आवक पानी का पानी के टेम्प्रेचर  रेंज (".$al_param1." और ".$al_param2.") से बाहर है। ";
                            }
                      elseif($al_id == 26)
                                  {
                                    $trs_program_input = (float)$trs_program_input +  (float) $melting_sv_set_m_data[0]->set_value;
                                    $alarm_msg_str =  "गलाइ के सेट टेम्प्रेचर की एंट्री गलत है ";
                                  }
                      elseif($al_id == 27)
                                  {
                                    $alarm_msg_str =  "गलाइ मेला ".$al_param2." से ज्यादा है। ";
                                  }
                      elseif($al_id == 28)
                                  {
                                  $alarm_msg_str =  "गलाइ नहीं हो रही है । ";
                                  }
                      elseif($al_id == 29)
                                  {
                                  $alarm_msg_str =  "ढलाइ की एंट्री नहीं की है  । ";
                                  }
                      elseif($al_id == 30)
                         {
                           $alarm_msg_str =  " ढलाइ की एंट्री बंद करना बाकी है  । ";
                         }
                      elseif($al_id == 31)
                            {
                              $alarm_msg_str =  "".$al_param2." मिनिट से ".$al_param1."  से कम सिरिया चालू है। ";
                            }
                      elseif($al_id == 32)
                            {
                              $alarm_msg_str = 'थर्मोकपल डाला नहीं है। ';
                            }
                      elseif($al_id == 33)
                                  {
                                    $alarm_msg_str = 'तपाई का MCB बंद है ';
                                  }
                      elseif($al_id == 34)
                                  {
                                    $alarm_msg_str = 'मटेरियल '.$al_param2.' डिग्री पहुंच जाने से पहले निकाल दिया ';
                                  }
                      elseif($al_id == 35)
                                  {
                                    if((float)$trs_program_input < (float)$al_param1)
                                        {
                                            $alarm_msg_str.= "तपाई जल्दी आ गई ।" ;
                                        }
                                    if((float)$trs_program_input > (float)$al_param2)
                                        {
                                            $alarm_msg_str.= "'".$al_param2."' से  ज्यादा है। " ;
                                        }
                                  }
                      elseif($al_id == 36)
                                  {
                                    $alarm_msg_str = '५ घंटे होने के बावजूद  तपाई नहीं आइ ';
                                  }

                      elseif($al_id == 37)
                           {

                             $alarm_msg_str = "SV  और  PV  के बिच का फर्क ".$al_param2." से ज्यादा है। "; ;
                           }

                      ?>
                      <td style="font-size:13px; text-align:left;vertical-align:top;background:<?php echo $COLORCODE; ?>"  <?php if($COLORCODE == 'red') { ?>  title="<?php echo $alarm_msg_str;?>" <?php } ?> >

                        <?php
                        echo $al_id; echo '<br>';


                        if($COLORCODE == 'red' || $COLORCODE == 'orange') { ?>
                             <?php echo '<br>'.$alarm_msg_str ;?><br>
                        <?php }

                        if($COLORCODE == 'red'){
                          echo '<br>'.$trs_program_input ;
                        ?>
                        <button class="btn-xs btn-default"  type="submit" value='<?php echo $temp_trs_id; ?>'  name='submit[<?php echo $temp_trs_id; ?>]' id='submit<?php echo $temp_trs_id; ?>' onclick="alert('<?php echo $alarm_msg_str;?>');"   style="word-wrap:break-word;background:#ccc;color:#fff">दर्ज करे  !</button>
                        <?php }
                        if($COLORCODE == 'green'){
                          echo $hindi_process_name;
                         }
                           if($al_id == 1)
                            {
                             $WATER_OUTLET_TEMPERATURE = $sql_casting_water_parameters[0]->WATER_OUTLET_TEMPERATURE_1;
                            }
                            if($al_id == 2)
                             {
                              $WATER_OUTLET_TEMPERATURE = $sql_casting_water_parameters[0]->WATER_OUTLET_TEMPERATURE_2;
                             }
                            if($al_id == 3)
                              {
                               $WATER_OUTLET_TEMPERATURE = $sql_casting_water_parameters[0]->WATER_OUTLET_TEMPERATURE_3;
                              }
                            if($al_id == 4)
                               {
                                $WATER_OUTLET_TEMPERATURE = $sql_casting_water_parameters[0]->WATER_OUTLET_TEMPERATURE_4;
                               }
                            if($al_id == 5)
                              {
                               $WATER_OUTLET_TEMPERATURE = $sql_casting_water_parameters[0]->WATER_OUTLET_TEMPERATURE_5;
                              }
                            if($al_id == 6)
                                {
                                 $WATER_OUTLET_TEMPERATURE = $sql_casting_water_parameters[0]->WATER_OUTLET_TEMPERATURE_6;
                                }
                            if($al_id == 7)
                                 {
                                  $WATER_OUTLET_TEMPERATURE = $sql_casting_water_parameters[0]->WATER_OUTLET_TEMPERATURE_7;
                                 }
                            if($al_id == 8)
                                {
                                 $WATER_OUTLET_TEMPERATURE = $sql_casting_water_parameters[0]->WATER_OUTLET_TEMPERATURE_8;
                                }
                            if($al_id <= 8)
                                {
                                  echo '<br>'.$WATER_OUTLET_TEMPERATURE;
                                }
                            if($al_id == 25)
                                {
                                    echo '<br>'.$WATER_INLET_TEMPERATURE = $sql3[0]->WATER_INLET_TEMP_PV;
                                }

                         ?>

                    </td>
                        <?php
                    }
                    if($counter == 8)
                    {
                         $counter = 0;
                        ?>
                        </tr>
                    <?php
                    }
                }
                $remaining_columns = 8 - $counter;  ;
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
