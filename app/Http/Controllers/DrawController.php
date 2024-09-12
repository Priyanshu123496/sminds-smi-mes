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


//===============================================================================================


//added by Anjali Omkar:27/05/2022:Rolling under shopfloor
public function getRollingdata(request $request)
{

  $q = intval($request->q);

  $wocheckdata  =DB::table('rolling')
                 ->where('rolling_id' , $q)
                 ->where('status' , 'Started')
                 ->get();

  if(count($wocheckdata) > 0)
  {
    echo $wocheckdata;
  }
  else
  {
    echo '0';
  }
}

public function rolling(request $request)
{
  /*$record = DB::table("work_orders")
            ->select('*')
            ->where('Size','like', '%'.'X'.'%')
            ->where('WO_status','pending')
            ->whereNotIn('id',function($query) {
    $query->select('wo_id')->from('rolling')->where('status' , 'finished');
 })->get();*/




  $wocheckdata  =DB::table('rolling')
                   ->where('status' , 'Started')
                 ->get();
  $record = DB::table('work_orders')
                 ->where('Size','like', '%'.'X'.'%')
                 ->orwhere('Size','like', '%'.'*'.'%')
                 ->where('WO_status','pending')
                 ->get();
  if(count($wocheckdata) > 0) // if wo is started
  {
    $DisplayWorkOrders =  DB::table('rolling')
    ->orderBy('rolling_id' , 'DESC')
    ->take(3)
    ->get();

    $existrollingid =  $wocheckdata[0]->rolling_id;
    $existwoid      =  $wocheckdata[0]->wo_id;

   }
  else
  {
    $DisplayWorkOrders = DB::table('rolling')
    ->where('status' , 'finished')
    ->orderBy('rolling_id' , 'DESC')
    ->take(3)
    ->get();

    $existrollingid = 0;
    $existwoid      = 0;
  }

if ($request->isMethod('get'))
  {
   return view('Draw.rolling' , compact('record' , 'DisplayWorkOrders' , 'existrollingid','existwoid'));
  }
else
  {
   // $roll_1_thickness = $roll_2_thickness = $roll_3_thickness = $roll_4_thickness = 0;
   // $roll_1_width =  $roll_2_width =  $roll_3_width =  $roll_4_width = 0;
    $weight  = 0;

    //dd($request);
        $Wo_id            = $request->WO ;
        $draw_size        = $request->diesize;
        $roll_1_thickness = $request->rollingsize1;
        if($roll_1_thickness =='')
        {
          $roll_1_thickness = 0;
        }
        $roll_1_width     = $request->rollingwidth1;
        if( $roll_1_width =='')
        {
          $roll_1_width = 0;
        }
        $roll_2_thickness = $request->rollingsize2;
        if($roll_2_thickness =='')
        {
          $roll_2_thickness = 0;
        }
        $roll_2_width     = $request->rollingwidth2;
        if($roll_2_width =='')
        {
          $roll_2_width = 0;
        }
        $roll_3_thickness = $request->rollingsize3;
        if($roll_3_thickness =='')
        {
          $roll_3_thickness= 0;
        }
        $roll_3_width     = $request->rollingwidth3;
        if($roll_3_width =='')
        {
          $roll_3_width = 0;
        }
        $roll_4_thickness = $request->rollingsize4;
        if( $roll_4_thickness =='')
        {
          $roll_4_thickness = 0;
        }
        $roll_4_width     = $request->rollingwidth4;
        if($roll_4_width=='')
        {
          $roll_4_width = 0;
        }
        $weight           = $request->weight;
        if( $weight=='')
        {
          $weight = 0;
        }

    $datasubmitflag = 0;
    if(isset($request->Start))
      {
          DB::insert('insert into rolling (wo_id,draw_size,roll_1_thickness,roll_1_width,roll_2_thickness,roll_2_width,roll_3_thickness,	roll_3_width , roll_4_thickness , roll_4_width , weight , status)
                                                        values(?,?,?,?,?,?,?,?,?,?,?,?)',[$Wo_id,$draw_size,$roll_1_thickness,$roll_1_width,$roll_2_thickness,$roll_2_width,$roll_3_thickness,$roll_3_width,$roll_4_thickness,$roll_4_width,$weight, 'Started']);

          $datasubmitflag  = 1;
      }
      if(isset($request->Stop))
      {
        $rollingid = $request->rollingidhidden;
        DB::table('rolling')
        ->where('rolling_id', $rollingid)
        ->update([
                   'weight' =>  $weight,
                   'status' => 'finished'
        ]);

        $datasubmitflag  = 1;
      }

      if($datasubmitflag == 1)
      {
        echo "<script>window.location.replace('/Draw/Rolling');</script>";
      }
  }


}

//========================================================================================================
//added by Anjali Omkar:21/12/2021: Draw Planning : jira task  SMI-36

public function planning (request $request)  {
    
  
    error_reporting(0);
    $flag=0;

    $AllMachines = DB::table('draw')
    ->leftJoin('work_orders', 'draw.wo_no', '=', 'work_orders.id')
    ->select('draw.Machine_no'  )
    ->where('draw.planning_status','!=','finished')   
    ->where('draw.Machine_no', '>' , '0')
    ->groupby('draw.Machine_no')
    ->get();

   

    $WOsForAllMachines = DB::table('draw')
    ->leftJoin('work_orders', 'draw.wo_no', '=', 'work_orders.id')
    ->select('draw.Machine_no' , 'draw.draw_id' ,'draw.wo_no', 'draw.planning_status' , 'draw.Inlet_wire_size' , 'draw.Die_size' , 'work_orders.Composition', 'work_orders.Size' , 'draw.WT' )
    ->where('draw.planning_status','!=','finished')   
    ->where('draw.Machine_no', '>' , '0')
    ->get();

    $AllEmployees = DB::table('draw')
    ->leftJoin('employee', 'draw.emp_name', '=', 'employee.emp_name')
    ->select('draw.emp_name'  )
    ->where('draw.planning_status','!=','finished')   
    ->where('draw.Machine_no', '>' , '0')
    ->where('draw.emp_name' , '!=' , '')
    ->groupby('draw.emp_name')
    ->get();

    $EmployeewiseMachines = DB::table('draw')
    ->leftJoin('employee', 'draw.emp_name', '=', 'employee.emp_name')
    ->leftJoin('work_orders', 'draw.wo_no', '=', 'work_orders.id')
    ->select('draw.emp_name', 'draw.Machine_no' , 'draw.draw_id' ,'draw.wo_no', 'draw.planning_status' , 'draw.Inlet_wire_size' , 'draw.Die_size' , 'work_orders.Composition', 'work_orders.Size' , 'draw.WT' )
    ->where('draw.planning_status','!=','finished')   
    ->where('draw.Machine_no', '>' , '0')
    ->where('draw.emp_name' , '!=' , '')
    ->get();

    $WOsForMachine1 = DB::table('draw')
    ->leftJoin('work_orders', 'draw.wo_no', '=', 'work_orders.id')
    ->select('draw.draw_id' ,'draw.wo_no', 'draw.planning_status' , 'draw.Inlet_wire_size' , 'draw.Die_size' , 'work_orders.Composition', 'work_orders.Size' , 'draw.WT' )
    ->where('draw.planning_status','!=','finished')
    ->where('draw.Machine_no', 1)
    ->get();

$WOsForMachine2 = DB::table('draw')
    ->leftJoin('work_orders', 'draw.wo_no', '=', 'work_orders.id')
    ->select('draw.draw_id' ,'draw.wo_no', 'draw.planning_status' , 'draw.Inlet_wire_size' , 'draw.Die_size' , 'work_orders.Composition', 'work_orders.Size' , 'draw.WT' )
    ->where('draw.planning_status','!=','finished')
    ->where('draw.Machine_no', 2)
    ->get();

$WOsForMachine3 = DB::table('draw')
    ->leftJoin('work_orders', 'draw.wo_no', '=', 'work_orders.id')
    ->select('draw.draw_id' ,'draw.wo_no', 'draw.planning_status' , 'draw.Inlet_wire_size' , 'draw.Die_size' , 'work_orders.Composition', 'work_orders.Size' , 'draw.WT' )
    ->where('draw.planning_status','!=','finished')
    ->where('draw.Machine_no', 3)
    ->get();

$WOsForMachine4 = DB::table('draw')
    ->leftJoin('work_orders', 'draw.wo_no', '=', 'work_orders.id')
    ->select('draw.draw_id' ,'draw.wo_no', 'draw.planning_status' , 'draw.Inlet_wire_size' , 'draw.Die_size' , 'work_orders.Composition', 'work_orders.Size' , 'draw.WT' )
    ->where('draw.planning_status','!=','finished')
    ->where('draw.Machine_no', 4)
    ->get();

$WOsForMachine5 = DB::table('draw')
    ->leftJoin('work_orders', 'draw.wo_no', '=', 'work_orders.id')
    ->select('draw.draw_id' ,'draw.wo_no', 'draw.planning_status' , 'draw.Inlet_wire_size' , 'draw.Die_size' , 'work_orders.Composition', 'work_orders.Size' , 'draw.WT' )
    ->where('draw.planning_status','!=','finished')
    ->where('draw.Machine_no', 5)
    ->get();

$WOsForMachine6 = DB::table('draw')
    ->leftJoin('work_orders', 'draw.wo_no', '=', 'work_orders.id')
    ->select('draw.draw_id' ,'draw.wo_no', 'draw.planning_status' , 'draw.Inlet_wire_size' , 'draw.Die_size' , 'work_orders.Composition', 'work_orders.Size' , 'draw.WT' )
    ->where('draw.planning_status','!=','finished')
    ->where('draw.Machine_no', 6)
    ->get();

$WOsForMachine7 = DB::table('draw')
    ->leftJoin('work_orders', 'draw.wo_no', '=', 'work_orders.id')
    ->select('draw.draw_id' ,'draw.wo_no', 'draw.planning_status' , 'draw.Inlet_wire_size' , 'draw.Die_size' , 'work_orders.Composition', 'work_orders.Size' , 'draw.WT' )
    ->where('draw.planning_status','!=','finished')
    ->where('draw.Machine_no', 7)
    ->get();


    $employees_search_data = DB::table('employee')
    ->get();




   /* $draw_data = DB::table('draw')
    ->leftJoin('work_orders', 'draw.wo_no', '=', 'work_orders.id')
    ->where('draw.planning_status','!=','finished')
    ->orderBy("draw.Machine_No",'asc')->get(); */

    $draw_data = DB::table('draw')
    ->where('draw.planning_status','!=','finished')
    ->orderBy("Machine_No",'asc')->get();



    /*$WOsForMachine = DB::table('draw')
            ->leftJoin('work_orders', 'draw.wo_no', '=', 'work_orders.id')
            ->select('draw.draw_id' ,'draw.wo_no', 'draw.planning_status' , 'draw.Inlet_wire_size' , 'draw.Die_size' , 'work_orders.Composition', 'work_orders.Size' , 'draw.WT' )
            ->where('draw.Machine_no', $q)
            ->get(); */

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

  $sub_type = array_unique($sub_type);


    $DistinctMachineNo = DB::table('draw')
                          ->select('Machine_no')
                          ->orderBy("Machine_No",'asc')
                          ->distinct()->get();
   // $DistinctMachineNo = array_unique($DistinctMachineNo);

   $Allcompositions = DB::table('compositions')
   ->orderby('compo_name' , 'asc')
   ->get();

    $NotDispatchedWorkOrdersarray = DB::table('work_orders')
                                    ->select('id' , 'WO_status')
                                    ->where('WO_status','pending')
                                    ->get();

                               //     print_r($EmployeewiseMachines);


      if ($request->isMethod('get'))
        {
          return view('Draw.planning',compact('AllEmployees' , 'EmployeewiseMachines' , 'employees_search_data' , 'AllMachines' ,'WOsForAllMachines' , 'Allcompositions' , 'draw_data','flag','access_pages','sub_type' , 'DistinctMachineNo' , 'NotDispatchedWorkOrdersarray' , 'WOsForMachine1' , 'WOsForMachine2' , 'WOsForMachine3' , 'WOsForMachine4' , 'WOsForMachine5' , 'WOsForMachine6' , 'WOsForMachine7'));
        }
      else
        {//else1
                //dd($request);
                if($request->update)
                {
                  $MachineNo = $request->draw;

                  foreach($request->update as $key=>$value)// exit;
                    {
                      $posted_id = $value; 

                       $wo_id = $request->newWO[$posted_id];
                      if((int)$wo_id <= 0)
                      {
                         $composition = $request->Compocmb[$posted_id];
                         $size = '-1';
                      }
                      else
                      {
                         $composition = $request->composition[$posted_id];
                         $size = $request->size[$posted_id];
                      }

                      //echo $composition ; exit;
                     
                     
                      $inletwiresize = $request->inletwiresize[$posted_id];
                      $diesize = $request->diesize[$posted_id];
                      $wt = $request->WT[$posted_id];
                      $emp_name = $request->emp_name[$posted_id];

                      DB::table('draw')
                        ->where('draw_id', $posted_id)
                        ->update([
                        'Machine_no' => $MachineNo,
                        'Melting_Batch_No' =>$composition,
                        'wo_final_size' =>$size ,
                        'wo_no' => $wo_id ,
                        'Inlet_wire_size' => $inletwiresize,
                        'Die_size' =>  $diesize ,
                        'WT' => $wt ,                        
                        'emp_name' => $emp_name
                      ]);
                  
                    }
                    echo "<script>window.location.replace('/Draw/planning');</script>";
                }
                
                $submit_value = $request->submit;

               if($submit_value == "save")
                {
                          //dd($request);
                          $row_count          = $request->post_row_count; //composition inletwiresize WT
                          if($row_count == '')
                          {
                            $submitted = 1;
                          }
                          else
                          {
                                  $originalrows       = $request->originalrows + 1;

                                  $MachineNo = $request->draw; //newWO WT

                                  $NewWo         = "";
                                  $concat_compo  = "";
                                  $concat_inletwiresize   ="";
                                  $concat_quantity = '';
                                  $submitted = 0;
                                  $NewCompo = '' ;
                                  $NewSize  = '';
                                  $concat_emp_name = '';
                                  $newWOSizetype = '';
                                  $diesizetype = '';

                                  $th_to_mm_limit_data = DB::table('company_conf')
                                  ->get();
                                  
                                  $th_to_mm_limit = $th_to_mm_limit_data[0]->th_to_mm_limit; 

                                //dd($request);
                                for ($i = $originalrows; $i <= $row_count; $i++)
                                {
                                  $NewWo                = $request->newWO[$i];
                                  if($NewWo != '0')
                                      {
                                          $NewWo                = $request->newWO[$i]; //composition size
                                          $NewCompo             = $request->composition[$i];
                                          $NewSize              = $request->size[$i];
                                          $concat_WT            = $request->WT[$i];
                                          $concat_emp_name      = $request->emp_name[$i];

                                          if( ((float)$request->inletwiresize[$i] > (float)$th_to_mm_limit ))
                                            {
                                               $concat_inletwiresize =  round(((float)$request->inletwiresize[$i] * 0.0254) , 2);
                                            }
                                          else
                                          {
                                            $concat_inletwiresize = $request->inletwiresize[$i];
                                          }  

                                          if(((float)$request->diesize[$i] > (float)$th_to_mm_limit ))
                                            {
                                               $concat_diesize =  round(((float)$request->diesize[$i] * 0.0254) , 2);
                                            }
                                          else
                                            {
                                              $concat_diesize       = $request->diesize[$i];
                                            }

                                           
                                          DB::table('draw')->insert([
                                            'Machine_no' => $MachineNo,
                                            'Melting_Batch_No' =>$NewCompo,
                                            'wo_final_size' =>$NewSize ,
                                            'wo_no' => $NewWo ,
                                            'Inlet_wire_size' => $concat_inletwiresize,
                                            'Die_size' =>  $concat_diesize ,
                                            'WT' => $concat_WT ,
                                            'planning_status' => 'planned',
                                            'emp_name' => $concat_emp_name
                                          ]);

                                           //Anjali Omkar : 23-05-2022 : SMI-140 :  status of work order should be updated in WO_process_status column .
                                          DB::table('work_orders')
                                          ->where('id', $NewWo)
                                          ->update([
                                            'WO_process_status'=>'draw' , 'WO_process_size'=>  $concat_diesize
                                          ]);


                                      }
                                    else
                                      {
                                        $NewWo                = $request->newWO[$i];  //Compocmb
                                        $NewCompo             = $request->Compocmb[$i];
                                        $NewSize              = $request->size[$i];
                                        $concat_WT            = $request->WT[$i];
                                        $concat_emp_name      = $request->emp_name[$i];

                                        if( ((float)$request->inletwiresize[$i] > (float)$th_to_mm_limit ))
                                        {
                                          $concat_inletwiresize =  round(((float)$request->inletwiresize[$i] * 0.0254) , 2);
                                        }
                                        else
                                        {
                                          $concat_inletwiresize = $request->inletwiresize[$i];
                                        }  

                                        if(((float)$request->diesize[$i] > (float)$th_to_mm_limit ))
                                        {
                                          $concat_diesize =  round(((float)$request->diesize[$i] * 0.0254) , 2);
                                        }
                                        else
                                        {
                                          $concat_diesize       = $request->diesize[$i];
                                        }


                                        DB::table('draw')->insert([
                                          'Machine_no' => $MachineNo,
                                          'Melting_Batch_No' =>$NewCompo,
                                          'wo_final_size' => '-1' ,
                                          'wo_no' => $NewWo ,
                                          'Inlet_wire_size' => $concat_inletwiresize,
                                          'Die_size' =>  $concat_diesize ,
                                          'WT' => $concat_WT ,
                                          'planning_status' => 'planned',
                                          'emp_name' => $concat_emp_name
                                        ]);
                                      }

                                  $NewWo         = "";
                                  $concat_compo  = "";
                                  $concat_inletwiresize   ="";
                                  $concat_quantity = '';
                                  $submitted = 0;
                                  $concat_emp_name = '';

                                if($i == $row_count)
                                {
                                  $submitted = 1;
                                }
                                }
                          }
                          if($submitted == 1)
                          {
                          echo "<script>window.location.replace('/Draw/planning');</script>";
                          }
                  }
                  else
                  {
                       //dd($request);      
                        //Anjali Omkar : 29-12-2022 : Changed code from ajax call for delete functionality to submit form for page refresh             
                        $delArr = $request->delete;
                        foreach($delArr as  $value) 
                        {
                          $del_id =  $value;
                        }

                        DB::table('draw')->where('draw_id','=',$del_id)->delete();

                        $draw_data = DB::table('draw')
                                                ->where('End_Time' , '0' )             // added by Anjali Omkar:25/12/2021:jira task:SMI-36
                                                ->orderBy("Machine_No",'asc')
                                                ->get();

                        return \App::make('redirect')->back();                        
                   
                  }


        }//else1
  }

//21/12/2021 added by Anjali : the functionality for draw planning

 function getComposition(request $request)
 {

  $q = intval($request->q);

  $FetchCompoVal = DB::table('work_orders')
                   ->select('Composition')
                   ->where('id', $q)
                   ->get();
  echo $FetchCompoVal[0]->Composition;
 }

 function getSize(request $request)
 {
  $q = intval($request->q);

   $FetchSizeVal = DB::table('work_orders')
                   ->select('Size')
                   ->where('id', $q)
                   ->get();
  echo $FetchSizeVal[0]->Size;

 }

 

 function getDieSize(request $request)
 {
  $q = intval($request->q);

   $FetchSizeVal = DB::table('draw')
                   ->select('Die_size')
                   ->where('id', $q)
                   ->get();
  echo $FetchSizeVal[0]->Size;

 }



//=====================================================================================================

  public function Pdata(request $request)
   {
      $flag = 0;
      $q = intval($request->q);

      $originalrows = 0;

     /* $WOsForMachine = DB::table('draw')
            ->leftJoin('work_orders', 'draw.wo_no', '=', 'work_orders.id')
            ->select('draw.draw_id' ,'draw.wo_no', 'draw.planning_status' , 'draw.Inlet_wire_size' , 'draw.Die_size' , 'work_orders.Composition', 'work_orders.Size' , 'draw.WT' )
            ->where('draw.planning_status','!=','finished')
            ->where('draw.Machine_no', $q)
            ->get(); */

           $employees_search_data = DB::table('employee')
            ->where('emp_role' , 'operator')
            ->get();



      $WOsForMachine = DB::table('draw')
            ->where('draw.planning_status','!=','finished')
            ->where('draw.Machine_no', $q)
            ->get();

      $originalrows = count($WOsForMachine);

      $NotDispatchedWorkOrdersarray = DB::table('work_orders')
      ->select('id' , 'WO_status')
      ->where('WO_status','pending')
      ->get();

     
      $Allcompositions = DB::table('compositions')
      ->orderby('compo_name' , 'asc')
      ->get();

      // foreach ($NotDispatchedWorkOrdersarray as $wo) 
      // {       
      //   echo $wo->id; echo '<br>';
      // }

      // exit;
   

      //echo $WOsForMachine;

      if(count($WOsForMachine) > 0) { $flag = 1; }

     


      echo "<input type='hidden' class='originalrows' id='originalrows' name='originalrows' value='".$originalrows."'>";

      //if ($flag == 1)

      {
      echo "<div  class='table-responsive' style='overflow:auto;width:98%'>";

      echo "<table class='table-bordered table-condensed' style='border:1px solid #ddd;' id='wotable'>";
      echo "<thead>";
      echo "<tr>";
                   echo "<th style='width:50px'>WO <br> (वर्क आर्डर न.) </th>";

                    echo "<th style='width:50px'>Composition <br> (कम्पोझीशन)</th>";
                    echo "<th style='width:50px'>WO Size <br> (वर्क आर्डर साइज) </th>";
                    echo "<th style='width:50px'>Inlet Wire Size <br> (स्टार्ट साइज)</th>";
                    echo "<th style='width:50px'>Die Size <br> (डाई साइज)</th>";
                    echo "<th style='width:50px'>Quantity <br> (वजन)</th>";

                    echo "<th style='width:50px'>Status <br> (स्टेटस)</th>";

                    echo "<th style='width:50px'>Employee <br> </th>";

                    echo "<th style='width:50px'><a class='btn btn-success' title='Add' style='font-size:14px;' id='addbutton' onclick='insertRow();'>
                                    + </a></th>";
      echo "</tr>";
      echo "</thead>";

      echo "<tbody>";

     

      $index = 1;
      foreach($WOsForMachine AS $key => $value)
                        {
                          $round_wo = 0;
                            echo "<tr>";
                            $temp_drawid =  $WOsForMachine[$key]->draw_id ;
                            $draw_id = $temp_drawid ;
                            $round_wo = $WOsForMachine[$key]->wo_no % 1000;
                           

                            echo "<td style='width:70px'>"; 
                            echo "<label id='newWO_label".$index."'>".$round_wo."</label>";

                            echo "<select style='width:70px;display:none' class='newWO form-control input-sm' name='newWO[".$draw_id."]' id='newWO".$index."' onchange='showcompo(this, ".$index.");showsize(this, ".$index.");'>";
                            echo "<option value='0' ".($round_wo == 0 ? 'selected' : '').">0</option>";

                            echo "<option value='0'>0</option>";
                            
                            foreach ($NotDispatchedWorkOrdersarray as $wo) {
                              $temp_round_wo = $wo->id % 1000;
                              $selected = ($temp_round_wo == $round_wo) ? 'selected' : '';
                              echo "<option value='{$wo->id}' $selected>{$wo->id}</option>";
                            }
                            
                            
                            
                            echo "</select><input type='hidden' name='WO_diesize[".$draw_id."]' id='WO_diesize".$index."'/>"; 
                            echo "</td>";

                           


                            echo "<td style='width:70px'>";
                           
                            echo "<select style='width:70px;display:none' class='newCompocmb form-control input-sm' name='Compocmb[".$draw_id."]' id='Compocmb".$index."' >";
                            echo "<option value=''>Select </option>";

                            foreach ($Allcompositions as $compo) {
                              $selected = ($WOsForMachine[$key]->Melting_Batch_No == $compo->compo_name) ? 'selected' : '';
                              echo "<option value='".$compo->compo_name."' $selected>".$compo->compo_name."</option>";
                            }
                            

                            // echo "</select>";
                            echo "<input type='text' value='".$WOsForMachine[$key]->Melting_Batch_No."'  readonly='true' style='background:#969A9D;width:100%;font-weight:normal; border-top-style: hidden;border-right-style: hidden;border-left-style: hidden;border-bottom-style:hidden;background-color: #fff;outline: none;border-radius:0px' class='compositionlabel form-control input-sm' id='composition".$index."' name='composition[".$draw_id."]' />";
                            echo "</td>";


                            echo "<td style='width:70px;'><input type='text' readonly value='".$WOsForMachine[$key]->wo_final_size."'  style='background-color:#969A9D;display:inline;width:70px;font-weight:normal;outline:none;border-radius:0px' class='sizelabel form-control input-sm' id='size{$index}' name='size[{$draw_id}]' onkeypress='return isNumber(this , event);' /></td>";


                            echo "<td style='width:70px'>";
                            echo "<label id='inletwiresize_label".$index."'>".$WOsForMachine[$key]->Inlet_wire_size."</label>";
                            echo "<input type='number' style='width:70px;display:none' step='any' value='".$WOsForMachine[$key]->Inlet_wire_size."' class='inletwiresize form-control input-sm' name='inletwiresize[".$draw_id."]' id='inletwiresize".$index."' />";
                            echo "</td>";

                          
                            echo "<td style='width:70px'>";
                            echo "<label id='diesize_label".$index."'>".$WOsForMachine[$key]->Die_size."</label>";
                            echo "&nbsp;&nbsp;<input type='number' value='".$WOsForMachine[$key]->Die_size."' style='width:70px;display:none;' step='any' class='diesize form-control input-sm' name='diesize[".$draw_id."]' id='diesize".$index."' onchange='compare_wofinalsize(this, ".$index.");'/>";
                            echo "</td>";  

                            echo "<td style='width:70px'>";
                            echo "<label id='WT_label".$index."'>".$WOsForMachine[$key]->WT."</label>";
                            echo "<input type='number' style='width:70px;display:none' step='any' class='WT form-control input-sm' value='".$WOsForMachine[$key]->WT."' name='WT[".$draw_id."]' id='WT".$index."' />";
                            echo "</td>";

                            echo "<td style='width:50px'>".$WOsForMachine[$key]->planning_status."</td>";
                            


                           
                            echo "<td style='width:70px'>";
                            echo "<label id='emp_name_label".$index."'>".$WOsForMachine[$key]->emp_name."</label>";
                            echo "<select style='width:70px;display:none;' value='".$WOsForMachine[$key]->emp_name."'  class='emp_name form-control input-sm' name='emp_name[".$draw_id."]' id='emp_name".$index."' required >";
                            echo "<option value=''>Select</option>";

                                           

                            foreach ($employees_search_data as $employee) {
                              $selected = ($WOsForMachine[$key]->emp_name == $employee->emp_name) ? 'selected' : '';
                              echo "<option value='".$employee->emp_name."' $selected>".$employee->emp_name."</option>";
                            }
                            

                            echo "</select>";
                            echo "</td>";
                          
                            echo "<td style='width:50px'>";
                            echo "<button type='button' class='btn btn-info' id='btndel' title='Delete' onclick='deleteRow(this)' style='padding-left:5px;padding-right:5px;font-size:14px;' >";
                            echo "x";
                            echo "</button>";
                            echo "</td>";
                            


                            echo "<td style='width:50px'>";
                            echo "<input type ='hidden' id=drawarr'".$WOsForMachine[$key]->draw_id."' name=drawarr['".$WOsForMachine[$key]->draw_id."'] value='".$WOsForMachine[$key]->draw_id."' />";
                            if($WOsForMachine[$key]->planning_status == 'Planned' || $WOsForMachine[$key]->planning_status == 'planned')
                            {
                              echo "<button type='submit' name='delete[".$WOsForMachine[$key]->draw_id."]' value='".$WOsForMachine[$key]->draw_id."' class='btn btn-danger' id='{{$q}}' style='font-size:14px;' onclick='return confirmdel(".$WOsForMachine[$key]->draw_id." , $q );'>
                                    <i class='fa fa-trash-o'></i></button> ";
                              echo "<button type='button' name='edit[".$WOsForMachine[$key]->draw_id."]' id='edit".$index."' value='".$WOsForMachine[$key]->draw_id."' class='editrecord btn btn-success' style='font-size:14px;' onclick='return edit_row(this , $index);'>
                                    <i class='fa fa-pencil'></i></button> ";   
                              echo "<button type='submit' name='update[".$WOsForMachine[$key]->draw_id."]' id='update".$index."' value='".$WOsForMachine[$key]->draw_id."' class='btn btn-success'  style='font-size:14px;display:none' >
                                    Update</button> ";          
                                  
                            }
                            echo "</td>";

                            echo "</tr>";

                            $index++;
                        }
      echo "</tbody>";

      echo "</table>";

      echo '<br>';

      echo '<center> <div  class="form-group" > ';

      echo "<input type='submit' id='save' name='submit' onclick='return consolidate();' value='save'  class='btn btn-success btn-lg'/>";

      echo "<input type='submit' id='Update' name='submit' onclick='return consolidate();' value='Update' style='display:none' class='btn btn-success btn-lg'/>";
      echo ' </div> </center>';

      echo "</div>";
      }


  }


//===============================================================================================
 //Anjali Omkar : 29-12-2022 : Changed code from ajax call for delete functionality to submit form for page refresh       
/* function deldraw(Request $request, $id)
{
  //dd($request);
   DB::table('draw')->where('draw_id','=',$id)->delete();
   $draw_data = DB::table('draw')
                            ->where('End_Time' , '0' )             // added by Anjali Omkar:25/12/2021:jira task:SMI-36
                            ->orderBy("Machine_No",'asc')
                            ->get();
                            
} */

//01/12/2021 added by Anjali : the functionality for draw planning

/*
public function drawplanning (request $request)
{
  error_reporting(0);
          $flag=0;
   /*
   SELECT `MachineNo` , WorkOrderNo , WorkOrderStatus FROM
   ( SELECT MachineNo , WO1 AS WorkOrderNo , WO1_Status AS WorkOrderStatus
   FROM draw_planning
   UNION ALL
   SELECT MachineNo , WO2 AS WorkOrderNo , WO2_Status AS WorkOrderStatus
   FROM draw_planning
   UNION ALL
   SELECT MachineNo , WO3 AS WorkOrderNo , WO3_Status AS WorkOrderStatus
   FROM draw_planning
   UNION ALL
   SELECT MachineNo , WO4 AS WorkOrderNo , WO4_Status AS WorkOrderStatus
   FROM draw_planning
   UNION ALL
   SELECT MachineNo , WO5 AS WorkOrderNo , WO5_Status AS WorkOrderStatus FROM draw_planning )
   AS A ORDER BY MachineNo , WorkOrderNo;
   $reserves = DB::table('reserves')->selectRaw('*, count(*)')->groupBy('day');
  $drawPlanning_data = DB::table('draw_planning')
                      ->select('*')
                      ->orderBy("MachineNo",'asc')
                      ->get();
  $CounterQry =    DB::table('draw_planning')
                      ->selectRaw('MachineNo,count(*) AS MWoCounter')
                      ->groupBy('MachineNo')
                      ->orderBy("MachineNo")
                      ->get();
  if(count($drawPlanning_data) > 0)
                      {
                        $flag=1;
                      }
  return view('draw.DrawPlanning' , compact('drawPlanning_data' , 'CounterQry' , 'WOCounterArr'));
}
*/


  //draw function start main index

  //=====================================================================================================
  function getdrawComposition(request $request)
 {
  $q = intval($request->q);

  $FetchCompoVal = DB::table('draw')
                      ->select('Melting_Batch_No')
                      ->where('draw_id', $q)
                      ->get();


  echo $FetchCompoVal[0]->Melting_Batch_No;
 }

 function getdrawinletwiresize(request $request)
 {
  $q = intval($request->q);

  $FetchSizeVal = DB::table('draw')
  ->select('Inlet_wire_size')
  ->where('draw_id', $q)
  ->get();


echo $FetchSizeVal[0]->Inlet_wire_size;


 }

 function getdrawdiesize(request $request)
 {

  //dd($request);
  $q = intval($request->q);

  $Fetchdiesize = DB::table('draw')
                      ->select('Die_size')
                      ->where('draw_id', $q)
                      ->get();

  echo $Fetchdiesize[0]->Die_size;

 }
  //======================================================================================================
    public function index (request $request)
    {
          error_reporting(0);
          $flag=0;

          $DistinctMachineNo = DB::table('draw')
                              ->select('Machine_no')
                              ->orderBy("Machine_No",'asc')
                              ->distinct()->get();

          /*  new query of $draw_data : added by anjali omkar 3/1/2021 :jira task 45    */
          $draw_data = DB::table('draw')
                            ->where('End_Time' , '0' )             // added by Anjali Omkar:25/12/2021:jira task:SMI-36
                            ->orderBy("Machine_No",'asc')
                            ->get();

          /*  original query of $draw_data : commented by anjali omkar 3/1/2021 :jira task 45
          $draw_data = DB::table('draw')
                               ->where('End_Time' , '0' )
                             //->where('planning_status','planned')
                             //->orwhere('planning_status','started')
                             ->whereIn('draw_id',DB::table('draw')->addSelect(DB::raw('Max(draw_id) as total'))
                             ->groupBy(DB::raw("Machine_No")))
                             ->orderBy("Machine_No",'asc')
                             ->get(); */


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
               return view('Draw.index',compact('draw_data','flag','access_pages','sub_type','DistinctMachineNo'));
            }
          //on submit code
          else
          {
            //on start button insert data
            
            if(isset($request->Start))
            {
                  //dd($request);

                  $date = new DateTime(null, new DateTimezone("Asia/Kolkata"));
                  date_default_timezone_set('Asia/Kolkata');
                	//$Start = $date->format('h:i a');    // Commented by Anjali Omkar : Change time format from am pm to 24hrs format
                  $Start   = date("Y-m-d H:i:s");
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

                  $coil_no_arr = $request->coil_no_cmb;

                  $coil_no = 0;
                  
                  if($coil_no_arr =='') 
                    {
                      $coil_no = 0;
                    }
                  else
                    {
                      $noofcoils = count($coil_no_arr);
                      $coil_no = '';
                      foreach($coil_no_arr as $value)
                        {
                          $noofcoils--;
                          $coil_no.= $value;
                          if($noofcoils >= 1)
                            {
                              $coil_no.= '_';
                            }
                        }
                    }

                  $castingno = $request->castingno_cmb;
                  //Anjali Omkar : 06-05-2023 : SMI-182 : Link work order with melting batch no.
                  if($castingno =='') 
                    {
                      $castingno = 0;
                      $fetched_melting_id = 0;
                    }
                  else
                    {
                      $fetch_melting_batch_no_data = DB::table('melting')
                                                     ->where('id' , $castingno)
                                                     ->get();
                     $fetched_melting_id = $fetch_melting_batch_no_data[0]->Batch_No;   
                      
                      //new code starts here
                      //Anjali Omkar : 06-05-2023 : SMI-182 : Link work order with melting batch no.

                      DB::table('work_orders')
                      ->where('id', $request->$woid)
                      ->update([
                            'batch_no' => $casting_id
                           ]);
                


                      /* $spectro = DB::table('spectro_report')                     
                      ->where('batch_no',    $fetched_melting_id)
                      ->where('compo',$batch)
                      ->orderBy('Spectro_id', 'desc')
                      ->get();
                      

                      $fetch_wo_id = DB::table('draw')
                                  ->where('draw_id',$wo_id)
                                  ->get(); 

                      $fetched_wo_id =  $fetch_wo_id[0]->wo_no;

                      DB::table('work_orders')
                      ->where('id', $fetched_wo_id)
                      ->update([
                            'batch_no' => $spectro_id
                           ]);
 */
               

                      //  exit;
                      //new code ends here
                    }  


                  if($wo_id == "no")
                		{
                			echo "<script>alert('Select any Wo');</script>";

                		}
                		else
                		{
                      //Added by Anjali Omkar:25/12/2021

                      $invaliddata = 0;

                      $posteddrawID   = $wo_id ; //the actual posted value is drawid


                     if( $posteddrawID > 0)
                     {
                      $FetchWorkOrderID = DB::table('draw') //fetch work order id
                                          ->select('wo_no')
                                          ->where('draw_id',$posteddrawID)
                                          ->get();

                      $tempwoid         =   $FetchWorkOrderID[0]->wo_no;


                      $CheckWorkorderStatus =  DB::table('draw')
                                              ->where('draw_id',$posteddrawID)
                                             // ->where('wo_no',$wo_id)
                                              ->pluck('planning_status');

                      $CheckDrawStatus      = DB::table('draw')
                                              ->select('wo_no', 'planning_status')
                                              ->where('Machine_no', $machine)
                                             // ->where('draw_id',$posteddrawID)
                                              ->get();

                      if($CheckDrawStatus[0]->wo_no != '' &&  $CheckDrawStatus[0]->wo_no > 0)  //check if another wo is assigned to this draw and its status
                          {
                            if($CheckDrawStatus[0]->planning_status == 'started' || $CheckDrawStatus[0]->planning_status == 'Started')
                                {
                                   echo "<script>alert('Another work order is already assigned to this draw');</script>";
                                   $invaliddata = 1;
                                }
                          }

                        /* if(count($CheckWorkorderStatus) > 0) // check if work order is present in draw table
                            {
                              if($CheckWorkorderStatus[0] == 'started' ||  $CheckWorkorderStatus[0] == 'Started')
                                  {
                                    $invaliddata = 1;
                                  }
                            } */

                        }
                        else
                        {
                          $tempwoid = 0;  // for zero number work order id
                          $invaliddata = 0 ;
                        }

                      if($invaliddata == 0)
                      {
                        $checkdrawinfo =  DB::table('draw')
                        ->where('Machine_no',$machine)
                        ->where('wo_no',$tempwoid)
                        ->where('draw_id',$posteddrawID)
                        ->where('planning_status', 'planned')
                        ->get();

                        if(count($checkdrawinfo) > 0)
                        {
                          DB::table('draw')
                          ->where('Machine_no',$machine) //draw_id
                         // ->where('wo_no',$wo_id)
                         ->where('draw_id',$posteddrawID)
                          ->update([
                                     'Machine_no' => $machine,
                                     'Melting_Batch_No' => $batch,
                                     //'wo_no' => $wo_id,
                                     'Inlet_wire_size' => $Start_Size,
                                     'Die_size' => $Die_Size,
                                     'WT' => $WT,
                                     'Start_Time' => $Start ,
                                     'planning_status' => 'Started',
                                     'casting_id' =>  $castingno ,
                                     'coil_id' => $coil_no
                          ]);


                        }
                        else
                        {
                            DB::insert('insert into draw (Machine_no,Melting_Batch_No,wo_no,Inlet_wire_size,Die_size,WT,Start_Time,	planning_status, casting_id , coil_id  )
                                                        values(?,?,?,?,?,?,?,?,?,?)',[$machine,$batch,$tempwoid,$Start_Size,$Die_Size,$WT,$Start, 'Started' , $castingno , $coil_no ]);
                        }

                         //Anjali Omkar : 23-05-2022 : SMI-140 :  status of work order should be updated in WO_process_status column .
                        if($tempwoid > 0)
                        {
                              DB::table('work_orders')
                              ->where('id', $tempwoid)
                              ->update([
                                'WO_process_status'=>'draw' , 'WO_process_size'=> $Die_Size
                              ]);
                        }


                        return \App::make('redirect')->back();
                      }

                		}

                    exec("C:\Python312\python C:\Users\admin\PycharmProjects\reset_draw_counters\reset_draw_counters.py $machine");

            	}//end start button

            //on stop button update data
            if(isset($request->Stop))
            {
                // dd($request);
                $date = new DateTime(null, new DateTimezone("Asia/Kolkata"));
                date_default_timezone_set('Asia/Kolkata');
                //$stop = $date->format('h:i a');   //Commented by Anjali Omkar to change time format from am pm to 24hrs format
              	$stop    =  date("Y-m-d H:i:s");;
                $machine = $request->machine_no;
              	$Start_Size = $request->Start_Size;
              	$Die_Size = $request->Die_Size;
              	$WT = $request->WT;
            		$batch = $request->batch_no;
            		$posteddrawID = $request->draw_id;

                $coil_no_arr = $request->coil_no_cmb;

                  $coil_no = 0;
                  
                  if($coil_no_arr =='') 
                    {
                      $coil_no = 0;
                    }
                  else
                    {
                      $noofcoils = count($coil_no_arr);
                      $coil_no = '';
                      foreach($coil_no_arr as $value)
                        {
                          $noofcoils--;
                          $coil_no.= $value;
                          if($noofcoils >= 1)
                            {
                              $coil_no.= '_';
                            }
                        }
                    }

                $castingno = $request->castingno_cmb;
                 //Anjali Omkar : 06-05-2023 : Link work order with melting batch no.
                 if($castingno =='') 
                 {
                   $castingno = 0;
                   $fetched_melting_id = 0;
                 }
               else
                 {
                   $fetch_wo_id = DB::table('draw')
                                  ->where('draw_id',$posteddrawID)
                                  ->get(); 

                   $fetched_wo_id =  $fetch_wo_id[0]->wo_no;               

                   $fetch_melting_batch_no_data = DB::table('melting')
                                                  ->where('id' , $castingno)
                                                  ->get();
                   $fetched_melting_id = $fetch_melting_batch_no_data[0]->Batch_No;  
                   
                    //new code starts here
                      //Anjali Omkar : 06-05-2023 : SMI-182 : Link work order with melting batch no.
                      $spectro = DB::table('spectro_report')                     
                      ->where('batch_no',    $fetched_melting_id)
                      ->where('compo',$batch)
                      ->orderBy('Spectro_id', 'desc')
                      ->get();


                        if(count($spectro) > 0 )
                        {
                            $spectro_id = $spectro[0]->Spectro_id;

                            DB::table('work_orders')
                              ->where('id',$fetched_wo_id)
                              ->update([
                                    'batch_no' => $spectro_id
                                   ]);
                        }
                        else
                        {
                                $max_spectro_data = DB::table('spectro_report')
                                ->where('compo', $batch)
                                ->orderBy('Spectro_id', 'desc')
                                ->take(1)
                                ->get();
                                $spectro_id = $max_spectro_data[0]->Spectro_id;

                                DB::table('work_orders')
                                  ->where('id',$fetched_wo_id)
                                  ->update([
                                        'batch_no' => $spectro_id
                                       ]);
                        }


                      //new code ends here

                 }  

                //$posteddrawID   = $wo_id ;
            	  DB::table('draw')
                   ->where('draw_id',$posteddrawID)
                   ->update([
                              'Machine_no' => $machine,
                              'Melting_Batch_No' => $batch,
                              'Inlet_wire_size' => $Start_Size,
                              'Die_size' => $Die_Size,
                              'WT' => $WT,
                              'End_Time' => $stop ,
                              'planning_status' => 'finished',
                              'casting_id' =>  $castingno ,
                              'coil_id' => $coil_no
                              
                   ]);

                   //Anjali Omkar : 23-05-2022 : SMI-140 :  status of work order should be updated in WO_process_status column
                   $FetchWorkOrderID = DB::table('draw') //fetch work order id
                   ->select('wo_no')
                   ->where('draw_id',$posteddrawID)
                   ->get();

                  $tempwoid  =  $FetchWorkOrderID[0]->wo_no;

                  if($tempwoid > 0)
                   {
                         DB::table('work_orders')
                         ->where('id', $tempwoid)
                         ->update([
                           'WO_process_status'=>'draw',
                           'WO_process_size' =>  $FetchWorkOrderID[0]->Die_size
                         ]);
                   }



                  exec("C:\Python312\python C:\Users\admin\PycharmProjects\reset_draw_counters\move_draw_to_registers.py $machine");

              		return \App::make('redirect')->back();
            }//end stop
            return \App::make('redirect')->back();
          } //end else

  } //ending draw function



//dispay data format function
public function data(request $request)
{
       error_reporting(0);

       $q = intval($request->q);
      $dflag=0;  $density  = 0;

     /* $WOsForMachine = DB::table('draw')
      ->leftJoin('work_orders', 'draw.wo_no', '=', 'work_orders.id')
      ->select('draw.draw_id' ,'draw.wo_no', 'draw.planning_status' , 'draw.Inlet_wire_size' , 'draw.Die_size' , 'work_orders.Composition', 'work_orders.Size' , 'draw.WT' )
      ->where('draw.planning_status','!=','finished')
      ->where('draw.Machine_no', $q)
      ->get();*/

      $WOsForMachine = DB::table('draw')
      ->where('draw.planning_status','!=','finished')
      ->where('draw.Machine_no', $q)
      ->get();

$originalrows = count($WOsForMachine);

//echo $WOsForMachine;

if(count($WOsForMachine) > 0) //{ $flag = 1; }

{
echo "<div class='table-responsive' style='overflow:scroll;'>";

echo "<table class='table-bordered table-condensed' style='border:1px solid #ddd;overflow:scroll' id='wotable' border='1'>";
echo "<thead>";
echo "<tr>";
             echo "<th style='width:70px'>(वर्क आर्डर न.)<br>WO</th>";

              echo "<th style='width:50px'>(कम्पोझीशन)<br>Composition</th>";
              echo "<th style='width:50px'>(वर्क आर्डर साइज)<br>WO Size</th>";
              echo "<th style='width:50px'>(स्टार्ट साइज)<br>Inlet Wire Size</th>";
              echo "<th style='width:50px'>(डाई साइज)<br>Die Size</th>";
              echo "<th style='width:50px'>(वजन)<br>Quantity</th>";

              echo "<th style='width:50px'>(स्टेटस)<br>Status</th>";

echo "</tr>";
echo "</thead>";

echo "<tbody>";

foreach($WOsForMachine AS $key => $value)
                  {
                      echo "<tr>";
                      echo "<td  style='width:70px'>".($WOsForMachine[$key]->wo_no % 1000)."</td>";



                      echo "<td style='width:50px'>".$WOsForMachine[$key]->Melting_Batch_No."</td>";


                      echo "<td style='width:50px'>".$WOsForMachine[$key]->wo_final_size."</td>";

                      echo "<td style='width:50px'>".$WOsForMachine[$key]->Inlet_wire_size."</td>";


                      echo "<td style='width:50px'>".$WOsForMachine[$key]->Die_size."</td>";


                      echo "<td style='width:50px'>".$WOsForMachine[$key]->WT."</td>";

                      echo "<td style='width:50px'>".$WOsForMachine[$key]->planning_status."</td>";

                      echo "</tr>";
                  }
echo "</tbody>";

echo "</table></div>
<br><br>";


$dflag= 0;

      if($q != "no")
      {
          //Commented by Anjali Omkar:4/1/2022:jira task SMI ERP/ SMI-45

         /* $cw_array = DB::table('work_orders')
                  ->where('WO_status','pending')
                  ->get(); */


           //Added by Anjali Omkar:4/1/2022:jira task SMI ERP/ SMI-45
          $cw_array = DB::table('draw')
                      ->where('Machine_no',$q)
                      ->where('planning_status', '!=' , 'finished') // Added by Anjali Omkar:27/12/2021
                      ->get();


          //print($cw_array);
          //assuming there would be only one row whose end_time is zero for that Machine_no
          //logic can be changed

          $array = DB::table('draw')
                  ->where('Machine_no',$q)
                  ->where('planning_status','Started') // Added by Anjali Omkar:27/12/2021
                  ->get();

          // echo $array;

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

          echo "<center>
                        <form method='post' action='{{action('DrawController@index')}}'>
                        <div class='table-responsive' ><table style='font-size:18px;line-height:25px' cellspacing='0' >
        	              <tr>";
        	                    echo "<th style='padding-right:9px'><center>मशीन न.<br>(Machine No)</center></th>";
                              echo "<th style='padding-right:9px'><center>वर्क आर्डर न.<br>Wo No*</center></th>";
        	                    echo "<th style='padding-right:9px'><center>कंपोझिशन<br>Composition</center></th>";
        	                    echo "<th style='padding-right:9px'><center>स्टार्ट साइज<br>Inlet wire Size</center></th>
        	               </tr>";


        	            if($dflag > 0) // if wo is started for machine
        	                {
        		                foreach($array AS $key => $value)
        		                  {
                                echo "<tr>";
                                echo "<td style='padding-right:9px'><center><input class='form-control' type='number' id='machine_no'  name='machine_no' value='".$q."' readonly ></center></td>";
                                $round_wo1 = $array[$key]->wo_no % 1000;
                                echo "<td style='padding-right:9px'><center>";
                               /*  <select class='form-control' id='wo_id' name='wo_id' required  style='display:none'>";
                                echo "<option value='".$array[$key]->wo_no."'>".$round_wo1."</option>";
                                echo "<option value='0'>0(test)</option>";
                                foreach ($array as $key1 => $value1)
                                {
                                  $round_wo = $array[$key1]->id % 1000;
                                  echo "<option value=".$array[$key1]->id." >".$round_wo."</option>";
                                }
    					                 echo "</select> */
    					       echo "<input type='hidden' id='draw_id' name='draw_id' value='".$array[$key]->draw_id."'>";
                               echo "<input type='text' readonly='true'  id='wo_id' name='wo_id' value='".$round_wo1."' class='form-control'>";
                               echo "</center></td>";

                               echo "<td style='padding-right:9px'><center><input class='form-control' type='text' id='batch_no' name='batch_no' value='".$array[$key]->Melting_Batch_No."' required readonly='true'></center></td>";

        			                 echo "<td style='padding-right:9px'><center><input class='form-control' type='number' step='0.01' id='Start_Size' name='Start_Size' value='".$array[$key]->Inlet_wire_size."' required readonly='true' ></center></td>";

                               echo "</tr>";
        	                 	 }//end foreach
        	                }//end if
        	              else
        	                {
                              echo "<tr>";
                              echo "<td style='padding-right:9px'><center><input class='form-control' type='number' id='machine_no' name='machine_no' value='".$q."' readonly  ></center></td>";

                              echo "<td style='padding-right:9px'><center>
                                    <select class='form-control' name='wo_id' id='wo_id' required style='width:100px' onchange='showdrawcompo(this);showsdrawinletwiresize(this);showdrawdiesize(this);' >";
                                    echo "<option value=''>Select</option>";

                                    foreach ($cw_array as $key1 => $value)
                                    {
                                      $round_wo = $cw_array[$key1]->wo_no % 1000;
                                      echo "<option value=".$cw_array[$key1]->draw_id." >".$round_wo."</option>";
                                    }
                                    echo "</select>";
                                    echo "</center>
                                   </td>";
                                  echo "<td style='padding-right:9px'><center>";


                                  echo "<input class='form-control' type='text' id='batch_no' name='batch_no' required readonly='true' >";

                                  echo "</center></td>";

                                  echo "<td style='padding-right:9px' ><center>
                                  <input class='form-control' type='number' step='0.01' name='Start_Size' id='Start_Size' required readonly='true' ></center></td>";
                                  echo "</tr>";
        	                  }//end else
                            echo "</table></div>";
                            echo "<br><br>";

        	echo "<div class='table-responsive' ><table style='font-size:18px;line-height:25px' >
        	<tr>
        	<th style='padding-right:9px'><center>डाई साइज<br>Die Size</center></th>
        	<th style='padding-right:9px'><center>वजन<br>WT</center></th>
        
          <th style='padding-right:9px'><center>ढलाई नं.<br>Casting Id</center></th>
          <th style='padding-right:9px'><center>कॉइल नं.<br>Coil No</center></th>
          <th style='padding-right:9px'><center>Start/End</center></th>
        	</tr>";
        	if($dflag > 0)
        	{
            $draw_counter_data = '';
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

              $fetched_compo = $array[$key]->Melting_Batch_No;

              $fetched_castingid = $array[$key]->casting_id;

              $fetched_casting_id_data = DB::table('melting')
              ->where('Grade', $fetched_compo)
              ->orderby('id','DESC')
              ->take(10)
              ->get();

              $fetched_coil_id_data = DB::table('casted_weight')
              ->where('melting_no', $fetched_castingid)
              ->get();


              echo "<tr>";
			        //Anjali omkar :20-4-22: Changed step to any for both integer and decimal entry
        			echo "<td style='padding-right:9px'><center><input class='form-control' type='number' name='Die_Size' id='Die_Size' step='any' value='".$array[$key]->Die_size."' readonly='true'  required></center></td>";
        			echo "<td style='padding-right:9px'><center><input class='form-control' type='number' step='any' name='WT' id='WT' value='".$weight_of_wire."' ></center></td>";
        		  //Anjali omkar :20-4-22:Onclick of stop button added validation to restrict zero and blank entry in weight control
              echo "<td style='padding-right:9px'><center><select name='castingno_cmb' id='castingno_cmb' onchange='getCoilNo(this.value);' class='form-control'>";
              
              if($fetched_castingid == '' or $fetched_castingid <=0)
              {
                echo "<option value='' >Select</option>";
              }
              
              foreach($fetched_casting_id_data as $nkey=>$nvalue)
              {
                if($fetched_casting_id_data[$nkey]->id == $fetched_castingid )
                {
                  echo '<option value='.$fetched_casting_id_data[$nkey]->id.' selected >'.$fetched_casting_id_data[$nkey]->id.'</option>';
                }
                else
                {                  
                  echo '<option value='.$fetched_casting_id_data[$nkey]->id.'>'.$fetched_casting_id_data[$nkey]->id.'</option>';
                }
              }
            
            echo "</select></center></td>";
            echo "<td style='padding-right:9px'><center>";
            $fetched_coils =  $array[$key]->coil_id;
            
            
            if($fetched_coils !='' && $fetched_coils)
                {
                  $coil_array = explode('_', $fetched_coils);
                  $count = count($coil_array);
                }

            echo "<select  class='form-control' name='coil_no_cmb[]' id='coil_no_cmb' multiple >";
            foreach($fetched_coil_id_data as $ckey=>$cvalue )
                {
                  $temp1 = (string)$fetched_coil_id_data[$ckey]->coil_no;

                  if(in_array($temp1, $coil_array, TRUE))   
                      {
                        echo '<option value='.$fetched_coil_id_data[$ckey]->coil_no.' selected >'.$fetched_coil_id_data[$ckey]->coil_no.'</option>';
                      } 
                      else  
                      {
                        echo '<option value='.$fetched_coil_id_data[$ckey]->coil_no.'  >'.$fetched_coil_id_data[$ckey]->coil_no.'</option>';
                      } 
                       
                    
                 
                }
            
            echo "</select></center></td>";
        	
					echo "<td style='padding-right:9px'><center><input class='btn btn-danger' type='submit' name='Stop' id='Stop' class='Stop'  onclick='return checkdrawweight();' value='Stop/ख़तम'  ></button></center></td>";
        			echo "</tr>";
        		}//end foreach
        	}//end if
        	else
        	{
        		echo "<tr>";
        		echo "<td style='padding-right:9px'><center><input class='form-control' type='number' name='Die_Size' id='Die_Size' step='0.01' required readonly='true' ></center></td>";
        		echo "<td style='padding-right:9px'><center><input class='form-control' type='number' step='0.01' name='WT' id='WT' ></center></td>";
            echo "<td style='padding-right:9px'><center><select name='castingno_cmb' id='castingno_cmb' onchange='getCoilNo(this.value);' class='form-control'><option value=''>Select</option></select></center></td>";
            echo "<td style='padding-right:9px'><center><select  class='form-control' name='coil_no_cmb[]' id='coil_no_cmb' multiple ><option value=''>Select</option></select></center></td>";
        		echo "<td style='padding-right:9px'><center><input type='submit' name='Start' id='Start' class='Start btn btn-success' value='Start/शुरू' ></button></center></td>"; //onclick='return CheckWOstatus();'
        		echo "</tr>";
        	}//end else
        	echo "</table></div>";
        	echo "</center>";
          echo "</form>";
      }//end q

  }//first if ends
  else
  {
    echo "<center><div class='alert alert-danger' role='alert' style='width:50%;font-size:16px'>No work orders are planned or started for this machine! <br> इस मशीन के लिए कोई वर्क आर्डर प्लानड नहीं है ! </div></center>";
  }
}

public function Castingid_data(request $request)
{
  $q = $request->q;

  $casting_id_data = DB::table('melting')
                     ->where('Grade', $q)
                     ->orderby('id','DESC')
                     ->take(10)
                     ->get();
  if(count($casting_id_data) > 0)
  {
    echo $casting_id_data;
  }   
  else
  {
    echo '0';
  }                
}


public function Coilno_data(request $request)
{
  $q = intval($request->q);

  $coil_no_data = DB::table('casted_weight')
                  ->where('melting_no', $q)                  
                  ->get();

                  if(count($coil_no_data) > 0)
                  {
                    echo $coil_no_data;
                  }   
                  else
                  {
                    echo '0';
                  }                         
}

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
  $flag = 0;
    if($request->isMethod('get'))
    {
       $from = ''; $to = ''; $qry_txt = $shift = '';
      return view('Draw.record',compact('shift','qry_txt','access_pages','sub_type' , 'flag','from','to'));
    }
    else
    {
        //on submit

        //dd($request);

        if($request->submit == 'Clear Selection')
        {
          echo "<script>window.location.replace('/Draw/record')</script>";
        }

        $machine_no = $request->draw;
        $from       = $request->from;
        $to         = $request->to;
        $shift      = $request->shiftcmb;
        $record = '';
        $n = 0;

        $qry_txt = "SELECT * FROM draw WHERE 1 ";

        if($request->from == "" && $request->to != "" )
        {
          $qry_txt.= " AND date(Time) = '".$request->to."'";
        }

        if($request->from != "" && $request->to == "" )
        {
          $qry_txt.= " AND date(Time) = '".$request->from."'";
        }

        if($request->from != "" && $request->to != "" )
        {
          $qry_txt.= " AND date(Time) BETWEEN '".$request->from."' AND '".$request->to."' ";
        }

        if($machine_no != 'no')
        {
          $qry_txt.= " AND Machine_no = ".$machine_no;
        }

        if($shift == 1)
        {
          //echo 'in 1';
          $qry_txt.=" AND Time(Start_Time) >= '08:00:00'  AND Time(Start_Time) <='19:59:59' AND  Time(End_Time) <='19:59:59'";
        }

        if($shift == 2)
          {
            $qry_txt.=" AND Time(Start_Time) >= '20:00:00'  AND Time(End_Time) <= '07:59:59'";
          }

         $qry_txt.= " ORDER BY draw_id , Time DESC";


        $record =  DB::select(DB::raw($qry_txt));

        /* 
        SELECT draw_id , Machine_no , Start_Time , End_Time , 
        TIMESTAMPDIFF(hour, Start_Time, End_Time) as Total_Hours FROM `draw` 
        WHERE date(Time) BETWEEN '2023-04-29' AND '2023-07-02' 
        AND Time(Start_Time) >= '19:00:00' AND Time(End_Time) <= '07:59:59' 
        ORDER BY `draw_id` , Machine_no DESC LIMIT 20        
        */

            /* if($request->from == "" && $request->to != "" )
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
                                $record = DB::table('draw')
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
                } */

            $from = $request->from;
            $to   = $request->to;
                 return view('Draw.record',compact('shift','qry_txt','record','flag','n','from','to','access_pages','sub_type'));
    }
}

}//end controller
