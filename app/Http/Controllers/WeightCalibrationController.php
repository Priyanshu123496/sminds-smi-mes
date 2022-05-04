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
           //dd($request);
           $deviceid                 = $request->deviceid;
           $weight_on_weighingscale  = $request->weight_on_weighingscale;
           $weight_beforecalibration = $request->weight_beforecalibration;
           $weight_aftercalibration  = $request->weight_aftercalibration;

           DB::insert('insert into weight_calibrate(deviceid , weight_on_weighingscale ,  weight_beforecalibration , 	weight_aftercalibration)
           values(?,?,?,?)',
           [$deviceid , $weight_on_weighingscale  , $weight_beforecalibration , $weight_aftercalibration ]);

           return \App::make('redirect')->back();
         }
        
      
    }
}        