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
 
class WeightCalibrationController extends Controller
{
  //Anjali omkar 2-05-22 : SMI-144 : Create screen weight_calibration_report
  public function weight_calibration_report(request $request)
  {
    $pending_mso = 0;

    if($request->isMethod('get'))
         {
          $fromdate = '';
          $todate   = '';
          $wt_calibrate_qry = DB::select(DB::raw("SELECT * FROM  weight_calibrate ORDER BY id DESC")); 
         
          return view('WeightCalibration.weight_calibration_report' , compact('pending_mso','fromdate', 'todate','wt_calibrate_qry'));
         }
    else {
          $fromdate    = $request->from;
          $todate      = $request->to;

          $qry_txt  = "SELECT * FROM  weight_calibrate WHERE 1";

          if($fromdate != '' && $todate != '')
          {
          $qry_txt.=  " AND date(`timestamp`) BETWEEN '".$fromdate."' AND '".$todate."' ";
          }

          $qry_txt.= " ORDER BY id DESC";
          
          $wt_calibrate_qry =  DB::select(DB::raw($qry_txt));

          return view('WeightCalibration.weight_calibration_report' , compact('pending_mso','fromdate', 'todate','wt_calibrate_qry'));
          //return \App::make('redirect')->back();
         }     
  }


  public function index(request $request)
    { 
         $pending_mso = 0;
         $weight_OnWeighingScaleArr = array(20 , 40 , 60 , 80);
         if($request->isMethod('get'))
         {
          return view('WeightCalibration.index' , compact('weight_OnWeighingScaleArr' , 'pending_mso'));
         }
         else
         {
          // dd($request);
           $deviceid                 = $request->deviceid;
           $weight_on_weighingscale  = $request->weight_on_weighingscale;
           $weight_beforecalibration = $request->weight_beforecalibration;
           $weight_aftercalibration  = $request->weight_aftercalibration;
           
	   $weight_beforecalibration_senser  = $request->weight_beforecalibration_senser;
           $weight_aftercalibration_senser  = $request->weight_aftercalibration_senser;
           $tare                     = $request->tare;

           DB::insert('insert into weight_calibrate(deviceid , weight_on_weighingscale ,  weight_beforecalibration , 	weight_aftercalibration , tare ,  weight_beforecalibration_senser , weight_aftercalibration_senser) values(?,?,?,?,?,?,?)',
           [$deviceid , $weight_on_weighingscale  , $weight_beforecalibration , $weight_aftercalibration , $tare  , $weight_beforecalibration_senser ,  $weight_aftercalibration_senser ]);

           return \App::make('redirect')->back();
         }
        
      
    }
}        
