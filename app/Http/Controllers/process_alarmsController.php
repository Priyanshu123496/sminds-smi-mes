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
use MAIL;
use Auth;

class process_alarmsController extends Controller
{
   public function index(request $request)
   {
    $pending_mso = 0;
    header("refresh: 60");

    $Melting_SV_max_data = DB::table('melting_temperature_data')
                            ->orderBy('id', 'DESC')
                            ->take(1)
                            ->get();

    $sql_casting_water_parameters =  DB::table('melting_water_data_5sec')
                                      ->orderBy('TIME_WD' , 'DESC')
                                      ->take(1)
                                      ->get();
    $sql3 = DB::table('melting_temperature_data_5sec')
            ->orderBy('TIME_MTD' , 'DESC')
            ->take(1)
            ->get();

    $compo_data = DB::table('melting_batch_wt')
            ->orderBy('melting_ba_wid' , 'DESC')
            ->take(1)
            ->get();

   $melting_composition = $compo_data[0]->compo;

   $melting_sv_set_m_data  =  DB::table('melting_sv_set_m')
                     ->where('composition' , $melting_composition)
                     ->get();



     $alarms_process_data = DB::table('allprocess_alarms_m')
                        ->groupBy('process_name')
                        ->orderBy('process_name' , 'DESC')
                        ->get();


     $annealing_status_data = DB::table('annealing')
                               ->orderBy('an_id' , 'DESC')
                               ->take(1)
                               ->get();
     $annealing_status     = $annealing_status_data[0]->status;
     $current_annealing_id = $annealing_status_data[0]->an_id;


    $QRY_TXT = "Select b.hindi_process_name , b.mid ,mprocess ,b.malarm , b.mparam1,b.mparam2, b.mid1,alarm_status,program_input
    From
    (
    SELECT  m.hindi_process_name , m.id  as mid ,
                    m.process_name as mprocess ,
                    m.process_alarm_name as malarm ,  m.param1 as mparam1,  m.param2 as mparam2, max(T.id) as mid1
                    FROM allprocess_alarms_m AS m
                    LEFT JOIN allprocess_alarms_trs  AS T  ON T.alarm_id = m.id
                    GROUP BY m.hindi_process_name , m.id,
                    m.process_name  ,
                    m.process_alarm_name ,  m.param1,
                    m.param2
     ) as b left outer join allprocess_alarms_trs  AS Ts on Ts.alarm_id= b.mid and b.mid1=Ts.id
     where b.mid < 17 OR b.mid > 24
     Group by b.hindi_process_name , b.mid ,mprocess ,b.malarm , b.mparam1, b.mparam2, b.mid1,alarm_status,program_input
     ORDER BY b.mid";


      $alarms_mrs_data =  DB::select(DB::raw($QRY_TXT));


    if ($request->isMethod('get'))
     {
      return view('process_alarms.index',compact('Melting_SV_max_data','melting_sv_set_m_data','sql3', 'sql_casting_water_parameters' ,'alarms_process_data','pending_mso'  , 'alarms_mrs_data'));
    }
    else
    {


      foreach ($request->submit AS $value)
       {
         $Posted_trs_id = $value;
            date_default_timezone_set('Asia/Kolkata');
            $ack_time = date("Y-m-d H:i:s");

            DB::table('allprocess_alarms_trs')
            ->where('id', $Posted_trs_id)
            ->update(['alarm_ack_time' => $ack_time , 'alarm_status' => 'alarm_acknowledged' ]);


       }

       echo"<script>
                   alert('अलार्म  पता चल गया ' );
                   window.location.replace('/process_alarms');
      </script>";


       //return \App::make('redirect')->back();

    }
   }

   //======================== Anjali Omkar : 04-02-2022 : Display all Alarms Master screen =====================================================================
   public function process_alarms_m(request $request)
   {
      $pending_mso = 0;


      $qry_txt      = "SELECT DISTINCT process_name FROM allprocess_alarms_m WHERE 1";
      $process_data =  DB::select(DB::raw($qry_txt));


      if($request->isMethod('get'))
         {
            $list_data = DB::table('allprocess_alarms_m')
            ->get();

            $Process_Name = '';

           return view('process_alarms.process_alarms_m',compact('process_data' , 'pending_mso' , 'list_data' ,'Process_Name'));
         }
      else
         {
           //dd($request);
           if($request->submit == 'Save')
           {
             $counter = count($request->param1);
             for($i = 1 ; $i <= $counter ; $i++)
                {
                     $temp_alarmid = $request->alarmidArr[$i];
                     $param1 = $request->param1[$i];
                     if($param1 != 'NA')
                     {
                        DB::table('allprocess_alarms_m')
                                 ->where('id',$temp_alarmid)
                                 ->update(['param1' => $param1 ]);
                     }
                     $param2 = $request->param2[$i];
                     if($param2 != 'NA')
                     {
                        DB::table('allprocess_alarms_m')
                                 ->where('id',$temp_alarmid)
                                 ->update(['param2' => $param2 ]);
                     }

                }
                return \App::make('redirect')->back();

           }
           else
           {
            $Process_Name = $request->processcmb;
            $list_data = DB::table('allprocess_alarms_m')
                            ->where('process_name', $Process_Name)
                            ->get();
            return view('process_alarms.process_alarms_m',compact('process_data' , 'pending_mso' , 'list_data','Process_Name'));

           }

         }

   }
}
