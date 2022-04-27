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

class EnergyValueController extends Controller
{
   //Anjali Omkar : 21-04-2022 : SMI-129
   public function melting_energygraph (request $request)
   { 
        //ini_set('memory_limit', '-1'); 

        $meltingBatchNo = DB::table('melting_temperature_data')
                              ->groupBy('MELTING_BATCH_NO') 
                              ->get();

        $pending_mso = 0;
        if ($request->isMethod('get'))
        {
            $fromdate = '';
            $todate   = '';
            $batch_no = '';
            $flag = '';
            $fromtime = '';
            $totime = '';

            
           
            $mqry   = '' ; 

            $timeslotid = '';

            return view('meltingenergy.menergy',compact('timeslotid' , 'fromtime' , 'totime' ,'flag','fromdate','todate','pending_mso' , 'meltingBatchNo' , 'batch_no' , 'mqry' ));
        }
        else
        {
           $main = $request->submit;

           if($main == 'Display')
                {

                
                 // dd($request);
                                  $fromdate   = $request->from;
                                  $todate     = $request->to;
                                  
                                  $fromtime   = $request->fromtime;

                                  $totime     = $request->totime;
                                
                                  $batch_no   = $request->batchno;

                                  $timeslotid = $request->timecmb;

                                  $flagtodate = 0;

                                  if($fromtime == '')          // if user didnt select then use this fromtime
                                      {
                                        $fromtime = '00:00';       // hours/minutes
                                      }
                                  if($totime == '')            // if user didnt select then use this totime
                                      {
                                        $totime = '23:59';         // hours/minutes
                                      }       

                                  if($fromdate == '' &&  $todate == ''  &&  $batch_no > 0)
                                  {
                                          $fromdateqry =  DB::select(DB::raw("SELECT date(`TIME_MTD`) AS tempdate , MIN(`TIME_MTD`) as 'MINFROMTIME' , MAX(`TIME_MTD`) as 'MAXFROMTIME'  FROM `melting_temperature_data` WHERE `MELTING_BATCH_NO`=".$batch_no));              
                                          $time_mtd_date       = $fromdateqry[0]->tempdate; // fetch date from time_mtd
                                          if($fromtime == '') 
                                          {
                                            $FROMTIME    = $fromdateqry[0]->MINFROMTIME;
                                          }
                                          else
                                          {
                                            $FROMTIME    = $time_mtd_date.' '.$fromtime.':'.'00';  
                                          }
                                          if($totime == '') 
                                          {
                                          $TOTIME      = $fromdateqry[0]->MAXFROMTIME;
                                          }
                                          else
                                          {
                                            $TOTIME   = $time_mtd_date.' '.$totime.':'.'59';       // 59 - seconds
                                          }
                                   
                                  }
                                  else if($fromdate == '' &&  $todate != ''  &&  $batch_no > 0)
                                  {
                                    
                                    $fromdateqry =  DB::select(DB::raw("SELECT date(`TIME_MTD`) AS tempdate  , MIN(`TIME_MTD`) as 'MINFROMTIME'  FROM `melting_temperature_data` WHERE `MELTING_BATCH_NO`=".$batch_no));              
                                    $time_mtd_date       = $fromdateqry[0]->tempdate; 
                                    if($fromtime == '') 
                                    {
                                      $FROMTIME    = $fromdateqry[0]->MINFROMTIME;
                                    }
                                    else
                                    {
                                      $FROMTIME    = $time_mtd_date.' '.$fromtime.':'.'00';  
                                    }

                                    $TOTIME      = $todate.' '.$totime.':'.'59';
                                  
                                  }
                                  else if($fromdate != '' && $todate == '')
                                  { 
                                    
                                      $FROMTIME = $fromdate.' '.$fromtime.':'.'00';   // 00 - seconds

                                      $todate = date('Y-m-d');                                                                    

                                      $TOTIME   = $todate.' '.$totime.':'.'59';       // 59 - seconds

                                  }  
                                  else
                                  {
                                    $FROMTIME = $fromdate.' '.$fromtime.':'.'00';   // 00 - seconds
                                    $TOTIME   = $todate.' '.$totime.':'.'59';       // 59 - seconds

                                  }

                                  if($timeslotid == 1)
                                    {
                                      $mintsdiff = 10;   
                                    }
                                  if($timeslotid == 2)
                                    {
                                      $mintsdiff = 15;   
                                    } 
                                  if($timeslotid == 3)
                                    {
                                      $mintsdiff = 30;   
                                    }    
                                  if($timeslotid == 4)
                                    {
                                      $mintsdiff = 60;   
                                    }   
                                  
                                  //  $FROMTIME1 =  date('Y-m-d H:i:s', strtotime($FROMTIME)); 
                                  //  $TOTIME1   =  date('Y-m-d H:i:s', strtotime($TOTIME)); 

                                  // mqry variable to hold all energy value data
                                  $mqry = DB::table('melting_temperature_data');
                                  if($batch_no !='')
                                  {
                                    $mqry->where('MELTING_BATCH_NO' , $batch_no);
                                  }
                                  if($FROMTIME !='')
                                  {
                                    $mqry->where('TIME_MTD' , '>=', $FROMTIME ) ;
                                  }          
                                 
                                  $mqry->where('TIME_MTD' , '<=', $TOTIME);

                                  $mqry->orderBy('TIME_MTD','ASC');
                                  $mqry = $mqry->get();

                                  $flag = count($mqry);                                
                                                                   
                                  return view('meltingenergy.menergy',compact('fromtime' , 'totime' ,'timeslotid','FROMTIME', 'TOTIME' , 'mqry','fromdate','todate','pending_mso' , 'meltingBatchNo' , 'batch_no' , 'flag'));             
                                                   
                }
        }
   } 

}    