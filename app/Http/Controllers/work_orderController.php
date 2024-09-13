<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\work_order;
use App\sales_order;
use App\mst_rcd_uts;
use App\sundry_debtors;
use Auth;
/*
        This controller is created for displaying all pending work  orders

        functionalities:

                - we can dispatch or delete the work orders
                -we can transfer bundle one work order to another work order
                -also we can see the combined work order list date,size wise
      Developer :1) Jagruti Gohel

@copyright of Super Metal Indurstries

*/
class work_orderController extends Controller
{


    public function index(Request $request)//display all pending work orders
    {
        \Artisan::call('cache:clear');
        $user_party = DB::table('users')
                    ->where('name',Auth::user()->name)
                  ->pluck('company_name');
        $mso_data=DB::table('main_sales_orders')
                    ->where('SO_status','pending')
                    ->get();
                    $pending_mso = 0;          
          if(count($mso_data) > 0)
          {
            $pending_mso = 1;
          }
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
        $mst_rcd_uts =  DB::table('mst_rcd_uts');
       
        $distinct_compo_data = DB::select(DB::raw("SELECT DISTINCT Composition FROM work_orders WHERE WO_status = 'pending'"));  
         
        $distinct_final_size_data = DB::select(DB::raw("SELECT DISTINCT Size FROM work_orders WHERE WO_status = 'pending'"));

        $distinct_semi_final_size_data = DB::select(DB::raw("SELECT DISTINCT semi_final FROM work_orders WHERE WO_status = 'pending'"));
     
   
        $th_to_mm_limit_data = DB::table('company_conf')
        ->get();

        $th_to_mm_limit = $th_to_mm_limit_data[0]->th_to_mm_limit;

        $work_orders = DB::table('work_orders')
            ->leftjoin('sales_orders', 'work_orders.so_id', '=', 'sales_orders.id')
            ->leftjoin('mst_rcd_uts', 'work_orders.hmr_no', '=', 'mst_rcd_uts.id')
            ->select('work_orders.*', 'sales_orders.booking', 'sales_orders.rate','work_orders.note','mst_rcd_uts.min_uts','mst_rcd_uts.max_uts','mst_rcd_uts.min_elog','mst_rcd_uts.max_elog' , 'mst_rcd_uts.semifinal_min_uts' , 'mst_rcd_uts.semifinal_max_uts')
            ->where('work_orders.WO_status',['pending'])
             ->orderBy('work_orders.id','asc')
             ->get();

            // print_r($work_orders); exit;
       if($request->isMethod('get'))
       {
         if ($request->ajax())
             return view('work_orders.index', compact('th_to_mm_limit' , 'distinct_compo_data', 'distinct_final_size_data' , 'distinct_semi_final_size_data' , 'work_orders','mst_rcd_uts','access_pages','sub_type','pending_mso'));//display search wise record
         else
             return view('work_orders.ajax', compact('th_to_mm_limit' , 'distinct_compo_data', 'distinct_final_size_data' , 'distinct_semi_final_size_data' , 'work_orders','mst_rcd_uts','access_pages','sub_type','pending_mso'));
       }
       else
       {
        //dd($request);

        $posted_priority = $request->priority;
        $posted_note     = $request->wo_note;

        //=============================================================================================================      
        $posted = $request->input('semi_final_ready', []);

        // Get all IDs from the checkboxes that are checked
        $checkedIds = array_keys($posted);

        // Update checked items
        DB::table('work_orders')
            ->whereIn('id', $checkedIds)
            ->update(['semi_final_ready' => 1]);

        // Update unchecked items
        // First, get all IDs that were in the database but are not checked now
        $allIds = DB::table('work_orders')
                  ->where('WO_status', 'pending')
                  ->pluck('id')
                  ->toArray();

        $uncheckedIds = array_diff($allIds, $checkedIds);

        DB::table('work_orders')
            ->whereIn('id', $uncheckedIds)
            ->update(['semi_final_ready' => 0]);
            
       //============================================================================================================     
       $posted_final_ready = $request->input('final_ready', []);

       // Get all IDs from the checkboxes that are checked
       $checkedIds_final = array_keys($posted_final_ready);

       // Update checked items
       DB::table('work_orders')
           ->whereIn('id', $checkedIds_final)
           ->update(['final_ready' => 1]);

       // Update unchecked items
       // First, get all IDs that were in the database but are not checked now
       $allIds_final = DB::table('work_orders')
                 ->where('WO_status', 'pending')
                 ->pluck('id')
                 ->toArray();

       $uncheckedIds_final = array_diff($allIds_final, $checkedIds_final);

       DB::table('work_orders')
           ->whereIn('id', $uncheckedIds_final)
           ->update(['final_ready' => 0]);

       
       //============================================================================================================= 
        if(!empty($posted_priority))
        {
             foreach($posted_priority as $pkey => $pvalue)
                {
                   if($pkey !='' && $pvalue!='')
                   {
                    DB::table('work_orders')
                    ->where('id', $pkey)
                    ->update(['priority' => $pvalue]);
                   }
                   
                }
        }

        if(!empty($posted_note))
        {
             foreach($posted_note as $nkey => $nvalue)
                {
                    DB::table('work_orders')->where('id', $nkey)->update(['note' => $nvalue]);
                }
        }
         if($request->submit == 'Back')
          {             
            echo "<script>window.location.replace('/work_order');</script>";
          }
        if($request->submit == 'Combined List')
           {
            $th_to_mm_limit_data = DB::table('company_conf')
            ->get();
            $th_to_mm_limit = $th_to_mm_limit_data[0]->th_to_mm_limit;
              return view('work_orders.combined_list',compact('th_to_mm_limit' , 'distinct_compo_data', 'distinct_final_size_data' , 'distinct_semi_final_size_data' , 'work_orders','mst_rcd_uts','pending_mso'));

           }


        $work_orders = DB::table('work_orders')
		       ->leftjoin('mst_rcd_uts', 'mst_rcd_uts.id', '=', 'work_orders.hmr_no')
			     ->select('work_orders.*', 'mst_rcd_uts.min_uts', 'mst_rcd_uts.max_uts' , 'mst_rcd_uts.semifinal_min_uts' , 'mst_rcd_uts.semifinal_max_uts' )       
		       ->where('WO_status',['pending'])
		       ->get();

         $sales_orders = DB::table('sales_orders')->where('SO_status',['pending'])->get();
         $input = Input::all();
           //print_r($work_orders);
         if(!empty($work_orders))
         {
           foreach ($work_orders as $key => $value)
            {

             // code...
             $compo[] = $work_orders[$key]->Composition;
             $size[] = $work_orders[$key]->Size;
            }
           $cwo_array=$work_orders;
           $sarray=$sales_orders;
           $main=$request->submit;
           $size1 = array_unique($size);
           $compo1 = array_unique($compo);         //print_r($main);
           
          

          //dispatch function start here
           error_reporting(0);

           if($request->chklistitem != "")
           {
             $alert="";
             //echo "checkbox for dispatch";
             $sdis = $request->chklistitem;
             foreach($sdis AS $key => $ovalue)
             {

               $hide_id =$input['hide'];//order id
               $text_id =$input['text_id'];//text box value
               $out = array_combine($hide_id,$text_id);
               //echo "<script>alert($ovalue,$hide_id)</script>";
               //exit;
               foreach ($out as $key => $value)
               {

                 if($value != '')
                 {
                   //here the functionality of dispatch is start
                   if($ovalue == $key)
                   {
                       if($value == 0)
                       {
                         $rkey=$key % 1000;
                         echo "<script>alert('Work order Quantity શૂન્ય છે તેથી તમે work order no $rkey  ને dispatch કરી શકો નહીં ');exit;</script>";
                       }
                       else
                       {
                         foreach($cwo_array as $key1 => $c_arrays)
                         {
                             if($c_arrays->id==$key)
                             {
                                 //calculate the value as per sheet given for updating sales_order and work_order data
                                 $cwo_array[$key1]->wo_dispatched=$value;
                                 $cwo_array[$key1]->WO_status="dispatch";
                                 $wp=$cwo_array[$key1]->Quantity;
                                 $sid=$c_arrays->so_id;
                                 //echo $sid;
                                 DB::table('work_orders')
                                 ->where('id', $key)
                                 ->update([
                                          'wo_dispatched' => $value,
                                          'WO_status' => 'dispatch'
                                         ]);
                                 foreach($sarray as $key2 => $c_arrays1)
                                 {

                                     if($c_arrays1->id==$sid)
                                     {

                                       $sarray[$key2]->Total_dispatched = round($sarray[$key2]->Total_dispatched + $value,3);
                                       $sarray[$key2]->Pending_order =round( $sarray[$key2]->Pending_order - $value,3);
                                       $sarray[$key2]->work_order_qauntity =round( $sarray[$key2]->work_order_qauntity - $wp,3);
                                       $sarray[$key2]->work_order_pending_to_dispatch = round($sarray[$key2]->Pending_order - $sarray[$key2]->work_order_qauntity,3);
                                       $a1 = round($sarray[$key2]->Total_dispatched,3);
                                       $b1 = round($sarray[$key2]->Pending_order,3);
                                       $c1 = round($sarray[$key2]->work_order_qauntity,3);
                                       $d1 = round( $sarray[$key2]->work_order_pending_to_dispatch,3);
                                       DB::table('sales_orders')
                                       ->where('id', $sid)
                                       ->update([
                                                'Total_dispatched' => $a1,
                                                'Pending_order' => $b1,
                                                'work_order_qauntity' => $c1,
                                                'work_order_pending_to_dispatch' => $d1
                                               ]);
                                       }
                                     }
                                   }
                                 }
                               }//end else
                             }
                           }
                         }
                       }
                       //echo "<script>window.location.replace('/work_order');</script>";
                     }
                     //dispatch code end
                     error_reporting(0);
                     //delete reocrd code start
                     $wo_nt_wt_done="";
                     $rvalue = "";
                     if($request->chklistdel != "")
                     {
                        $sdel = $request->chklistdel;
                        foreach($sdel AS $key => $value)
                        {
                           $hide_id =$request->hide;//order id
                           $text_id =$request->text_id;//text box value
                           $out = array_combine($hide_id,$text_id);
                          // print_r($out);
                           $flag=0;
                           foreach($out AS $okey => $ovalue)
                           {
                             if($okey == $value)
                             {
                                //print_r($ovalue);
                               if($ovalue != 0)
                               {
                                 $flag= 1;//delete is selected but textbox not empty
                               }
                             }
                           }
                           // checking whether value or checkbox both is selected
                           if($flag == 0)//which means the textbox value is not present
                           {
                               $uts_data=DB::table('bun_data')
                                        ->where('wo_id',$value)
                                        ->get();
                                if(count($uts_data) > 0)
                                {
                                    $rvalue .= ($value%1000)." & ";
                                    $wo_nt_wt_done .= $value."|";
                                                  /*  echo "<script>
                                    								 var txt;
                                    									if (confirm('net weight is done for work order no.$rvalue...પણ તમે work order  ને કાઢી નાખવા માંગો છો ???') == true)
                                                     {
                                                          window.location.href='work_order/1/$value';
                                    									}


                                    									else {

                                    										window.location.href='work_order/0/$value';
                                    									}";
                                    								echo "</script>";*/
                                  }
                                  else
                                  {
                                    DB::table('work_orders')
                                    ->where('id', $value)
                                    ->update([
                                             'wo_dispatched' => 0,
                                             'WO_status' => 'delete'
                                            ]);

                                    $work_orders = DB::table('work_orders')->where('id',[$value])->get();
                                    //var_dump( $work_orders);
                                    $quantity=$work_orders[0]->Quantity;
                                    //var_dump($quantity);
                                    $so = $work_orders[0]->so_id;

                                    $sales_orders = DB::table('sales_orders')->where('id',[$so])->get();
                                    //var_dump( $work_orders);
                                    $woq=$sales_orders[0]->work_order_qauntity;
                                    $wop = $sales_orders[0]->work_order_pending_to_dispatch;
                                    $value1= round($woq-$quantity,3);
                                    $value2= round($wop + $quantity,3);
                                    DB::table('sales_orders')
                                    ->where('id',$so)
                                    ->update([
                                             'work_order_qauntity' => $value1,
                                             'work_order_pending_to_dispatch' => $value2
                                           ]);

                                  } //else end
                                } //end flag
                                else
      													{
      														//if value is there then it only dispatch the wo
      														$round_wo = $value % 1000;
      														echo "<script>alert('Wo No ".$round_wo." is Dispatch')</script>";
      													}

                              }
                              if($wo_nt_wt_done != "")
                              {
                                $wo_nt_wt_done = rtrim($wo_nt_wt_done,"|");
                                $rvalue = rtrim($rvalue,"&");
                                echo "<script>
                                   var txt;
                                    if (confirm('net weight is done for work order no.$rvalue...પણ તમે work order  ને કાઢી નાખવા માંગો છો ???') == true)
                                   {
                                        window.location.href='work_order/1/$wo_nt_wt_done';
                                    }


                                    else {

                                      window.location.href='work_order/0/$wo_nt_wt_done';
                                    }";
                                  echo "</script>";
                              }
                                 //return \App::make('redirect')->back()->with('flash_success', 'Thank you,!');
                          }
                                   //end delete code
            echo "<script>window.location.replace('/work_order');</script>";

               }//end if
               //echo "<script>window.location.replace('/work_order/submit');</script>";
             }//end else

        }
//delete record function
public function index_delete(Request $request,$id,$wo)
  {
    //error_reporting(0);
    //print_r($wo);
    if($id == 1)
    {
      $explode_wo = explode('|',$wo);
      $count = count($explode_wo);
      for($i=0;$i<$count;$i++)
      {
          DB::table('work_orders')
          ->where('id',$explode_wo[$i])
          ->update([
                   'wo_dispatched' => 0,
                   'WO_status' => 'delete'
                  ]);

          $work_orders = DB::table('work_orders')->where('id',[$explode_wo[$i]])->get();
          //var_dump( $work_orders);
          $quantity=$work_orders[0]->Quantity;
          //var_dump($quantity);
          $so = $work_orders[0]->so_id;

          $sales_orders = DB::table('sales_orders')->where('id',[$so])->get();
          //var_dump( $work_orders);
          $woq = $sales_orders[0]->work_order_qauntity;
          $wop = $sales_orders[0]->work_order_pending_to_dispatch;
          $value1= round($woq-$quantity,3);
          $value2= round($wop + $quantity,3);
          DB::table('sales_orders')
          ->where('id',$so)
          ->update([
                   'work_order_qauntity' => $value1,
                   'work_order_pending_to_dispatch' => $value2
                 ]);

        }
      }
      echo "<script>window.location.replace('/work_order');</script>";
  }


//bundle transfer code
public function bun_trans(Request $request)
{
  error_reporting(0);
  $pending_mso = 0;
  $user_party = DB::table('users')
              ->where('name',Auth::user()->name)
            ->pluck('company_name');

  $party_package = DB::table('party_packages')
                  ->where('party_name',$user_party[0])
                  ->pluck('package');
  $mso_data=DB::table('main_sales_orders')
              ->where('SO_status','pending')
              ->get();
    if(count($mso_data) > 0)
    {
      $pending_mso = 1;
    }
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
  \Artisan::call('cache:clear');
    $wo_array=DB::table('work_orders')
              ->where('WO_status','pending')
              ->get();
              if($request->isMethod('GET'))
              {
                return view('work_orders.bun_trans',compact('sub_type','wo_array','access_pages','pending_mso'));
              }
              else
              {
                  error_reporting(0);
                  $flag =0 ;
                  //if from wo is selected then the condition start
                  if($request->wo != "no")
                  {
                  //echo "hello";
                  $from_wo = $request->wo;
                  $to_wo =  $request->to;

                  //if not selected then generate error to select the to wo no.
                  if($to_wo != "no")
                  {
                    //if not equal to then transfer else create error that select bundle
                    if($request->chklistdel != "")
                    {
                      $sdel = $request->chklistdel;
                      //getting to wo data and from wo data

                          $array = DB::table('work_orders')
                                  ->where('id',$to_wo)
                                  ->whereOr('id',$from_wo)
                                  ->get();

                      //select bundle testing whose status not equal to deleted
                          $uts_to = DB::table('bun_data')
                                  ->where('wo_id',$to_wo)
                                  ->where('inv_status','!=','deleted')
                                  ->orderBy('bundle_no','asc')
                                  ->get();
                        $last_bun = $uts_to[count($uts_to) - 1]->bundle_no;
                        //print_r($uts_to);
                        //print_r(count($uts_to));
                        //echo $last_bun;
                      //counting the total count of to wo
                      $c_to = count($uts_to);
                      $i=$last_bun;
                      // if it is greater then 0 then follow the if condition
                      if($c_to != 0)
                      {
                        $c = $i;
                        foreach($sdel AS $skey => $svalue)
                        {
                          $c++;
                          //update uts record by changing bundle no and its wo_id
                            DB::table('bun_data')
                            ->where('wo_id',$from_wo)
                            ->where('bundle_no',$svalue)
                            ->update([
                                      'wo_id' => $to_wo,
                                      'bundle_no' => $c
                            ]);

                          $Fetch_WO_bundles_QRY = DB::select(DB::raw("SELECT COUNT(`bundle_no`) as 'NoOfBundles' FROM `bun_data` WHERE `wo_id`=".$to_wo." AND bundle_no > 0 "));  
                          $NoOfBundles          = $Fetch_WO_bundles_QRY[0]->NoOfBundles;
                          
                          if($NoOfBundles == 1)
                          {
                            $wo_size_data = DB::table('work_orders')
                            ->where('id', $to_wo)
                            ->get();

                            
                              DB::table('work_orders')
                              ->where('id', $to_wo)
                              ->update([
                                'WO_process_status'=>'ready' , 'WO_process_size'=> $wo_size_data[0]->Size
                              ]);  
                          }
                        }


                        //updating wo net_weight to yes
                        DB::table('work_orders')
                        ->where('id',$to_wo)
                        ->update([
                                  'net_weight' => 'yes'

                        ]);



                        

                        //now checking whether the from wo has any wo remaining or not if yes then no change but if not then it change wo net wt to null
                        $uts_from = DB::table('bun_data')
                                ->where('wo_id',$from_wo)
                                ->where('inv_status','!=','deleted')
                                ->get();
                        $count = count($uts_from);
                        if($count == 0)
                        {
                          //if count == 0 then it change
                          DB::table('work_orders')
                          ->where('id',$from_wo)
                          ->update([
                                    'net_weight' => ''

                          ]);

                        }
                        else
                        {
                          $j=1;
                          //else re numbering the from wo bundle no
                          foreach($uts_from AS $u1key => $u1value)
                          {
                            if($uts_from[$u1key]->inv_status != "yes")
                            {
                              DB::table('bun_data')
                              ->where('wo_id',$from_wo)
                              ->where('id',$uts_from[$u1key]->id)
                              ->update([
                                        'bundle_no' => $j
                              ]);
                             }
                            $j++;
                          }
                        }
                      }
                      else
                      {
                        //here the cursor comes when there is no bundle in to-wo
                        //echo "hii";
                        $i=1;
                        foreach($sdel AS $skey => $svalue)
                        {
                          //here continuous no from 1 to n the bundle no. is set
                          DB::table('bun_data')
                          ->where('wo_id',$from_wo)
                          ->where('bundle_no',$svalue)
                          ->update([
                                    'wo_id' => $to_wo,
                                    'bundle_no' => $i
                          ]);
                          
                          $Fetch_WO_bundles_QRY = DB::select(DB::raw("SELECT COUNT(`bundle_no`) as 'NoOfBundles' FROM `bun_data` WHERE `wo_id`=".$to_wo." AND bundle_no > 0 "));  
                          $NoOfBundles          = $Fetch_WO_bundles_QRY[0]->NoOfBundles;
                          
                          if($NoOfBundles == 1)
                          {
                            $wo_size_data = DB::table('work_orders')
                            ->where('id', $to_wo)
                            ->get();
                            
                              DB::table('work_orders')
                              ->where('id', $to_wo)
                              ->update([
                                'WO_process_status'=>'ready' , 'WO_process_size'=> $wo_size_data[0]->Size
                              ]);  
                          }


                          $i++;
                        }
                        //set wo net_weight to yes
                        DB::table('work_orders')
                        ->where('id',$to_wo)
                        ->update([
                                  'net_weight' => 'yes'

                        ]);
                              $uts_from = DB::table('bun_data')
                                        ->where('wo_id',$from_wo)
                                        ->where('inv_status','!=','deleted')
                                        ->orderBy('bundle_no','asc')
                                        ->get();
                            $last_bun = $uts_from[count($uts_from) - 1]->bundle_no;

                        //same procedure checking where any bundle is remaing or not
                        $count = count($uts_from);
                        //echo $count."<br>";
                        if($count == 0)
                        {
                          DB::table('work_orders')
                          ->where('id',$from_wo)
                          ->update([
                                    'net_weight' => ''

                          ]);
                        }
                        else
                        {
                          $i=1;
                          //else re numbering the from wo bundle no 1 to n
                          foreach($uts_from AS $u1key => $u1value)
                          {
                            if($uts_from[$u1key]->inv_status != "yes")
                            {
                                  DB::table('bun_data')
                                  ->where('wo_id',$from_wo)
                                  ->where('id',$uts_from[$u1key]->id)
                                  ->update([
                                            'bundle_no' => $i

                                  ]);
                            }
                            $i++;
                          }
                        }
                      }
                      
                      //Anjali Omkar : 23-05-2022 : SMI-140 :  status of work order should be updated in WO_process_status column .
                          
                          $Fetch_WO_bundles_QRY = DB::select(DB::raw("SELECT COUNT(`bundle_no`) as 'NoOfBundles' FROM `bun_data` WHERE `wo_id`=".$from_wo." AND bundle_no > 0 "));  
                          $NoOfBundles          = $Fetch_WO_bundles_QRY[0]->NoOfBundles;
                          
                          if($NoOfBundles <= 0)
                          {
                              DB::table('work_orders')
                              ->where('id', $from_wo)
                              ->update([
                                'WO_process_status'=>'Not In Process'
                              ]);  
                          }

                      echo "<script>window.location.replace('/work_order/bun_trans');</script>";
                    }
                    else
                    {
                      echo "<script>alert('Please Select Any Bundle');window.location.replace('/work_order/bun_trans');</script>";

                    }
                  }
                  else
                  {
                    echo "<script>alert('Please Select WO where you want to transfer');
                    window.location.replace('/work_order/bun_trans');</script>";
                  }
                  //session_destroy();
                  }
              }


}//end bundle transfer code

//getting bundle wise detail of from selected work order
public function from_trans(Request $request)
{
  \Artisan::call('cache:clear');
      error_reporting(0);
      $q = intval($request->q);
      if($q != "no")
      {
                      $bun_data = DB::table('bun_data')
                      ->where('wo_id',$q)
                      ->where('inv_status','!=','deleted')
                      ->orderBy('bundle_no','asc')
                      ->get();

                      //print_r($bun_data[0]->inv_status);
            echo "<form method='post'>";

            echo "<table border='1' style='font-size:30;' >
            <center>";

            echo "<tr>
            <th>Bundle<br>No</th>
            <th>QTY</th>
            <th><center>Tran<br>sfer</center></th>
            </tr>";
            $sum_qty = 0;
            for($i=0;$i<count($bun_data);$i++)
            {
              if($bun_data[$i]->inv_status == "yes")
              {
                echo "<tr bgcolor='red'>";
                echo "<td>" . $bun_data[$i]->bundle_no . "</td>";
                echo "<td>" . $bun_data[$i]->net_wt . "</td>";
                echo "<td></td>";
                $sum_qty = $sum_qty + $bun_data[$i]->net_wt;
                echo "</tr>";
              }
              else
              {

                echo "<tr>";
                echo "<td>" . $bun_data[$i]->bundle_no . "</td>";
                echo "<td>" . $bun_data[$i]->net_wt . "</td>";
                echo "<td><center><input type='checkbox' name='chklistdel[]' id='chklistdel[]'  value=".$bun_data[$i]->bundle_no." style='width:50%; height:20px;'></center></td>";
                $sum_qty = $sum_qty + $bun_data[$i]->net_wt;
                echo "<input type='hidden' name='wo' id='wo'  value=".$q." style='width:50%; height:20px;'>";
                echo "</tr>";
              }
            }


            echo "<tr>";
            echo "<td>Total</td>";
            echo "<td>$sum_qty</td>";
            echo "<td><center><input type='submit' name='psubmit' value='Transfer' style='font-size:20px;height:5%;'></center></td>";
            echo "</tr>";
            echo "</center>";
            echo "</table>";
            echo "</form>";
      }//end q if
}//end from_trans function

//getting bundle wise detail of to selected work order
public function to_trans(Request $request)
{
  \Artisan::call('cache:clear');
        error_reporting(0);
        $q = intval($request->q);
        if($q != "no")
        {
              $_SESSION['userName'] = $q;
              $bun_data = DB::table('bun_data')
              ->where('wo_id',$q)
              ->where('inv_status','!=','deleted')
              ->orderBy('bundle_no','asc')
              ->get();
              //displaying the table in below to wo
              echo "<table border='1' style='font-size:30;'>
              <tr>
              <th>Bundle<br>No</th>
              <th>QTY</th>
              <th></th>
              </tr>";
              $sum_qty = 0;
              for($i=0;$i<count($bun_data);$i++)
              {
                if($bun_data[$i]->inv_status == "yes")
                {
                  //set to red
                  echo "<tr bgcolor='red'>";
                  echo "<td>" . $bun_data[$i]->bundle_no . "</td>";
                  echo "<td>" . $bun_data[$i]->net_wt . "</td>";
                  echo "<td></td>";
                  $sum_qty = $sum_qty + $bun_data[$i]->net_wt;
                  echo "</tr>";
                }
                else
                {
                  echo "<tr>";
                  echo "<td>" . $bun_data[$i]->bundle_no . "</td>";
                  echo "<td>" . $bun_data[$i]->net_wt . "</td>";
                  echo "<td></td>";
                  $sum_qty = $sum_qty + $bun_data[$i]->net_wt;
                  echo "</tr>";
                }
              }
                echo "<tr>";
              echo "<td>Total</td>";
              echo "<td>$sum_qty</td>";
              echo "<td></td>";
              echo "</tr>";
              echo "</table>";

        }
        $flag =0 ;

}//end to_trans function

  // work order wise status function
  public function status(Request $request)
  {

    \Artisan::call('cache:clear');

    error_reporting(0);

    $pending_mso = 0;
    
    $user_party = DB::table('users')
                ->where('name',Auth::user()->name)
              ->pluck('company_name');

    $party_package = DB::table('party_packages')
                    ->where('party_name',$user_party[0])
                    ->pluck('package');

    $access_pages = DB::table('pages');
    $mso_data=DB::table('main_sales_orders')
                ->where('SO_status','pending')
                ->get();
    if(count($mso_data) > 0)
    {
      $pending_mso = 1;
    }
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
    $sundry=DB::table('sundry_debtors')

                ->orderby('party_name','asc')
                ->get();
    $so_data = DB::table('work_orders')
            ->where('WO_status','pending')
            ->groupBy('size')
            ->get();
    $compo_data = DB::table('compositions')
                ->get();
     
      $size_list = DB::table('size_lists')
                    ->orderBy('id','asc')
                    ->get();
    

        $work_orders = DB::table('work_orders')
        ->leftjoin('sales_orders', 'work_orders.so_id', '=', 'sales_orders.id')
        ->leftjoin('invoice_det','invoice_det.inv_no','=','work_orders.inv_no')
        ->select('work_orders.*', 'work_orders.id as tempwoid' ,'invoice_det.date AS invdate','invoice_det.final_qty')
        ->where('work_orders.WO_status','pending')
       // ->groupBy('work_orders.id')
        ->get();

        //Anjali Omkar : 19-05-2022 : SMI-138 : fetch net weight of all work orders

        $drawarr      = array();
        $annealingarr = array();

        foreach($work_orders as $key => $value)
          {
           // $temparr[] =   $value->tempwoid;
            $netwetqry =  DB::table('bun_data')
            ->select(DB::raw('wo_id , SUM(bun_data.net_wt) AS SUMNETWT'))
            ->groupBy('wo_id')
            ->where('wo_id' , $value->tempwoid)    
            ->where('bundle_no' , '!=' , 0)  
            ->get(); 

            $Workorderid =  $value->tempwoid;

            $temparr[] =  $netwetqry[0]->SUMNETWT;           

            $MAXDRAWIDQRY = DB::select(DB::raw("SELECT (`draw_id`) as 'MAXDRAWID' FROM `draw` WHERE `wo_no`=".$Workorderid));  
           
            foreach($MAXDRAWIDQRY as $mkey=>$mvalue)
            {
                $MAXDRAWID    = $MAXDRAWIDQRY[$mkey]->MAXDRAWID;            
            
                $Fetch_drwadata = DB::table('draw')
                                  ->where('draw_id' , $MAXDRAWID)    
                                  ->get();
    
                //'draw.wo_no','draw.WT','draw.Machine_no','draw.Die_size', 'draw.planning_status'
    
                $drawarr[$Workorderid]['wo_no'][]            = $Fetch_drwadata[0]->wo_no;
                $drawarr[$Workorderid]['WT'][]               = $Fetch_drwadata[0]->WT;
                $drawarr[$Workorderid]['Machine_no'][]       = $Fetch_drwadata[0]->Machine_no;
                $drawarr[$Workorderid]['Die_size'][]         = $Fetch_drwadata[0]->Die_size;

                if($Fetch_drwadata[0]->planning_status == 'Started')
                {
                  $drawarr[$Workorderid]['Started'][] = $Fetch_drwadata[0]->Machine_no;
                }
                if($Fetch_drwadata[0]->planning_status == 'planned')
                {
                  $drawarr[$Workorderid]['planned'][] = $Fetch_drwadata[0]->Machine_no;
                }
                if($Fetch_drwadata[0]->planning_status == 'finished')
                {
                  $drawarr[$Workorderid]['finished'][] = $Fetch_drwadata[0]->Machine_no;
                }

                $drawarr[$Workorderid]['planning_status'][]  = $Fetch_drwadata[0]->planning_status;
            }
              
            
           
            //match 5 annealing columns with current work_order          
          }     

          $Fetch_annealingdata =  DB::select(DB::raw("SELECT an_id , status ,  SUBSTR(`M_O_No_1`, 1, (POSITION('-' IN `M_O_No_1`)-1)) as WO ,Size_1 As size, W_T_1 as WT FROM `annealing` WHERE  SUBSTR(`M_O_No_1`, 1, (POSITION('-' IN `M_O_No_1`)-1)) > 0 
          UNION
          SELECT an_id , status , SUBSTR(`M_O_No_2`, 1, (POSITION('-' IN `M_O_No_2`)-1)) AS WO , Size_2 As size, W_T_2 as WT FROM `annealing` WHERE  SUBSTR(`M_O_No_2`, 1, (POSITION('-' IN `M_O_No_2`)-1)) > 0
          UNION 
          SELECT an_id , status , SUBSTR(`M_O_No_3`, 1, (POSITION('-' IN `M_O_No_3`)-1)) AS WO , Size_3 As size, W_T_3 as WT FROM `annealing` WHERE  SUBSTR(`M_O_No_3`, 1, (POSITION('-' IN `M_O_No_3`)-1)) > 0
          UNION 
          SELECT an_id , status , SUBSTR(`M_O_No_4`, 1, (POSITION('-' IN `M_O_No_4`)-1)) AS WO , Size_4 As size, W_T_4 as WT FROM `annealing` WHERE  SUBSTR(`M_O_No_4`, 1, (POSITION('-' IN `M_O_No_4`)-1)) > 0
          UNION
          SELECT an_id , status , SUBSTR(`M_O_No_5`, 1, (POSITION('-' IN `M_O_No_5`)-1)) AS WO , Size_5 As size, W_T_5 as WT FROM `annealing` WHERE  SUBSTR(`M_O_No_5`, 1, (POSITION('-' IN `M_O_No_5`)-1)) > 0
          ORDER BY an_id;"));

          foreach($work_orders as $key => $value)
             {
              $Workorderid =  $value->tempwoid;
                foreach($Fetch_annealingdata as $ankey => $anvalue)
                {
                       if($value->tempwoid == $anvalue->WO)
                       {
                        $annealingarr[$Workorderid]['WO']   = $anvalue->WO;
                        $annealingarr[$Workorderid]['size'] = $anvalue->size;
                        $annealingarr[$Workorderid]['WT']   = $anvalue->WT; 
                        $annealingarr[$Workorderid]['status'] = $anvalue->status;
                       }
                       
                }

             }

             $status = '';

      if($request->isMethod('get'))
          {
            return view('work_orders.status',compact('status' , 'annealingarr', 'drawarr' ,'temparr','size_list','sub_type','sundry','so_data','compo','size','party','compo_data','work_orders','access_pages','pending_mso'));
          }
         
      else
         {
           // dd($request);

           $compo=$request->compo;
           $size=$request->size;
           $party=$request->party_name;
           $status = $request->status;

          if($request->submit == 'Clear Selection')
          {
            echo "<script>window.location.replace('/work_order/status')</script>";
          }
            

             $work_orders = DB::table('work_orders')
            ->leftjoin('sales_orders', 'work_orders.so_id', '=', 'sales_orders.id')
            ->leftjoin('invoice_det','invoice_det.inv_no','=','work_orders.inv_no')
            ->leftjoin('draw' , 'work_orders.id' , '=' , 'draw.wo_no')          
            ->select('work_orders.*', 'work_orders.id as tempwoid' ,'invoice_det.date AS invdate','invoice_det.final_qty')
            ->where('work_orders.WO_status','pending');
            if($compo != '')
            {
              $work_orders->where('work_orders.Composition',$compo);
            }
            if($size != '')
            {
              $work_orders->where('work_orders.Size',$size);
            }
            if($party != '')
            {
              $work_orders->where('work_orders.party_name',$party);
            }

           // Anjali Omkar : 13-06-2022 : SMI-144 : Add status cmb  code
            if($status !='')
            {
                if($status == 'draw_planned')
                {
                  $work_orders->where('work_orders.WO_process_status','draw');
                  $work_orders->where('draw.planning_status','planned'); 
                }
                else if($status == 'draw_started')
                {
                  $work_orders->where('work_orders.WO_process_status','draw');
                  $work_orders->where('draw.planning_status','Started');
                }
                else if($status == 'draw_finished')
                {
                  $work_orders->where('work_orders.WO_process_status','draw');
                  $work_orders->where('draw.planning_status','finished');
                }  
                else if($status == 'annealing')
                {
                  $work_orders->where('work_orders.WO_process_status','annealing');
                }
                else if($status == 'ready')
                {
                  $work_orders->where('work_orders.WO_process_status','ready');
                  //$work_orders->groupBy('work_orders.id');
                }
                else if($status == 'invoice_gen')
                {
                  $work_orders->where('work_orders.inv_no', '!=' , '0');
                }

                $work_orders->groupBy('work_orders.id');
              
            }
         
            $work_orders=$work_orders->get();
                       

            $drawarr      = array();
            $annealingarr = array();
            $temparr      = array();

            foreach($work_orders as $key => $value)
            {
              // $temparr[] =   $value->tempwoid;
                $netwetqry =  DB::table('bun_data')
                ->select(DB::raw('wo_id , SUM(bun_data.net_wt) AS SUMNETWT'))
                ->where('wo_id' , $value->tempwoid)    
                ->where('bundle_no' , '!=' , 0)  
                ->get(); 

                $Workorderid =  $value->tempwoid;

                

                $temparr[] =  $netwetqry[0]->SUMNETWT;   
                
                $tempstatus = '';
                
                if($status == 'draw_planned')
                {
                   $tempstatus = 'planned' ;
                }
                if($status == 'draw_started')
                {
                  $tempstatus = 'Started';
                }
                if($status == 'draw_finished')
                {
                  $tempstatus = 'finished';
                }  
                 
                if($tempstatus == '') //<!-- Anjali Omkar : 13-06-2022 : SMI-144 : If status is selected then define as per status else select maximun id of relevant woid 
                {
                  $MAXDRAWIDQRY = DB::select(DB::raw("SELECT (`draw_id`) as 'MAXDRAWID' FROM `draw` WHERE `wo_no`=".$Workorderid));  
                }
                else
                {
                  $MAXDRAWIDQRY = DB::select(DB::raw("SELECT (`draw_id`) as 'MAXDRAWID' FROM `draw` WHERE `wo_no`=".$Workorderid." AND draw.planning_status = '".$tempstatus."'" ));  
                }
                
              
                foreach($MAXDRAWIDQRY as $mkey=>$mvalue)
                {
                  $MAXDRAWID    = $MAXDRAWIDQRY[$mkey]->MAXDRAWID;
                
              
                  $Fetch_drwadata = DB::table('draw')
                                    ->where('draw_id' , $MAXDRAWID)    
                                    ->get();
      
                  //'draw.wo_no','draw.WT','draw.Machine_no','draw.Die_size', 'draw.planning_status'
      
                  $drawarr[$Workorderid]['wo_no'][]            = $Fetch_drwadata[0]->wo_no;
                  $drawarr[$Workorderid]['WT'][]               = $Fetch_drwadata[0]->WT;
                  $drawarr[$Workorderid]['Machine_no'][]     = $Fetch_drwadata[0]->Machine_no;
                  $drawarr[$Workorderid]['Die_size'][]         = $Fetch_drwadata[0]->Die_size;
                  if($Fetch_drwadata[0]->planning_status == 'Started')
                  {
                    $drawarr[$Workorderid]['Started'][] = $Fetch_drwadata[0]->Machine_no;
                  }
                  if($Fetch_drwadata[0]->planning_status == 'planned')
                  {
                    $drawarr[$Workorderid]['planned'][] = $Fetch_drwadata[0]->Machine_no;
                  }
                  if($Fetch_drwadata[0]->planning_status == 'finished')
                  {
                    $drawarr[$Workorderid]['finished'][] = $Fetch_drwadata[0]->Machine_no;
                  }

                  $drawarr[$Workorderid]['planning_status'][]  = $Fetch_drwadata[0]->planning_status;
                }
                  
                
              
                //match 5 annealing columns with current work_order          
              }     

              $Fetch_annealingdata =  DB::select(DB::raw("SELECT an_id , status ,  SUBSTR(`M_O_No_1`, 1, (POSITION('-' IN `M_O_No_1`)-1)) as WO ,Size_1 As size, W_T_1 as WT FROM `annealing` WHERE  SUBSTR(`M_O_No_1`, 1, (POSITION('-' IN `M_O_No_1`)-1)) > 0 
              UNION
              SELECT an_id , status , SUBSTR(`M_O_No_2`, 1, (POSITION('-' IN `M_O_No_2`)-1)) AS WO , Size_2 As size, W_T_2 as WT FROM `annealing` WHERE  SUBSTR(`M_O_No_2`, 1, (POSITION('-' IN `M_O_No_2`)-1)) > 0
              UNION 
              SELECT an_id , status , SUBSTR(`M_O_No_3`, 1, (POSITION('-' IN `M_O_No_3`)-1)) AS WO , Size_3 As size, W_T_3 as WT FROM `annealing` WHERE  SUBSTR(`M_O_No_3`, 1, (POSITION('-' IN `M_O_No_3`)-1)) > 0
              UNION 
              SELECT an_id , status , SUBSTR(`M_O_No_4`, 1, (POSITION('-' IN `M_O_No_4`)-1)) AS WO , Size_4 As size, W_T_4 as WT FROM `annealing` WHERE  SUBSTR(`M_O_No_4`, 1, (POSITION('-' IN `M_O_No_4`)-1)) > 0
              UNION
              SELECT an_id , status , SUBSTR(`M_O_No_5`, 1, (POSITION('-' IN `M_O_No_5`)-1)) AS WO , Size_4 As size, W_T_4 as WT FROM `annealing` WHERE  SUBSTR(`M_O_No_5`, 1, (POSITION('-' IN `M_O_No_5`)-1)) > 0
              ORDER BY an_id;"));

              foreach($work_orders as $key => $value)
                {
                  $Workorderid =  $value->tempwoid;
                    foreach($Fetch_annealingdata as $ankey => $anvalue)
                    {
                          if($value->tempwoid == $anvalue->WO)
                          {
                            $annealingarr[$Workorderid]['WO']   = $anvalue->WO;
                            $annealingarr[$Workorderid]['size'] = $anvalue->size;
                            $annealingarr[$Workorderid]['WT']   = $anvalue->WT; 
                            $annealingarr[$Workorderid]['status'] = $anvalue->status;
                          }
                          
                    }

                }

                  
                          
            return view('work_orders.status',compact('status' , 'annealingarr' , 'drawarr' ,  'temparr','size_list','sub_type','sundry','so_data','compo','size','party','compo_data','work_orders','access_pages','pending_mso'));
      }//end else
  }//end status function
}//end controller
