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
/*
        This controller is created for generating melting_weight,melting,and melting analysis pages
        the functionality of this page are:

        - entry record of melting data
        - getting proper weight of material for melting
        -datewise showing melting record

      Developer :1) Jagruti Gohel

@copyright of Super Metal Indurstries

*/
class meltingController extends Controller
{
    //======================================================================================
    public function get_copper_per(request $request)
    {
        $compo_name = $request->q;

        $compo_data = DB::table('compositions')
                      ->where('compo_name' , $compo_name)
                      ->get();

        $per =  $compo_data[0]->cu;       
        
        if($per == '' || $per <= 0)
          {
            $per = 0;
          }

          echo $per;

    } 

    //======================================================================================

    public function getBatchNos(request $request)
    {

		$vfromdate =  $request->vfromdate;
    $vfromtime =  $request->vfromtime;

    $vtodate   =  $request->vtodate;
    $vtotime   =  $request->vtotime;


     if($vfromtime == '-1' ||  $vfromtime ==-1)
        {
          $vfromtime = '00:00:00';
        }
     else
        {
          $vfromtime = $vfromtime.':00';
        }

     if($vtotime == '-1' ||  $vtotime ==-1)
        {
          $vtotime   = '23:59:59';
        }
     else
        {
          $vtotime   = $vtotime.':59';
        }

     $qry_txt = DB::table('melting_temperature_data');
     $qry_txt->select(DB::raw('MELTING_ID as MELTING_ID'));
     $qry_txt->where('MELTING_ID','!=', 0);

            if($vfromdate == "" && $vtodate !='')
            {
              $qry_txt->whereBetween('TIME_MTD', array($vtodate." ".$vfromtime , $vtodate." ".$vtotime));
            }

            if($vfromdate != "" && $vtodate =='')
            {
              $qry_txt->whereBetween('TIME_MTD', array($vfromdate." ".$vfromtime , $vfromdate." ".$vtotime));
            }

            if($vfromdate != "" && $vtodate !='')
            {
              $qry_txt->whereBetween('TIME_MTD', array($vfromdate." ".$vfromtime , $vtodate." ".$vtotime));
            }

            $qry_txt->groupBy('MELTING_ID');
            $qry_txt->orderBy('MELTING_ID');


            $batch_no_data = $qry_txt->get();

            echo $batch_no_data;

    }
    //======================================================================================
    //Anjali Omkar:24-12-2022 molten sv pv alarm ack
    public function svpv_alarm_setack(request $request)
    {
      $pending_mso  = 0;
        if($request->isMethod('get'))
          {
            $svpvdata   =  DB::table('svpv_alarm_set')
            ->orderBy('id' , 'DESC')
            ->take(1)
            ->get();

              return view('melting.svpv_alarm_setack', compact('pending_mso' , 'svpvdata'));
          }
        else
          {
              $qry_text    = "SELECT MAX(id) AS Maxid FROM svpv_alarm_set";
              $maxrec_data =  DB::select(DB::raw($qry_text));

              date_default_timezone_set('Asia/Kolkata');
              $ack_time = date("Y-m-d H:i:s");

              DB::table('svpv_alarm_set')
              ->where('id', $maxrec_data[0]->Maxid)
              ->update(['alarm_ackd_timestamp' => $ack_time , 'status' => 'alarm_acknowledged' ]);

              return \App::make('redirect')->back();
          }
    }
  //===========================================================================================================================

    //Anjali  Omkar : 23:12:2022 casting id wise melting data analysis
    public function batch_melting_data_analysis(request $request)
    {
      $pending_mso  = 0;

      $qry_txt  = "SELECT DISTINCT MELTING_ID FROM melting_temperature_data WHERE MELTING_ID > 0 ORDER BY MELTING_ID DESC";

      $batch_no =  DB::select(DB::raw($qry_txt));

        if($request->isMethod('get'))
          {
            error_reporting(0);
            $posted_batch_no = 0;
            $fromdate = '';
            $todate   = '';
            $flag = '';
            $fromtime = '';
            $totime = '';

            return view('melting.batch_melting_data_analysis', compact('fromdate' , 'todate' , 'fromtime' , 'totime', 'pending_mso', 'batch_no' ,  'posted_batch_no' ));
          }
        else
          {
             // dd($request);
             $recordexistsFlag = 0;
             $FROMTIME = '';
             $TOTIME   = '';
             $posted_batch_no = $request->batchnocmb;

             $fromdate   = $request->from;
             $todate     = $request->to;

             $fromtime   = $request->fromtime;

             $totime     = $request->totime;


             if($fromdate == '' &&  $todate == '')
                {
                      $qtxt = "SELECT MIN(date(TIME_MTD)) AS mindate ,  MAX(date(TIME_MTD)) AS maxdate , MIN(`TIME_MTD`) as 'MINFROMTIME' , MAX(`TIME_MTD`) as 'MAXFROMTIME'  FROM melting_temperature_data WHERE 1 ";
                      if($posted_batch_no !='' && $posted_batch_no > 0)
                      {
                        $qtxt.= " AND MELTING_ID =".$posted_batch_no;
                      }


                      $fromdateqry =  DB::select(DB::raw($qtxt));

                      $mindate  = $fromdateqry[0]->mindate; // fetch date from time_mtd
                      $maxdate  = $fromdateqry[0]->maxdate;

                      if($fromdateqry[0]->MINFROMTIME)
                      {
                        if($fromtime == '')
                          {
                            $FROMTIME    = $fromdateqry[0]->MINFROMTIME;
                          }
                        else
                          {
                            $FROMTIME    = $mindate.' '.$fromtime.':'.'00';
                          }
                        if($totime == '')
                          {
                            $TOTIME      = $fromdateqry[0]->MAXFROMTIME;
                          }
                        else
                          {
                            $TOTIME   = $maxdate.' '.$totime.':'.'59';       // 59 - seconds
                          }
                          $recordexistsFlag = 1;
                      }
                      else
                      {
                          $recordexistsFlag = 0;
                      }


                }
            else if(($fromdate == '' &&  $todate != '') || ($fromdate != '' &&  $todate == ''))
                {
                 // echo 'in';
                                          if($fromdate == '' &&  $todate != '') {$temp_fdate = $todate ;}

                                          if($fromdate != '' &&  $todate == '') {$temp_fdate = $fromdate ;}


                                          $qry_text = "SELECT  MIN(`TIME_MTD`) as 'MINFROMTIME' , MAX(`TIME_MTD`) AS 'MAXTOTIME' FROM `melting_temperature_data` WHERE 1 AND date(`TIME_MTD`) ='".$temp_fdate."'";
                                          if($posted_batch_no !='' && $posted_batch_no > 0)
                                          {
                                            $qry_text.= " AND MELTING_ID =".$posted_batch_no."";
                                          }

                                          $fromdateqry    =  DB::select(DB::raw($qry_text));
                                          $time_mtd_date  =  $temp_fdate;

                                         //echo "SELECT  MIN(`TIME_MTD`) as 'MINFROMTIME' , MAX(`TIME_MTD`) AS 'MAXTOTIME' FROM `melting_temperature_data` WHERE `MELTING_ID`=".$posted_batch_no." AND date(`TIME_MTD`) ='".$temp_fdate."'";

                                         if($fromdateqry[0]->MINFROMTIME)
                                          {
                                            if($fromtime == '')
                                            {
                                              $FROMTIME    = $fromdateqry[0]->MINFROMTIME;
                                            }
                                            else
                                            {
                                              $FROMTIME    = $temp_fdate.' '.$fromtime.':'.'00';
                                            }

                                            if($totime == '')
                                            {
                                              $TOTIME = $fromdateqry[0]->MAXTOTIME;
                                            }
                                            else
                                            {
                                              $TOTIME = $temp_fdate.' '.$totime.':'.'59';
                                            }

                                            $recordexistsFlag = 1;
                                          }
                                          else
                                          {
                                            $recordexistsFlag = 0;
                                          }

                                        //  echo 'fqry'.$recordexistsFlag;
                                        // exit;


                }
           else if($fromdate != '' &&  $todate != '')
                {
                    if($fromtime == '')          // if user didnt select then use this fromtime
                        {
                          $fromtime = '00:00';       // hours/minutes
                        }
                    if($totime == '')            // if user didnt select then use this totime
                        {
                          $totime = '23:59';         // hours/minutes
                        }

                    $FROMTIME = $fromdate.' '.$fromtime.':'.'00';   // 00 - seconds
                    $TOTIME   = $todate.' '.$totime.':'.'59';       // 59 - seconds

                    $qry_txt = "SELECT  MIN(`TIME_MTD`) as 'MINFROMTIME' , MAX(`TIME_MTD`) AS 'MAXTOTIME'
                                FROM `melting_temperature_data` WHERE 1
                                AND (TIME_MTD) BETWEEN '".$FROMTIME."' AND '".$TOTIME."'";

                    if($posted_batch_no !='' && $posted_batch_no > 0)
                      {
                        $qry_txt.= " AND MELTING_ID =".$posted_batch_no."";
                      }

                    $fromdateqry  =  DB::select(DB::raw($qry_txt));

                    if($fromdateqry[0]->MINFROMTIME)
                          {
                            $recordexistsFlag = 1;
                          }
                    else {
                           $recordexistsFlag = 0;
                         }
                }





              if($recordexistsFlag)
              {
                $check_m_data_rs = DB::table('melting_temperature_data');
                if($posted_batch_no !='' && $posted_batch_no > 0)
                      {
                        $check_m_data_rs->where('MELTING_ID' , $posted_batch_no);
                      }
                $check_m_data_rs->where('TIME_MTD' , '>=', $FROMTIME ) ;
                $check_m_data_rs->where('TIME_MTD' , '<=', $TOTIME ) ;
                $check_m_data_rs->orderBy('TIME_MTD','ASC');
                $check_m_data =  $check_m_data_rs->get();
                $flag = 1;
              }
              else
              {
                $flag = 0;
              }




              if($flag > 0)
              {
             // echo 'flag>0';
             // echo $FROMTIME; echo '<br>'; echo $TOTIME; echo '<br>';
              $datetime1       = new DateTime($FROMTIME);
              $datetime2       = new DateTime($TOTIME);
              $interval        = $datetime1->diff($datetime2);

              //print_r($interval);
                $days =  $interval->d;
                $hrs  =   $interval->h ;//($interval->days * 24) + $interval->h;
                $mins =  $interval->i;
                if($days > 0)
                {
                  $timespan_txt    = $days.' day(s) '.$hrs.' hour(s) '.$mins.' minute(s)';
                }
                else
                {
                  $timespan_txt    = $hrs.' hour(s) '.$mins.' minute(s)';
                }



               // $interval->format('%h hour(s) %i minute(s)');



              $TimeStampQry =  DB::table('melting_temperature_data');
              //$TimeStampQry->select('TIME_MTD');
              if($posted_batch_no !='' && $posted_batch_no > 0)
                      {
                        $TimeStampQry->where('MELTING_ID' , $posted_batch_no);
                      }
                      $TimeStampQry->where('TIME_MTD' , '>=', $FROMTIME );
                      $TimeStampQry->where('TIME_MTD' , '<=', $TOTIME );
                      $TimeStampQry->orderBy('TIME_MTD','ASC');
                      $TimeStampQry =  $TimeStampQry->get();



              $MOLTEN_PVQry =  DB::table('melting_temperature_data');
              //$MOLTEN_PVQry->select('MOLTEN_PV' );
              if($posted_batch_no !='' && $posted_batch_no > 0)
                      {
                        $MOLTEN_PVQry->where('MELTING_ID' , $posted_batch_no);
                      }
                      $MOLTEN_PVQry->where('TIME_MTD' , '>=', $FROMTIME );
                      $MOLTEN_PVQry->where('TIME_MTD' , '<=', $TOTIME );
                      $MOLTEN_PVQry->orderBy('TIME_MTD','ASC');
                      $MOLTEN_PVQry = $MOLTEN_PVQry->get();

              $MOLTEN_SVQry =  DB::table('melting_temperature_data');
              //$MOLTEN_SVQry->select('MOLTEN_SV');
              if($posted_batch_no !='' && $posted_batch_no > 0)
                      {
                        $MOLTEN_SVQry->where('MELTING_ID' , $posted_batch_no);
                      }
                      $MOLTEN_SVQry->where('TIME_MTD' , '>=', $FROMTIME );
                      $MOLTEN_SVQry->where('TIME_MTD' , '<=', $TOTIME );
                      $MOLTEN_SVQry->orderBy('TIME_MTD','ASC');
              $MOLTEN_SVQry = $MOLTEN_SVQry->get();


              $Status_Qry =  DB::table('melting');
              //$Status_Qry->select('status');
              if($posted_batch_no !='' && $posted_batch_no > 0)
                      {
                        $Status_Qry->where('id' , $posted_batch_no);
                      }
              $Status_Qry = $Status_Qry->get();


              $MeltingStatus = 'started';//$Status_Qry[0]->status;

              if($MeltingStatus =='started' || $MeltingStatus== 'Started')
                 {
                  $MeltingStatus = 1;
                 }
              else
                 {
                  $MeltingStatus = 0;
                 }

              $temp_timeframearr    = [];
              $tempmeltingvalsarr   = [];

              $temp_sv_valsarr = [];

             // print_r($TimeStampQry );exit;


              foreach($TimeStampQry as $key => $value)
                {
                 $temp_timeframearr[] =  $value->TIME_MTD;
                }

              foreach($MOLTEN_PVQry as $key => $value)
                {
                  $tempmeltingvalsarr[] =   $value->MOLTEN_PV;
                 // $MoltenPvarr[$value->MELTING_BATCH_NO] = $tempmeltingvalsarr;
                }


                $MoltenPvarr[$posted_batch_no] = $tempmeltingvalsarr;

                foreach($MOLTEN_SVQry  as $key => $value)
                {

                  $temp_sv_valsarr[] =   $value->MOLTEN_SV;
                //  $MoltenSvarr[$value->MELTING_BATCH_NO] =  $temp_sv_valsarr;
                }

                $MoltenSvarr[$posted_batch_no] =  $temp_sv_valsarr;
                $recordexistsFlag = 1;

               return view('melting.batch_melting_data_analysis', compact('fromdate' , 'todate' , 'fromtime' , 'totime','recordexistsFlag' , 'MoltenSvarr','timespan_txt','MeltingStatus','temp_timeframearr' , 'MoltenPvarr' ,  'pending_mso', 'batch_no' ,  'TimeStampQry' , 'MOLTEN_PVQry' , 'posted_batch_no'));
              }
               else
              {
                error_reporting(0);
                $recordexistsFlag = 0;
               return view('melting.batch_melting_data_analysis', compact('fromdate' , 'todate' , 'fromtime' , 'totime','recordexistsFlag' , 'MoltenSvarr','timespan_txt','MeltingStatus','temp_timeframearr' , 'MoltenPvarr' ,  'pending_mso', 'batch_no' ,  'TimeStampQry' , 'MOLTEN_PVQry' , 'posted_batch_no'));
              }

          }
    }

    //========================================================================================================
    //Anjali Omkar:10-12-2022:melting_m_data_analysis screen
    public function melting_m_data_analysis(request $request)
    {
      $pending_mso  = 0;

      $qry_txt  = "SELECT DISTINCT batch_no FROM melting_batch_wt ORDER BY melting_ba_wid DESC";

      $batch_no =  DB::select(DB::raw($qry_txt));

        if($request->isMethod('get'))
        {

          $posted_batch_no = 0;
          $weight_data     = '';
          $casting_data    = '';
          $all_metal_sum = '';

          return view('melting.melting_m_data_analysis', compact('pending_mso', 'batch_no' , 'weight_data' , 'casting_data' , 'posted_batch_no'));
        }
        else
        {
          //dd($request);

          $posted_batch_no = $request->batchnocmb;

          $qry_melting_wt_data = "SELECT SUM(zinc_wt) AS TotalZinc ,SUM(brass_wt) AS TotalBrass, SUM(copper_wt) AS TotalCopper FROM `melting_wt_data` WHERE melting_batch_no = ".$posted_batch_no ;
          $melting_wt_data     = DB::select(DB::raw($qry_melting_wt_data));
          $all_metal_sum       = $melting_wt_data[0]->TotalZinc + $melting_wt_data[0]->TotalBrass + $melting_wt_data[0]->TotalCopper;

          $all_metal_sum = round($all_metal_sum , 2);
          $weight_data  = DB::table('melting_batch_wt')
                         ->where('batch_no' , $posted_batch_no)
                         ->get();

          $qry_txt      =  "SELECT melting_no , SUM(coil_wt) AS casted_wt FROM casted_weight WHERE melting_no IN (SELECT id FROM melting WHERE Batch_No = ".$posted_batch_no." ) GROUP BY melting_no";

          $casting_data = DB::select(DB::raw($qry_txt));


          return view('melting.melting_m_data_analysis', compact('all_metal_sum','pending_mso', 'batch_no' , 'posted_batch_no' , 'weight_data' , 'casting_data'));

        }
    }

    //=======================================================================================


    //melting_sv_set
    //Anjali Omkar:15-09-2022:Added route for melting sv set  screen
    public function melting_sv_set_tlist(request $request)
    {
      if($request->isMethod('get'))
      {
        $pending_mso  = 0;
        $fromdate = '';
        $todate   = '';
        $current_date = date('Y-m-d');

        $qry_txt = "SELECT * FROM  melting_sv_set_t  WHERE date(`created_at`) = '".$current_date."'";


        $qry_txt.=" ORDER BY id DESC";

        $sv_qry =  DB::select(DB::raw($qry_txt));
        return view('melting.melting_sv_set_tlist', compact('sv_qry','pending_mso' , 'fromdate' , 'todate'));
      }
      else
      {
        $pending_mso  = 0;
        $fromdate = $request->from;
        $todate   = $request->to;
        $qry_txt = "SELECT * FROM  melting_sv_set_t  WHERE 1";

        if($fromdate != '' && $todate != '')
        {
        $qry_txt.=  " AND date(`created_at`) BETWEEN '".$fromdate."' AND '".$todate."' ";
        }

        $qry_txt.= " ORDER BY id DESC";

        $sv_qry =  DB::select(DB::raw($qry_txt));
        return view('melting.melting_sv_set_tlist', compact('sv_qry','pending_mso' , 'fromdate' , 'todate'));
      }
    }
    //=======================================================================================

    //melting_sv_set
    //Anjali Omkar:09-09-2022:Added route for melting sv set  screen
    public function melting_sv_set_t(request $request)
    {
      error_reporting(0);
      $pending_mso  = 0;

      $compositions = DB::table('compositions')
                      ->get();
      if($request->isMethod('get'))
        {
             $m_data =  DB::table('melting_batch_wt')
             ->where('status', 'started')
             ->get();

                    $master_data     = DB::table('melting_sv_set_m')
                                      ->where('composition', $m_data[0]->compo)
                                      ->get();
                    $mcounter        = count($master_data);

                    $compo_name      = $m_data[0]->compo;

                    $test_qry        = "SELECT COUNT(id) AS Counter FROM melting_sv_set_t
                                         WHERE  composition ='".$compo_name."'";
                    $check_trs_data  = DB::select(DB::raw($test_qry));

                    $lcounter = 0;

                    $flag     = $check_trs_data[0]->Counter;

                    if($flag > 0)
                    {
                          $findmaxidqry  = DB::select(DB::raw("SELECT MAX(`id`) as 'MAXID' FROM `melting_sv_set_t` WHERE composition ='".$compo_name."'"));
                          $fetched_maxid = $findmaxidqry[0]->MAXID;

                          $latest_set_value_trs_data = DB::table('melting_sv_set_t')
                                                      ->where('id',$fetched_maxid)
                                                      ->get();
                          $lcounter =  count($latest_set_value_trs_data)  ;
                    }
                    else
                    {
                          $latest_set_value_trs_data = 0;
                    }

                    $btn_name     = '';

             return view('melting.melting_sv_set_trs', compact('master_data' , 'mcounter','lcounter','flag' ,'latest_set_value_trs_data' , 'btn_name' , 'm_data','pending_mso', 'compositions' , 'compo_name'));
        }
      else
        {
              //dd($request);
              error_reporting(0);
              $main = $request->submit;

              if($main == 'Save')
                  {
                    $master_data     = DB::table('melting_sv_set_m')
                                      ->where('composition', $m_data[0]->compo)
                                      ->get();
                    $mcounter        = count($master_data);

                    $m_data =  DB::table('melting_batch_wt')
                    ->where('status', 'started')
                    ->get();


                    $compo_name = $request->compo;
                   // $rod_size   = $request->newsizecmb;
                    $melting_batch_no  = $m_data[0]->batch_no;
                    $btn_name   = $main;
                    $set_value  = $request->set_value ;

                    DB::insert('insert into melting_sv_set_t(melting_batch_no , composition,set_value)
                    values(?,?,?)',[ $melting_batch_no , $compo_name, $set_value]);

                    date_default_timezone_set('Asia/Calcutta');
                    $updated_at = date("Y-m-d,h:m:s");

                    DB::table('melting_sv_set_m')
                              ->where('composition',$compo_name)
                              ->update(['set_value' => $set_value , 'updated_at' => $updated_at ]);



                    return \App::make('redirect')->back();
                  }



        }

    }

    ///=======================================================================================================

    //Anjali Omkar:09-09-2022:Added route for melting sv set  screen
    public function melting_sv_set(request $request)
    {
      $pending_mso  = 0;

      $compositions = DB::table('compositions')
      ->get();

      if($request->isMethod('get'))
          {

            $m_data  = DB::table('compositions')
                      ->leftjoin('melting_sv_set_m', 'compositions.compo_name' , '=' , 'melting_sv_set_m.composition')
                      ->select('compositions.compo_name', 'melting_sv_set_m.set_value' )
                      ->get();


             $compo_name   = '';
             $rod_size     = '';
             $btn_name     = '';
             return view('melting.melting_sv_set', compact('btn_name' , 'm_data','pending_mso', 'compositions' , 'compo_name', 'rod_size'));
          }
      else{
             //dd($request);
             $main = $request->submit;


             if($main== 'Save')
               {
                //dd($request);
                $btn_name   = $main;
                 $counter = count($request->compo);
              
                for($i = 1 ; $i <= $counter ; $i++)
                {
                      $compo_name = $request->compo[$i];
                      $set_value  = $request->set_value[$i];

                      $m_data = DB::table('melting_sv_set_m')
                      ->where('composition', $compo_name )
                      ->get();

                      if(count($m_data)<= 0)
                      {
                        DB::insert('insert into melting_sv_set_m(composition,set_value)
                            values(?,?)',[$compo_name  , $set_value]);
                      }
                      else
                      {
                        date_default_timezone_set('Asia/Calcutta');
                        $updated_at = date("Y-m-d,h:m:s");
                        DB::table('melting_sv_set_m')
                              ->where('composition',$compo_name)
                              ->update(['set_value' => $set_value , 'updated_at' => $updated_at ]);
                      }
                }
                  return \App::make('redirect')->back();

               }


          }
    }
    //==============================================================================
    public function display_melting_details(request $request)
    {
      $batch_no = $request->q;

      echo $melting_data = DB::table('melting_batch_wt')
                      ->where('batch_no' , $batch_no)
                      ->get();

    }

    //=======================================================================================================

    //function for melting material weight galai mela
    public function meltingwt (request $request)
    {
      error_reporting(0);

      //Anjali Omkar:02-10-2024:smi-250-2:Fetch last melting batch
      $last_melting_batch_data = DB::table('melting_batch_wt')
                                  ->orderby('melting_ba_wid','DESC')
                                  ->take(1)
                                  ->get();
      $new_melting_batch_no    = $last_melting_batch_data[0]->batch_no + 1;


     $melting_batch_data = DB::table('melting_batch_wt')
                          ->where('status','!=' ,'completed')
                          ->orderby('melting_ba_wid','DESC')                          
                          ->get();

      $started_melting_data = DB::table('melting_batch_wt')
                              ->where('status','started')
                              ->orderby('melting_ba_wid','DESC')                          
                              ->get();



      
      

      //Anjali Omkar:1-08-2024:smi-227: take compositions from master
      $compositions = DB::table('compositions')
      ->select('compo_name')
      ->where(function ($query) {
          $query->where('compo_name', 'LIKE', 'CuZn%')
                ->orWhere('compo_name', 'LIKE', 'CuSn%');
      })
      ->whereRaw('LENGTH(compo_name) <= 6')
      ->orderBy('compo_name', 'asc')
      ->get();

      $user_party = DB::table('users')
                  ->where('name',Auth::user()->name)
                ->pluck('company_name');

      $party_package = DB::table('party_packages')
                      ->where('party_name',$user_party[0])
                      ->pluck('package');

      $access_pages = DB::table('pages');

      //Added by Anjali Omkar : 01-05-2023 : Link Inward Inv and melting

      $qry_txt = "SELECT inw_inv.*, inw_inv.id AS INWID , purchase_orders.* FROM inw_inv
                  LEFT JOIN purchase_orders ON purchase_orders.inw_inv_id = inw_inv.id
                  WHERE inw_inv.inventory_status != 'over' AND item like '%Copper%' ";

      $inv_Copper =  DB::select(DB::raw($qry_txt));


      $qry_txt2 = "SELECT inw_inv.*, inw_inv.id AS INWID , purchase_orders.* FROM inw_inv
                  LEFT JOIN purchase_orders ON purchase_orders.inw_inv_id = inw_inv.id
                  WHERE inw_inv.inventory_status != 'over' AND (item like '%Zinc%' OR item like '%Tin%') ";

      $inv_Zinc =  DB::select(DB::raw($qry_txt2));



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

      $melting_data_created = DB::table('melting_batch_wt')
                                ->where('status', 'created')
                                ->get();
      
      $melting_batch_no_max_row = DB::table('melting_batch_wt')
                              ->orderBy('batch_no','DESC')
                              ->first();
      $batch_no_max =  $melting_batch_no_max_row->batch_no + 1;


          if($request->isMethod('get'))
          {
              return view('melting.weight',compact('melting_data_created', 'batch_no_max','started_melting_data','melting_batch_data','new_melting_batch_no','compositions','inv_Zinc','inv_Copper','access_pages','sub_type' ));
          }

          //on submit code start
          else
          {
           
            
           //12-01-2023 : Added By Anjali Omkar
            if($request->submit == 'OK')
            {
                //dd($request);
                $posted_melting_batch_no = $request->melting_batch_no;

                $check_batch_no_data =  DB::table('melting_batch_wt')
                                      ->where('batch_no',$posted_melting_batch_no)
                                      ->get();

                if(count($check_batch_no_data) > 0)
                  {
                        $new_copper_percentage = $request->txtcompo;

                        $posted_purchase_order_id = $request->pocmb;

                        $posted_copper_poid = $request->Cu_pocmb;

                        $posted_zinc_poid = $request->Zn_pocmb;

                        $compo = $request->compo;
                        $c1 = $request->txtc1;
                        $c2 = $request->txtc2;
                        $c3 = $request->txtc3;
                        $c4 = $request->txtc4;                
                        $z1 = $request->txtz1;
                        $z2 = $request->txtz2;
                        $z3 = $request->txtz3;
                        $z4 = $request->txtz4;

                        $totalc = $request->txttotal;
                        $totalz = $request->totalz;
                        $totalp = $request->txtptotal;

                        $accepz = $request->txtez;
                        $accepc = $request->txtec;
                  
                        $copcr = $request->txtcr;
                        $zinr = $request->txtzr;
                  
                        $rmela = $request->rmela;

                        $totalp = 0;
                        if($compo == 'CuSn2' || $compo == 'CuSn5')
                          {
                              //	$totalmela = $totalc + $totalz + $totalp + $scrap + $rmela;
                              $totalmela = $totalc + $totalz +  $rmela + $totalp ;
                          }
                          else
                          {
                              //	$totalmela = $totalc + $totalz + $scrap + $rmela;
                              $totalmela = $totalc + $totalz +  $rmela ;
                          }

                          if($c1 == 0)
                          {
                            $c1 = 0;
                          }
                          if($c2 == 0)
                          {
                            $c2 = 0;
                          }
                          if($c3 == 0)
                          {
                            $c3 = 0;
                          }
                          if($c4 == 0)
                          {
                            $c4 = 0;
                          }
                    
                          if($z1 == 0)
                          {
                            $z1 = 0;
                          }
                          if($z2 == 0)
                          {
                            $z2 = 0;
                          }
                          if($z3 == 0)
                          {
                            $z3 = 0;
                          }
                          if($z4 == 0)
                          {
                            $z4 = 0;
                          }

                       
                          if($rmela != 0 && $posted_melting_batch_no != 1)
                          {
                            $prev_kg_melted = $melting_batch->total_kg - $rmela;
                            DB::table('melting_batch_wt')
                              ->where('melting_ba_wid',$row_id)
                              ->update([
                                    'total_kg' => $prev_kg_melted
                                    ]);
                          }
                          $posted_copper_poid = $request->Cu_pocmb;

                          $posted_zinc_poid = $request->Zn_pocmb;

                          if($posted_copper_poid  == '')
                          {
                            $posted_copper_poid  = 0;
                          }
                          if($posted_zinc_poid == '')
                          {
                            $posted_zinc_poid = 0;
                          }

                          DB::table('melting_batch_wt')
                          ->where('batch_no' , $posted_melting_batch_no)
                          ->update(['compo' => $compo , 'total_kg' => $totalmela , 'Cu_we1'=> $c1 , 'Cu_we2'=> $c2 ,
                           'Cu_we3'=> $c3 , 'Cu_we4'=> $c4 , 'Zn_we1'=> $z1 , 'Zn_we2'=> $z2  ,  'Zn_we3'=> $z3 , 'Zn_we4'=> $z4 ,
                           'Initial_melting_batch_wt' => $totalmela , 'copper_percentage' => $new_copper_percentage ,
                           'copper_purchase_inv_id' => $posted_copper_poid , 'zinc_purchase_inv_id' =>  $posted_zinc_poid ,
                           'txttotal' => $request->txttotal , 'totalz' => $request->totalz
                        ]);

                        return \App::make('redirect')->back();

                        //                           DB::insert('insert into melting_batch_wt (crucible_no, batch_no,
                        //                           compo, total_kg, Cu_we1,
                        //                           Cu_we2, Cu_we3, Cu_we4,
                        //                           Zn_we1, Zn_we2, Zn_we3, Zn_we4,
                        //                           status , Initial_melting_batch_wt , copper_percentage,copper_purchase_inv_id ,zinc_purchase_inv_id,txttotal,totalz)
                        //                       values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                        //                       [$crucible_no,$batch,$compo,$totalmela,
                        //                       $c1,$c2,$c3,$c4,
                        //                       $z1,$z2,$z3,$z4,
                        //                       $melting_status ,$totalmela , $new_copper_percentage , $posted_copper_poid , $posted_zinc_poid , $request->txttotal , $request->totalz]);
                        // return \App::make('redirect')->back();


                  }
                else
                  {     //new batch no code starts here
                        $new_copper_percentage = $request->txtcompo;

                        $posted_purchase_order_id = $request->pocmb;

                        $posted_copper_poid = $request->Cu_pocmb;

                        $posted_zinc_poid = $request->Zn_pocmb;            

                        $melting_status = "started";
                        $melting_row = DB::table('melting_batch_wt')
                                    ->where('status',$melting_status)
                                    ->get();
                          
                        $compo = $request->compo;
                        $c1 = $request->txtc1;
                        $c2 = $request->txtc2;
                        $c3 = $request->txtc3;
                        $c4 = $request->txtc4;                
                        $z1 = $request->txtz1;
                        $z2 = $request->txtz2;
                        $z3 = $request->txtz3;
                        $z4 = $request->txtz4;

                        $totalc = $request->txttotal;
                        $totalz = $request->totalz;
                        $totalp = $request->txtptotal;

                        $accepz = $request->txtez;
                        $accepc = $request->txtec;
                  
                        $copcr = $request->txtcr;
                        $zinr = $request->txtzr;
                  
                        $rmela = $request->rmela;

                    

                        //Anjali Omkar : 19-08-2022 : SMI -160 : phosphorus functionality is not added yet
                        $totalp = 0;
                          if($compo == 'CuSn2' || $compo == 'CuSn5')
                            {
                                //	$totalmela = $totalc + $totalz + $totalp + $scrap + $rmela;
                                $totalmela = $totalc + $totalz +  $rmela + $totalp ;
                            }
                            else
                            {
                                //	$totalmela = $totalc + $totalz + $scrap + $rmela;
                                $totalmela = $totalc + $totalz +  $rmela ;
                            }

                            if($c1 == 0)
                            {
                              $c1 = 0;
                            }
                            if($c2 == 0)
                            {
                              $c2 = 0;
                            }
                            if($c3 == 0)
                            {
                              $c3 = 0;
                            }
                            if($c4 == 0)
                            {
                              $c4 = 0;
                            }
                			
                            if($z1 == 0)
                            {
                              $z1 = 0;
                            }
                            if($z2 == 0)
                            {
                              $z2 = 0;
                            }
                            if($z3 == 0)
                            {
                              $z3 = 0;
                            }
                            if($z4 == 0)
                            {
                              $z4 = 0;
                            }
                		
                            $melting_batch = DB::table('melting_batch_wt')
                                            ->orderBy('melting_ba_wid','desc')
                                            ->first();
                            // Nagashree-Priyanshu : 10-03-2020 added following code to control batch no.

                            if($melting_batch == '')
                            // if(count($melting_batch) == 0)
                            {
                              $batch = 1;
                            }
                            else
                            {
                              $batch = $melting_batch->batch_no + 1;
                              $row_id = $melting_batch->melting_ba_wid;
                            }
                            // Nagashree-Priyanshu : 10-03-2020 added following to fix furnace no as crucible Number
                            $crucible_no = 1; //commented by Anjali Omkar : 19/08/2022 : SMI -160 : remove crucible number
                            //$melting_status = "started";
                            $melting_status = 'created';
                            // Nagashree-Priyanshu : 10-03-2020 updating previous batch total kgs Total_Kg_Melted
                            if($rmela != 0 && $batch != 1)
                            {
                              $prev_kg_melted = $melting_batch->total_kg - $rmela;
                              DB::table('melting_batch_wt')
                                ->where('melting_ba_wid',$row_id)
                                ->update([
                                      'total_kg' => $prev_kg_melted
                                      ]);
                            }
                            $posted_copper_poid = $request->Cu_pocmb;

                            $posted_zinc_poid = $request->Zn_pocmb;

                            if($posted_copper_poid  == '')
                            {
                              $posted_copper_poid  = 0;
                            }
                            if($posted_zinc_poid == '')
                            {
                              $posted_zinc_poid = 0;
                            }
                                //insert record into melting_batch_wt table
                                //Anjali Omkar : 10-12-2022 :Added Initial_melting_batch_wt column to save first melting wt entry
                                DB::insert('insert into melting_batch_wt (crucible_no, batch_no,
                                                                          compo, total_kg, Cu_we1,
                                                                          Cu_we2, Cu_we3, Cu_we4,
                                                                          Zn_we1, Zn_we2, Zn_we3, Zn_we4,
                                                                          status , Initial_melting_batch_wt , copper_percentage,copper_purchase_inv_id ,zinc_purchase_inv_id,txttotal,totalz)
                                                                      values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                                                                      [$crucible_no,$batch,$compo,$totalmela,
                                                                      $c1,$c2,$c3,$c4,
                                                                      $z1,$z2,$z3,$z4,
                                                                      $melting_status ,$totalmela , $new_copper_percentage , $posted_copper_poid , $posted_zinc_poid , $request->txttotal , $request->totalz]);
                            return \App::make('redirect')->back();
                                                          // }              
                                                          //  else
                                                          //  {
                                                          //         $crucible_no = 1;
                                                          //          echo"<script>
                                                          //          alert ('पिछला बैच को Stop कर दो' );
                                                          //          window.location.replace('/melting/weight');
                                                          //        </script>";

                                                          //        //return \App::make('redirect')->back();

                                                          //   }

                  } // new batch no loop ends                                    
              } //Ok button code ends here
              else
              { // start button code starts here
                //dd($request);
                foreach($request->delete AS $dkey => $dvalue)
                {
                  //2
                 
                  DB::table('melting_batch_wt')->where('melting_ba_wid','=',$dvalue)->delete();
                  //return \App::make('redirect')->back();
  
  
                }//2 

                //=============================================================================================================
                foreach($request->stop AS $key => $value)
                { // stop functionality begins here
                    $melting_status = "started";
                    $melting_row = DB::table('melting_batch_wt')
                            ->where('status',$melting_status)
                            ->get();


                    DB::table('melting_batch_wt')
                                            ->where('status', 'started')
                                            ->update([
                                              'status' => 'completed'
                                            ]);


                    // 29-08-2024 :Anjali Omkar : smi-245 : Call python script to start meter reading
                    $localMachineUrl = "http://www.smirp.dyndns.org:81/meter_reading.php";                     
                      
                    $curl = curl_init();
                      
                    curl_setopt_array($curl, [
                          CURLOPT_URL => $localMachineUrl,
                          CURLOPT_RETURNTRANSFER => true,
                          CURLOPT_POST => true // Set request method to POST
                          
                      ]);
                                              
                    $response = curl_exec($curl);
                      
                      if($response === false)
                       {
                              $error = curl_error($curl);
                              echo "cURL Error: $error\n";
                       } 
                       else 
                       {
                              $out = $response;

                              $reading = 0;
                              if (preg_match('/\["([\d.]+)"\]/', $response, $matches))
                              {
                                  $reading = $matches[1];
                              } else
                              {
                                  $reading = 0;
                              }

                              $meltingBatchId = $melting_batch->melting_ba_wid;

                              DB::table('melting_batch_wt')
                              ->where('melting_ba_wid' , $melting_row[0]->melting_ba_wid )
                              ->update([
                                'stop_reading' => $reading
                              ]);

                            //=================================================================================
                            // stop local db melting casting  
                          $localMachineUrl = "http://www.smirp.dyndns.org:81/stop_melting_casting.php";
                          
                              $curl = curl_init();
                      
                              curl_setopt_array($curl, [
                                  CURLOPT_URL => $localMachineUrl,
                                  CURLOPT_RETURNTRANSFER => true,
                                  CURLOPT_POST => true // Set request method to POST
                                  
                              ]);
                              
                               $response = curl_exec($curl); 

                       }    

                        //10/02/2024 Anjali Omkar Stop casting batch where status is started

                        //code starts here

                         // stop button clicked code starts
                        //code when casting is stopped
                        //1. sAVE tOTAL KG CASTED FROM COILER_DATA TO MELTING TABLE
                        //2. change status to completed
                        //3. reset all coiler counters
                        // 22-03-2020 Nagashree : coiler counters reset python
                        $latest_casted = DB::table('coiler_data')
                                          ->orderBy('coiler_id','DESC')
                                          ->first();
                        $total_kg_casted_sensor =  $latest_casted->TOTAL_WEIGHT;
                        $casting_status = "started";
                        $casting_row = DB::table('melting')
                                    ->where('status',$casting_status)
                                    ->get();


                         foreach($casting_row as $crkey => $crvalue)
                          {            
                              $casting_id = $casting_row[$crkey]->id;


                              //Anjali Omkar : 22-06-2022 : SMI-145 : Update total_kg_casted_manual column in melting table
                              $casted_wt_Manual_latest = DB::table('casted_weight')
                                                        ->select(DB::raw('SUM(coil_wt) as total_kg_casted_manual'))
                                                        ->groupBy('melting_no')
                                                        ->where('melting_no', $casting_id)
                                                        ->get();

                              $total_kg_casted_manual  = $casted_wt_Manual_latest[0]->coil_wt ;


                              DB::table('melting')
                                ->where('id',$casting_id)
                                ->update([
                                        'Total_Kg_Casted' => $total_kg_casted,
                                        'Total_Kg_Casted_Manual' => $total_kg_casted_manual,    //Anjali Omkar : 22-06-2022 : SMI-145 : Update total_kg_casted_manual column in melting table
                                        'status' => "completed" , 'M_C_Stop_time' => now()]);

                              //Anjali Omkar : 09-02-2023 : Update all casting process alarms status to 'alarm_solved' when process is completted

                              date_default_timezone_set('Asia/Kolkata');
                              $solved_time = date("Y-m-d H:i:s");
                              DB::table('allprocess_alarms_trs')
                                ->where('process_trs_id', $casting_id)
                                ->where('process_name', 'Casting')
                                ->update(['alarm_status' => 'alarm_solved', 'alarm_solved_time' => $solved_time]);

                          }                                                       

                } // stop functionality ends here
                //=============================================================================================================

                foreach($request->start AS $key => $value)
                {//1 $r

                  DB::table('melting_batch_wt')
                  ->where('melting_ba_wid' , $value)
                  ->update(['status' => 'started']);

                  $last_started_data = DB::table('melting_batch_wt')                                                                                
                                      ->where('melting_ba_wid' , $value)
                                      ->get();

                      $dataArray[] = [
                                      'id' => $last_started_data[0]->melting_ba_wid ,
                                      'crucible_no' => $last_started_data[0]->crucible_no,
                                      'batch_no' => $last_started_data[0]->batch_no,
                                      'compo' => $last_started_data[0]->compo,
                                      'total_kg' => $last_started_data[0]->total_kg,
                                      'Cu_we1' => $last_started_data[0]->Cu_we1,
                                      'Cu_we2' => $last_started_data[0]->Cu_we2,
                                      'Cu_we3' => $last_started_data[0]->Cu_we3,
                                      'Cu_we4' => $last_started_data[0]->Cu_we4,
                                      'Zn_we1' => $last_started_data[0]->Zn_we1,
                                      'Zn_we2' => $last_started_data[0]->Zn_we2,
                                      'Zn_we3' => $last_started_data[0]->Zn_we3,
                                      'Zn_we4' => $last_started_data[0]->Zn_we4,
                                      'status' => 'started',
                                      'Initial_melting_batch_wt' =>  $last_started_data[0]->Initial_melting_batch_wt,
                                      'copper_percentage' => $last_started_data[0]->copper_percentage,
                                      'copper_purchase_inv_id' => $last_started_data[0]->copper_purchase_inv_id,
                                      'zinc_purchase_inv_id' => $last_started_data[0]->zinc_purchase_inv_id	
                                    ];

                                        $dataJson = json_encode([
                                                             'received_data' => $dataArray,
                                                             'status' => 'success',
                                                             'message' => 'Data sent successfully'
                                                          ]);
                                 // Use cURL to send data
                                  $ch = curl_init('http://www.smirp.dyndns.org:81/insert_melting.php');
                                  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                                  curl_setopt($ch, CURLOPT_POST, true);
                                  curl_setopt($ch, CURLOPT_POSTFIELDS, [
                                                               'data' => $dataJson
                                  ]);
                                  $response = curl_exec($ch);  
                                  
                                    //commented part
                                    // if(curl_errno($ch)) 
                                    // {
                                    //     echo 'cURL error: ' . curl_error($ch);
                                    // } 
                                    // else
                                    // {
                                    //     echo 'Response from server: ' . $response;
                                    // }

                                  //===========================================================================================
                                  //Anjali : 09-02-2024 : Insert new record in casting table : smi-206-2
                                  //code starts here
                                  $melting = DB::table('melting')
                                            ->orderBy('id','desc')
                                            ->first();

                                  $melting_batch = DB::table('melting_batch_wt')
                                            ->where('melting_ba_wid', $value)
                                            ->get();  

                                  //print_r($melting_batch); exit;
                                            
                                  $coiler = DB::table('coiler_data')
                                            ->orderBy('coiler_id','desc')
                                            ->first();  
                                            
                                  $flag=0;
                                  error_reporting(0);
                                  date_default_timezone_set('Asia/Calcutta');     
                                  
                                  //=====================================================================================
                                // 29-08-2024 :Anjali Omkar : smi-245 : Call python script to start meter reading
                                 $localMachineUrl = "http://www.smirp.dyndns.org:81/meter_reading.php";                     
                                
                                  $curl = curl_init();
                                  
                                  curl_setopt_array($curl, [
                                      CURLOPT_URL => $localMachineUrl,
                                      CURLOPT_RETURNTRANSFER => true,
                                      CURLOPT_POST => true // Set request method to POST
                                      
                                  ]);
                      
                                  $response = curl_exec($curl);
                                  
                                   if($response === false)
                                   {
                                      $error = curl_error($curl);
                                      echo "cURL Error: $error\n";
                                   } 
                                   else 
                                   {
                                      $out = $response;

                                      $reading = 0;
                                      if (preg_match('/\["([\d.]+)"\]/', $response, $matches))
                                      {
                                          $reading = $matches[1];
                                      } else
                                      {
                                          $reading = 0;
                                      }

                                      $meltingBatchId = $melting_batch[0]->melting_ba_wid;

                                      DB::table('melting_batch_wt')
                                      ->where('melting_ba_wid' , $meltingBatchId)
                                      ->update([
                                        'start_reading' => $reading
                                      
                                      ]);
                                    
                                     // echo $reading; exit;

                                   }   

                                  //======================================================================================

                                    $Melting_Start_time = '';  $Gas_reading_Melting_Start_time = ''; 
                                    $now = strtotime(now());
                                    $M_C_Start_time = floor($now / 1000);
                                    $Gas_Reading_On_M_C_Start_time = '0';
                                    $M_C_Stop_time = '00:00:00 00:00:00';
                                    $Gas_Reading_On_M_C_STOP_time = 0;

                                    $Total_Kg_Melted = 0;
                                    $Total_Kg_Casted_Sensor = 0;
                                     //Anjali Omkar : 20-06-2022 : SMI-145 : Display manual entry weight in new column
                                    $Total_Kg_Casted_Manual = 0;
                                    $rod1 = $D_C_die_Size_1 = $melting->die_Size_1;
                                    $rod2 = $D_C_die_Size_2 = $melting->die_Size_2;
                                    $rod3 = $D_C_die_Size_3 = $melting->die_Size_3;
                                    $rod4 = $D_C_die_Size_4 = $melting->die_Size_4;
                                    $rod5 = $D_C_die_Size_5 = $melting->die_Size_5;
                                    $rod6 = $D_C_die_Size_6 = $melting->die_Size_6;
                                    $rod7 = $D_C_die_Size_7 = $melting->die_Size_7;
                                    $rod8 = $D_C_die_Size_8 = $melting->die_Size_8;

                                    $dia1 = $D_C_No_1 = $melting->D_C_No_1;
                                    $dia2 = $D_C_No_2 = $melting->D_C_No_2;
                                    $dia3 = $D_C_No_3 = $melting->D_C_No_3;
                                    $dia4 = $D_C_No_4 = $melting->D_C_No_4;
                                    $dia5 = $D_C_No_5 = $melting->D_C_No_5;
                                    $dia6 = $D_C_No_6 = $melting->D_C_No_6;
                                    $dia7 = $D_C_No_7 = $melting->D_C_No_7;
                                    $dia8 = $D_C_No_8 = $melting->D_C_No_8;
                                    $New_Die_added_1 = 0;
                                    $New_Die_added_2 = 0;
                                    $New_Die_added_3 = 0;
                                    $New_Die_added_4 = 0;
                                    $New_Die_added_5 = 0;
                                    $New_Die_added_6 = 0;
                                    $New_Die_added_7 = 0;
                                    $New_Die_added_8 = 0;

                                     //Anjali Omkar :20-04-22 : SMI-125 : initialized new control vlaues ie composition , size , switch1 and switch 2

                                     $newcompo = '';
                                     $newsize  = '';
                                     $New_switch1 = 1;
                                     $New_switch2 = 3;
                                     $status = "started";

                                     //Anjali Omkar : 20-04-23 : SMI-170-2023 : added coiler numbers code
                                     $coiler_no1 = 1;
                                     $coiler_no2 = 2;
                                     $coiler_no3 = 3;
                                     $coiler_no4 = 4;
                                     $coiler_no5 = 5;
                                     $coiler_no6 = 6;
                                     $coiler_no7 = 7;
                                     $coiler_no8 = 8;

                                      $Crucible_No = $melting_batch[0]->crucible_no;
                                      $galai_no = $melting_batch[0]->batch_no;
                                      $start_time = "01:00:00";
                                      $gas_read_start = "0";
                                      $compo    = $melting_batch[0]->compo ; 
                                      $machine_gas_start = "0";
                                      $machine_start = now();
                                      $machine_stop = "0";
                                      $machine_gas_stop = "0";

                                    $new1 =$new2 =$new3 =$new5 =$new4 =  $new6 =$new7 =$new8 = 0;

                                   if($compo == "CuZn40")
                                   {
                                     $density = "8.40";
                                   }
                                   elseif($compo == "CuZn37")
                                   {
                                     $density = "8.45";
                                   }
                                   elseif($compo == "CuZn35")
                                   {
                                     $density = "8.45";
                                   }
                                   elseif($compo == "CuZn30")
                                   {
                                     $density = "8.55";
                                   }
                                   elseif($compo == "CuZn20")
                                   {
                                     $density = "8.67";
                                   }
                                  elseif($compo == "CuZn15")
                                   {
                                     $density = "8.65";
                                   }
                                   elseif($compo == "CuSn2")
                                   {
                                     $density = "8.9";
                                   }
                                   elseif($compo == "CuSn5")
                                   {
                                     $density = "8.85";
                                   }
                                   elseif($compo == "Cu")
                                   {
                                     $density = "8.96";
                                   }
                                   elseif($compo == "CuSi1")
                                   {
                                     $density = "8.75";
                                   }
                                   else
                                   {
                                     $density = "8.45";
                                   }
                                   $pulley="127";
                                   $status_casting = "started";

                                   $machine_gas_stop = "0";

                                  $ServoID = "0";

                                  $water_line_no_1 = 'line1';
                                  $water_line_no_2 = 'line2';
                                  $water_line_no_3 = 'line3';
                                  $water_line_no_4 = 'line4';
                                  $water_line_no_5 = 'line5';
                                  $water_line_no_6 = 'line6';
                                  $water_line_no_7 = 'line7';
                                  $water_line_no_8 = 'line8';

                                  $crucible_no = 1;

                                   DB::insert('insert into melting (Crucible_No,Batch_No,
                                                                               Melting_Start_time,Gas_reading_Melting_Start_time,
                                                                               Grade,M_C_Start_time,Gas_Reading_On_M_C_Start_time,
                                                                               M_C_Stop_time,Gas_Reading_On_M_C_STOP_time,
                                                                               die_Size_1,D_C_No_1,New_Die_added_1,die_Size_2,D_C_No_2,
                                                                               New_Die_added_2,die_Size_3,D_C_No_3,New_Die_added_3,die_Size_4,
                                                                               D_C_No_4,New_Die_added_4,die_Size_5,D_C_No_5,New_Die_added_5,
                                                                               die_Size_6,D_C_No_6,New_Die_added_6,die_Size_7,D_C_No_7,New_Die_added_7,
                                                                                 die_Size_8,D_C_No_8,New_Die_added_8,Pulley_dia,Density,status , servo_program , water_line_no_1 , water_line_no_2 , water_line_no_3 , water_line_no_4, water_line_no_5 , water_line_no_6, water_line_no_7 , water_line_no_8 , coiler_no1 ,coiler_no2 , coiler_no3 , coiler_no4 , coiler_no5 , coiler_no6 , coiler_no7 , coiler_no8)
                                                 values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                                                                           [$crucible_no,$galai_no,$start_time,$gas_read_start,
                                                                           $compo,$machine_start,$machine_gas_start,$machine_stop,
                                                                           $machine_gas_stop, $rod1,$dia1,$new1,
                                                                           $rod2,$dia2,$new2,$rod3,$dia3,$new3,
                                                                           $rod4,$dia4,$new4,$rod5,$dia5,$new5,
                                                                           $rod6,$dia6,$new6,$rod7,$dia7,$new7,
                                                                           $rod8,$dia8,$new8,$pulley,$density,$status_casting,$ServoID , $water_line_no_1 ,$water_line_no_2, $water_line_no_3 ,$water_line_no_4, $water_line_no_5 ,$water_line_no_6, $water_line_no_7 ,$water_line_no_8 , $coiler_no1 , $coiler_no2 , $coiler_no3 , $coiler_no4 , $coiler_no5 , $coiler_no6 , $coiler_no7 , $coiler_no8]);

                                  $last_inserted_casting_id = DB::getPdo()->lastInsertId();

                                     $dataArray2[] = [
                                                                            'id' => $last_inserted_casting_id,
                                                                            'Crucible_No' => $crucible_no,
                                                                            'Batch_No' => $galai_no,
                                                                            'Melting_Start_time' => $start_time,
                                                                            'Gas_reading_Melting_Start_time' => $gas_read_start,
                                                                            'Grade' => $compo,
                                                                            'M_C_Start_time' => $machine_start,
                                                                            'Gas_Reading_On_M_C_Start_time' => $machine_gas_start,
                                                                            'M_C_Stop_time' => $machine_stop,
                                                                            'Gas_Reading_On_M_C_STOP_time' => $machine_gas_stop,
                                                                            'die_Size_1' => $rod1,
                                                                            'D_C_No_1' => $dia1,
                                                                            'New_Die_added_1' => $new1,
                                                                            'die_Size_2' => $rod2,
                                                                            'D_C_No_2' => $dia2,
                                                                            'New_Die_added_2' => $new2,
                                                                            'die_Size_3' => $rod3,
                                                                            'D_C_No_3' => $dia3,
                                                                            'New_Die_added_3' => $new3,
                                                                            'die_Size_4' => $rod4,
                                                                            'D_C_No_4' => $dia4,
                                                                            'New_Die_added_4' => $new4,
                                                                            'die_Size_5' => $rod5,
                                                                            'D_C_No_5' => $dia5,
                                                                            'New_Die_added_5' => $new5,
                                                                            'die_Size_6' => $rod6,
                                                                            'D_C_No_6' => $dia6,
                                                                            'New_Die_added_6' => $new6,
                                                                            'die_Size_7' => $rod7,
                                                                            'D_C_No_7' => $dia7,
                                                                            'New_Die_added_7' => $new7,
                                                                            'die_Size_8' => $rod8,
                                                                            'D_C_No_8' => $dia8,
                                                                            'New_Die_added_8' => $new8,
                                                                            'Pulley_dia' => $pulley,
                                                                            'Density' => $density,
                                                                            'status' => $status_casting,
                                                                            'servo_program' => $ServoID,
                                                                            'water_line_no_1' => $water_line_no_1,
                                                                            'water_line_no_2' => $water_line_no_2,
                                                                            'water_line_no_3' => $water_line_no_3,
                                                                            'water_line_no_4' => $water_line_no_4,
                                                                            'water_line_no_5' => $water_line_no_5,
                                                                            'water_line_no_6' => $water_line_no_6,
                                                                            'water_line_no_7' => $water_line_no_7,
                                                                            'water_line_no_8' => $water_line_no_8,
                                                                            'coiler_no1' => $coiler_no1,
                                                                            'coiler_no2' => $coiler_no2,
                                                                            'coiler_no3' => $coiler_no3,
                                                                            'coiler_no4' => $coiler_no4,
                                                                            'coiler_no5' => $coiler_no5,
                                                                            'coiler_no6' => $coiler_no6,
                                                                            'coiler_no7' => $coiler_no7,
                                                                            'coiler_no8' => $coiler_no8
                                                                        ];

                                  // print_r($dataArray2);exit;
                                                                        
                                                                        $dataJson2 = json_encode([
                                                                          'received_data' => $dataArray2,
                                                                          'status' => 'success',
                                                                          'message' => 'Data sent successfully'
                                                                       ]);

                                                                        //Use cURL to send data
                                                                        $ch = curl_init('http://www.smirp.dyndns.org:81/insert_casting.php');
                                                                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                                                                        curl_setopt($ch, CURLOPT_POST, true);
                                                                        curl_setopt($ch, CURLOPT_POSTFIELDS, [
                                                                            'data' => $dataJson2
                                                                        ]);
                                                      
                                                                      $response = curl_exec($ch);     
                      //-------------------------------------------- code ends here -----------------------------------------                   
                      //Anjali Omkar : 27-04-2023 : Update melted weight in inward invoice number

                     $copper_tobe_melted = $melting_batch[0]->txttotal;
                     $zinc_tobe_melted   = $melting_batch[0]->totalz;
                     $posted_copper_poid = $melting_batch[0]->copper_purchase_inv_id;
                     $$posted_zinc_poid  = $melting_batch[0]->zinc_purchase_inv_id	;



                     if($copper_tobe_melted =='')
                      {
                        $copper_tobe_melted = 0;
                      }

                     if($posted_copper_poid > 0)
                     {
                        $existing_melted_wt =  DB::table('inw_inv')
                        ->where('id',$posted_copper_poid)
                        ->get();

                        $fetched_total_net_wt = $existing_melted_wt[0]->total_actual_net_wt;

                        $final_copper_wt = $copper_tobe_melted  + $existing_melted_wt[0]->melted_weight;


                        DB::table('inw_inv')
                          ->where('id',$posted_copper_poid)
                          ->update([
                                    'melted_weight' =>  $final_copper_wt ,  'inventory_status' => 'melting_started'
                                    ]);

                        if((float)$final_copper_wt >= (float)$fetched_total_net_wt)
                            {
                              DB::table('inw_inv')
                              ->where('id',$posted_copper_poid)
                              ->update([
                                        'inventory_status' => 'over'
                                        ]);
                            }                       

                     }
                     
                     if( $zinc_tobe_melted =='') 
                        {
                           $zinc_tobe_melted = 0;
                        }

                     if($posted_zinc_poid > 0)
                     {
                        $existing_melted_wt =  DB::table('inw_inv')
                        ->where('id', $posted_zinc_poid)
                        ->get();

                        $fetched_total_net_wt = $existing_melted_wt[0]->total_actual_net_wt;

                        $final_zinc_wt = $zinc_tobe_melted  + $existing_melted_wt[0]->melted_weight;


                        DB::table('inw_inv')
                          ->where('id',$posted_zinc_poid)
                          ->update([
                                    'melted_weight' =>  $final_zinc_wt ,  'inventory_status' => 'melting_started'
                                    ]);

                        if((float)$final_zinc_wt >= (float)$fetched_total_net_wt)
                            {
                              DB::table('inw_inv')
                              ->where('id',$posted_zinc_poid)
                              ->update([
                                        'inventory_status' => 'over'
                                        ]);
                            }



                     }      

                }
              
                return \App::make('redirect')->back();
                
            } // start button code ends here

          }  //end else of melting weight function
          //return \App::make('redirect')->back();
    }//melting weight function end
    //===============================================================================================
    public function insert_weight_entry(request $request)
    {
      //weight , deviceid , screen_name , batch_no ,  vcompo , vempty_param
      // + weight + "&devid=" + deviceid + "&screen=" + screen_name + "&batchno=" + batch_no + "&compo=" + vcompo + "&empty_param=" + 0
      $sensor_weight = $request->weight;
      $deviceid      = $request->devid;
      $screen        = $request->screen;
      $batchno       = $request->batchno;
      $compo         = $request->compo;
      $table_name    = $request->table_name;
  
  //Anjali Omkar:27-09-2024:Insert weight in weight_entry table
  $result = DB::insert('insert into weight_entry 
  (
      weighing_scale_no, 
      parameter1, 
      parameter2, 
      parameter3, 
      sensor_weight, 
      manual_weight,
      table_name
  )
  values 
  (
      ?, ?, ?, ?, ?, ?,?
  )
  ', 
  [
    $deviceid,
    $screen,
    $batchno,                                             
    $compo, 
    $sensor_weight,
    '0',
    $table_name

  ]);

  echo $result ? '1' : '0';

    }
    //=======================================================================================================================

    //23-11-2022 :Anjali Omkar : SMI-162 : m_index list page (sql table melting_wt_data)

    public function melting_m_index_list(request $request)
    {
      $pending_mso = 0;
      $melting_wt_data = DB::table('melting_wt_data')
                         ->get();

      $current_date = date('Y-m-d');

      $qry_txt = "SELECT inw_inv.*, inw_inv.id AS INWID , purchase_orders.* FROM inw_inv
                  LEFT JOIN purchase_orders ON purchase_orders.inw_inv_id = inw_inv.id
                  WHERE inw_inv.inventory_status != 'over' AND item like '%Copper%' ";

                $inv_Copper =  DB::select(DB::raw($qry_txt));


      $qry_txt2 = "SELECT inw_inv.*, inw_inv.id AS INWID , purchase_orders.* FROM inw_inv
                            LEFT JOIN purchase_orders ON purchase_orders.inw_inv_id = inw_inv.id
                            WHERE inw_inv.inventory_status != 'over' AND (item like '%Zinc%' OR item like '%Tin%') ";

                $inv_Zinc =  DB::select(DB::raw($qry_txt2));

      $qry_txt3 = "SELECT inw_inv.*, inw_inv.id AS INWID , purchase_orders.* FROM inw_inv
                LEFT JOIN purchase_orders ON purchase_orders.inw_inv_id = inw_inv.id
                WHERE inw_inv.inventory_status != 'over' AND item like '%brass%' ";

                $inv_Brass =  DB::select(DB::raw($qry_txt3));

      if($request->isMethod('get'))
          {
            $fromdate = '';
            $todate   = '';
            $qry_txt = "SELECT * FROM  melting_wt_data  WHERE date(`time_m`) = '".$current_date."'";


            $qry_txt.=" ORDER BY id DESC";

            $sv_qry =  DB::select(DB::raw($qry_txt));
            return view('melting.m_index_list',compact('melting_wt_data' , 'pending_mso','fromdate', 'todate' ,'sv_qry' ,'inv_Zinc' , 'inv_Brass' , 'inv_Copper'));


          }
      else
          {

            $main=$request->submit;
            if($main == 'Display')
              {
                $fromdate = $request->from;
                $todate   = $request->to;
                $qry_txt = "SELECT * FROM   melting_wt_data  WHERE 1";

                if($fromdate != '' && $todate != '')
                {
                $qry_txt.=  " AND date(`time_m`) BETWEEN '".$fromdate."' AND '".$todate."' ";
                }

                $qry_txt.= " ORDER BY id DESC";

                $sv_qry =  DB::select(DB::raw($qry_txt));

                return view('melting.m_index_list',compact('melting_wt_data' , 'pending_mso','fromdate', 'todate' ,'sv_qry' ,'inv_Zinc' , 'inv_Brass' , 'inv_Copper'));
              }
            else
              {
               // dd(request()->all());
                $melting_wt_data_arr = $request->savebutton;

                $melting_wt_data_ID     = $melting_wt_data_arr[0];
                $brass_wt               = $request->brass_wt[$melting_wt_data_ID];
                $brass_compo            = $request->brass_compo[$melting_wt_data_ID];
                $zinc_wt                = $request->zinc_wt[$melting_wt_data_ID];
                $copper_wt              = $request->copper_wt[$melting_wt_data_ID];
                $brass_purchase_inv_id  = $request->brass_pocmb[$melting_wt_data_ID];
                $copper_purchase_inv_id = $request->Cu_pocmb[$melting_wt_data_ID];
                $zinc_purchase_inv_id   = $request->Zn_pocmb[$melting_wt_data_ID];

                 DB::table('melting_wt_data')
                ->where('id', $melting_wt_data_ID)
                ->update(['brass_wt' => $brass_wt , 'brass_compo' => $brass_compo ,
                'zinc_wt'=> $zinc_wt , 'copper_wt' => $copper_wt , 'copper_purchase_inv_id' => $copper_purchase_inv_id ,
                 'brass_purchase_inv_id' => $brass_purchase_inv_id , 'zinc_purchase_inv_id' => $zinc_purchase_inv_id]);

                 echo '<script>alert("Record updated successfully!");</script>';

                echo "<script>window.location.replace('/melting/melting_m_index_list')</script>";

              }
            }

    }
    //===============================================================================================
    //13-03-2020 Nagashree: new sub- melting function start
    public function m_index (request $request)
    {
        $check_melting_status =  DB::table('melting_batch_wt')
                                ->where('status', 'started')
                                ->orderBy('melting_ba_wid','desc')
                                ->first();
        if($check_melting_status)  
        {
          $melting_status =  $check_melting_status->status;
        }                      
        else
        {
          $melting_status =  'completed';
        }

        $melting = DB::table('melting_batch_wt')
                ->where('status', 'started')
                ->orderBy('melting_ba_wid','desc')
                ->first();

        $flag=0;
                error_reporting(0);
                //fetching data
                $Crucible_No = "1";
                $Batch_No = $melting->batch_no;
                $Grade = $melting->compo;
                $Total_Kg_Melted = $melting->total_kg;
                $copper_percentage = $melting->copper_percentage;

                $max_melting_wt_data =  DB::table('melting_wt_data')
                                        ->where('melting_batch_no' , $melting->batch_no)
                                        ->orderBy('id','desc')
                                        ->take(1)
                                        ->get();


                $qry_txt = "SELECT inw_inv.*, inw_inv.id AS INWID , purchase_orders.* FROM inw_inv
                  LEFT JOIN purchase_orders ON purchase_orders.inw_inv_id = inw_inv.id
                  WHERE inw_inv.inventory_status != 'over' AND item like '%Copper%' ";

                $inv_Copper =  DB::select(DB::raw($qry_txt));


                $qry_txt2 = "SELECT inw_inv.*, inw_inv.id AS INWID , purchase_orders.* FROM inw_inv
                            LEFT JOIN purchase_orders ON purchase_orders.inw_inv_id = inw_inv.id
                            WHERE inw_inv.inventory_status != 'over' AND (item like '%Zinc%' OR item like '%Tin%') ";

                $inv_Zinc =  DB::select(DB::raw($qry_txt2));

                $qry_txt3 = "SELECT inw_inv.*, inw_inv.id AS INWID , purchase_orders.* FROM inw_inv
                LEFT JOIN purchase_orders ON purchase_orders.inw_inv_id = inw_inv.id
                WHERE inw_inv.inventory_status != 'over' AND item like '%brass%' ";

                $inv_Brass =  DB::select(DB::raw($qry_txt3));

                $last_5entries_data = DB::table('melting_wt_data')
                                      ->orderby('ID', 'desc')
                                      ->take(5)
                                      ->get();
                $last_entry_data = DB::table('melting_wt_data')
                                      ->orderby('ID', 'desc')
                                      ->take(1)
                                      ->get();


                $compositions = DB::table('compositions')
                                      ->select('compo_name')
                                      ->where(function ($query) {
                                          $query->where('compo_name', 'LIKE', 'CuZn%')
                                                ->orWhere('compo_name', 'LIKE', 'CuSn%');
                                      })
                                      ->whereRaw('LENGTH(compo_name) <= 6')
                                      ->orderBy('compo_name', 'asc')
                                      ->get();                       



         $inv_Zinc =  DB::select(DB::raw($qry_txt2));

        if($request->isMethod('get'))
        {
             //return view('melting.m_index',compact('melting','max_melting_wt_data' , 'purchase_orders_brass', 'purchase_orders_brass_meltingStarted','purchase_orders_Zinc', 'purchase_orders_Zinc_meltingStarted','purchase_orders_Copper', 'purchase_orders_Copper_meltingStarted' , 'copper_percentage' , 'Crucible_No','Batch_No','Grade','Total_Kg_Melted' , 'melting_status'));
             return view('melting.m_index',compact('compositions','last_entry_data' ,'last_5entries_data' ,'inv_Copper' , 'inv_Zinc' , 'inv_Brass' , 'melting','max_melting_wt_data' ,  'copper_percentage' , 'Crucible_No','Batch_No','Grade','Total_Kg_Melted' , 'melting_status'));
        }
        else {

          //dd($request);
          // 13-03-2020 Nagashree Priyanshu : Time stamp
          //$time_m = date("d:M:Y h:i:s");

          $main=$request->submit;
          if($main == 'Add')
          {

            // 13-03-2020 Nagashree Priyanshu : Furnace No.
            $crucible_no = $request->crucible_no;
            // 13-03-2020 Nagashree Priyanshu : Melting Batch No.
            $melting_batch_no =$request->galai_no;
            // 13-03-2020 Nagashree Priyanshu : Compostion of current Melting
            //12-01-2023 Added by Anjali Omkar : Copper percentage new control
            $composition = $request->melting_compo; //$request->compo;
            $new_copper_percentage = $request->compo;

            // 13-03-2020 Nagashree Priyanshu : Total quantity of current melting batch
            $prev_qty =$request->total_qty;
            // 13-03-2020 Nagashree Priyanshu : Brass scrap qty
            $brass_qty=$request->txtb1;
            // 13-03-2020 Nagashree Priyanshu : Brass scrap composition
            $added_composition =$request->txtcomp2;
            // 13-03-2020 Nagashree Priyanshu : Zinc for brass
            $zinc_for_brass =$request->txtz1;
            // 13-03-2020 Nagashree Priyanshu : copper for brass
            $copper_for_brass =$request->txtc1;
            // 13-03-2020 Nagashree Priyanshu :zinc according to copper
            $zinc_ind_wt =$request->txtz2;
            // 13-03-2020 Nagashree Priyanshu : copper according to zinc
            $copper_ind_wt=$request->txtc2;

            $zinc_thrdctrl_wt   = $request->ZnAll;
            $copper_thrdctrl_wt = $request->CuAll;

            if ($brass_qty != 0)
            {// 13-03-2020 Nagashree Priyanshu: Brass scrap is taken
              $zinc_wt = $zinc_for_brass;
              $copper_wt = $copper_for_brass;
            }
            else {
              // 13-03-2020 Nagashree Priyanshu : Copper & zinc Taken
              $brass_qty = 0;
              $added_composition = 0;

              if($zinc_ind_wt != '' && $zinc_ind_wt > 0)
                {
                  $zinc_wt   = $zinc_ind_wt;
                  $copper_wt = $copper_ind_wt;
                }
              else //05-09-2023 Anjali : optional entry of copper and zinc
                {
                    if($zinc_thrdctrl_wt !='' || $copper_thrdctrl_wt !='')
                      {
                        if($zinc_thrdctrl_wt =='' || $zinc_thrdctrl_wt<= 0)
                          {
                            $zinc_wt   = 0;
                          }
                        else
                          {
                            $zinc_wt   = $zinc_thrdctrl_wt;
                          }

                        if($copper_thrdctrl_wt =='' || $copper_thrdctrl_wt <= 0)
                          {
                            $copper_wt = 0;
                          }
                        else
                          {
                            $copper_wt = $copper_thrdctrl_wt;
                          }
                      }

                }



            }

            //echo $zinc_wt;
            //echo $copper_wt; exit;
            // 13-03-2020 Nagashree Priyanshu : Final Total in kgs
            $total_wt_final = $prev_qty + $brass_qty + $zinc_wt + $copper_wt ;

            $posted_copper_poid =   $request->Cu_pocmb;
            $posted_zinc_poid   =   $request->Zn_pocmb;
            $posted_brass_poid  =   $request->brass_pocmb;

            if($posted_brass_poid == '')
            {
              $posted_brass_poid = 0;
            }
            if($posted_copper_poid  == '')
            {
              $posted_copper_poid  = 0;
            }
            if($posted_zinc_poid == '')
            {
              $posted_zinc_poid = 0;
            }
            $crucible_no = 1;
          // 13-03-2020 Nagashree Priyanshu : Inserting to DB
            DB::insert('insert into melting_wt_data (crucible_no,melting_batch_no,
                                                    melting_compo,brass_wt,brass_compo,
                                                    zinc_wt,copper_wt ,copper_percentage , copper_purchase_inv_id,  zinc_purchase_inv_id , brass_purchase_inv_id)
                                                    values(?,?,?,?,?,?,?,?,?,?,?)',
                                                [$crucible_no,$melting_batch_no,$composition,
                                                $brass_qty,$added_composition,$zinc_wt,$copper_wt,$new_copper_percentage , $posted_copper_poid , $posted_zinc_poid , $posted_brass_poid  ]);

            $last_inserted_mwd_pid =  DB::getPdo()->lastInsertId();
            //==========================================================================================================
            //31-08-2024 : insert in local db
            $dataArray[] = [
              'id' => $last_inserted_mwd_pid,
              'crucible_no' => $crucible_no,
              'melting_batch_no' => $melting_batch_no,
              'melting_compo' => $composition,
              'brass_wt' => $brass_qty,
              'brass_compo' => $added_composition,
              'zinc_wt' => $zinc_wt,
              'copper_wt' => $copper_wt,
              'copper_percentage' => $new_copper_percentage,
              'copper_purchase_inv_id' => $posted_copper_poid,
              'zinc_purchase_inv_id' => $posted_zinc_poid,
              'brass_purchase_inv_id' => $posted_brass_poid,
          ];

          

          $dataJson = json_encode([
            'received_data' => $dataArray,
            'status' => 'success',
            'message' => 'Data sent successfully'
         ]);

          // Use cURL to send data
          $ch = curl_init('http://www.smirp.dyndns.org:81/insert_melting_wt_data.php');
          curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
          curl_setopt($ch, CURLOPT_POST, true);
          curl_setopt($ch, CURLOPT_POSTFIELDS, [
              'data' => $dataJson
          ]);

          $response = curl_exec($ch);
                  
                  //exit;
                  // if(curl_errno($ch)) 
                  // {
                  //     echo 'cURL error: ' . curl_error($ch);
                  // } 
                  // else
                  // {
                  //     echo 'Response from server: ' . $response;
                  // }

            //==========================================================================================================

            //-4-05-2023 : Anjali Omkar : Link melting with inward
            //new code starts here
            if($posted_copper_poid > 0)
            {
                $existing_melted_wt =  DB::table('inw_inv')
                ->where('id',$posted_copper_poid)
                ->get();

                $fetched_total_net_wt = $existing_melted_wt[0]->total_actual_net_wt;

                $final_copper_wt = $copper_wt  + $existing_melted_wt[0]->melted_weight;


                DB::table('inw_inv')
                  ->where('id',$posted_copper_poid)
                  ->update([
                            'melted_weight' =>  $final_copper_wt ,  'inventory_status' => 'melting_started'
                            ]);

                 //anjali Omkar : if remaining  weight to be melted <= 5 than actual net wet make inventory status of invoice over
                $Cu_wt_difference = (float)$fetched_total_net_wt -  (float)$final_copper_wt;

                if($Cu_wt_difference <= 5)
                //if((float)$final_copper_wt >= (float)$fetched_total_net_wt)
                    {
                      DB::table('inw_inv')
                      ->where('id',$posted_copper_poid)
                      ->update([
                                'inventory_status' => 'over'
                                ]);
                    }
            }


            if($posted_zinc_poid > 0)
              {
                        $existing_melted_wt =  DB::table('inw_inv')
                                    ->where('id', $posted_zinc_poid)
                                    ->get();

                        $fetched_total_net_wt = $existing_melted_wt[0]->total_actual_net_wt;

                        $final_zinc_wt = $zinc_wt  + $existing_melted_wt[0]->melted_weight;


                        DB::table('inw_inv')
                          ->where('id',$posted_zinc_poid)
                          ->update([
                                    'melted_weight' =>  $final_zinc_wt ,  'inventory_status' => 'melting_started'
                                    ]);

                        $zn_wt_difference = (float)$fetched_total_net_wt -  (float)$final_zinc_wt;

                         //anjali Omkar : if remaining  weight to be melted <= 5 than actual net wet make inventory status of invoice over

                        //if((float)$final_zinc_wt >= (float)$fetched_total_net_wt)
                          if($zn_wt_difference <= 5)
                            {
                              DB::table('inw_inv')
                              ->where('id',$posted_zinc_poid)
                              ->update([
                                        'inventory_status' => 'over'
                                        ]);
                            }



              }

              if($posted_brass_poid  > 0)
              {
                $existing_melted_wt =  DB::table('inw_inv')
                ->where('id', $posted_brass_poid )
                ->get();

                $fetched_total_net_wt = $existing_melted_wt[0]->total_actual_net_wt;

                $final_brass_wt = $brass_qty  + $existing_melted_wt[0]->melted_weight;

                DB::table('inw_inv')
                ->where('id',$posted_brass_poid)
                ->update([
                          'melted_weight' =>   $final_brass_wt ,  'inventory_status' => 'melting_started'
                          ]);

              //anjali Omkar : if remaining  weight to be melted <= 5 than actual net wet make inventory status of invoice over

              $br_wt_difference = (float)$fetched_total_net_wt - (float) $final_brass_wt;


              //if((float) $final_brass_wt >= (float)$fetched_total_net_wt)
               if($br_wt_difference <= 5 )
                  {
                    DB::table('inw_inv')
                    ->where('id',$posted_brass_poid)
                    ->update([
                              'inventory_status' => 'over'
                              ]);
                  }

              }




           //new code ends here
            DB::table('melting_batch_wt')
                    ->where('crucible_no',$crucible_no)
                    ->where('batch_no',$melting_batch_no)
                    ->update([
                            'total_kg' => $total_wt_final, 'copper_percentage' =>$new_copper_percentage
                            ]);

            //return \App::make('redirect')->back(); //commented by Anjali Omkar
            echo "<script>window.location.replace('/melting/m_index')</script>";

          }
    else{
            //22-03-2020 Nagashree : add the code for "Stop" here

            //10-02-2024 Anjali : Stop casting after stopping melting
            //22-03-2020 Nagashree : Changing the status of melting to completed
                $melting_status = "started";
                $melting_row = DB::table('melting_batch_wt')
                            ->where('status',$melting_status)
                            ->get();

                
                if(count($melting_row)== 0)
                    {
                      echo"<script>
                        alert ('No Melting batch to stop.' );
                        window.location.replace('/melting/m_index');
                        </script>";
                    }
                  else{
                        DB::table('melting_batch_wt')
                        ->where('status', 'started')
                        ->update([
                          'status' => 'completed'
                        ]);

                        //=====================================================================================
                      // 29-08-2024 :Anjali Omkar : smi-245 : Call python script to start meter reading
                      $localMachineUrl = "http://www.smirp.dyndns.org:81/meter_reading.php";                     
                      
                      $curl = curl_init();
                      
                      curl_setopt_array($curl, [
                          CURLOPT_URL => $localMachineUrl,
                          CURLOPT_RETURNTRANSFER => true,
                          CURLOPT_POST => true // Set request method to POST
                          
                      ]);
                      
                      $response = curl_exec($curl);
                      
                      if ($response === false)
                       {
                          $error = curl_error($curl);
                          echo "cURL Error: $error\n";
                       } 
                       else 
                       {
                          $out = $response;

                          $reading = 0;
                          if (preg_match('/\["([\d.]+)"\]/', $response, $matches))
                          {
                              $reading = $matches[1];
                          } else
                          {
                              $reading = 0;
                          }

                          $meltingBatchId = $melting_batch->melting_ba_wid;

                          DB::table('melting_batch_wt')
                          ->where('melting_ba_wid' , $melting_row[0]->melting_ba_wid )
                          ->update([
                            'stop_reading' => $reading
                          ]);

                          //=================================================================================
                          // stop local db melting casting  
                          $localMachineUrl = "http://www.smirp.dyndns.org:81/stop_melting_casting.php";
                          
                              $curl = curl_init();
                      
                              curl_setopt_array($curl, [
                                  CURLOPT_URL => $localMachineUrl,
                                  CURLOPT_RETURNTRANSFER => true,
                                  CURLOPT_POST => true // Set request method to POST
                                  
                              ]);
                              
                               $response = curl_exec($curl); 
                              
                              // if ($response === false)
                              // {
                              //     $error = curl_error($curl);
                              //     echo "cURL Error: $error\n";
                              // } 
                              // else 
                              // {
                              //     $out = $response;

                              // }
                         
                       }   

                      //======================================================================================


                        //10/02/2024 Anjali Omkar Stop casting batch where status is started

                        //code starts here

                         // stop button clicked code starts
                        //code when casting is stopped
                        //1. sAVE tOTAL KG CASTED FROM COILER_DATA TO MELTING TABLE
                        //2. change status to completed
                        //3. reset all coiler counters
                        // 22-03-2020 Nagashree : coiler counters reset python
                        $latest_casted = DB::table('coiler_data')
                                          ->orderBy('coiler_id','DESC')
                                          ->first();
                        $total_kg_casted_sensor =  $latest_casted->TOTAL_WEIGHT;
                        $casting_status = "started";
                        $casting_row = DB::table('melting')
                                    ->where('status',$casting_status)
                                    ->get();

                        foreach($casting_row as $crkey => $crvalue)
                          {            
                              $casting_id = $casting_row[$crkey]->id;


                              //Anjali Omkar : 22-06-2022 : SMI-145 : Update total_kg_casted_manual column in melting table
                              $casted_wt_Manual_latest = DB::table('casted_weight')
                                                        ->select(DB::raw('SUM(coil_wt) as total_kg_casted_manual'))
                                                        ->groupBy('melting_no')
                                                        ->where('melting_no', $casting_id)
                                                        ->get();

                              $total_kg_casted_manual  = $casted_wt_Manual_latest[0]->coil_wt ;


                              DB::table('melting')
                                ->where('id',$casting_id)
                                ->update([
                                        'Total_Kg_Casted' => $total_kg_casted,
                                        'Total_Kg_Casted_Manual' => $total_kg_casted_manual,    //Anjali Omkar : 22-06-2022 : SMI-145 : Update total_kg_casted_manual column in melting table
                                        'status' => "completed" , 'M_C_Stop_time' => now()]);

                              //Anjali Omkar : 09-02-2023 : Update all casting process alarms status to 'alarm_solved' when process is completted

                              date_default_timezone_set('Asia/Kolkata');
                              $solved_time = date("Y-m-d H:i:s");
                              DB::table('allprocess_alarms_trs')
                                ->where('process_trs_id', $casting_id)
                                ->where('process_name', 'Casting')
                                ->update(['alarm_status' => 'alarm_solved', 'alarm_solved_time' => $solved_time]);

                          }
                           // 22-03-2020 Nagashree : coiler counters reset python

                        // exec('C:\Python312\python C:\Users\admin\PycharmProjects\reset_coiler_counters\reset_coiler_counters.py',$output,$ret);
                        // //var_dump($output);
                        // if ($ret != 0) {
                        //   exec('C:\Python312\python C:\Users\admin\PycharmProjects\reset_coiler_counters\reset_coiler_counters.py',$output,$ret);


                        //    }

                        //code ends here


                        echo "<script>
                          window.location.replace('/melting/m_index');
                        </script>";
                      }

          }
      }
  }

  //========================================================================================================================

    //melting function start
    public function index (request $request)
    {
      //error_reporting(0);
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

        $melting = DB::table('melting')
                  ->orderBy('id','desc')
                  ->first();
       
        $melting_batch = DB::table('melting_batch_wt')
                  ->where('status','started')
                  ->orderBy('melting_ba_wid','desc')
                  ->first();
        $coiler = DB::table('coiler_data')
                  ->orderBy('coiler_id','desc')
                  ->first();

        $casting_process_status = $melting->status;


       
          $flag=0;
                  error_reporting(0);
                  date_default_timezone_set('Asia/Calcutta');
                  //fetching data
                  $Melting_Start_time = '';  $Gas_reading_Melting_Start_time = '';  // added by Anjali : undefined variable errors afer commenting error_reporting(0)
                  if($melting->status == "started" || $melting->status == "created")
              		{//1
                          
                          $casting_start_reading    = $melting->start_reading;
                          $casting_stop_reading     = $melting->stop_reading;

                          $flag=1;
                          //$casting_no = $melting->id; //commented  by  Anjali Omkar
                          $Crucible_No = $melting_batch->crucible_no;
                          $Batch_No    = $melting_batch->batch_no;
                          $casting_no  = $Batch_No ;    //12-10-23 Added by Anjali Omkar  casting_no = melting_no

                          $Grade                          = $melting_batch->compo;
                          $Melting_Start_time             = "01:00:00";
                          $Gas_reading_Melting_Start_time = "0";
                          $Grade = $melting_batch->compo;

                          if($melting->M_C_Start_time == "")
                          {
                           // $M_C_Start_time =  Math.floor(Date.now() / 1000); //commented by anjali :28/3/2022:jira smi 116
                           $now = strtotime(now());
                           $M_C_Start_time = floor($now / 1000);
                          }
                          else
                          {                           
                            $M_C_Start_time = $melting->M_C_Start_time;
                          }
                          if($melting->Gas_Reading_On_M_C_Start_time == '')
                          {
                            $Gas_Reading_On_M_C_Start_time = '0';
                          }
                          else
                          {                          
                          $Gas_Reading_On_M_C_Start_time = $melting->Gas_Reading_On_M_C_Start_time;
                          }

                          $M_C_Stop_time = $melting->M_C_Stop_time;

              			      $Gas_Reading_On_M_C_STOP_time = $melting->Gas_Reading_On_M_C_STOP_time;
              			      $Total_Kg_Melted              = $coiler->TOTAL_WEIGHT;

                          //Anjali Omkar :22-06-2022 : SMI-145 : change variable name to Total_Kg_Casted_Sensor
                          $Total_Kg_Casted_Sensor       = $coiler->TOTAL_WEIGHT;

                           //Anjali Omkar : 20-06-2022 : SMI-145 : Display manual entry weight in new column
                          $casting_status = "started";
                          $casting_row = DB::table('melting')
                                    ->where('status',$casting_status)
                                    ->get();

                          $casting_id = $casting_row[0]->id;


                          //Anjali Omkar : 22-06-2022 : SMI-145 : Update total_kg_casted_manual column in melting table
                          $casted_wt_Manual_latest = DB::table('casted_weight')
                                                      ->select(DB::raw('SUM(coil_wt) as total_kg_casted_manual'))
                                                      ->groupBy('melting_no')
                                                      ->where('melting_no', $casting_id)
                                                      ->get();

                          $Total_Kg_Casted_Manual  = $casted_wt_Manual_latest[0]->total_kg_casted_manual ;

              			      $D_C_die_Size_1 = $melting->die_Size_1;
              			      $D_C_die_Size_2 = $melting->die_Size_2;
              		      	$D_C_die_Size_3 = $melting->die_Size_3;
              			      $D_C_die_Size_4 = $melting->die_Size_4;
              			      $D_C_die_Size_5 = $melting->die_Size_5;
              			      $D_C_die_Size_6 = $melting->die_Size_6;
              			      $D_C_die_Size_7 = $melting->die_Size_7;
              			      $D_C_die_Size_8 = $melting->die_Size_8;
              			      $D_C_No_1 = $melting->D_C_No_1;
              			      $D_C_No_2 = $melting->D_C_No_2;
              			      $D_C_No_3 = $melting->D_C_No_3;
              			      $D_C_No_4 = $melting->D_C_No_4;
              			      $D_C_No_5 = $melting->D_C_No_5;
              			      $D_C_No_6 = $melting->D_C_No_6;
              			      $D_C_No_7 = $melting->D_C_No_7;
              			      $D_C_No_8 = $melting->D_C_No_8;
              			      $New_Die_added_1 = $melting->New_Die_added_1;
              			      $New_Die_added_2 = $melting->New_Die_added_2;
              			      $New_Die_added_3 = $melting->New_Die_added_3;
              			      $New_Die_added_4 = $melting->New_Die_added_4;
              			      $New_Die_added_5 = $melting->New_Die_added_5;
              			      $New_Die_added_6 = $melting->New_Die_added_6;
              			      $New_Die_added_7 = $melting->New_Die_added_7;
              			      $New_Die_added_8 = $melting->New_Die_added_8;

                           //Anjali Omkar : 20-04-23 : SMI-170-2023 : added water line numbers code
                          $water_line_no_1 = $melting->water_line_no_1;
                          $water_line_no_2 = $melting->water_line_no_2;
                          $water_line_no_3 = $melting->water_line_no_3;
                          $water_line_no_4 = $melting->water_line_no_4;
                          $water_line_no_5 = $melting->water_line_no_5;
                          $water_line_no_6 = $melting->water_line_no_6;
                          $water_line_no_7 = $melting->water_line_no_7;
                          $water_line_no_8 = $melting->water_line_no_8;

                          $coiler_no1 = $melting->coiler_no1;
                          $coiler_no2 = $melting->coiler_no2;
                          $coiler_no3 = $melting->coiler_no3;
                          $coiler_no4 = $melting->coiler_no4;
                          $coiler_no5 = $melting->coiler_no5;
                          $coiler_no6 = $melting->coiler_no6;
                          $coiler_no7 = $melting->coiler_no7;
                          $coiler_no8 = $melting->coiler_no8;


                          $DisplayStartbutton = 0; // 28/3/2022 : Anjali Omkar : hide start button

          							 //Anjali omkar 20-04-2022: SMI-125  :Added 4 new controls switch1 , switch 2 , composition and size to melting screen and submit only on start.
          							  $Fetchedservo_program =  $melting->servo_program;

                          $servo_data = DB::table('servo_latest_loaded')
                          ->where('index_s' , $Fetchedservo_program)             // added by Anjali Omkar:25/12/2021:jira task:SMI-36
                          ->get();

                          if(count($servo_data) > 0)
                          {
                            $New_switch1 = $servo_data[0]->switch1;
                            $New_switch2 = $servo_data[0]->switch2;
                            $newcompo    = $servo_data[0]->composition;
                            $newsize     = $servo_data[0]->size;

                            if($newcompo == 'CuZn40' ) { $newcompo = '60/40' ;}

                            if($newcompo == 'CuZn37' ) { $newcompo = '63/37' ;}

                            if($newcompo == 'CuZn35' ) { $newcompo = '65/35' ;}

                            if($newcompo == 'CuZn30' ) { $newcompo = '70/30' ;}

                            if($newcompo == 'CuZn25' ) { $newcompo = '75/25' ;}

                            if($newcompo == 'CuZn20' ) { $newcompo = '80/20' ;}

                            if($newcompo == 'CuZn10' ) { $newcompo = '90/10' ;}

                            if($newcompo == 'Copper' ) { $newcompo = 'कॉपर' ;}

                            if($newcompo == 'CuSn2' ) { $newcompo = 'PB2' ;}

                            if($newcompo == 'CuSn5' ) { $newcompo = 'PB5' ;}

                            if($newcompo == 'CuSn7' ) { $newcompo = 'PB7' ;}


                          }
                          else
                          {
                            $New_switch1 = 0;
                            $New_switch2 = 0;
                            $newcompo    = '';
                            $newsize     = '';
                          }

              		}//1
              		
                 // echo 'csr_'.$casting_start_reading;

            $melting_wt = DB::table('melting_batch_wt')
                        //->where('crucible_no',$Crucible_No)
                        ->where('batch_no',$Batch_No)
                        ->get();
            $total_mela=$coiler->TOTAL_WEIGHT;
            $compo = $melting_wt[0]->compo;
            
             // 15-03-2020 Priyanshu : returning the data on page load
             if ($request->isMethod('get'))
             {//3
                 $servo_program = $melting->servo_program; 
                 return view('melting.index',compact('casting_start_reading' , 'casting_stop_reading' ,  'casting_process_status','servo_program','Total_Kg_Casted_Sensor', 'Total_Kg_Casted_Manual' ,'casting_no','Crucible_No','Batch_No','Melting_Start_time','Gas_reading_Melting_Start_time','Grade','M_C_Start_time','Gas_Reading_On_M_C_Start_time','M_C_Stop_time','Gas_Reading_On_M_C_STOP_time','Total_Kg_Melted','total_mela',
                'D_C_die_Size_1','D_C_die_Size_2','D_C_die_Size_3','D_C_die_Size_4','D_C_No_1','D_C_No_2','D_C_No_3','D_C_No_4',
                'New_Die_added_1','New_Die_added_2','New_Die_added_3','New_Die_added_4','D_C_die_Size_5','D_C_die_Size_6','D_C_die_Size_7',
                'D_C_die_Size_8','D_C_No_5','D_C_No_6','D_C_No_7','D_C_No_8','New_Die_added_5','New_Die_added_6','New_Die_added_7','New_Die_added_8','total_mela','compo','access_pages','sub_type', 'DisplayStartbutton','newcompo', 'newsize' ,  'New_switch1' ,'New_switch2' , 'water_line_no_1' , 'water_line_no_2', 'water_line_no_3' , 'water_line_no_4', 'water_line_no_5' , 'water_line_no_6', 'water_line_no_7' , 'water_line_no_8' , 'coiler_no1' , 'coiler_no2', 'coiler_no3' , 'coiler_no4', 'coiler_no5', 'coiler_no6', 'coiler_no7', 'coiler_no8')); //Anjali Omkar :20-04-22 : SMI-125 :added new controls code onclick of start
             }//3
            // 15-03-2020 Priyanshu : on click of submit
            else
             {   //4 start post request else
                $main=$request->submit;
                //dd($request);

                if($main == 'Start Reading')
                  {
                   //=====================================================================================
                      // 29-08-2024 :Anjali Omkar : smi-245 : Call python script to start meter reading
                      $localMachineUrl = "http://www.smirp.dyndns.org:81/meter_reading.php";                     
                      
                      $curl = curl_init();
                      
                      curl_setopt_array($curl, [
                          CURLOPT_URL => $localMachineUrl,
                          CURLOPT_RETURNTRANSFER => true,
                          CURLOPT_POST => true // Set request method to POST
                          
                      ]);
                      
                      $response = curl_exec($curl);
                      
                      if ($response === false)
                       {
                          $error = curl_error($curl);
                          echo "cURL Error: $error\n";
                       } 
                       else 
                       {
                          $out = $response;

                          $reading = 0;
                          if (preg_match('/\["([\d.]+)"\]/', $response, $matches))
                          {
                              $reading = $matches[1];
                          } else
                          {
                              $reading = 0;
                          }

                          $temp_casting_id = DB::table('melting')
                                            ->where('status', 'started')
                                            ->get();

                          DB::table('melting')
                          ->where('id' , $temp_casting_id[0]->id )
                          ->update([
                            'start_reading' => $reading
                           
                          ]);
                         
                        // echo $reading; exit;

                       }   

                       return \App::make('redirect')->back(); // $M_C_Start_time
                  }
                //===========================================================================================================  
                if($main == 'Stop Reading')
                  {
                     //=====================================================================================
                      // 29-08-2024 :Anjali Omkar : smi-245 : Call python script to start meter reading
                      $localMachineUrl = "http://www.smirp.dyndns.org:81/meter_reading.php";                     
                      
                      $curl = curl_init();
                      
                      curl_setopt_array($curl, [
                          CURLOPT_URL => $localMachineUrl,
                          CURLOPT_RETURNTRANSFER => true,
                          CURLOPT_POST => true // Set request method to POST
                          
                      ]);
                      
                      $response = curl_exec($curl);
                      
                      if ($response === false)
                       {
                          $error = curl_error($curl);
                          echo "cURL Error: $error\n";
                       } 
                       else 
                       {
                          $out = $response;

                          $reading = 0;
                          if (preg_match('/\["([\d.]+)"\]/', $response, $matches))
                          {
                              $reading = $matches[1];
                          } else
                          {
                              $reading = 0;
                          }

                          $temp_casting_id = DB::table('melting')
                                            ->where('status', 'started')
                                            ->get();

                          DB::table('melting')
                          ->where('id' , $temp_casting_id[0]->id )
                          ->update([
                            'stop_reading' => $reading
                           
                          ]);
                         
                         // echo $reading; exit;

                       }  
                       
                       return \App::make('redirect')->back(); // $M_C_Start_time
                  }  
                if($main == 'Start')
                { // start button clicked code starts
                      dd($request);
                      $gas_read_start = $machine_gas_start=0;
                      $machine_start = $start_time = $machine_stop ="00:00:00";
                      $machine_gas_stop = $total_qty = $rod1 = $rod2 =$rod3 = $rod4 = 0;
                      $rod5 = $rod6 =$rod7 =$rod8 =$dia1 = $dia2 =$dia3 =$dia4 =$dia5 =0;
                      $dia6 =$dia7 =$dia8 =$new1 =$new2 =$new3 =$new5 =$new4 =  $new6 =$new7 =$new8 = 0;
                      // 15-03-2020 Priyanshu : Assigning all the variables
                      $casting_no = $request->casting_no;
                      $crucible_no = $melting_batch->crucible_no;
                      $galai_no = $melting_batch->batch_no;
                      $Grade = $melting_batch->compo;
                      //$Grade = $request->newcompositioncmb;
                      $start_time = "01:00:00";
                      $gas_read_start = "0";
                      //$machine_start = $request->machine_start;
                      $machine_gas_start = "0";
                      //$machine_stop = $request->machine_stop;
                      $machine_gas_stop = "0";

                     // $total_qty = $request->total_qty;    Commented by anjali omkar - fetch latest total casted weight value by sensor
                     $coiler = DB::table('coiler_data')
                     ->orderBy('coiler_id','desc')
                     ->first();

                     $total_qty        = $coiler->TOTAL_WEIGHT;
                     $total_qty_Manual = $request->total_qty_manual;

                      //Anjali Omkar : 20-04-23 : SMI-170-2023 : added water line numbers code
                     $water_line_no_1 =  $request->water_line_no_1;
                     $water_line_no_2 =  $request->water_line_no_2;
                     $water_line_no_3 =  $request->water_line_no_3;
                     $water_line_no_4 =  $request->water_line_no_4;
                     $water_line_no_5 =  $request->water_line_no_5;
                     $water_line_no_6 =  $request->water_line_no_6;
                     $water_line_no_7 =  $request->water_line_no_7;
                     $water_line_no_8 =  $request->water_line_no_8;

                     //Anjali Omkar : 21-01-2023 added coiler numbers

                        $coiler_no1 = $request->coiler_no_1;
                        $coiler_no2 = $request->coiler_no_2;
                        $coiler_no3 = $request->coiler_no_3;
                        $coiler_no4 = $request->coiler_no_4;
                        $coiler_no5 = $request->coiler_no_5;
                        $coiler_no6 = $request->coiler_no_6;
                        $coiler_no7 = $request->coiler_no_7;
                        $coiler_no8 = $request->coiler_no_8;



                      $rod1 = $request->rod1;
                      $rod2 = $request->rod2;
                      $rod3 = $request->rod3;
                      $rod4 = $request->rod4;
                      $rod5 = $request->rod5;
                      $rod6 = $request->rod6;
                      $rod7 = $request->rod7;
                      $rod8 = $request->rod8;
                      $dia1 = $request->dia1;
                      $dia2 = $request->dia2;
                      $dia3 = $request->dia3;
                      $dia4 = $request->dia4;
                      $dia5 = $request->dia5;
                      $dia6 = $request->dia6;
                      $dia7 = $request->dia7;
                      $dia8 = $request->dia8;
                      $new1 = $request->new1;
                      $new2 = $request->new2;
                      $new3 = $request->new3;
                      $new4 = $request->new4;
                      $new5 = $request->new5;
                      $new6 = $request->new6;
                      $new7 = $request->new7;
                      $new8 = $request->new8;

                      if($crucible_no != "")
                      {

                                   if($compo == "CuZn40")
                                   {
                                     $density = "8.40";
                                   }
                                   elseif($compo == "CuZn37")
                                   {
                                     $density = "8.45";
                                   }
                                   elseif($compo == "CuZn35")
                                   {
                                     $density = "8.45";
                                   }
                                   elseif($compo == "CuZn30")
                                   {
                                     $density = "8.55";
                                   }
                                   elseif($compo == "CuZn20")
                                   {
                                     $density = "8.67";
                                   }
                                   elseif($compo == "CuZn15")
                                   {
                                     $density = "8.65";
                                   }
                                   elseif($compo == "CuSn2")
                                   {
                                     $density = "8.9";
                                   }
                                   elseif($compo == "CuSn5")
                                   {
                                     $density = "8.85";
                                   }
                                   elseif($compo == "Cu")
                                   {
                                     $density = "8.96";
                                   }
                                   elseif($compo == "CuSi1")
                                   {
                                     $density = "8.75";
                                   }
                                   else
                                   {
                                     $density = "8.45";
                                   }
                                   $pulley="127";
                                   $status_casting = "started";
                                   $Grade = $compo;
                                   $machine_start = now();

								   //Anjali Omkar :20-04-2022 : SMI-125 : posted compostion ,size , sw1 , sw2 values and fetched servo_latest_loaded.id to display the melting page values on random access by user

								                  $newcompo = $request->newcompositioncmb;
                                  $newsize  = $request->newsizecmb;

                                  $sw1_param = $request->newswitch1text;
                                  $sw2_param = $request->newswitch2text;

                                  $min_temp = 37;
                                  $max_temp = 47;
                                  $sw1 = 0;
                                  $sw2 = 0;
                                  //echo $compo;
                                  $compo_substr = substr($newcompo,0,4);


                                  DB::table('servo_latest_loaded')
                                  ->where('switch1',$sw1_param)
                                  ->where('switch2',$sw2_param)
                                  ->update([
                                    'composition' => $newcompo,  'size' => $newsize
                                  ]);


                                   $FetchServoID =  DB::table('servo_latest_loaded')
                                                    ->where('switch1',$sw1_param)
                                                    ->where('switch2',$sw2_param)
                                                    ->get();

                                   $ServoID  = $FetchServoID[0]->index_s ;


                                   $grade_data = DB::table('melting_batch_wt')
                                                ->where('batch_no', $galai_no)
                                                ->get();

                                   $Grade =  $grade_data[0]->compo;


                                  //  echo 'Grade = '.$Grade ; exit;
                                     //insert record into melting table
									 //Anjali Omkar : 20-04-22 : SMI-125 : Submitted fetched servo_latest_loaded.id in melting table
                                     DB::insert('insert into melting (Crucible_No,Batch_No,
                                                                               Melting_Start_time,Gas_reading_Melting_Start_time,
                                                                               Grade,M_C_Start_time,Gas_Reading_On_M_C_Start_time,
                                                                               M_C_Stop_time,Gas_Reading_On_M_C_STOP_time,
                                                                               die_Size_1,D_C_No_1,New_Die_added_1,die_Size_2,D_C_No_2,
                                                                               New_Die_added_2,die_Size_3,D_C_No_3,New_Die_added_3,die_Size_4,
                                                                               D_C_No_4,New_Die_added_4,die_Size_5,D_C_No_5,New_Die_added_5,
                                                                               die_Size_6,D_C_No_6,New_Die_added_6,die_Size_7,D_C_No_7,New_Die_added_7,
                                                                                 die_Size_8,D_C_No_8,New_Die_added_8,Pulley_dia,Density,status , servo_program , water_line_no_1 , water_line_no_2 , water_line_no_3 , water_line_no_4, water_line_no_5 , water_line_no_6, water_line_no_7 , water_line_no_8 , coiler_no1 ,coiler_no2 , coiler_no3 , coiler_no4 , coiler_no5 , coiler_no6 , coiler_no7 , coiler_no8)
                                                 values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                                                                           [$crucible_no,$galai_no,$start_time,$gas_read_start,
                                                                           $compo,$machine_start,$machine_gas_start,$machine_stop,
                                                                           $machine_gas_stop, $rod1,$dia1,$new1,
                                                                           $rod2,$dia2,$new2,$rod3,$dia3,$new3,
                                                                           $rod4,$dia4,$new4,$rod5,$dia5,$new5,
                                                                           $rod6,$dia6,$new6,$rod7,$dia7,$new7,
                                                                           $rod8,$dia8,$new8,$pulley,$density,$status_casting,$ServoID , $water_line_no_1 ,$water_line_no_2, $water_line_no_3 ,$water_line_no_4, $water_line_no_5 ,$water_line_no_6, $water_line_no_7 ,$water_line_no_8 , $coiler_no1 , $coiler_no2 , $coiler_no3 , $coiler_no4 , $coiler_no5 , $coiler_no6 , $coiler_no7 , $coiler_no8]);


                               $dataArray[] = [
                                'Crucible_No' => $crucible_no,
                                'Batch_No' => $galai_no,
                                'Melting_Start_time' => $start_time,
                                'Gas_reading_Melting_Start_time' => $gas_read_start,
                                'Grade' => $compo,
                                'M_C_Start_time' => $machine_start,
                                'Gas_Reading_On_M_C_Start_time' => $machine_gas_start,
                                'M_C_Stop_time' => $machine_stop,
                                'Gas_Reading_On_M_C_STOP_time' => $machine_gas_stop,
                                'die_Size_1' => $rod1,
                                'D_C_No_1' => $dia1,
                                'New_Die_added_1' => $new1,
                                'die_Size_2' => $rod2,
                                'D_C_No_2' => $dia2,
                                'New_Die_added_2' => $new2,
                                'die_Size_3' => $rod3,
                                'D_C_No_3' => $dia3,
                                'New_Die_added_3' => $new3,
                                'die_Size_4' => $rod4,
                                'D_C_No_4' => $dia4,
                                'New_Die_added_4' => $new4,
                                'die_Size_5' => $rod5,
                                'D_C_No_5' => $dia5,
                                'New_Die_added_5' => $new5,
                                'die_Size_6' => $rod6,
                                'D_C_No_6' => $dia6,
                                'New_Die_added_6' => $new6,
                                'die_Size_7' => $rod7,
                                'D_C_No_7' => $dia7,
                                'New_Die_added_7' => $new7,
                                'die_Size_8' => $rod8,
                                'D_C_No_8' => $dia8,
                                'New_Die_added_8' => $new8,
                                'Pulley_dia' => $pulley,
                                'Density' => $density,
                                'status' => $status_casting,
                                'servo_program' => $ServoID,
                                'water_line_no_1' => $water_line_no_1,
                                'water_line_no_2' => $water_line_no_2,
                                'water_line_no_3' => $water_line_no_3,
                                'water_line_no_4' => $water_line_no_4,
                                'water_line_no_5' => $water_line_no_5,
                                'water_line_no_6' => $water_line_no_6,
                                'water_line_no_7' => $water_line_no_7,
                                'water_line_no_8' => $water_line_no_8,
                                'coiler_no1' => $coiler_no1,
                                'coiler_no2' => $coiler_no2,
                                'coiler_no3' => $coiler_no3,
                                'coiler_no4' => $coiler_no4,
                                'coiler_no5' => $coiler_no5,
                                'coiler_no6' => $coiler_no6,
                                'coiler_no7' => $coiler_no7,
                                'coiler_no8' => $coiler_no8
                            ];
                            
                            $dataJson = json_encode($dataArray);
                            // Use cURL to send data
                            $ch = curl_init('http://www.smirp.dyndns.org:81/insert_casting.php');
                            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                            curl_setopt($ch, CURLOPT_POST, true);
                            curl_setopt($ch, CURLOPT_POSTFIELDS, [
                                'data' => $dataJson
                            ]);
          
                           $response = curl_exec($ch); //exit;
          
                                    // if(curl_errno($ch)) 
                                    // {
                                    //     echo 'cURL error: ' . curl_error($ch);
                                    // } 
                                    // else
                                    // {
                                    //     echo 'Response from server: ' . $response;
                                    // }
          
  


                               //===================================================================================================================

                                  //  exec('C:\Python312\python C:\Users\admin\PycharmProjects\reset_coiler_counters\reset_coiler_counters.py',$output);
                                  //            //Anjali Omkar :20-04-22 : * Code was present in same place in old controler file.No new entry
                                  //  exec("C:\Python312\python C:\Users\admin\PycharmProjects\cc_servo2_write\cc_servo2_write.py $newcompo $newsize $min_temp $max_temp $sw1 $sw2",$out,$ret);

                                  //                   if($ret == 2000 || $ret == 3000)
                                  //                   {
                                  //                     $msg = " मशीन  1 बंद है ";
                                  //                     echo "<script type='text/javascript'>alert('$msg');</script>";
                                  //                   }
                                  //                   else{
                                  //                     $msg = "सेट हो गया -1";
                                  //                     echo "<script type='text/javascript'>alert('$msg');</script>";
                                  //                   }
                                   return \App::make('redirect')->back(); // $M_C_Start_time
                       } //end  if($crucible_no != "")

                } // start button clicked code ends
                if($main == 'Update')
                { // update button clicked code starts
                        //dd($request);

                        $casting_status = "started";
                        $casting_row = DB::table('melting')
                                    ->where('status',$casting_status)
                                    ->get();
                        $casting_id = $casting_row[0]->id;

                        
                        $servo_program = $request->servo_program;
                        if($servo_program <=0)
                          {
                              echo $servo_program ; 

                                 
								                  $newcompo = $request->newcompositioncmb;
                                  $newsize  = $request->newsizecmb;

                                   $sw1_param = $request->newswitch1text;
                                   $sw2_param = $request->newswitch2text; 

                                  $min_temp = 37;
                                  $max_temp = 47;
                                  $sw1 = 0;
                                  $sw2 = 0;
                                  //echo $compo;
                                  $compo_substr = substr($newcompo,0,4);


                                  DB::table('servo_latest_loaded')
                                  ->where('switch1',$sw1_param)
                                  ->where('switch2',$sw2_param)
                                  ->update([
                                    'composition' => $newcompo,  'size' => $newsize
                                  ]);


                                   $FetchServoID =  DB::table('servo_latest_loaded')
                                                    ->where('switch1',$sw1_param)
                                                    ->where('switch2',$sw2_param)
                                                    ->get();

                                    $ServoID  = $FetchServoID[0]->index_s ; 

                                    $servo_program = $ServoID; 

                                   

                                   DB::table('melting') 
                                   ->where('id',$casting_id)
                                   ->update(['servo_program'=> $servo_program ]); 

                                  $temp =  DB::table('melting') 
                                   ->where('id',$casting_id)
                                   ->get(); 

                                 
                                   
                                   
                                  $servo_program = $temp[0]->servo_program;  



                          }
                        else
                          {
                            $newsize  = $request->newsizetext; 
                          }  
                      

                        $min_temp = 37;
                        $max_temp = 47;
                        $sw1 = 0;
                        $sw2 = 0;

                        $casting_no = $request->casting_no;
                        $crucible_no = $request->crucible_no;
                        $galai_no = $request->galai_no;
                        $start_time = "01:00:00";
                        $gas_read_start = "0";
                        $compo = $request->compo;
                        //$machine_start = $request->machine_start;
                        $machine_gas_start = "0";
                        //$machine_stop = $request->machine_stop;
                        $machine_gas_stop = "0";

                        $total_qty = $request->total_qty;

                        // $total_qty = $request->total_qty;    Commented by anjali omkar - fetch latest total casted weight value by sensor
                          $coiler    = DB::table('coiler_data')
                                       ->orderBy('coiler_id','desc')
                                       ->first();

                          $total_qty = $coiler->TOTAL_WEIGHT;

                        $rod1 = $request->rod1;
                        $rod2 = $request->rod2;
                        $rod3 = $request->rod3;
                        $rod4 = $request->rod4;
                        $rod5 = $request->rod5;
                        $rod6 = $request->rod6;
                        $rod7 = $request->rod7;
                        $rod8 = $request->rod8;
                        $dia1 = $request->dia1;
                        $dia2 = $request->dia2;
                        $dia3 = $request->dia3;
                        $dia4 = $request->dia4;
                        $dia5 = $request->dia5;
                        $dia6 = $request->dia6;
                        $dia7 = $request->dia7;
                        $dia8 = $request->dia8;
                        $new1 = $request->new1;
                        $new2 = $request->new2;
                        $new3 = $request->new3;
                        $new4 = $request->new4;
                        $new5 = $request->new5;
                        $new6 = $request->new6;
                        $new7 = $request->new7;
                        $new8 = $request->new8;

                        $water_line_no_1 = $request->water_line_no_1;
                        $water_line_no_2 = $request->water_line_no_2;
                        $water_line_no_3 =  $request->water_line_no_3;
                        $water_line_no_4 =  $request->water_line_no_4;
                        $water_line_no_5 =  $request->water_line_no_5;
                        $water_line_no_6 =  $request->water_line_no_6;
                        $water_line_no_7 =  $request->water_line_no_7;
                        $water_line_no_8 =  $request->water_line_no_8;

                        //Anjali Omkar : 21-01-2023 added coiler numbers
                        $coiler_no1 = $request->coiler_no_1;
                        $coiler_no2 = $request->coiler_no_2;
                        $coiler_no3 = $request->coiler_no_3;
                        $coiler_no4 = $request->coiler_no_4;
                        $coiler_no5 = $request->coiler_no_5;
                        $coiler_no6 = $request->coiler_no_6;
                        $coiler_no7 = $request->coiler_no_7;
                        $coiler_no8 = $request->coiler_no_8;


                       // water_line_no_1 , water_line_no_2

                        if($compo == "CuZn40")
                        {
                          $density = "8.40";
                        }
                        elseif($compo == "CuZn37")
                        {
                          $density = "8.45";
                        }
                        elseif($compo == "CuZn35")
                        {
                          $density = "8.45";
                        }
                        elseif($compo == "CuZn30")
                        {
                          $density = "8.55";
                        }
                        elseif($compo == "CuZn20")
                        {
                          $density = "8.67";
                        }
                        elseif($compo == "CuZn15")
                        {
                          $density = "8.65";
                        }
                        elseif($compo == "CuSn2")
                        {
                          $density = "8.9";
                        }
                        elseif($compo == "CuSn5")
                        {
                          $density = "8.85";
                        }
                        elseif($compo == "Cu")
                        {
                          $density = "8.96";
                        }
                        elseif($compo == "CuSi1")
                        {
                          $density = "8.75";
                        }
                        else
                        {
                          $density = "8.45";
                        }
                        $pulley="127";
                        $Grade = $compo;

                        $grade_data = DB::table('melting_batch_wt')
                        ->where('batch_no', $galai_no)
                        ->get();

                                              

                        DB::table('melting')
                          ->where('id',$casting_id)
                          ->update([
                                  'Crucible_No' => $crucible_no,
                                  'Batch_No'=>$galai_no,'Melting_Start_time'=>$start_time,
                                  'Gas_reading_Melting_Start_time'=>$gas_read_start,
                                  'Gas_Reading_On_M_C_Start_time'=>$machine_gas_start,
                                  'Gas_Reading_On_M_C_STOP_time'=>$machine_gas_stop,
                                  'die_Size_1'=>$rod1,
                                  'D_C_No_1'=>$dia1,'New_Die_added_1'=>$new1,'die_Size_2'=>$rod2,
                                  'D_C_No_2'=>$dia2,'New_Die_added_2'=>$new2,'die_Size_3'=>$rod3,
                                  'D_C_No_3'=>$dia3,'New_Die_added_3'=>$new3,'die_Size_4'=>$rod4,
                                  'D_C_No_4'=>$dia4,'New_Die_added_4'=>$new4,'die_Size_5'=>$rod5,
                                  'D_C_No_5'=>$dia5,'New_Die_added_5'=>$new5,'die_Size_6'=>$rod6,
                                'D_C_No_6'=>$dia6,'New_Die_added_6'=>$new6,'die_Size_7'=>$rod7,
                                  'D_C_No_7'=>$dia7,'New_Die_added_7'=>$new7,'die_Size_8'=>$rod8,
                                  'D_C_No_8'=>$dia8,'New_Die_added_8'=>$new8,'Pulley_dia'=>$pulley,
                                  'Density'=>$density , 'water_line_no_1' => $water_line_no_1 ,
                                  'water_line_no_2' => $water_line_no_2 , 'water_line_no_3' => $water_line_no_3 ,
                                   'water_line_no_4' => $water_line_no_4, 'water_line_no_5' => $water_line_no_5 ,
                                    'water_line_no_6' => $water_line_no_6 , 'water_line_no_7' => $water_line_no_7 ,
                                    'water_line_no_8' => $water_line_no_8 , 'coiler_no1' => $coiler_no1 , 'coiler_no2' => $coiler_no2 ,
                                    'coiler_no3' => $coiler_no3 , 'coiler_no4' => $coiler_no4  , 'coiler_no5' => $coiler_no5 ,
                                    'coiler_no6' => $coiler_no6  , 'coiler_no7' => $coiler_no7 , 'coiler_no8' => $coiler_no8
                                  ]);


                               

                                   $dataArray_update[] = [
                                     'casting_id' => $casting_id,
                                     'switch1' => $sw1_param,
                                     'switch2' => $sw2_param, 
                                     'casting_id' => $casting_id,
                                     'composition' => $newcompo ,
                                     'size' => $newsize,
                                    'Crucible_No' => $crucible_no,
                                    'Batch_No' => $galai_no,
                                    'Melting_Start_time' => $start_time,
                                    'Gas_reading_Melting_Start_time' => $gas_read_start,
                                    'Gas_Reading_On_M_C_Start_time' => $machine_gas_start,
                                    'Gas_Reading_On_M_C_STOP_time' => $machine_gas_stop,
                                    'die_Size_1' => $rod1,
                                    'D_C_No_1' => $dia1,
                                    'New_Die_added_1' => $new1,
                                    'die_Size_2' => $rod2,
                                    'D_C_No_2' => $dia2,
                                    'New_Die_added_2' => $new2,
                                    'die_Size_3' => $rod3,
                                    'D_C_No_3' => $dia3,
                                    'New_Die_added_3' => $new3,
                                    'die_Size_4' => $rod4,
                                    'D_C_No_4' => $dia4,
                                    'New_Die_added_4' => $new4,
                                    'die_Size_5' => $rod5,
                                    'D_C_No_5' => $dia5,
                                    'New_Die_added_5' => $new5,
                                    'die_Size_6' => $rod6,
                                    'D_C_No_6' => $dia6,
                                    'New_Die_added_6' => $new6,
                                    'die_Size_7' => $rod7,
                                    'D_C_No_7' => $dia7,
                                    'New_Die_added_7' => $new7,
                                    'die_Size_8' => $rod8,
                                    'D_C_No_8' => $dia8,
                                    'New_Die_added_8' => $new8,
                                    'Pulley_dia' => $pulley,
                                    'Density' => $density,
                                    'water_line_no_1' => $water_line_no_1,
                                    'water_line_no_2' => $water_line_no_2,
                                    'water_line_no_3' => $water_line_no_3,
                                    'water_line_no_4' => $water_line_no_4,
                                    'water_line_no_5' => $water_line_no_5,
                                    'water_line_no_6' => $water_line_no_6,
                                    'water_line_no_7' => $water_line_no_7,
                                    'water_line_no_8' => $water_line_no_8,
                                    'coiler_no1' => $coiler_no1,
                                    'coiler_no2' => $coiler_no2,
                                    'coiler_no3' => $coiler_no3,
                                    'coiler_no4' => $coiler_no4,
                                    'coiler_no5' => $coiler_no5,
                                    'coiler_no6' => $coiler_no6,
                                    'coiler_no7' => $coiler_no7,
                                    'coiler_no8' => $coiler_no8
                                ];
                                

                                   
                                    $dataJson_update = json_encode([
                                      'received_data' => $dataArray_update,
                                      'status' => 'success',
                                      'message' => 'Data sent successfully'
                                  ]);

                                
                                    // Use cURL to send data
                                    $ch = curl_init('http://www.smirp.dyndns.org:81/update_servo_casting.php');
                                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                                    curl_setopt($ch, CURLOPT_POST, true);
                                    curl_setopt($ch, CURLOPT_POSTFIELDS, [
                                        'data' => $dataJson_update
                                    ]);
                  
                                  $response = curl_exec($ch); // exit;
          

                       //exec("C:\Python312\python C:\Users\admin\PycharmProjects\cc_servo2_write\cc_servo2_write.py $compo $newsize $min_temp $max_temp $sw1 $sw2",$out,$ret);



                          return \App::make('redirect')->back();

                } // update button clicked code ends
                if($main == 'Stop')
                {       // stop button clicked code starts
                        //code when casting is stopped
                        //1. sAVE tOTAL KG CASTED FROM COILER_DATA TO MELTING TABLE
                        //2. change status to completed
                        //3. reset all coiler counters
                        // 22-03-2020 Nagashree : coiler counters reset python
                        $latest_casted = DB::table('coiler_data')
                                          ->orderBy('coiler_id','DESC')
                                          ->first();
                        $total_kg_casted_sensor =  $latest_casted->TOTAL_WEIGHT;
                        $casting_status = "started";
                        $casting_row = DB::table('melting')
                                    ->where('status',$casting_status)
                                    ->get();

                        $casting_id = $casting_row[0]->id;


                        //Anjali Omkar : 22-06-2022 : SMI-145 : Update total_kg_casted_manual column in melting table
                        $casted_wt_Manual_latest = DB::table('casted_weight')
                                                  ->select(DB::raw('SUM(coil_wt) as total_kg_casted_manual'))
                                                  ->groupBy('melting_no')
                                                  ->where('melting_no', $casting_id)
                                                  ->get();

                        $total_kg_casted_manual  = $casted_wt_Manual_latest[0]->coil_wt ;


                        DB::table('melting')
                          ->where('id',$casting_id)
                          ->update([
                                  'Total_Kg_Casted' => $total_kg_casted,
                                  'Total_Kg_Casted_Manual' => $total_kg_casted_manual,    //Anjali Omkar : 22-06-2022 : SMI-145 : Update total_kg_casted_manual column in melting table
                                  'status' => "completed" , 'M_C_Stop_time' => now()]);

                        //Anjali Omkar : 09-02-2023 : Update all casting process alarms status to 'alarm_solved' when process is completted

                        date_default_timezone_set('Asia/Kolkata');
                        $solved_time = date("Y-m-d H:i:s");
                        DB::table('allprocess_alarms_trs')
                           ->where('process_trs_id', $casting_id)
                           ->where('process_name', 'Casting')
                           ->update(['alarm_status' => 'alarm_solved', 'alarm_solved_time' => $solved_time]);


                           // 22-03-2020 Nagashree : coiler counters reset python

                        exec('C:\Python312\python C:\Users\admin\PycharmProjects\reset_coiler_counters\reset_coiler_counters.py',$output,$ret);
                        //var_dump($output);
                        if ($ret != 0) {
                          exec('C:\Python312\python C:\Users\admin\PycharmProjects\reset_coiler_counters\reset_coiler_counters.py',$output,$ret);


                           }
                        return \App::make('redirect')->back();
                } // stop button clicked code ends
             }   //4 end  post request else
  } //ending melting function

//=======================================================================================================================================================


//date wise or batch wise display melting  gas record
public function gasrecord(request $request)
{
  $from = '';
  $to   = '';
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
    $melting=DB::table('melting')
            ->get();
            $crucible[] = '';
    foreach($melting AS $key => $value)
  	{
  		$crucible[] = $melting[$key]->Crucible_No;
  	}

    $crucible_uni = array_unique($crucible);
    if($request->isMethod('get'))
    {
      return view('melting.gasrecord',compact('sub_type','crucible_uni','access_pages'));
    }
    else
    {
        //on submit
                  $flag=0;
                  $n=1;
                  $cruci =$request->crucible;
                  $batch =$request->batch;
                  if ($request->from != null ||$request->to  != null && $cruci == "no" && $batch == "")
                  {
                          if($request->from == "")
                          {
                            $record=DB::table('melting')
                                    ->where('TIME_M','like',$request->to.'%')
                                    ->get();
                              $n=0;
                                    //print_r($record);
                          }
                          elseif($_POST['to'] == "")
                          {
                            $record=DB::table('melting')
                                    ->where('TIME_M','like',$request->from.'%')
                                    ->get();
                              $n=0;
                          }
                          elseif($request->from != "" && $request->to != "")
                          {
                              if($request->from < $request->to)
                              {
                                $record=DB::table('melting')
                                         ->whereBetween('TIME_M', array("$request->from 00:00:00","$request->to 23:59:59"))
                                        ->get();
                                  $n=0;
                              }
                              else
                              {
                                echo "<script>alert('To Date થી From Date ઓછી હોવી જોઈએ');
                                      window.location.replace('/melting/gasrecord');
                                </script>";
                              }
                          }//endelseif

                  }//end if
                  else
                  {
                    $f_flag = 0;
                    if($cruci != "no" && $batch != "")
                    {

                      $record=DB::table('melting')
                              ->where('Crucible_No',$cruci)
                              ->where('Batch_No',$batch)
                              ->get();
                        $n=0;
                    }
                    elseif($cruci != "no" && $batch == "")
                    {
                      $record=DB::table('melting')
                              ->where('Crucible_No',$cruci)
                              ->get();
                        $n=0;
                    }
                    elseif($cruci == "no" && $batch != "")
                    {
                      $record[]=DB::table('melting')
                              ->where('Batch_No',$batch)
                              ->orderBy('Batch_No','desc')
                              ->first();

                              $n=0;
                    }
                    else
                    {
                      $flag=1;
                    }
                  }
                  $from = $request->from;
                  $to = $request->to;
                  $cruci=$request->$cruci;
                  $batch_no=$request->$batch;
                 return view('melting.gasrecord',compact('sub_type','record','crucible_uni','flag','n','from','to','cruci','batch','access_pages'));
    }
}//end gas reading function

//melting record function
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
    $melting = DB::table('melting')
                ->orderBy('Batch_No','desc')
               ->get();

    $crucible[] ='';

    foreach($melting AS $key => $value)
  	{
  		$crucible[] = $melting[$key]->Crucible_No;
  	}

    $crucible_uni = array_unique($crucible);

    $qry_txt  = "SELECT DISTINCT MELTING_ID FROM melting_temperature_data WHERE MELTING_ID > 0 ORDER BY MELTING_ID DESC";

    $batchno_data =  DB::select(DB::raw($qry_txt));

    if($request->isMethod('get'))
    {
      return view('melting.record',compact('sub_type','crucible_uni','access_pages','batchno_data'));
    }
    else
    {
        //on submit
     
        if($request->submit == 'Save Reading')
        {
            //dd($request);
            foreach($request->start_reading as $skey=>$svalue)
              {
                DB::table('melting')
                ->where('id' , $skey)
                ->update(['start_reading'=>$svalue]);                      
              }

              foreach($request->stop_reading as $pkey=>$pvalue)
              {
                DB::table('melting')
                ->where('id' , $pkey)
                ->update(['stop_reading'=>$pvalue]);                      
              }

              foreach($request->melting_start_reading as $skey=>$svalue)
              {
                DB::table('melting_batch_wt')
                ->where('batch_no' , $skey)
                ->update(['start_reading'=>$svalue]);                      
              }

              foreach($request->melting_stop_reading as $pkey=>$pvalue)
              {
                DB::table('melting_batch_wt')
                ->where('batch_no' , $pkey)
                ->update(['stop_reading'=>$pvalue]);                      
              }

              return \App::make('redirect')->back();
        }

        if($request->submit == 'Clear Selection')
        {
          echo "<script>window.location.replace('/melting/record')</script>";
        }
                  $flag=0;
                  $n=1;

                 // dd($request);

                 // $cruci =$request->crucible;
                  $batch =$request->batch;

                  // $record = DB::table('melting');

                  //  if($request->from == "" && $request->to !='')
                  //    {
                  //     $record->whereBetween('TIME_M', array("$request->to 00:00:00","$request->to 23:59:59"));
                  //    }
                  //  if($request->from != "" && $request->to =='')
                  //    {
                  //     $record->whereBetween('TIME_M', array("$request->from 00:00:00","$request->from 23:59:59"));
                  //    }
                  // if($request->from != "" && $request->to !='')
                  //    {
                  //     $record->whereBetween('TIME_M', array("$request->from 00:00:00","$request->to 23:59:59"));
                  //    }
                  // if($batch !='')
                  //    {
                  //     $record->where('id', $batch) ;
                  //    }
                 

                  // $record->orderBy('Batch_No','desc');

                  // $record = $record->get();

                  $record = DB::table('melting')
                  ->leftJoin('melting_batch_wt', 'melting_batch_wt.batch_no', '=', 'melting.Batch_No')
                  ->select(
                      'melting.*',
                      'melting_batch_wt.start_reading as melting_start_reading',
                      'melting_batch_wt.stop_reading as melting_stop_reading'
                  )
                  ->when($request->from && !$request->to, function ($query) use ($request) {
                      $query->whereBetween('melting.TIME_M', [
                          "$request->from 00:00:00",
                          "$request->from 23:59:59"
                      ]);
                  })
                  ->when($request->to && !$request->from, function ($query) use ($request) {
                      $query->whereBetween('melting.TIME_M', [
                          "$request->to 00:00:00",
                          "$request->to 23:59:59"
                      ]);
                  })
                  ->when($request->from && $request->to, function ($query) use ($request) {
                      $query->whereBetween('melting.TIME_M', [
                          "$request->from 00:00:00",
                          "$request->to 23:59:59"
                      ]);
                  })
                  ->when($batch, function ($query) use ($batch) {
                      $query->where('melting.Batch_No', $batch);
                  })
                  ->orderBy('melting.Batch_No', 'desc')
                  ->get();


                  $n=0;

                  if(count($record) > 0)
                   {
                      $flag = 1;
                   }
                  else
                   {
                     $flag = 0;
                   }


                  $from = $request->from;
                  $to = $request->to;
                 // $cruci=$request->crucible;
                  $batch_no=$request->batch;
                 return view('melting.record',compact('batchno_data','sub_type','record','crucible_uni','flag','n','from','to','batch_no','access_pages'));
    }
}//ending record function
}//end controller
