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
use Auth;
/*
        This controller is created for Drawing entry and showing record
        the functionality of this page are:

        - entry record of Drawing of material
        -datewise showing Drawing record

      Developer :1) Jagruti Gohel

@copyright of Super Metal Indurstries

*/
class DrawController extends Controller
{

    //draw function start main index
    public function index (request $request)
    {
          error_reporting(0);
          $flag=0;
          $draw_data = DB::table('draw')
                            ->whereIn('draw_id',DB::table('draw')->addSelect(DB::raw('Max(draw_id) as total'))
                            ->groupBy(DB::raw("Machine_No")))
                            ->orderBy("Machine_No",'asc')
                            ->get();
          if(count($draw_data) > 0)
          {
            $flag=1;
          }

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
               return view('draw.index',compact('draw_data','flag','access_pages','sub_type'));
            }
          //on submit code
          else
          {
            //on start button insert data
            if(isset($request->Start))
            {
                	$date = new DateTime(null, new DateTimezone("Asia/Kolkata"));
                	$Start = $date->format('H:i a');
                	$machine = $request->machine_no;
                	$Start_Size = $request->Start_Size;
                	$Die_Size = $request->Die_Size;
                  if($request->WT == '')
                  {
                    	$WT = 0;
                  }
                  else
                  {
                    // code...
                    	$WT = $request->WT;
                  }

                	$batch = $request->batch_no;
                	$wo_id = $request->wo_id;
                  if($wo_id == "no")
                		{
                			echo "<script>alert('Select any Wo');</script>";
                      //return \App::make('redirect')->back();
                		}
                		else
                		{
                      DB::insert('insert into draw (Machine_no,Melting_Batch_No,wo_no,Inlet_wire_size,Die_size,WT,Start_Time)
                                                    values(?,?,?,?,?,?,?)',[$machine,$batch,$wo_id,$Start_Size,$Die_Size,$WT,$Start]);
                     return \App::make('redirect')->back();

                		}
                    exec("C:\python34\python C:\Users\admin\PycharmProjects\reset_draw_counters\reset_draw_counters.py $machine");
            	}//end start button

            //on stop button update data
            if(isset($request->Stop))
            {

                $date = new DateTime(null, new DateTimezone("Asia/Kolkata"));
                $stop = $date->format('H:i a');
              	$machine = $request->machine_no;
              	$Start_Size = $request->Start_Size;
              	$Die_Size = $request->Die_Size;
              	$WT = $request->WT;
            		$batch = $request->batch_no;
            		$wo_id = $request->wo_id;
            	  DB::table('draw')
                	 ->where('Machine_no',$machine)
                   ->where('wo_no',$wo_id)
                   ->where('Melting_Batch_No',$batch)
                   ->update([
                              'Machine_no' => $machine,
                              'Melting_Batch_No' => $batch,
                              'wo_no' => $wo_id,
                              'Inlet_wire_size' => $Start_Size,
                              'Die_size' => $Die_Size,
                              'WT' => $WT,
                              'End_Time' => $stop
                   ]);
                  exec("C:\python34\python C:\Users\admin\PycharmProjects\reset_draw_counters\move_draw_to_registers.py $machine");
              		return \App::make('redirect')->back();
            }//end stop
            return \App::make('redirect')->back();
          } //end else*/

  } //ending draw function

//dispay data format function
public function data(request $request)
{
      $q = intval($request->q);
      $dflag=0;

      if($q != "no")
      {
          $cw_array=DB::table('work_orders')
                  ->where('WO_status','pending')
                  ->get();
          //print($cw_array);
          //assuming there would be on ly one row whose end_time is zero for that Machine_no
          //logic can be changed
          $array = DB::table('draw')
                  ->where('Machine_no',$q)
                  ->where('End_Time',"0")
                  ->get();
          if(count($array) > 0)
          {
            $dflag=1;
          }
          $compositions = DB::table('compositions')
                                      ->get();
          foreach ($compositions as $key => $value)
          {
            $composition_list[] = $compositions[$key]->compo_name;
            if($dflag == 1)
            {
              if($compositions[$key]->compo_name == $array[0]->Melting_Batch_No)
              {
                $density = $compositions[$key]->density;
              }
            }
          }
          echo "<center><form method='post' action='{{action('DrawController@index')}}'><table style='font-size:30;'>
        	<tr>";
        	echo "<th><center>मशीन न.<br>(Machine No)</center></th>";
        	echo "<th><center>गलाइ न.<br>Melting No*</center></th>";
        	echo "<th><center>वर्क आर्डर न.<br>Wo No*</center></th>";
        	echo "<th><center>स्टार्ट साइज<br>Inlet wire Size</center></th>
        	</tr>";
        	if($dflag == 1)
        	{
        		foreach($array AS $key => $value)
        		{
        			echo "<tr>";
        			echo "<td><center><input type='number' name='machine_no' value='".$q."' readonly style='height:40px; width:80%; font-size:24;'></center></td>";
        			echo "<td><center><input type='text' name='batch_no' value='".$array[$key]->Melting_Batch_No."' required style='height:40px; width:80%; font-size:24;'></center></td>";
    					echo "<td><center><select name='wo_id' style='height:40px; width:100%; font-size:24;'>";
    					$round_wo1 = $array[$key]->wo_no % 1000;
    					echo "<option value='".$array[$key]->wo_no."'>".$round_wo1."</option>";
    					echo "<option value='0'>0(test)</option>";
              foreach ($cw_array as $key1 => $value1)
    					{
    						$round_wo = $cw_array[$key1]->id % 1000;
    						echo "<option value=".$cw_array[$key1]->id." >".$round_wo."</option>";
    					}
    					echo "</select></center></td>";
        			echo "<td><center><input type='number' step='0.01' name='Start_Size' value='".$array[$key]->Inlet_wire_size."' required style='height:40px; width:80%; font-size:24;'></center></td>";
            	echo "</tr>";
        		}//end foreach
        	}//end if

        	else
        	{
        		echo "<tr>";
        		echo "<td><center><input type='number' name='machine_no' value='".$q."' readonly style='height:40px; width:80%; font-size:24;'></center></td>";
            echo "<td><select name='batch_no' style='width:150px; height:50px;' required>";
            for($i = 0; $i < count($composition_list);$i++){
            echo "<option value=".$composition_list[$i].">".$composition_list[$i]."</option>";
            }
            echo "</select></center></td>";
        		#echo "<td><center><input type='number' name='batch_no' required style='height:40px; width:80%; font-size:24;'></center></td>";
      			echo "<td><center><select name='wo_id' required style='height:40px; width:80%; font-size:24;'>";
      			//echo "<option value='no'>Select WO</option>";
      			echo "<option value='0'>0(test)</option>";
      			foreach ($cw_array as $key1 => $value)
      			{
      				$round_wo = $cw_array[$key1]->id % 1000;
      				echo "<option value=".$cw_array[$key1]->id." >".$round_wo."</option>";
      			}
      			echo "</select></center></td>";
        		echo "<td><center><input type='number' step='0.01' name='Start_Size' required style='height:40px; width:80%; font-size:24;'></center></td>";
      		  echo "</tr>";
        	}//end else
        	echo "</table>";
        	echo "<table style='font-size:30;'>
        	<tr>
        	<th><center>डाई साइज<br>Die Size</center></th>
        	<th><center>वजन<br>WT</center></th>
        	<th><center>Start/End</center></th>
        	</tr>";
        	if($dflag == 1)
        	{
            $draw_counter_data = DB::table('draw_counters_5sec')->where('DRAW_COUNTER_ID',1)->get();
            //print($draw_counter_data);
            $counter[1]= $draw_counter_data[0]->COUNT_1;
            $counter[2]= $draw_counter_data[0]->COUNT_2;
            $counter[3]= $draw_counter_data[0]->COUNT_3;
            $counter[4]= $draw_counter_data[0]->COUNT_4;
            $counter[5]= $draw_counter_data[0]->COUNT_5;
            $counter[6]= $draw_counter_data[0]->COUNT_6;
            $counter[7]= $draw_counter_data[0]->COUNT_7;
            $counter[8]= $draw_counter_data[0]->COUNT_8;
            #$draw_data[0]->WT
            //print_r($draw_data);
            $draw_config = DB::table('draw_config')
                    ->where('Machine_no',$q)
                    ->get();
        		foreach($array AS $key => $value)
        		{
              //length in thou = count * circumference = count * pi * diameter
              if($array[$key]->Die_size > 15)
              {
                $diameter_of_die = $array[$key]->Die_size / 39.37;
              }
              else {
                $diameter_of_die = $array[$key]->Die_size;
              }
              $length_of_wire = $counter[$q] * $draw_config[0]->multi_factor* 3.14 * $draw_config[0]->circumference;
              $weight_of_wire_in_gms = round($length_of_wire * 3.14 * $diameter_of_die * $diameter_of_die *  $density / 4000,2);
              $weight_of_wire = round($weight_of_wire_in_gms/1000);
              echo "<tr>";
        			echo "<td><center><input type='number' name='Die_Size' step='0.01' value='".$array[$key]->Die_size."' style='height:40px; width:80%; font-size:24;' required></center></td>";
        			echo "<td><center><input type='number' step='0.01' name='WT' value='".$weight_of_wire."' style='height:40px; width:80%; font-size:24;'></center></td>";
        			echo "<td><center><input type='submit' name='Stop' class='Stop' style='height:40px; width:100%; font-size:24;' value='Stop/ख़तम'></button></center></td>";
        			echo "</tr>";
        		}//end foreach
        	}//end if
        	else
        	{
        		echo "<tr>";
        		echo "<td><center><input type='number' name='Die_Size' step='0.01' required style='height:40px; width:80%; font-size:24;'></center></td>";
        		echo "<td><center><input type='number' step='0.01' name='WT' style='height:40px; width:80%; font-size:24;'></center></td>";
        		echo "<td><center><input type='submit' name='Start' class='Start' style='height:40px; width:100%; font-size:24;' value='Start/शुरू'></button></center></td>";
        		echo "</tr>";
        	}//end else
        	echo "</table>";
        	echo "</center>";
          echo "</form>";
      }//end q
}//end data function
/*
// 18-09-2021 Priyanshu : adding the functionality for draw planning

public function planning (request $request)
{
      error_reporting(0);
      $flag=0;
      $draw_data = DB::table('draw')
                        ->whereIn('draw_id',DB::table('draw')->addSelect(DB::raw('Max(draw_id) as total'))
                        ->groupBy(DB::raw("Machine_No")))
                        ->orderBy("Machine_No",'asc')
                        ->get();
      if(count($draw_data) > 0)
      {
        $flag=1;
      }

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
           return view('draw.index',compact('draw_data','flag','access_pages','sub_type'));
        }
      //on submit code
      else
      {
        //on start button insert data
        if(isset($request->Start))
        {
              $date = new DateTime(null, new DateTimezone("Asia/Kolkata"));
              $Start = $date->format('H:i a');
              $machine = $request->machine_no;
              $Start_Size = $request->Start_Size;
              $Die_Size = $request->Die_Size;
              if($request->WT == '')
              {
                  $WT = 0;
              }
              else
              {
                // code...
                  $WT = $request->WT;
              }

              $batch = $request->batch_no;
              $wo_id = $request->wo_id;
              if($wo_id == "no")
                {
                  echo "<script>alert('Select any Wo');</script>";
                  //return \App::make('redirect')->back();
                }
                else
                {
                  DB::insert('insert into draw (Machine_no,Melting_Batch_No,wo_no,Inlet_wire_size,Die_size,WT,Start_Time)
                                                values(?,?,?,?,?,?,?)',[$machine,$batch,$wo_id,$Start_Size,$Die_Size,$WT,$Start]);
                 return \App::make('redirect')->back();

                }
                exec("C:\python34\python C:\Users\admin\PycharmProjects\reset_draw_counters\reset_draw_counters.py $machine");
          }//end start button

        //on stop button update data
        if(isset($request->Stop))
        {

            $date = new DateTime(null, new DateTimezone("Asia/Kolkata"));
            $stop = $date->format('H:i a');
            $machine = $request->machine_no;
            $Start_Size = $request->Start_Size;
            $Die_Size = $request->Die_Size;
            $WT = $request->WT;
            $batch = $request->batch_no;
            $wo_id = $request->wo_id;
            DB::table('draw')
               ->where('Machine_no',$machine)
               ->where('wo_no',$wo_id)
               ->where('Melting_Batch_No',$batch)
               ->update([
                          'Machine_no' => $machine,
                          'Melting_Batch_No' => $batch,
                          'wo_no' => $wo_id,
                          'Inlet_wire_size' => $Start_Size,
                          'Die_size' => $Die_Size,
                          'WT' => $WT,
                          'End_Time' => $stop
               ]);
              exec("C:\python34\python C:\Users\admin\PycharmProjects\reset_draw_counters\move_draw_to_registers.py $machine");
              return \App::make('redirect')->back();
        }//end stop
        return \App::make('redirect')->back();
      } //end else*/
/*
} //ending of planning draw function */

//date wise  display draw record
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
      return view('Draw.record',compact('access_pages','sub_type'));
    }
    else
    {
        //on submit
        if($request->submit == 'Clear Selection')
        {
          echo "<script>window.location.replace('/Draw/record')</script>";
        }
                      if($request->from == "" && $request->to != "" )
                          {
                                  $date = date("Y-m-d");
                                  $record=DB::table('draw')
                                        ->where('Time','like',$date.'%')
                                        ->get();
                                      $n=0;
                                    //print_r($record);
                          }
                          elseif($request->to == "" && $request->from != "")
                          {
                                    $record=DB::table('draw')
                                          ->where('Time','like',$request->from.'%')
                                          ->get();
                              $n=0;

                          }

                          elseif($request->from != "" && $request->to != "")
                          {
                              if($request->from < $request->to)
                              {


                                $record=DB::table('draw')
                                       ->whereBetween('Time', array("$request->from 00:00:00","$request->to 23:59:59"))
                                        ->get();
                                  $n=0;
                              }
                              else
                              {
                                echo "<script>alert('To Date થી From Date ઓછી હોવી જોઈએ');
                                      window.location.replace('/Draw/record');
                                </script>";
                              }
                          } //endelseif
                        else
                        {
                           $flag=1;
                        }
                  $from = $request->from;
                  $to = $request->to;
                 return view('Draw.record',compact('record','flag','n','from','to','access_pages','sub_type'));
    }
}

}//end controller
