<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\uts_test;
use Illuminate\Support\Facades\Redirect;

use Auth;
/*
        This controller is created for linking work order with melting batch number:

        -this controller used for work order vs galai page
        -also used for entry of spectro
        -we can see date wise spectro records
      Developer :1) Jagruti Gohel

@copyright of Super Metal Indurstries

*/
class spectro_reportController extends Controller
{
    //======================================================================================
    public function get_melting_batchno(Request $request)
    {
      $casting_id = $request->q;

      $melting_batch_data = DB::table('melting')
                            ->where('id' , $casting_id )
                            ->get();
                            
      echo $melting_batch_data[0]->Batch_No;                       

    }

    //====================================================================================== 
  
  
    //
    public function create(Request $request) //display the page for work order galai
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

      $work_orders_qry_txt = "SELECT * FROM work_orders where WO_status != 'delete'
                              AND invoice_status != 'yes' AND batch_no <= 0 AND
                              work_orders.id IN (SELECT wo_id FROM bun_data where net_wt > 0
                              AND inv_status !='yes' AND inv_no <= 0) ";

      $work_orders = DB::select(DB::raw($work_orders_qry_txt));

     /*  $work_orders = DB::table('work_orders')
                    ->where('WO_status', '!=', 'delete')
                    ->Where('invoice_status', '!=', 'yes')
                    ->where('batch_no',0)
                    ->get(); */



                  //  print_r($work_orders);
    $work_order_composition = DB::table('work_orders')
                  ->where('WO_status', '!=', 'delete')
                  ->Where('invoice_status', '!=', 'yes')
                  ->where('batch_no',0)
                  ->groupBy('Composition')
                  ->get();
      // $batch_array  = DB::table('spectro_report')
      //               ->orderBy('Spectro_id', 'desc')
      //               ->select('batch_no','compo')
      //               ->get();

      $batch_array =  DB::table('melting')
                      ->orderBy('id','DESC')
                      ->select('id','Grade')
                      ->get();

      //Anjali Omkar : 17-05-2023 :
      $qry_txt = "SELECT melting_batch_wt.batch_no AS MeltingBatchNo , coalesce(spectro_report.batch_no,0) AS SPBATCHNO
                  FROM `melting_batch_wt`
                  LEFT JOIN spectro_report ON spectro_report.batch_no = melting_batch_wt.batch_no
                  ORDER by melting_ba_wid desc limit 10 ";

      $no_batch_nos_data = DB::select(DB::raw($qry_txt));

      $NULL_COUNTER = 0;

      foreach($no_batch_nos_data as $key=>$value)
        {
          if($no_batch_nos_data[$key]->SPBATCHNO <= 0)
            {
              $NULL_COUNTER++;
            }

        }




    //print_r($batch_array);
        if ($request->isMethod('get'))
            return view('wo_galai.form', compact('NULL_COUNTER' , 'no_batch_nos_data','batch_array','work_order_composition','sub_type','work_orders','access_pages'));
        else
         {
          //dd($request);
               /*$ncompo[]= "";
               $nwo[]= "";
               $nbatch[]= "";*/

               //dd($request);

               // code added by anjali omkar:24/01/2021: jira task 46
               //code starts here
               // Anjali Omkar: 20-04-2022 : SMI 46 : allow mutiple row add and submit in WO/galai
               for($i=1; $i < $request->post_row_count;$i++)
                 {
                     // $woid ="post_w_id";
                      $woid ="w_id";
                      $woid.= $i;

                      $compoid="compo";
                      $compoid.= $i;

                      $batchid="sample_no";
                      $batchid.= $i;

                      //Anjali Omkar : SMI-182 : define variable for casting_id
                      $casting_id = $request->$batchid;


                      if($casting_id !='' && $casting_id > 0) //14-08-2023:Anjali Omkar: Only one entry for linkning wo/vs is mandatory.
                      {
                      $fetch_batch_no = DB::table('melting')
                                        ->where('id', $casting_id)
                                        ->get();



                      //Anjali Omkar : 12-05-2023 : SMI-182 : Commented by Anjali Omkar :
                      //Previous code was in work_orders table spectro_id was saved in batch_no column
                      //Now the casting id is saved in batch number column of work_orders table

                       /*
                       $spectro = DB::table('spectro_report')
                      //->where('batch_no', $request->$batchid)
                      ->where('batch_no', $fetch_batch_no[0]->Batch_No)
                      ->where('compo',$request->$compoid)
                      ->orderBy('Spectro_id', 'desc')
                      ->get();


                       if(count($spectro) > 0 )
                        {
                            $spectro_id = $spectro[0]->Spectro_id;

                            DB::table('work_orders')
                              ->where('id',$request->$woid)
                              ->update([
                                    'batch_no' => $spectro_id
                                   ]);
                        }
                        else
                        {
                                $max_spectro_data = DB::table('spectro_report')
                                ->where('compo',$request->$compoid)
                                ->orderBy('Spectro_id', 'desc')
                                ->take(1)
                                ->get();
                                $spectro_id = $max_spectro_data[0]->Spectro_id;

                                DB::table('work_orders')
                                  ->where('id',$request->$woid)
                                  ->update([
                                        'batch_no' => $spectro_id
                                       ]);
                        } */


                      //Anjali Omkar : 12-05-2023 : SMI-182 :
                      //Previous code was in work_orders table spectro_id was saved in batch_no column
                      //Now the casting id is saved in batch number column in work orders table

                            DB::table('work_orders')
                              ->where('id', $request->$woid)
                              ->update([
                                    'batch_no' => $casting_id
                                   ]);

                      }



                 } // code ends here

              /* $i=1;  // old code commented by anjali omkar:24/01/2021: jira task 46
               while(1)
               {
                 $woid="post_w_id";
                 $woid.= $i;
                 //$nwo[] = $request->$woid;
                 //print_r($request->$woid);
                 $compoid="compo";
                 $compoid.= $i;
                // print_r($request->$compoid);
                 //$ncompo[] = $request->$compoid;

                 $batchid="sample_no";
                 $batchid.= $i;
                 //$nbatch[] = $request->$batchid;
                 //print_r($request->$batchid);




                   //printf('hello');
                   $spectro = DB::table('spectro_report')
                                 ->where('batch_no', $request->$batchid)
                                 ->where('compo',$request->$compoid)
                                 ->orderBy('Spectro_id', 'desc')
                                 ->get();
                   //print_r($spectro);
                   if(count($spectro) > 0 )
                   {
                     $spectro_id = $spectro[0]->Spectro_id;
                   }
                   DB::table('work_orders')
                     ->where('id',$request->$woid)
                     ->update([
                           'batch_no' => $spectro_id
                          ]);
                          if($nwo[$i] == "")
                          {
                            break;
                          }
                 $i++;
               } */

               echo "<script>window.location.replace('/wo_galai');
               </script>";

              }

        
          //return \App::make('redirect')->back();
  }


        public function getbatch(Request $request) //use for displaying the melting batch data in right side(not in use)
        {

          $q = intval($_GET['q']);
          $flag=0;
          $melting = DB::table('melting')
                        ->where('Batch_No', '=', $q)
                        ->orderBy('id', 'desc')
                        ->take(1)
                        ->get();
                        //print_r($melting);
          $f_flag = 1;
        	if (count($melting) > 0)
        	{
        			if($melting[0]->status == "not_ok")
        			{
        				$f_flag = 0;
        			}

        	}


        	if($f_flag == 0)
        	{
        		echo "<h3>Batch No ".$q." spectro report is not ok</h3>";
        	}

          $spectro = DB::table('spectro_report')
                        ->where('batch_no', '=', $q)
                        ->get();

        	if(count($spectro) > 0 )
        		{
        		    $flag=1;

        		}

        		if($flag == 1)
        		{
        			$a=count($spectro);
        			//echo $a;
        			echo "<table border='1' style='height:40%; width: 40%; font-size:25;margin-left:100px'>";
        				echo "<tr>";
        					echo "<td>Sn</td>";
        					echo "<td>".$spectro[$a-1]->sn."</td>";
        					echo "</tr>";
        					echo "<tr>";
        					echo "<td>Pb</td>";
        					echo "<td>".$spectro[$a-1]->pb."</td>";
        					echo "</tr>";

        					echo "<tr>";
        					echo "<td>Ni</td>";
        					echo "<td>".$spectro[$a-1]->ni."</td>";
        					echo "</tr>";
        					echo "<tr>";
        					echo "<td>Fe</td>";
        					echo "<td>".$spectro[$a-1]->fe."</td>";
        					echo "</tr>";
        					echo "<tr>";
        					echo "<td>P</td>";
        					echo "<td>".$spectro[$a-1]->p."</td>";
        					echo "</tr>";
        					echo "<tr>";
        					echo "<td>Al</td>";
        					echo "<td>".$spectro[$a-1]->al."</td>";
        					echo "</tr>";
        					echo "<tr>";
        					echo "<td>Mn</td>";
        					echo "<td>".$spectro[$a-1]->mn."</td>";
        					echo "</tr>";
        					echo "<tr>";
        					echo "<td>Bi</td>";
        					echo "<td>".$spectro[$a-1]->bi."</td>";
        					echo "</tr>";
        					echo "<tr>";
        					echo "<td>Si</td>";
        					echo "<td>".$spectro[$a-1]->si."</td>";
        					echo "</tr>";
        					echo "<tr>";
        					echo "<td>S</td>";
        					echo "<td>".$spectro[$a-1]->s."</td>";
        					echo "</tr>";
        					echo "<tr>";
        					echo "<td>Cu</td>";
        					echo "<td>".$spectro[$a-1]->cu."</td>";
        					echo "</tr>";
        					echo "<tr>";
        					echo "<td>Zn</td>";
        					echo "<td>".$spectro[$a-1]->zn."</td>";
        					echo "</tr>";

        				echo "</table>";
        		}
        		else
        		{
        			echo "Batch No. Not found";
        		}

  	 } //end function (batch wise spectro reports)

     //display  records of spectro date wise

     public function spectro_list(Request $request)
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
       if ($request->isMethod('get'))
           return view('spectro.list',compact('sub_type','access_pages'));
       else
        {
          $main=$request->submit;
          $melting=DB::table('melting')
                  ->get();
          foreach($melting AS $key => $value)
        	{
        		$crucible[] = $melting[$key]->Crucible_No;
        	}
        	$crucible_uni = array_unique($crucible);
          //echo $main;
          if($request->submit == 'Clear Selection')
          {
            echo "<script>window.location.replace('/Spectro/list')</script>";
          }
          if($main =='Display')
          {
            $to = $request->to;
            $from = $request->from;
            if($to != "")
            {
              $to1 = str_replace('/', '.', $to);
              $f_to =  date('Y-m-d', strtotime($to1));
            }
            else
            {
              $f_to = "";
            }
            if($from != "")
            {
              $from1 = str_replace('/', '.', $from);
              $f_from =  date('Y-m-d', strtotime($from1));
            }
            else
            {
              $f_from = "";
            }

            $spectro_datas = DB::table('spectro_report');
            $melt_array =DB::table('melting');
            if ($f_from != null || $f_to != null)
            {
              if($f_from == "")
              {

                $spectro_datas->where('test_ts', 'like', $f_to.'%');
                $next_date =  date('Y-m-d', strtotime($to.'+1 day'));
                $prev_date =  date('Y-m-d', strtotime($to.'-1 day'));
                //echo $prev_date;
                $melt_array->whereBetween('TIME_M',array($prev_date.' 00:00:00',$next_date.' 23:59:59'));

              }
              elseif($f_to == "")
              {
                $spectro_datas->where('test_ts', 'like', $f_from.'%');
                $next_date =  date('Y-m-d', strtotime($from.'+1 day'));
                $prev_date =  date('Y-m-d', strtotime($from.'-1 day'));
                //echo $prev_date;
                $melt_array->whereBetween('TIME_M',array($prev_date.' 00:00:00',$next_date.' 23:59:59'));
              }
              elseif($f_from != "" && $f_to != "")
              {

                if($f_from < $f_to)
                {
                  $next_date =  date('Y-m-d', strtotime($to.'+1 day'));
                  $prev_date =  date('Y-m-d', strtotime($from.'-1 day'));
                  //echo $prev_date;
                  $melt_array->whereBetween('TIME_M',array($prev_date.' 00:00:00',$next_date.' 23:59:59'));
                  $spectro_datas->whereBetween('test_ts',array($f_from.' 00.00',$f_to.' 23.59'));

                }
                else
                {
                  echo "<script>alert(' From Date To Date કરતાં ઓછી હોવી જોઈએ');
                        window.location.replace('/Spectro/list');
                  </script>";

                }
              }
            }

              $spectro_datas = $spectro_datas->get();
              $melt_array=$melt_array->get();
          //  print_r($melt_array);
                return view('spectro.list',compact('sub_type','spectro_datas','from','to','melt_array','access_pages'));

          }

        }//end else

     } //end spectro_record function
     //=========================================================================================
     //28-06-2023 :  anjali Omkar : SMI-190 : Fetch composition on selection of batch no 
     public function get_composition(request $request)
     {
      $batch_no = $request->q;
      $composition_data = DB::table('melting_batch_wt')  
                          ->where( 'batch_no', $batch_no)
                          ->get();
      if(count($composition_data) > 0)
                          {
                            echo $composition_data[0]->compo;
                          }
                          else
                          {
                            echo '0';
                          }                    
     }
     //=========================================================================================

      public function get_compo_specification(request $request)
      {
        $composition = $request->q;

        $compo_data = DB::table('compositions')
                      ->where( 'compo_name', $composition)
                      ->get();

        if(count($compo_data) > 0)
        {
          echo $compo_data;
        }
        else
        {
          echo '0';
        }
        
      }

     //=========================================================================================

   //function for entering spectro data
     public function spectro(request $request)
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
       $Crucible_id=DB::table('melting')
                  ->where('spectro_status','no')
                  ->groupBy('Crucible_No')
                  ->OrderBy('Crucible_No','desc')
                  ->get();
      $batch_id=DB::table('melting')
                   ->where('spectro_status','no')
                   ->groupBy('Batch_No')
                   ->OrderBy('Batch_No','desc')
                   ->get();
        $composition = DB::table('compositions')
                     ->get();

        $pending_mso = 0;


        // $parser = new \Smalot\PdfParser\Parser();
        //
        // $PDFfile = 'C:\Users\Dell\Downloads\email_invoice_1.pdf';
        // $PDF = $parser->parseFile($PDFfile);
        // $PDFContent = $PDF->getText();

        $PDFContent ='';

        $batch_nos_data = DB::table('melting_batch_wt')
                          ->OrderBy('Batch_No','desc')
                          ->take(10)
                          ->get();

      //print_r($Crucible_id);
        if($request->isMethod('get'))
        return view('spectro.index',compact('batch_nos_data','PDFContent','pending_mso' ,'sub_type','composition','Crucible_id','batch_id','access_pages'));
        else
        {
         //if($request->sample_no =='no'||$request->crucible_no =='no'|| $request->date_s =='' ||$request->Sn > 100 ||$request->Pb > 100 || $request->Zn > 100 ||$request->Ni > 100 || $request->Fe > 100 ||$request->P > 100 || $request->Al > 100
         if($request->date_s =='' ||$request->Sn > 100 ||$request->Pb > 100 || $request->Zn > 100 ||$request->Ni > 100 || $request->Fe > 100 ||$request->P > 100 || $request->Al > 100
         ||$request->Mn > 100 || $request->Bi > 100 ||$request->Si > 100 || $request->As > 100 ||$request->S > 100 || $request->Cu > 100)
          {
            //Commented by Anjali Omkar
            /* if($request->crucible_no == 'no')
            {
              echo "<script>
              alert('Please Select Crucible Number')</script>";
            }
            if($request->sample_no == 'no')
            {
              echo "<script>
              alert('Please Select Sample Number')</script>";
            } */

            if($request->date_s == '')
            {
              echo "<script>
              alert('Please Select date')</script>";
            }
            if($request->Sn > 100)
            {
              echo "<script>
              alert('Tin 100 થી ઓછું હોવુ જોઇએ')</script>";
            }
            if($request->Pb > 100)
            {
              echo "<script>
              alert('pb 100 થી ઓછું હોવુ જોઇએ')</script>";
            }
            if($request->Zn > 100)
            {
              echo "<script>
              alert('zinc 100 થી ઓછું હોવુ જોઇએ')</script>";
            }
            if($request->Ni > 100)
            {
              echo "<script>
              alert('Nickle 100 થી ઓછું હોવુ જોઇએ')</script>";
            }
            if($request->Fe > 100)
            {
              echo "<script>
              alert('Iron 100 થી ઓછું હોવુ જોઇએ')</script>";
            }
            if($request->P > 100)
            {
              echo "<script>
              alert('P copper 100 થી ઓછું હોવુ જોઇએ')</script>";
            }
            if($request->Al > 100)
            {
              echo "<script>
              alert('Aluminum 100 થી ઓછું હોવુ જોઇએ')</script>";
            }
            if($request->Mn > 100)
            {
              echo "<script>
              alert('Manganese 100 થી ઓછું હોવુ જોઇએ')</script>";
            }
            if($request->Bi > 100)
            {
              echo "<script>
              alert('Bismuth 100 થી ઓછું હોવુ જોઇએ')</script>";
            }
            if($request->Si > 100)
            {
              echo "<script>
              alert('Silicon 100 થી ઓછું હોવુ જોઇએ')</script>";
            }
            if($request->As > 100)
            {
              echo "<script>
              alert('Arsenic 100 થી ઓછું હોવુ જોઇએ')</script>";
            }
            if($request->S > 100)
            {
              echo "<script>
              alert('Sulfur 100 થી ઓછું હોવુ જોઇએ')</script>";
            }
            if($request->Cu > 100)
            {
              echo "<script>
              alert('Copper 100 થી ઓછું હોવુ જોઇએ')</script>";
            }
            echo "<script>
            window.location.replace('/Spectro');</script>";
          }
          else
          {
            //Anjali Omkar : 23-05-2023 : Check if the combination exists already. If it exists then update else insert.
            $check_spectro_report = DB::table('spectro_report')
                                      ->where('batch_no', $request->batch_no)
                                      ->where('sample_no', $request->sample_no)
                                      ->get();

            if(count($check_spectro_report) <= 0)
              {
                DB::insert('insert into spectro_report (Crucible_No,batch_no,sample_no,compo,test_ts,sn,pb,zn,ni,fe,p,al,mn,bi,si,ars,s,cu)
                values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',['1', $request->batch_no , $request->sample_no,$request->compo,$request->date_s,
                                                      $request->Sn,$request->Pb,
                                                      $request->Zn,$request->Ni,
                                                      $request->Fe,$request->P,
                                                      $request->Al,$request->Mn,
                                                      $request->Bi,$request->Si,
                                                      $request->As,$request->S,
                                                      $request->Cu]);
                return \App::make('redirect')->back();

              }
            else
              {
                DB::table('spectro_report')
                ->where('batch_no', $request->batch_no)
                ->where('sample_no', $request->sample_no)
                ->update([
                      'compo' => $request->compo , 'test_ts' => $request->date_s , 'sn' => $request->Sn , 'pb' => $request->Pb ,
                      'zn' => $request->Zn ,'ni' => $request->Ni, 'fe' =>$request->Fe , 'p' =>$request->P,
                      'al' =>$request->Al , 'mn' =>$request->Mn , 'bi' =>$request->Bi , 'si' => $request->Si,
                       'ars' => $request->As , 's' =>$request->S, 'cu' =>$request->Cu
                     ]);
                return \App::make('redirect')->back();

              }


          }

        }//end else
     } //end spectro function
} //end controller
