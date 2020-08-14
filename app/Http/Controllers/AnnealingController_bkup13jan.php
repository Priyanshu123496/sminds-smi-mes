<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Notifications\CustomEmail;
use DateTime;
use DateTimezone;
use Mail;
use Auth;
/*
        This controller is created for Annealing entry and showing record
        the functionality of this page are:

        - entry record of Annealing of material
        -datewise showing Annealing record
        -annealing Profile Detail

      Developer :1) Jagruti Gohel

@copyright of Super Metal Indurstries

*/
class AnnealingController extends Controller
{

    //annealing function start main display
    public function index (request $request)
    {

          error_reporting(0);
          $flag=0;
          $annealing_data_created = DB::table('annealing')
            ->where('status','!=','started')
            ->get();
          $ann_id_max_row = DB::table('annealing')
                              ->orderBy('an_id','DESC')
                              ->first();
          $ann_id_max =  $ann_id_max_row->An_no + 1;
            //$ann_id_max = $ann_id_max_row->an_id + 1;
          $annealing_data = DB::table('annealing')
                              ->orderBy('an_id','DESC')
                              ->take(3)
                              ->get();
          if(count($annealing_data) > 0)
          {
            $flag=1;
          }

            //print_r($annealing_data);

            $user_party = DB::table('users')
                        ->where('name',Auth::user()->name)
                        ->pluck('company_name');

            $party_package = DB::table('party_packages')
                            ->where('party_name',$user_party[0])
                            ->pluck('package');

            $access_pages = DB::table('pages');
            if($party_package[0] == 'Basic')
            {
              $access_pages->where('Basic','yes');
            }
            if($party_package[0] == 'Advance')
            {
              $access_pages->where('Advance','yes');
            }
            if($party_package[0] == 'Super_Advance')
            {
              $access_pages->where('Super_Advance','yes');
            }

            $access_pages=$access_pages->get();
            foreach ($access_pages as $key => $value)
            {
              // code...
              $sub_type[]=$access_pages[$key]->sub_type;
            }

            $sub_type=array_unique($sub_type);
          if ($request->isMethod('get'))
            {
               return view('Annealing.index',compact('annealing_data','annealing_data_created','flag','access_pages','sub_type','ann_id_max'));
            }
          //on submit code
          else
          {
            //form Data
            //dd($request);
            $tapai_no = $request->tapai_no;
            date_default_timezone_set('Asia/Kolkata');
            $date = date("Y-m-d");
            $start_time = date("h:i");

          /*	$start_time = $request->start_time;
          	$start_reading = $request->start_reading;
          	$stop_time = $request->stop_time;
          	$stop_reading = $request->stop_reading;*/
          	$wo[1] = $request->wo1;
          	$wo[2] = $request->wo2;
          	$wo[3] = $request->wo3;
          	$wo[4] = $request->wo4;
          	$wo[5] = $request->wo5;
          	$size[1] = $request->size1;
            if($size[1] >13){
              $size_c[1] = round($size[1]/39.37,2);
            }
            else {
              $size_c[1] =$size[1];
            }
          	$size[2] = $request->size2;
            if($size[2] >13){
              $size_c[2] = round($size[2]/39.37,2);
            }
            else {
              $size_c[2] =$size[2];
            }
          	$size[3] = $request->size3;
            if($size[3] >13){
              $size_c[3] = round($size[3]/39.37,2);
            }
            else {
              $size_c[3] =$size[3];
            }
          	$size[4] = $request->size4;
            if($size[4] >13){
              $size_c[4] = round($size[4]/39.37,2);
            }
            else {
              $size_c[4] =$size[4];
            }
          	$size[5] = $request->size5;
            if($size[5] >13){
              $size_c[5] = round($size[5]/39.37,2);
            }
            else {
              $size_c[5] =$size[5];
            }
          	$wt[1] = $request->txt1;
          	$wt[2] = $request->txt2;
          	$wt[3] = $request->txt3;
          	$wt[4]= $request->txt4;
          	$wt[5] = $request->txt5;
          	$total = $request->total;
          	//print_r($An_no);
          	//alert mail qty <600 mail
          	if($total < 600)
          	{
          		//echo "quantity is less";
          		$final_mail = "Quantity is less then 600 in annealing no = $tapai_no";
          		$admin_email = "sfapps.smi@gmail.com";
          		$subject = "Melting reading alerts";
          		$headers = "From: crmteam.smi@gmail.com" . "\r\n";
          		mail($admin_email, $subject, $final_mail, $headers);
          	}

            for($i = 1; $i<=5 ;$i++)
            {
              // $wo1 processing
              if($wo[$i] != "")
              {
                $comp_arr = explode("--", $wo[$i]);
                $wo_id[$i] = $comp_arr[0];
                $comp[$i] = $comp_arr[1];

                if($wo_id == 0)
                {
                    $hardness[$i] = 'R';
                }
                else
                {
                  $wo_row = DB::table('work_orders')
                                        ->where('id',$wo_id[$i])
                                        ->first();
                  $wo_size = $wo_row->Size;
                  if($wo_size >13){
                    $wo_size = round($wo_size/39.37,2);
                  }
                  $wo_semifinal =  $wo_row->semi_final;
                  if($wo_semifinal >13){
                    $wo_semifinal = round($wo_semifinal/39.37,2);
                  }
                  print_r("size selection");
                  print_r($wo_id[$i]);
                  print_r("size");
                  print_r($size_c[$i]);
                  print_r("wo_size");
                  print_r($wo_size);
                  print_r("semifinal");
                  print_r($wo_semifinal);

                  if($size_c[$i] > $wo_semifinal)
                  {
                    $hardness[$i] = 'R'; //raw
                  }
                  else if($size_c[$i] == $wo_semifinal)
                  {
                    if($wo_size == $wo_semifinal)
                    {
                      $hardness[$i] = 'D'; //dead soft
                    }
                    else {
                      $hardness[$i] = 'S'; // semi final
                    }
                  }
                  else {
                  //error
                  print_r("in the error zone");
                  }
                }
                $p_value[$i] = DB::table('annealing_profile_map')
                                      ->where('composition',$comp[$i])
                                      ->where('min_size','<',$size_c[$i])
                                      ->where('max_size','>',$size_c[$i])
                                      ->where('hardness',$hardness[$i])
                                      ->value('profile_id');
                //temp value array will be used later when profile with min temperature will be selected
                /*$temp_value[$i] = DB::table('annealing_profile')
                                      ->where('p_value',$p_value[$i])
                                      ->value('Sv1');*/
            }
            else {
                $size[$i] = "";
                $wt[$i] = "";
                $p_value[$i] = "";
                $temp_value[$i] = "";
                $comp[$i] = "";
                $hardness[$i] = "";
            }
          }
          $db_status = "";
          $prev_hardness = "";
          $prev_comp = "";
          for($i=1;$i<=5;$i++)
          {
            if( $i==1)
            {
              $prev_hardness = $hardness[1];
              $prev_profile = $p_value[1];

              if(substr($comp[$i],0,4) == "CuZn")
              {
                $prev_comp = "CuZn";
              }
              else {
                $prev_comp = "Other";
              }
            }
            else {
              if($wo[$i] != "")
              {
                if (substr($comp[$i],0,4) == "CuZn")
                {
                      $next_comp = "CuZn";
                }
                else {
                      $next_comp = "Other";
                }
                if ( $prev_comp != $next_comp)
                {
                  $db_status = "mis-comp";
                  $final_mail = "There is an annealing composition mismatch in = $tapai_no";
              		$admin_email = "nagashree.iyer@gmail.com";
              		$subject = "Annealing mismatch alert";
              		$headers = "From: crmteam.smi@gmail.com" . "\r\n";
              		mail($admin_email, $subject, $final_mail, $headers);
                  break;
                }
                if( $hardness[$i] != 'R' && $prev_hardness != 'R')
                {
                  $next_profile = $p_value[$i];
                  $next_hardness = $hardness[$i];
                  if( $next_hardness != $prev_hardness)
                  {

                    $db_status = "mis-hardness";
                    $final_mail = "There is an annealing hardness mismatch in = $tapai_no";
                		$admin_email = "nagashree.iyer@gmail.com";
                		$subject = "Annealing mismatch alert";
                		$headers = "From: crmteam.smi@gmail.com" . "\r\n";
                		mail($admin_email, $subject, $final_mail, $headers);
                    break;
                  }
                  if($prev_profile != $next_profile)
                  {
                    if($db_status == "")
                    {
                      $db_status = "mis-profile";
                      $final_mail = "There is an annealing profile mismatch in = $tapai_no";
                  		$admin_email = "nagashree.iyer@gmail.com";
                  		$subject = "Annealing mismatch alert";
                  		$headers = "From: crmteam.smi@gmail.com" . "\r\n";
                  		mail($admin_email, $subject, $final_mail, $headers);
                      break;
                    }
                  }
                  $prev_hardness = $next_hardness;
                  $prev_profle = $next_profile;
                }
                $prev_comp = $next_comp;

                }
              }
          }
          /*if($p_value[1] === $p_value[2] && $p_value[2] === $p_value[3]  && $p_value[3] === $p_value[4]  && $p_value[4] === $p_value[5] )
          {
            $db_status = $db_status;
          }
          else {
            if($db_status == ""){
            $db_status = "mis-profile";
            }
          }*/
          //$profile_index = array_search(min($temp_value), $temp_value);
          print_r($hardness);
          print_r($wo_id);
          print_r($p_value[1]);
          $ann_row = DB::table('annealing')
                        ->where('An_no',$tapai_no)
                        ->where('status','!=','started')
                        ->first();
            if ( is_null($ann_row) )
            {
              if($db_status == "")
              {
              DB::insert('insert into annealing (An_no,date,
                                                 M_O_No_1, Size_1, W_T_1,M_O_No_2,Size_2,W_T_2,
                                                 M_O_No_3, Size_3, W_T_3,M_O_No_4,Size_4,W_T_4,
                                                 M_O_No_5, Size_5, W_T_5, Total,status,profile_id)
                         values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                                               [$tapai_no,$date,$wo[1],$size[1],$wt[1],$wo[2],
                                                 $size[2],$wt[2],$wo[3],$size[3],$wt[3],$wo[4],$size[4],
                                                 $wt[4],$wo[5],$size[5],$wt[5],$total,'created',$p_value[1]]);
              }
              else {
                DB::insert('insert into annealing (An_no,date,
                                                   M_O_No_1, Size_1, W_T_1,M_O_No_2,Size_2,W_T_2,
                                                   M_O_No_3, Size_3, W_T_3,M_O_No_4,Size_4,W_T_4,
                                                   M_O_No_5, Size_5, W_T_5, Total,status,profile_id)
                           values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                                                 [$tapai_no,$date,$wo[1],$size[1],$wt[1],$wo[2],
                                                   $size[2],$wt[2],$wo[3],$size[3],$wt[3],$wo[4],$size[4],
                                                   $wt[4],$wo[5],$size[5],$wt[5],$total,$db_status,$p_value[1]]);
              }
            }
            else {
              $a_id = $ann_row->an_id;
              if($db_status == "")
              {
                DB::table('annealing')
                ->where('An_no',$tapai_no)
                ->where('an_id',$a_id)
                ->update([
                          'An_no'=>$tapai_no,
                          'date'=>$date, 'M_O_No_1'=> $wo[1],
                           'Size_1'=>$size[1], 'W_T_1' => $wt[1] , 'M_O_No_2'=>$wo[2],
                           'Size_2'=>$size[2], 'W_T_2' => $wt[2], 'M_O_No_3' => $wo[3],
                           'Size_3'=> $size[3], 'W_T_3' => $wt[3], 'M_O_No_4' => $wo[4],
                           'Size_4' => $size[4], 'W_T_4' =>$wt[4], 'M_O_No_5' => $wo[5],
                           'Size_5' => $size[5], 'W_T_5' =>$wt[5],'Total'=> $total,
                           'status'=> "created",'profile_id'=> $p_value[1]
                ]);
              }
              else
              {
                DB::table('annealing')
                ->where('An_no',$tapai_no)
                ->where('an_id',$a_id)
                ->update([
                          'An_no'=>$tapai_no,
                          'date'=>$date, 'M_O_No_1'=> $wo[1],
                           'Size_1'=>$size[1], 'W_T_1' => $wt[1] , 'M_O_No_2'=>$wo[2],
                           'Size_2'=>$size[2], 'W_T_2' => $wt[2], 'M_O_No_3' => $wo[3],
                           'Size_3'=> $size[3], 'W_T_3' => $wt[3], 'M_O_No_4' => $wo[4],
                           'Size_4' => $size[4], 'W_T_4' =>$wt[4], 'M_O_No_5' => $wo[5],
                           'Size_5' => $size[5], 'W_T_5' =>$wt[5],'Total'=> $total,
                           'status'=> $db_status,'profile_id'=> $p_value[1]
                ]);
              }
            }
            //return \App::make('redirect')->back();

      } //end else*/
  } //ending annealing function



  public function start(request $request)
  {

        error_reporting(0);
        $flag=0;

        $annealing_data = DB::table('annealing')
                          ->orderBy('an_id','DESC')
                          ->take(3)
                          ->get();
        $annealing_data_created = DB::table('annealing')
                          ->orderBy('an_id','DESC')
                          ->where('status',"created")
                          ->get();
        if(count($annealing_data) > 0)
        {
          $flag=1;
        }
          //print_r($annealing_data);
          /*$ann_id_max = DB::table('annealing')
                            ->orderBy('an_id','DESC')
                            ->first()->value('An_no');*/
          $user_party = DB::table('users')
                      ->where('name',Auth::user()->name)
                      ->pluck('company_name');

          $party_package = DB::table('party_packages')
                          ->where('party_name',$user_party[0])
                          ->pluck('package');

          $access_pages = DB::table('pages');
          if($party_package[0] == 'Basic')
          {
            $access_pages->where('Basic','yes');
          }
          if($party_package[0] == 'Advance')
          {
            $access_pages->where('Advance','yes');
          }
          if($party_package[0] == 'Super_Advance')
          {
            $access_pages->where('Super_Advance','yes');
          }

          $access_pages=$access_pages->get();
          foreach ($access_pages as $key => $value)
          {
            // code...
            $sub_type[]=$access_pages[$key]->sub_type;
          }

          $sub_type=array_unique($sub_type);
        if ($request->isMethod('get'))
          {
             return view('Annealing.anneal_start',compact('annealing_data','annealing_data_created','flag','access_pages','sub_type'));
          }
        //on submit code
        else
        {
          //form Data
          //dd($request);
          $tapai_no = $request->tapai_no;
          $p_value = DB::table('annealing')
                                ->where('An_no',$tapai_no)
                                ->where('status','created')
                                ->value('profile_id');
          //print_r($p_value);

          $an_profile = DB::table('annealing_profile')
                                ->where('p_value',$p_value)
                                ->first();

          $s_profile = 9; //the value to write to default register
          $sv1=$an_profile->Sv1;
          $ramp1=$an_profile->Ramp1;
          $out1=$an_profile->Out1;
          $sv2=$an_profile->Sv2;
          $soak2=$an_profile->Soak2;
          $out2=$an_profile->Out2;
          $sv3=$an_profile->Sv3;
          $ramp3 =$an_profile->Ramp3;
          $out3 =$an_profile->Out3;
          $sv4=$an_profile->Sv4;
          $soak4=$an_profile->Soak4;
          $out4=$an_profile->Out4;
          $sv5=$an_profile->Sv5;
          $ramp5=$an_profile->Ramp5;
          $out5=$an_profile->Out5;
          $sv6=$an_profile->Sv6;
          $soak6=$an_profile->Soak6;
          $out6=$an_profile->Out6;
          $sv7=$an_profile->Sv7;
          $ramp7=$an_profile->Ramp7;
          $out7=$an_profile->Out7;
          $sv8=$an_profile->Sv7;
          $soak8=$an_profile->Soak8;
          $out8=$an_profile->Out8;

          DB::table('annealing')
            ->where('an_id',$tapai_no)
            ->update([
                      'date'=>$date,'Heat_on_Time'=>$start_time,'status'=>'started'
            ]);
          	//exec("C:\python34\python C:\Users\admin\PycharmProjects\pymodbus_annealing_profile_write\annealing_profile_write.py $s_profile $sv1 $ramp1 $out1 $sv2 $soak2 $out2 $sv3 $ramp3 $out3 $sv4 $soak4 $out4 $sv5 $ramp5 $out5 $sv6 $soak6 $out6 $sv7 $ramp7 $out7 $sv8 $soak8 $out8");
           //return \App::make('redirect')->back();

    } //end else*/
  } //ending annealing function

//dispay data format function
public function data(request $request)
{
      $q = intval($request->q);
      $aflag=0;

      $annealing_data = DB::table('annealing')
                        ->where('status','!=','started')
                        ->get();
      $work_orders = DB::table('work_orders')
                    ->where('WO_status', '!=', 'delete')
                    ->Where('invoice_status', '!=', 'yes')
                    ->get();

      $compositions = DB::table('compositions')
                                  ->get();
      foreach ($compositions as $key => $value)
      {
        $composition_list[] = "0"."--".$compositions[$key]->compo_name;
      }
      // Priyanshu 29-12-2019 : to add Raw Annealing in composition list
      foreach ($work_orders as $key => $value)
      {
        // code...
        $work_order_no[] = $work_orders[$key]->id;
        $work_order_comp[] = $work_orders[$key]->Composition;
        $work_order_id_comp[] = ($work_orders[$key]->id % 1000) . "--".$work_orders[$key]->Composition;
        $work_order_id_comp_true[] = ($work_orders[$key]->id) . "--".$work_orders[$key]->Composition;
      }
      if($annealing_data->isEmpty())
      {
        $tapai_no = "";
    		$date = "";
    		$start_time = "";
    		$start_reading = "";
    		$stop_time = "";
    		$stop_reading = "";
    		$wo1 = "";
    		$size1 = "";
    		$wt1 = "";
    		$wo2 = "";
    		$size2 = "";
    		$wt2 = "";
    		$wo3 = "";
    		$size3 = "";
    		$wt3 = "";
    		$wo4 = "";
    		$size4 = "";
    		$wt4 = "";
    		$wo5 = "";
    		$size5 = "";
    		$wt5 = "";
    		$total = "";
    		$total_a = "";
      }
      else
      {
      //nagashree

      foreach ($annealing_data as $key => $value)
      {
        // code...
        $an_no[] = $annealing_data[$key]->An_no;
			  $an_id[] = $annealing_data[$key]->an_id;
      }
      $an_no = array_reverse($an_no);
      $an_id = array_reverse($an_id);

      error_reporting(0);

    	if($q == $an_no[0])
    	{
    		$z = $an_id[0];
    	}
    	if($q == $an_no[1])
    	{
    		$z = $an_id[1];
    	}
    	if($q == $an_no[2])
    	{
    		$z = $an_id[2];
    	}
    	if($q == $an_no[0] || $q == $an_no[1] || $q == $an_no[2])
    	{

            $a_data=DB::table('annealing')
                ->where('An_no',$q)
                ->where('an_id',$z)
                ->get();
          	$tapai_no = $a_data[0]->An_no;
    				$date = $a_data[0]->date;
    				$start_time = $a_data[0]->Heat_on_Time;
    				$start_reading = $a_data[0]->AMP_reading_heat_on;
    				$stop_time = $a_data[0]->Heat_off_Time;
    				$stop_reading = $a_data[0]->AMP_reading_heat_off;
    				$wo1 = $a_data[0]->M_O_No_1;
            print_r($wo1);
            if($wo1 != "")
            {
              $wo1_arr = explode ("--", $wo1);
              $wo1_mod = ($wo1_arr[0]%1000)."--".$wo1_arr[1];
            }
    				$size1 = $a_data[0]->Size_1;
    				$wt1 = $a_data[0]->W_T_1;
    				$wo2 = $a_data[0]->M_O_No_2;
            if($wo2 != "")
            {
              $wo2_arr = explode ("--", $wo2);
              $wo2_mod = ($wo2_arr[0]%1000)."--".$wo2_arr[1];
            }
    				$size2 = $a_data[0]->Size_2;
    				$wt2 = $a_data[0]->W_T_2;
    				$wo3 = $a_data[0]->M_O_No_3;
            if($wo3 != "")
            {
              $wo3_arr = explode ("--", $wo3);
              $wo3_mod = ($wo3_arr[0]%1000)."--".$wo3_arr[1];
            }
    				$size3 = $a_data[0]->Size_3;
    				$wt3 = $a_data[0]->W_T_3;
    				$wo4 = $a_data[0]->M_O_No_4;
            if($wo4 != "")
            {
              $wo4_arr = explode ("--", $wo4);
              $wo4_mod = ($wo4_arr[0]%1000)."--".$wo4_arr[1];
            }
    				$size4 = $a_data[0]->Size_4;
    				$wt4 = $a_data[0]->W_T_4;
    				$wo5 = $a_data[0]->M_O_No_5;
            if($wo5 != "")
            {
              $wo5_arr = explode ("--", $wo5);
              $wo5_mod = ($wo5_arr[0]%1000)."--".$wo5_arr[1];
            }
    				$size5 = $a_data[0]->Size_5;
    				$wt5 = $a_data[0]->W_T_5;
    				$total = $a_data[0]->Total;
    				$total_a = $a_data[0]->Total_AMP_consumed;

    	}
    }

      $year=date('Y');
?>
      <center>
      <!--<table style="width:60%; font-size:20;">
        <tr>
          <td>तारीख<br>(Date)</td>
          <td>तपाई शुरू टाइम <br>(Heat on Time)</td>
          <td>तपाई शुरू रीडिंग<br>(AMP reading heat on)</td>
          <td>तपाई ख़तम टाइम<br>(Heat Off Time)</td>
          <td>तपाई ख़तम रीडिंग<br>(AMP reading heat off)</td>
        </tr>
        <tr>
          <td><input type="date" name="date" min="<?php echo $year?>-04-01" max="<?php echo $year+1?>-03-31" value="<?php echo $date;?>"  style="width:140px; height:50px; font-size:18;" ></td>
          <td><input type="time" name="start_time" value="<?php echo $start_time;?>" autocomplete="off" style="width:110px; height:50px; font-size:24;" ></td>
          <td><input type="number" name="start_reading" id="read_start" value="<?php echo $start_reading;?>" style="width:110px; height:50px; font-size:24;" autocomplete="off" ></td>
          <td><input type="time" name="stop_time" value="<?php echo $stop_time;?>" style="width:110px; height:50px; font-size:24;" autocomplete="off" ></td>
          <td><input type="number" name="stop_reading" onkeyup="sub()" value="<?php echo $stop_reading;?>" id="read_stop" style="width:110px; height:50px; font-size:24;" autocomplete="off" ></td>
        </tr>
      </table>
      <br><br>-->
      <table style="width:80%; font-size:20;">
        <tr>
          <td><p style="width:200px; font-size:25;"></p></td>
          <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;1</p></td>
          <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;2</p></td>
          <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;3</p></td>
          <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;4</p></td>
          <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;5</p></td>
        </tr>
        <tr>
          <td>वर्क आर्डर न.<br>(WO No.)</td>
<!--         commented by Priyanshu on 8/12/2019 for entering the data  <td>-->
          <td>
            <select name="wo1" style="width:110px; height:50px;" required>
                <option value="<?php echo $wo1;?>"><?php echo $wo1_mod;?></option>
                <?php

                    // Iterating through the work order array
                    for($i = 0; $i < count($composition_list);$i++){
                 ?>
                 <option value="<?php echo $composition_list[$i]; ?>"><?php echo $composition_list[$i]; ?></option>
                 <?php
                    }
                 ?>
               <?php

                   // Iterating through the work order array
                   for($i = 0; $i < count($work_order_no);$i++){
                ?>
                <option value="<?php echo $work_order_id_comp_true[$i]; ?>"><?php echo $work_order_id_comp[$i]; ?></option>
                <?php
                   }
                ?>
               </select>
             </td>
             <td>
             <select name="wo2" style="width:110px; height:50px;">
               <option value="<?php echo $wo2;?>"><?php echo $wo2_mod;?></option>

                 <?php

                     // Iterating through the work order array
                     for($i = 0; $i < count($composition_list);$i++){
                  ?>
                  <option value="<?php echo $composition_list[$i]; ?>"><?php echo $composition_list[$i]; ?></option>
                  <?php
                     }
                  ?>
                <?php

                    // Iterating through the work order array
                    for($i = 0; $i < count($work_order_no);$i++){
                 ?>
                 <option value="<?php echo $work_order_id_comp_true[$i]; ?>"><?php echo $work_order_id_comp[$i]; ?></option>
                 <?php
                    }
                 ?>
                </select>
              </td>
              <td>
              <select name="wo3" style="width:110px; height:50px;">
                <option value="<?php echo $wo3;?>"><?php echo $wo3_mod;?></option>
                  <?php

                      // Iterating through the work order array
                      for($i = 0; $i < count($composition_list);$i++){
                   ?>
                   <option value="<?php echo $composition_list[$i]; ?>"><?php echo $composition_list[$i]; ?></option>
                   <?php
                      }
                   ?>
                 <?php

                     // Iterating through the work order array
                     for($i = 0; $i < count($work_order_no);$i++){
                  ?>
                  <option value="<?php echo $work_order_id_comp_true[$i]; ?>"><?php echo $work_order_id_comp[$i]; ?></option>
                  <?php
                     }
                  ?>
                 </select>
               </td>
               <td>
               <select name="wo4" style="width:110px; height:50px;">
                 <option value="<?php echo $wo4;?>"><?php echo $wo4_mod;?></option>
                   <?php

                       // Iterating through the work order array
                       for($i = 0; $i < count($composition_list);$i++){
                    ?>
                    <option value="<?php echo $composition_list[$i]; ?>"><?php echo $composition_list[$i]; ?></option>
                    <?php
                       }
                    ?>
                  <?php

                      // Iterating through the work order array
                      for($i = 0; $i < count($work_order_no);$i++){
                   ?>
                   <option value="<?php echo $work_order_id_comp_true[$i]; ?>"><?php echo $work_order_id_comp[$i]; ?></option>
                   <?php
                      }
                   ?>
                  </select>
                </td>
                <td>
                <select name="wo5" style="width:110px; height:50px;">
                  <option value="<?php echo $wo5;?>"><?php echo $wo5_mod;?></option>
                    <?php

                        // Iterating through the work order array
                        for($i = 0; $i < count($composition_list);$i++){
                     ?>
                     <option value="<?php echo $composition_list[$i]; ?>"><?php echo $composition_list[$i]; ?></option>
                     <?php
                        }
                     ?>
                   <?php

                       // Iterating through the work order array
                       for($i = 0; $i < count($work_order_no);$i++){
                    ?>
                    <option value="<?php echo $work_order_id_comp_true[$i]; ?>"><?php echo $work_order_id_comp[$i]; ?></option>
                    <?php
                       }
                    ?>
                   </select>
                 </td>
               </tr>
          <!--
          <td><input type="number" name="wo1" autocomplete="off" value="php echo $wo1;?>"  style="width:110px; height:50px; font-size:24;"></td>
          <td><input type="number" name="wo2" autocomplete="off" value="?php echo $wo2;?>"  style="width:110px; height:50px; font-size:24;"></td>
          <td><input type="number" name="wo3" autocomplete="off" value="?php echo $wo3;?>"  style="width:110px; height:50px; font-size:24;"></td>
          <td><input type="number" name="wo4" autocomplete="off" value="?php echo $wo4;?>" style="width:110px; height:50px; font-size:24;"></td>
          <td><input type="number" name="wo5" autocomplete="off" value="?php echo $wo5;?>" style="width:110px; height:50px; font-size:24;"></td>
        </tr>
      -->
        <tr>
          <td>साइज<br>(Size)</td>
          <td><input type="number" name="size1" step="0.01" autocomplete="off" value="<?php echo $size1;?>"  style="width:110px; height:50px; font-size:24;" required></td>
          <td><input type="number" name="size2" step="0.01" autocomplete="off" value="<?php echo $size2;?>" style="width:110px; height:50px; font-size:24;"></td>
          <td><input type="number" name="size3" step="0.01" autocomplete="off" value="<?php echo $size3;?>" style="width:110px; height:50px; font-size:24;"></td>
          <td><input type="number" name="size4" step="0.01" autocomplete="off" value="<?php echo $size4;?>" style="width:110px; height:50px; font-size:24;"></td>
          <td><input type="number" name="size5" step="0.01" autocomplete="off" value="<?php echo $size5;?>" style="width:110px; height:50px; font-size:24;"></td>
        </tr>
        <tr>
          <td>वजन<br>(WT)</td>
          <td><input onkeyup="sum()" type="number" step="0.01" name="txt1" value="<?php echo $wt1;?>" id="txt1" autocomplete="off"  style="width:110px; height:50px; font-size:24;" required></td>
          <td><input onkeyup="sum()" type="number" step="0.01" name="txt2" value="<?php echo $wt2;?>" id="txt2" autocomplete="off"  style="width:110px; height:50px; font-size:24;"></td>
          <td><input onkeyup="sum()" type="number" step="0.01" name="txt3" value="<?php echo $wt3;?>" id="txt3" autocomplete="off"  style="width:110px; height:50px; font-size:24;"></td>
          <td><input onkeyup="sum()" type="number" step="0.01" name="txt4" value="<?php echo $wt4;?>" id="txt4" autocomplete="off"  style="width:110px; height:50px; font-size:24;"></td>
          <td><input onkeyup="sum()" type="number" step="0.01" name="txt5" value="<?php echo $wt5;?>" id="txt5" autocomplete="off"  style="width:110px; height:50px; font-size:24;"></td>
        </tr>
      </table>
      <br><br>
      <table style="width:60%; font-size:20;">
        <tr>
          <td>टोटल वजन<br>(Total WT)</td>
          <td><input type="number" id="total"  step="0.001" name="total" value="<?php echo $total;?>" autocomplete="off"  style="width:110px; height:50px; font-size:24;" readonly></td>
          <td>टोटल एम्पेयर<br>(Total AMP)</td>
          <td><input type="number" step="0.001" id="total_a" value="<?php echo $total_a;?>" name="total_a" autocomplete="off"  style="width:110px; height:50px; font-size:24;" readonly></td>
        </tr>
      </table>
      <br><br>
      <table>
        <tr>
          <td><center><input type="submit" name="submit" value="submit" style="font-size:24; height:50px; width:150px;"></center></td>
        </tr>
      </table>
      </center>
      <?php
} //end data function


//dispay data format function
public function data_start(request $request)
{
      $q = intval($request->q);
      /*$aflag=0;
      $annealing_data = DB::table('annealing')
                        ->where('status','created')
                        ->get();
      //nagashree
      $work_orders = DB::table('work_orders')
                    ->where('WO_status', '!=', 'delete')
                    ->Where('invoice_status', '!=', 'yes')
                    ->get();

      $compositions = DB::table('compositions')
                                  ->get();
      foreach ($compositions as $key => $value)
      {
  		  $composition_list[] = "0"."--".$compositions[$key]->compo_name;
      }
      foreach ($work_orders as $key => $value)
      {
        // code...
        $work_order_no[] = $work_orders[$key]->id;
  		  $work_order_comp[] = $work_orders[$key]->Composition;
        $work_order_id_comp[] = ($work_orders[$key]->id % 1000) . "--".$work_orders[$key]->Composition;
        $work_order_id_comp_true[] = ($work_orders[$key]->id) . "--".$work_orders[$key]->Composition;
      }
      foreach ($annealing_data as $key => $value)
      {
        // code...
        $an_no[] = $annealing_data[$key]->An_no;
			  $an_id[] = $annealing_data[$key]->an_id;
      }

      $an_no = array_reverse($an_no);
      $an_id = array_reverse($an_id);

      error_reporting(0);

    	if($q == $an_no[0])
    	{
    		$z = $an_id[0];
    	}
    	if($q == $an_no[1])
    	{
    		$z = $an_id[1];
    	}
    	if($q == $an_no[2])
    	{
    		$z = $an_id[2];
    	}

    	if($q == $an_no[0] || $q == $an_no[1] || $q == $an_no[2])
    	{
    		    $innerflag=0;
            $a_data=DB::table('annealing')
                ->where('An_no',$q)
                ->where('an_id',$z)
                ->get();
          	$tapai_no = $a_data[0]->An_no;
    				$date = $a_data[0]->date;
    				$start_time = $a_data[0]->Heat_on_Time;
    				$start_reading = $a_data[0]->AMP_reading_heat_on;
    				$stop_time = $a_data[0]->Heat_off_Time;
    				$stop_reading = $a_data[0]->AMP_reading_heat_off;
    				$wo1 = $a_data[0]->M_O_No_1;
            if($wo1 != "")
            {
              $wo1_arr = explode ("--", $wo1);
              $wo1 = ($wo1_arr[0]%1000)."--".$wo1_arr[1];
            }
    				$size1 = $a_data[0]->Size_1;
    				$wt1 = $a_data[0]->W_T_1;
    				$wo2 = $a_data[0]->M_O_No_2;
            if($wo2 != "")
            {
              $wo2_arr = explode ("--", $wo2);
              $wo2 = ($wo2_arr[0]%1000)."--".$wo2_arr[1];
            }
    				$size2 = $a_data[0]->Size_2;
    				$wt2 = $a_data[0]->W_T_2;
    				$wo3 = $a_data[0]->M_O_No_3;
            if($wo3 != "")
            {
              $wo3_arr = explode ("--", $wo3);
              $wo3 = ($wo3_arr[0]%1000)."--".$wo3_arr[1];
            }
    				$size3 = $a_data[0]->Size_3;
    				$wt3 = $a_data[0]->W_T_3;
    				$wo4 = $a_data[0]->M_O_No_4;
            if($wo4 != "")
            {
              $wo4_arr = explode ("--", $wo4);
              $wo4 = ($wo4_arr[0]%1000)."--".$wo4_arr[1];
            }
    				$size4 = $a_data[0]->Size_4;
    				$wt4 = $a_data[0]->W_T_4;
    				$wo5 = $a_data[0]->M_O_No_5;
            if($wo5 != "")
            {
              $wo5_arr = explode ("--", $wo5);
              $wo5 = ($wo5_arr[0]%1000)."--".$wo5_arr[1];
            }
    				$size5 = $a_data[0]->Size_5;
    				$wt5 = $a_data[0]->W_T_5;
    				$total = $a_data[0]->Total;
    				$total_a = $a_data[0]->Total_AMP_consumed;

            if(count($a_data) > 0)
            {
                $innerflag =1;
            }
    	}
    	if($innerflag != 1)
    	{
    		$tapai_no = "";
    		$date = "";
    		$start_time = "";
    		$start_reading = "";
    		$stop_time = "";
    		$stop_reading = "";
    		$wo1 = "";
    		$size1 = "";
    		$wt1 = "";
    		$wo2 = "";
    		$size2 = "";
    		$wt2 = "";
    		$wo3 = "";
    		$size3 = "";
    		$wt3 = "";
    		$wo4 = "";
    		$size4 = "";
    		$wt4 = "";
    		$wo5 = "";
    		$size5 = "";
    		$wt5 = "";
    		$total = "";
    		$total_a = "";
    	}
      $year=date('Y');*/
?>
      <center>
      <table>
        <tr>
          <td><center><input type="submit" name="submit" value="start" style="font-size:24; height:50px; width:150px;"></center></td>
        </tr>
      </table>
      </center>
      <?php
} //end data function


//date wise  display annealing record
public function record(request $request)
{
  $user_party = DB::table('users')
              ->where('name',Auth::user()->name)
            ->pluck('company_name');

  $party_package = DB::table('party_packages')
                  ->where('party_name',$user_party[0])
                  ->pluck('package');
  $access_pages = DB::table('pages');
  if($party_package[0] == 'Basic')
  {
    $access_pages->where('Basic','yes');
  }
  if($party_package[0] == 'Advance')
  {
    $access_pages->where('Advance','yes');
  }
  if($party_package[0] == 'Super_Advance')
  {
    $access_pages->where('Super_Advance','yes');
  }

  $access_pages=$access_pages->get();
  foreach ($access_pages as $key => $value)
  {
    // code...
    $sub_type[]=$access_pages[$key]->sub_type;
  }

  $sub_type=array_unique($sub_type);
    if($request->isMethod('get'))
    {
      return view('Annealing.record',compact('access_pages','sub_type'));
    }
    else
    {
        //on submit
                      $to = $request->to;
                      $from = $request->from;

                      if($to != "")
                      {
                        $to1 = str_replace('/', '-', $to);
                        $f_to =  date('Y-m-d', strtotime($to1));
                      }
                      else
                      {
                        $f_to = "";
                      }

                      if($from != "")
                      {
                        $from1 = str_replace('/', '-', $from);
                        $f_from =  date('Y-m-d', strtotime($from1));
                      }
                      else
                      {
                        $f_from = "";
                      }

                      $flag=0;
                      $n=1;
                      //to date exists
                      if($f_from == "" && $f_to != "")
                          {
                                  $date = date("Y-m-d");
                                  $record=DB::table('annealing')
                                        ->where('date',$f_to)
                                        ->get();
                                      $n=0;
                                    //print_r($record);
                          }
                          //form date exists
                          elseif($f_to == "" && $f_from != "")
                          {
                                    $record=DB::table('annealing')
                                    ->where('date',$f_from)
                                    ->get();
                              $n=0;

                          }
                          //both date exists
                          elseif($f_from != "" && $f_to != "")
                          {
                              if($f_from < $f_to)
                              {


                                $record=DB::table('annealing')
                                       ->whereBetween('date', array("$f_from","$f_to"))
                                        ->get();
                                  $n=0;
                              }
                              else
                              {
                                echo "<script>alert('To Date થી From Date ઓછી હોવી જોઈએ');
                                      window.location.replace('/Annealing/record');
                                </script>";
                              }

                          } //endelseif
                          //both date not exists
                          elseif($f_from == "" && $f_to == "")
                          {
                                $date = date("Y/m/d");
                                $record=DB::table('annealing')
                                       ->where('date',$date)
                                        ->get();
                                  $n=0;

                          }
                        else
                        {
                           $flag=1;
                        }
                  $from = $request->from;
                  $to = $request->to;
                 return view('Annealing.record',compact('record','flag','n','from','to','access_pages','sub_type'));
    }//end else
}//record function over

//annealing profile function start
public function profile_auto(request $request)
{
  $user_party = DB::table('users')
              ->where('name',Auth::user()->name)
            ->pluck('company_name');

  $party_package = DB::table('party_packages')
                  ->where('party_name',$user_party[0])
                  ->pluck('package');
  $access_pages = DB::table('pages');
  if($party_package[0] == 'Basic')
  {
    $access_pages->where('Basic','yes');
  }
  if($party_package[0] == 'Advance')
  {
    $access_pages->where('Advance','yes');
  }
  if($party_package[0] == 'Super_Advance')
  {
    $access_pages->where('Super_Advance','yes');
  }

  $access_pages=$access_pages->get();
  foreach ($access_pages as $key => $value)
  {
    // code...
    $sub_type[]=$access_pages[$key]->sub_type;
  }

  $sub_type=array_unique($sub_type);
  if($request->isMethod('get'))
  {
    return view('Annealing.profile_auto',compact('access_pages','sub_type'));
  }//get method end
  else
  {
    //fetching form data
      $sv1 = $request->e_sv1;
  		$sv2 = $request->e_sv2;
  		$sv3 = $request->e_sv3;
  		$sv4 = $request->e_sv4;
  		$sv5 = $request->e_sv5;
  		$sv6 = $request->e_sv6;
  		$sv7 = $request->e_sv7;
  		$sv8 = $request->e_sv8;
  		$out1 = $request->e_out1;
  		$out2 = $request->e_out2;
  		$out3 = $request->e_out3;
  		$out4 = $request->e_out4;
  		$out5 = $request->e_out5;
  		$out6 = $request->e_out6;
  		$out7 = $request->e_out7;
  		$out8 = $request->e_out8;
  		$soak2 = $request->st2;
  		$soak4 = $request->st4;
  		$soak6 = $request->st6;
  		$soak8 = $request->st8;
  		$ramp1 = $request->rt1;
  		$ramp3 = $request->rt3;
  		$ramp5 = $request->rt5;
  		$ramp7 = $request->rt7;
  		$s_profile= $request->s_profile;
  		$flag= $request->flag;
  		if($flag == 0)
  		{
        //if data not exists then insert data into annealing table
  		  DB::insert('insert into annealing_profile (p_value,Sv1,Ramp1,Out1,Sv2,Soak2,Out2,
                                                   Sv3,Ramp3,Out3,Sv4,Soak4,Out4,Sv5,Ramp5,Out5,
                                                   Sv6,Soak6,Out6,Sv7,Ramp7,Out7,Sv8, Soak8, Out8)
                                                   values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                                                   [$s_profile,$sv1,$ramp1,$out1,$sv2,$soak2,$out2,$sv3,$ramp3,$out3,
                                                   $sv4,$soak4,$out4,$sv5,$ramp5,$out5,$sv6,$soak6,$out6,$sv7,$ramp7,
                                                   $out7,$sv8,$soak8,$out8]);
      	//exec("C:\python34\python C:\Users\admin\PycharmProjects\pymodbus_annealing_profile_write\annealing_profile_write.py $s_profile $sv1 $ramp1 $out1 $sv2 $soak2 $out2 $sv3 $ramp3 $out3 $sv4 $soak4 $out4 $sv5 $ramp5 $out5 $sv6 $soak6 $out6 $sv7 $ramp7 $out7 $sv8 $soak8 $out8");

  		}
  		else
  		{
        //if data exists then update data into annealing table
        DB::table('annealing_profile')
          ->where('p_value',$s_profile)
          ->update([
                      'Sv1'=>$sv1,'Ramp1'=>$ramp1,'Out1'=>$out1,
                      'Sv2'=>$sv2,'Soak2'=>$soak2,'Out2'=>$out2,
                      'Sv3'=>$sv3,'Ramp3'=>$ramp3,'Out3'=>$out3,
                      'Sv4'=>$sv4,'Soak4'=>$soak4,'Out4'=>$out4,
                      'Sv5'=>$sv5,'Ramp5'=>$ramp5,'Out5'=>$out5,
                      'Sv6'=>$sv6,'Soak6'=>$soak6,'Out6'=>$out6,
                      'Sv7'=>$sv7,'Ramp7'=>$ramp7,'Out7'=>$out7,
                      'Sv8'=>$sv8,'Soak8'=>$soak8,'Out8'=>$out8
          ]);
  						//exec("C:\python34\python C:\Users\admin\PycharmProjects\pymodbus_annealing_profile_write\annealing_profile_write.py $s_profile $sv1 $ramp1 $out1 $sv2 $soak2 $out2 $sv3 $ramp3 $out3 $sv4 $soak4 $out4 $sv5 $ramp5 $out5 $sv6 $soak6 $out6 $sv7 $ramp7 $out7 $sv8 $soak8 $out8");
  		}
       return \App::make('redirect')->back();
  }//post method over


}//end annealing profile function


//annealing profile function start
public function profile_trial(request $request)
{
  $user_party = DB::table('users')
              ->where('name',Auth::user()->name)
            ->pluck('company_name');

  $party_package = DB::table('party_packages')
                  ->where('party_name',$user_party[0])
                  ->pluck('package');
  $access_pages = DB::table('pages');
  if($party_package[0] == 'Basic')
  {
    $access_pages->where('Basic','yes');
  }
  if($party_package[0] == 'Advance')
  {
    $access_pages->where('Advance','yes');
  }
  if($party_package[0] == 'Super_Advance')
  {
    $access_pages->where('Super_Advance','yes');
  }

  $access_pages=$access_pages->get();
  foreach ($access_pages as $key => $value)
  {
    // code...
    $sub_type[]=$access_pages[$key]->sub_type;
  }

  $sub_type=array_unique($sub_type);
  if($request->isMethod('get'))
  {
    return view('Annealing.profile_trial',compact('access_pages','sub_type'));
  }//get method end
  else
  {
    //fetching form data
      $sv1 = $request->e_sv1;
  		$sv2 = $request->e_sv2;
  		$sv3 = $request->e_sv3;
  		$sv4 = $request->e_sv4;
  		$sv5 = $request->e_sv5;
  		$sv6 = $request->e_sv6;
  		$sv7 = $request->e_sv7;
  		$sv8 = $request->e_sv8;
  		$out1 = $request->e_out1;
  		$out2 = $request->e_out2;
  		$out3 = $request->e_out3;
  		$out4 = $request->e_out4;
  		$out5 = $request->e_out5;
  		$out6 = $request->e_out6;
  		$out7 = $request->e_out7;
  		$out8 = $request->e_out8;
  		$soak2 = $request->st2;
  		$soak4 = $request->st4;
  		$soak6 = $request->st6;
  		$soak8 = $request->st8;
  		$ramp1 = $request->rt1;
  		$ramp3 = $request->rt3;
  		$ramp5 = $request->rt5;
  		$ramp7 = $request->rt7;
  		$s_profile= $request->s_profile;
  		$flag= $request->flag;
  		if($flag == 0)
  		{
        //if data not exists then insert data into annealing table
  		  DB::insert('insert into annealing_profile_trial (p_value,Sv1,Ramp1,Out1,Sv2,Soak2,Out2,
                                                   Sv3,Ramp3,Out3,Sv4,Soak4,Out4,Sv5,Ramp5,Out5,
                                                   Sv6,Soak6,Out6,Sv7,Ramp7,Out7,Sv8, Soak8, Out8)
                                                   values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                                                   [$s_profile,$sv1,$ramp1,$out1,$sv2,$soak2,$out2,$sv3,$ramp3,$out3,
                                                   $sv4,$soak4,$out4,$sv5,$ramp5,$out5,$sv6,$soak6,$out6,$sv7,$ramp7,
                                                   $out7,$sv8,$soak8,$out8]);
      	exec("C:\python34\python C:\Users\admin\PycharmProjects\pymodbus_annealing_profile_write\annealing_profile_write.py $s_profile $sv1 $ramp1 $out1 $sv2 $soak2 $out2 $sv3 $ramp3 $out3 $sv4 $soak4 $out4 $sv5 $ramp5 $out5 $sv6 $soak6 $out6 $sv7 $ramp7 $out7 $sv8 $soak8 $out8");

  		}
  		else
  		{
        //if data exists then update data into annealing table
        DB::table('annealing_profile_trial')
          ->where('p_value',$s_profile)
          ->update([
                      'Sv1'=>$sv1,'Ramp1'=>$ramp1,'Out1'=>$out1,
                      'Sv2'=>$sv2,'Soak2'=>$soak2,'Out2'=>$out2,
                      'Sv3'=>$sv3,'Ramp3'=>$ramp3,'Out3'=>$out3,
                      'Sv4'=>$sv4,'Soak4'=>$soak4,'Out4'=>$out4,
                      'Sv5'=>$sv5,'Ramp5'=>$ramp5,'Out5'=>$out5,
                      'Sv6'=>$sv6,'Soak6'=>$soak6,'Out6'=>$out6,
                      'Sv7'=>$sv7,'Ramp7'=>$ramp7,'Out7'=>$out7,
                      'Sv8'=>$sv8,'Soak8'=>$soak8,'Out8'=>$out8
          ]);
  						exec("C:\python34\python C:\Users\admin\PycharmProjects\pymodbus_annealing_profile_write\annealing_profile_write.py $s_profile $sv1 $ramp1 $out1 $sv2 $soak2 $out2 $sv3 $ramp3 $out3 $sv4 $soak4 $out4 $sv5 $ramp5 $out5 $sv6 $soak6 $out6 $sv7 $ramp7 $out7 $sv8 $soak8 $out8");
  		}
       return \App::make('redirect')->back();
  }//post method over


}//end annealing profile function


//fetching profile data
public function profile_data(request $request)
{
      $q = $request->q;
      $flag = 0;
      $ann_profile=DB::table('annealing_profile')
                  ->where('p_value',$q)
                  ->get();

    if(count($ann_profile) > 0)
    {
      //fetching data
      $sv1 = $ann_profile[0]->Sv1;
      $sv2 = $ann_profile[0]->Sv2;
      $sv3 = $ann_profile[0]->Sv3;
      $sv4 = $ann_profile[0]->Sv4;
      $sv5 = $ann_profile[0]->Sv5;
      $sv6 = $ann_profile[0]->Sv6;
      $sv7 = $ann_profile[0]->Sv7;
      $sv8 = $ann_profile[0]->Sv8;
      $out1 = $ann_profile[0]->Out1;
      $out2 = $ann_profile[0]->Out2;
      $out3 = $ann_profile[0]->Out3;
      $out4 = $ann_profile[0]->Out4;
      $out5 = $ann_profile[0]->Out5;
      $out6 = $ann_profile[0]->Out6;
      $out7 = $ann_profile[0]->Out7;
      $out8 = $ann_profile[0]->Out8;
      $soak2 = $ann_profile[0]->Soak2;
      $soak4 = $ann_profile[0]->Soak4;
      $soak6 = $ann_profile[0]->Soak6;
      $soak8 = $ann_profile[0]->Soak8;
      $ramp1 = $ann_profile[0]->Ramp1;
      $ramp3 = $ann_profile[0]->Ramp3;
      $ramp5 = $ann_profile[0]->Ramp5;
      $ramp7 = $ann_profile[0]->Ramp7;
      $flag=1;
      }

      if($flag != 1)//if data not exists
      {
      $sv1 = 0;
      $sv2 = 0;
      $sv3 = 0;
      $sv4 = 0;
      $sv5 = 0;
      $sv6 = 0;
      $sv7 = 0;
      $sv8 = 0;
      $out1 = 0;
      $out2 = 0;
      $out3 = 0;
      $out4 = 0;
      $out5 = 0;
      $out6 = 0;
      $out7 = 0;
      $out8 = 0;
      $soak2 = 0;
      $soak4 = 0;
      $soak6 = 0;
      $soak8 = 0;
      $ramp1 = 0;
      $ramp3 = 0;
      $ramp5 = 0;
      $ramp7 = 0;
      }
      // display data format
      echo "<br>";
      echo "<input type='hidden' name='flag' value='$flag' style='width:110px; height:50px; font-size:24;'>";
      echo "<table style='width:50%;height:20%; font-size:20;'>
            <tr>
            <td><center></center></td>
            <td><center>SV</center></td>
            <td><center>Ramp Time</center></td>
            <td><center>Soak Time</center></td>
            <td><center>Out<center></td>
            </tr>";
       echo "<tr>";
       echo "<td><center>1</center></td>";
       echo "<td><center><input type='number' name='e_sv1' value='$sv1' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "<td><center><input type='number' name='rt1' value='$ramp1' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "<td></td>";
       echo "<td><center><input type='number' name='e_out1' value='$out1' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "</tr>";
       echo "<tr>";
       echo "<td><center>2</center></td>";
       echo "<td><center><input type='number' name='e_sv2' value='$sv2' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "<td></td>";
       echo "<td><center><input type='number' name='st2' value='$soak2' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "<td><center><input type='number' name='e_out2' value='$out2' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "</tr>";
       echo "<tr>";
       echo "<td><center>3</center></td>";
       echo "<td><center><input type='number' name='e_sv3' value='$sv3' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "<td><center><input type='number' name='rt3' value='$ramp3' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "<td></td>";
       echo "<td><center><input type='number' name='e_out3' value='$out3' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "</tr>";
       echo "<tr>";
       echo "<td><center>4</center></td>";
       echo "<td><center><input type='number' name='e_sv4' value='$sv4' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "<td></td>";
       echo "<td><center><input type='number' name='st4' value='$soak4' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "<td><center><input type='number' name='e_out4' value='$out4' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "</tr>";
       echo "<tr>";
       echo "<td><center>5</center></td>";
       echo "<td><center><input type='number' name='e_sv5' value='$sv5' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "<td><center><input type='number' name='rt5' value='$ramp5' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "<td></td>";
       echo "<td><center><input type='number' name='e_out5' value='$out5' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "</tr>";
       echo "<tr>";
       echo "<td><center>6</center></td>";
       echo "<td><center><input type='number' name='e_sv6' value='$sv6' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "<td></td>";
       echo "<td><center><input type='number' name='st6' value='$soak6' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "<td><center><input type='number' name='e_out6' value='$out6' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "</tr>";
       echo "<tr>";
       echo "<td><center>7</center></td>";
       echo "<td><center><input type='number' name='e_sv7' value='$sv7' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "<td><center><input type='number' name='rt7' value='$ramp7' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "<td></td>";
       echo "<td><center><input type='number' name='e_out7' value='$out7' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "</tr>";
       echo "<tr>";
       echo "<td><center>8</center></td>";
       echo "<td><center><input type='number' name='e_sv8' value='$sv8' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "<td></td>";
       echo "<td><center><input type='number' name='st8' value='$soak8' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "<td><center><input type='number' name='e_out8' value='$out8' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "</tr>";
       echo "<tr>
            <td colspan='5'><center><br><input type='submit' name='submit' value='submit' style='font-size:20; height:30px; width:100px;'></center></td>
            </tr>
            </table>";
      //end display data format
}//end profile data function
}//end controller
