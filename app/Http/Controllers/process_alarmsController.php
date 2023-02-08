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
     

     $alarms_process_data = DB::table('allprocess_alarms_m')                                              
                        ->groupBy('process_name')
                        ->WHERE('process_name', 'Melting') 
                        ->get();   
                        
                        
     $annealing_status_data = DB::table('annealing')    
                               ->orderBy('an_id' , 'DESC')
                               ->take(1)
                               ->get();
     $annealing_status     = $annealing_status_data[0]->status;
     $current_annealing_id = $annealing_status_data[0]->an_id;

        
      
      $QRY_TXT = "SELECT allprocess_alarms_m.hindi_process_name , allprocess_alarms_m.id  as mid , allprocess_alarms_m.process_name as mprocess ,
                  allprocess_alarms_m.process_alarm_name as malarm ,  allprocess_alarms_m.param1 as mparam1 ,
                  allprocess_alarms_m.param2 as mparam2 , allprocess_alarms_trs.* , CASE WHEN alarm_status = 'alarm_raised' THEN 'red' 
                  WHEN alarm_status = 'alarm_acknowledged' THEN 'orange' ELSE 'green' END AS COLORCODE 
                  FROM allprocess_alarms_m 
                  LEFT JOIN `allprocess_alarms_trs` ON allprocess_alarms_trs.`alarm_id` = allprocess_alarms_m.id
                  WHERE allprocess_alarms_m.process_name = 'Melting'";
    
      $alarms_mrs_data =  DB::select(DB::raw($QRY_TXT));
                        

    if ($request->isMethod('get'))
     {                    
        return view('process_alarms.index',compact('alarms_process_data','pending_mso'  , 'alarms_mrs_data'));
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
           // dd($request);
           $Process_Name = $request->processcmb;
           $list_data = DB::table('allprocess_alarms_m')
                           ->where('process_name', $Process_Name)
                           ->get();
           return view('process_alarms.process_alarms_m',compact('process_data' , 'pending_mso' , 'list_data','Process_Name'));                

         }               

   } 
}    