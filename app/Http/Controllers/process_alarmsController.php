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
   /*  $alarms_trs_data = DB::table('allprocess_alarms_trs')  
                        ->leftjoin('allprocess_alarms_m', 'allprocess_alarms_trs.alarm_id' , '=' , 'allprocess_alarms_m.id')                     
                        ->groupBy('alarm_id')                       
                        ->get(); */

     $qry_txt = "SELECT allprocess_alarms_trs.* , allprocess_alarms_m.id AS MasterID , allprocess_alarms_m.process_name ,
                 allprocess_alarms_m.process_alarm_name , allprocess_alarms_m.alarm_msg , allprocess_alarms_m.shopfloor_msg
                 FROM allprocess_alarms_trs
                 LEFT JOIN allprocess_alarms_m ON allprocess_alarms_trs.alarm_id = allprocess_alarms_m.id 
                 WHERE alarm_status = 'alarm_raised' "  ;                 
     $alarms_trs_data =  DB::select(DB::raw($qry_txt));

    $alarms_mrs_data = DB::table('allprocess_alarms_m')  
                        ->whereIn('id', function ($query) {
                            $query->select('alarm_id')->from('allprocess_alarms_trs');
                            })                        
                        ->groupBy('process_name')
                        ->get();      

    if ($request->isMethod('get'))
     {                    
        return view('process_alarms.index',compact('pending_mso' , 'alarms_trs_data' , 'alarms_mrs_data'));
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
       return \App::make('redirect')->back();
     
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