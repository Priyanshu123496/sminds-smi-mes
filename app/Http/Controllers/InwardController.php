<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Redirect;
use Auth;
/*
        This controller is created for keeping record of Purchase Material

      Developer :1) Jagruti Gohel


@copyright of Super Metal Indurstries

*/
class InwardController extends Controller
{
   //Code(function) added by Anjali Omkar: 29/01/2022 :jira task:SMI - 72

    public function main_purchase_orders_list(Request $request)
    {
      if ($request->isMethod('get'))
        {
          $pending_mso = 0;
          $main_purchase_orders = DB::table('main_purchase_orders')->get();
          $fromdate = $todate = '';

          return view('inward.main_purchase_orders_list' , compact('pending_mso' , 'main_purchase_orders','fromdate', 'todate'));
        }      
        else
        {
            // dd($request);

             $main = $request->submit;

             $fromdate = $request->fromdate ;
             $todate   = $request->todate;

             if($main == 'Delete')
               {
                    foreach($request->chklistdel AS $key => $value)
                    {
                      //echo $value;
                      DB::table('main_purchase_orders')
                      ->where('id', $value)
                      ->update([
                                'status' => 'deleted'
                              ]);

                    }
               }
            if($main == 'Display')
               {

               }   
        }  
    }

    //=========================================================================================
    public function main_purchase_orders_create(Request $request)
    {
      $pending_mso = 0;
      $p_name = DB::table('sundry_debtors')
      ->orderBy('party_name')
      ->get();

        if ($request->isMethod('get'))
        {
          $concat_item = "";
            

          return view('inward.main_purchase_orders_create' , compact('pending_mso','p_name' ,'concat_item'));
        }      
        else
        {
           //dd($request);
            $main      = $request->submit;
            $row_count = $request->post_row_count;            

            $party_name = $request->billing;
            $date       = $request->date;

            $row_count = $row_count-1;   
           

            if($main == 'Save')
              {
                $concat_item = "";
                $concat_qty  = "";
                $concat_rate = "";
                $concat_description="";

                for ($i = 1; $i <= $row_count; $i++)
                {
    
                      if(($i < $row_count && $row_count > 1) )
                      {
                      
                        $concat_item.= $request->item[$i].'|';
                        $concat_qty.= $request->qty[$i].'|';
                        $concat_rate.= $request->rate[$i].'|';
                        $concat_description.= $request->description[$i].'|';
                      }
                      else
                      {
                        $concat_item.= $request->item[$i];
                        $concat_qty.= $request->qty[$i];
                        $concat_rate.= $request->rate[$i];
                        $concat_description.= $request->description[$i];
                      } 
                }   

                DB::insert('insert into main_purchase_orders (party_name,date, item,item_qty,item_rate,item_description,status)
                values(?,?,?,?,?,?,?)',
                [$party_name, $date, $concat_item , $concat_qty , $concat_rate , $concat_description , 'pending']);
               
                return view('inward.main_purchase_orders_create' , compact('pending_mso','p_name' ,'concat_item'));
               // return \App::make('redirect')->back();
              }
            if($main == 'Reviewed')  
              {

              }

        }  

    }

    //=========================================================================================
    public function invoicedata(Request $request)
    {
      $q = intval($request->q);
      if($q != "")
        {

          $flag=1;
        	$g=1;
        	$sum_qty=0;
        	$sum_pcs=0;

          $data = DB::table('inw_inv')
                ->where('inv_no',$q)
                ->get();
          if(count($data) > 0)
          {
            echo $data;
          }   
         
        }   
    }
    //==========================================================================================

    // Inserting Party Detail code start
    public function partycreate(Request $request)
    {
      $invoicedata = DB::table('inw_inv')->get();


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
      error_reporting(0);
      //ini_set('memory_limit','2048M');
      $sundry_data = DB::table('sundry_debtors')
                    ->groupBy('party_name')
                    ->get();
        if ($request->isMethod('get'))
            return view('inward.form', compact('sundry_data','access_pages','sub_type', 'invoicedata'));
        else
        {
                
                $main=$request->submit;
                //On Done Insert record into inw_inv table
                if($main=='Save')
                {
                //dd($request);
                $pname=$request->p_name;
                $inv=$request->inv_no;
                $date=$request->Date;
                $item=$request->item;
                $itemt=$request->itemt;
                $srno=$request->Sr_no;
                $pcs=$request->pcs;
               // $wt = $request->wt;
               // $pwt = $request->pnt;
                 $pwt = $request->pnt;
                $wtt =$request->wtt;
                //alert on Empty Field
               

                $inw_data = DB::table('inw_inv')
                          //->whereBetween('date',array(date_sub(now(),'INTERVAL 1 WEEK'),now()))
                          ->where('inv_no',$inv)
                          //->where('party_name',$pname)
                          ->get();
                //$temp = count($inw_data);

                //echo '<script>alert('.$temp.');</script>';          
                if(count($inw_data) > 0)
                {
                  DB::table('inw_inv')
                    ->where('id',$inw_data[0]->id)
                    ->update([
                              'inv_no'=>$inv,
                              'date'=>$date,
                              'party_name'=>$pname,
                              'item'=>$item,
                              'item_type'=>$itemt,
                               'wt_type'=>$wtt,
                              'party_wt'=>$pwt
                    ]);
                }

                else
                {
                  //insert record in inw_inv table
                  DB::insert('insert into inw_inv (inv_no,date, party_name,item,item_type,wt_type,party_wt,status)
                                                values(?,?,?,?,?,?,?,?)',
                                                [$inv,$date,
                                                  $pname,$item,
                                                  $itemt,$wtt,
                                                  $pwt,'pending']);

                }//end insert code


              }// end Done code

                //On Update If same record present in last one week it is update that record
                if($main=='Update')
                {

                $pname=$request->p_name;
                $inv=$request->inv_no;
                $date=$request->Date;
                $item=$request->item;
                $itemt=$request->itemt;
                $srno=$request->Sr_no;
                $pcs=$request->pcs;
                $wt = $request->wt;
                $pwt = $request->pnt;
                $wtt =$request->wtt;

                $inw_data = DB::table('inw_inv')
                          ->whereBetween('date',array(date_sub(now()- 7),now()))
                          ->where('inv_no',$inv)
                          ->where('party_name',$pname)
                          ->get();
                  $id=$inw_data[0]->id;
                  DB::table('inw_inv')
                  ->where('id',$id)
                  ->update([
                            'status'=>'pending'
                  ]);
                echo"<script>window.location.replace('/Inward')</script>";
            } // end update code
            echo"<script>window.location.replace('/Inward/entry')</script>";
          }//end else

        }//end partycreate function

//========================================================================================================
        //function for inward material pieces wise Entry
        public function inwardEntry(Request $request)
        {
          error_reporting(0);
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
          $wo_data = DB::table('inw_inv')
                    ->where('status','pending')
                    ->get(); // comment added by Anjali:not correct for empty table
          $in_pack_list = DB::table('in_pack_lst')
                    ->where('inw_inv_id',$wo_data[0]->id)
                    ->get();
          $latest_sr_no = count($in_pack_list);
          if($request->isMethod('get'))
          {
            return view('inward.entry',compact('wo_data','latest_sr_no','access_pages','sub_type'));
          }
          else
          {
              $main=$request->submit;
              //on submit insert record into in_pack_lst table
              if($main =='submit')
              {
                $flag=1;
                $flag1=1;
                $pname = $request->pname;
                $pcs = $request->pcs;
                $sr_no = $request->sr_no;
                $wt = $request->wt;
                //alert on Empty Field
                if($pname == '' || $pcs == '' || $sr_no == '' || $wt == '')
                {
                  if($pname == '')
                  {
                      echo "<script>alert('please select Party name');
                           </script>";
                  }
                  if($pcs == '')
                  {
                      echo "<script>alert('please enter Pieces value');
                           </script>";
                  }
                  if($sr_no == '')
                  {
                      echo "<script>alert('please enter Serial Number');

                           </script>";
                  }
                  if($wt == '')
                  {
                      echo "<script>alert('please enter weight');

                           </script>";
                  }
                  echo "<script>window.location.replace('/Inward/entry');

                       </script>";
                }


                $inw_data = DB::table('inw_inv')
                          ->where('id',$pname)
                          ->where('status','pending')
                          ->get();

                $id = $inw_data[0]->id;
                $p_wt=$inw_data[0]->party_wt;
                $status =$inw_data[0]->status;
                $total_wt=$inw_data[0]->total_wt;
                $total_bundle=$inw_data[0]->total_bundle;

                $in_pack_data = DB::table('in_pack_lst')
                              ->where('inw_inv_id',$id)
                              ->get();

                  if(count($in_pack_data) > 0)
                  {
                      $flag=0;
                  }

                if($wt != 0)
                {
                  if($flag == 0)
                  {
                    foreach($in_pack_data AS $nkey => $nvalue)
                    {
                      if($in_pack_data[$nkey]->inw_inv_id == $id && $in_pack_data[$nkey]->sr_no == $sr_no && $status != "complete")
                      {

                        $sql_wt = DB::table('in_pack_lst')
                                  ->where('inw_inv_id',$id)
                                  ->where('id',$in_pack_data[$nkey]->id)
                                  ->get();
                            $ch_wt=$in_pack_data[0]->wt;
                            $ch_pcs=$in_pack_data[0]->pcs;
                        $final_wt= $total_wt - $ch_wt;
                        $final_wt = $final_wt + $wt;
                        $final_pcs=$total_bundle - $ch_pcs;
                        $final_pcs = $final_pcs +$pcs;
                        DB::table('inw_inv')
                        ->where('id',$id)
                        ->update([
                                  'total_wt'=>$final_wt,
                                  'total_bundle'=>$final_pcs,
                                  'max_sr_no'=>$sr_no
                        ]);
                        DB::table('in_pack_lst')
                        ->where('id',$in_pack_data[$nkey]->id)
                        ->where('inw_inv_id',$id)
                        ->update([
                                  'wt'=>$wt,
                                  'pcs'=>$pcs
                        ]);
                        $flag1=0;
                      }
                      else if($in_pack_data[$nkey]->inw_inv_id == $id && $in_pack_data[$nkey]->sr_no == $sr_no && $status == "complete")
                      {
                        echo "<script>alert('Net WT Not Change as bundle is used already');</script>";
                        $flag1=0;
                      }
                    }
                    if($flag1==1)
                    {
                      DB::insert('insert into in_pack_lst (inw_inv_id,sr_no,pcs,wt)
                                                    values(?,?,?,?)',
                                                    [$id,$sr_no,
                                                      $pcs,$wt]);
                      $final_wt= $total_wt + $wt;
                      $final_pcs=$total_bundle + $pcs;
                      DB::table('inw_inv')
                      ->where('id',$id)
                      ->update([
                                'total_wt'=>$final_wt,
                                'total_bundle'=>$final_pcs,
                                'max_sr_no'=>$sr_no
                      ]);
                    }
                  }
                  else
                  {
                    DB::insert('insert into in_pack_lst (inw_inv_id,sr_no,pcs,wt)
                                                  values(?,?,?,?)',
                                                  [$id,$sr_no,
                                                    $pcs,$wt]);
                    DB::table('inw_inv')
                    ->where('id',$id)
                    ->update([
                              'total_wt'=>$wt,
                              'total_bundle'=>$pcs,
                              'max_sr_no'=>$sr_no
                    ]);

                  }
                }
                else
                {
                  foreach($in_pack_data AS $nkey => $nvalue)
                  {
                    if($in_pack_data[$nkey]->inw_inv_id == $id && $in_pack_data[$nkey]->sr_no == $sr_no && $status != "complete")
                    {
                      DB::table('inw_inv')
                      ->where('id',$in_pack_data[$nkey]->inw_inv_id)
                      ->update([
                                'status'=>'deleted'
                      ]);
                      DB::table('in_pack_lst')
                      ->where('id',$in_pack_data[$nkey]->id)
                      ->update([
                                'sr_no'=>'0'
                      ]);
                    }
                    else if($in_pack_data[$nkey]->inw_inv_id == $id && $in_pack_data[$nkey]->sr_no == $sr_no && $status == "complete")
                    {
                      echo "<script>alert('Net WT Not Change as bundle is used already');</script>";
                      $flag1=0;
                    }
                  }
                  if($flag1 != 0)
                  {
                    $net = DB::table('in_pack_lst')
                          ->where('inw_inv_id',$id)
                          ->where('sr_no','!=',0)
                          ->get();
                    if(count($net) > 0)
                    {
                      $nflag=0;
                    }
                    if($nflag == 0)
                    {
                      $a = count($net);
                      $i=1;
                      foreach($net AS $n1key => $n1value)
                      {
                        if($net[$n1key]->sr_no != 0 && $status != "complete")
                        {
                          DB::table('in_pack_lst')
                          ->where('id',$net[$n1key]->id)
                          ->update([
                                    'sr_no'=>$i

                          ]);
                          $i++;
                        }
                      }
                    }
                  }
                }
               echo "<meta http-equiv='refresh' content='0'>";
          }
          //On Exit Status wil be change pending to complete
          elseif($main=='Exit')
        	{
            $inw_id = $request->pname;
            DB::table('inw_inv')
            ->where('id',$inw_id)
            ->update([
                      'status'=>'complete'
            ]);
        						 echo "<meta http-equiv='refresh' content='0'>";
        	}
        }
}
//getting party wise data on party name selection
    public function partydata(Request $request)// display all bundle details records at right side
    {
      $q = intval($request->q);
        if($q != "")
        {

          $flag=1;
        	$g=1;
        	$sum_qty=0;
        	$sum_pcs=0;

          $data = DB::table('inw_inv')
                ->where('id',$q)
                ->where('status','pending')
                ->get();
            $id = $data[0]->id;
        		$pw = $data[0]->party_wt;
        		$total_wt=$data[0]->total_wt;
        		$rw= $pw - $total_wt;

            $pack_data = DB::table('in_pack_lst')
                        ->where('inw_inv_id',$id)
                        ->orderBy('sr_no','DESC')
                        ->get();
            if(count($pack_data) > 0)
            {
              $flag=0;
            }


        	if($flag == 0)
        	{
        		echo"<form method='post' style='font-size:16px'>";
            echo "<table cellspacing='5' style='padding:5px'>";
            echo "<tr>";
            echo "<td style='width:30%'> Party Weight </td>";
            echo "<td style='width:6%'>&nbsp;&nbsp;</td>";
            echo "<td style='width:64%'><input type='number' step='0.001' name='pw' id='pw' class='pw' style='background-color:black; color:lime;font-weight: bold' value='$pw' readonly></td>";
            echo "</tr>";

            echo "<tr>";
            echo "<td>Actual Weight </td>";
            echo "<td>&nbsp;&nbsp;</td>";
            echo "<td><input type='number' step='0.001' name='aw' id='aw' class='aw' style='background-color:black; color:lime;font-weight: bold' value='$total_wt' readonly></td>";
            echo "</tr>";

            echo "<tr>";
            echo "<td> Remain Weight </td>";
            echo "<td>&nbsp;&nbsp;</td>";
            echo "<td><input type='number' step='0.001' name='rw' id='rw' class='rw' style='background-color:black; color:lime;font-weight: bold' value='$rw'  readonly></td>";
            echo "</tr>";
            echo "</table>"; 
            
            echo '<br>';
        		echo "<table  style='width:100%; font-size:16px;border:1px solid #000;padding:5px' cellpadding='5'>";
            echo "<thead>";
        		echo "<tr>";
        			echo "<th style='border-bottom:1px solid #000;border-left:1px solid #000;padding:3px;'>Sr_No</th>";
        			echo "<th style='border-bottom:1px solid #000;border-left:1px solid #000;padding:3px;'>Pcs</th>";
        			echo "<th style='border-bottom:1px solid #000;border-left:1px solid #000;padding:3px;'>Net WT</th>";
        		echo "</tr>";
            echo "</thead>";
            echo "<tbody>";
        			foreach($pack_data AS $key => $value)
        			{

        					echo "<tr>";
        						echo "<td style='border-bottom:1px solid #000;border-left:1px solid #000;padding:3px;'>".$pack_data[$key]->sr_no."</td>";
        						echo "<td style='border-bottom:1px solid #000;border-left:1px solid #000;padding:3px;'>".$pack_data[$key]->pcs."</td>";
        						echo "<td style='border-bottom:1px solid #000;border-left:1px solid #000;padding:3px;'>".$pack_data[$key]->wt."</td>";
        						$sum_qty = $sum_qty + $pack_data[$key]->wt;
        						$sum_pcs = $sum_pcs + $pack_data[$key]->pcs;

                    DB::table('inw_inv')
                      ->where('id',$pack_data[$key]->inw_inv_id)
                      ->update([
                                'total_wt'=>$sum_qty,
                                'total_bundle'=>$sum_pcs,
                                'max_sr_no'=>$pack_data[$key]->sr_no
                      ]);

        					echo "</tr>";

        			}
        		echo "<tr>";
        			echo "<td>Total</td>";
        			echo "<td>".$sum_pcs."</td>";
        			echo "<td>".$sum_qty."</td>";
        		echo "</tr>";

            echo "</tbody>";
        		echo "</table>";
        	 echo "</form>";
        	}

        	else
        	{
        		echo "data not found";
        	}
        } // end flag $q
}//end partydata function

}//end controller
