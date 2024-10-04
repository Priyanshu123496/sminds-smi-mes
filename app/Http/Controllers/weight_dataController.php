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

 //Anjali omkar 2-05-22:SMI-130 :  weight calibration Screen Controller file
 
class weight_dataController extends Controller
{
  //Anjali omkar 2-05-22 : SMI-144 : Create screen weight_calibration_report
  public function index(request $request)
  {
    $pending_mso = 0;

    if($request->isMethod('get'))
        {
            return view('weight_data.index' , compact('pending_mso'));
        }
    else{
            $weighing_scale_no = $request->d_id;
            $parameter1        = $request->parameter1;
            $parameter2        = $request->parameter2;
            $parameter3        = $request->parameter3;
            $sensor_weight     = $request->sensor_weight;
            $manual_weight     = $request->manual_weight;

            DB::insert('insert into weight_entry 
                        (
                            weighing_scale_no, 
                            parameter1, 
                            parameter2, 
                            parameter3, 
                            sensor_weight, 
                            manual_weight
                        )
                        values 
                        (
                            ?, ?, ?, ?, ?, ?
                        )
                        ', 
                        [
                        $weighing_scale_no, 
                        $parameter1, 
                        $parameter2, 
                        $parameter3, 
                        $sensor_weight, 
                        $manual_weight
                        ]);

                        return \App::make('redirect')->back();

        }     

  }
  //=================================================================================

  public function list(request $request)
  {
        $pending_mso = 0;
          
    
            if($request->isMethod('get'))
            {
                $fromdate = $todate = '';  
                $weight_entry_data = '';
                $weighing_scale_no = '';

                return view('weight_data.list', compact('weight_entry_data' , 'fromdate' , 'todate' , 'weighing_scale_no'));
            }
            else
            {
                //dd($request);
                    $weighing_scale_no = $request->d_id;
                    $fromdate = $request->fromdate;
                    $todate   = $request->todate;

                    $weight_entry_data = DB::table('weight_entry')
                    ->where('id', '>' , 0);
        
                    if($weighing_scale_no !='')
                        {
                            $weight_entry_data->where('weighing_scale_no', '=' , $weighing_scale_no);
                        }
                    if($fromdate != '' &&  $todate=='')
                        {
                        $weight_entry_data->whereBetween('created_at',array($fromdate.' 00:00:00',$fromdate.' 23:59:59'));
                        }    
                    else if($fromdate =='' && $todate !='')
                        {
                            $weight_entry_data->whereBetween('created_at',array($todate.' 00:00:00',$todate.' 23:59:59'));
                        }  
                    else if($fromdate !='' && $todate !='')
                        {
                            $weight_entry_data->whereBetween('created_at',array($fromdate.' 00:00:00',$todate.' 23:59:59'));
                        }     
        
                    $weight_entry_data = $weight_entry_data
                                    ->orderBy('created_at', 'asc')                                                            
                                    ->get();

                    return view('weight_data.list', compact('weight_entry_data' , 'fromdate' , 'todate' , 'weighing_scale_no'));                


            }    
  }

  //===============================================================================================================================

}  