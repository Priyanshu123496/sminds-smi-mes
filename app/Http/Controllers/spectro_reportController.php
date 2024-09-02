<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\uts_test;
use Illuminate\Support\Facades\Redirect;

use Auth;
use Mail;

use File; 
use DOMDocument;
use Excel;
include 'PHPExcel/Classes/PHPExcel/PHPExcel_IOFactory.php';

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
                      ->select('id','Grade','Batch_no')
                      ->get();


        // $batch_array = DB::table('melting')
        // ->whereExists(function ($query) {
        //     $query->select(DB::raw(1))
        //           ->from('spectro_report')
        //           ->whereColumn('melting.Batch_no', 'spectro_report.batch_no');
        // })
        // ->orderBy('melting.id', 'DESC')
        // ->select('melting.id', 'melting.Grade', 'melting.Batch_no')
        // ->get();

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

                      //Anjali Omkar :03-08-2024 : SMI-229 : define variable for melting_batch_no
                      $posted_melting_batch_no = $request->$batchid;


                      if($posted_melting_batch_no !='' && $posted_melting_batch_no > 0) //14-08-2023:Anjali Omkar: Only one entry for linkning wo/vs is mandatory.
                      {
                      $fetch_casting_data = DB::table('melting')
                                        ->where('Batch_No', $posted_melting_batch_no)
                                        ->get();


                       $casting_id = $fetch_casting_data[0]->id;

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
          // if($main =='Display')
          // {
          //   $to = $request->to;
          //   $from = $request->from;
          //   if($to != "")
          //   {
          //     $to1 = str_replace('/', '.', $to);
          //     $f_to =  date('Y-m-d', strtotime($to1));
          //   }
          //   else
          //   {
          //     $f_to = "";
          //   }
          //   if($from != "")
          //   {
          //     $from1 = str_replace('/', '.', $from);
          //     $f_from =  date('Y-m-d', strtotime($from1));
          //   }
          //   else
          //   {
          //     $f_from = "";
          //   }

          //   $spectro_datas = DB::table('spectro_report');
          //   $melt_array =DB::table('melting');
          //   if ($f_from != null || $f_to != null)
          //   {
          //     if($f_from == "")
          //     {

          //       $spectro_datas->where('test_ts', 'like', $f_to.'%');
          //       $next_date =  date('Y-m-d', strtotime($to.'+1 day'));
          //       $prev_date =  date('Y-m-d', strtotime($to.'-1 day'));
          //       //echo $prev_date;
          //       $melt_array->whereBetween('TIME_M',array($prev_date.' 00:00:00',$next_date.' 23:59:59'));

          //     }
          //     elseif($f_to == "")
          //     {
          //       $spectro_datas->where('test_ts', 'like', $f_from.'%');
          //       $next_date =  date('Y-m-d', strtotime($from.'+1 day'));
          //       $prev_date =  date('Y-m-d', strtotime($from.'-1 day'));
          //       //echo $prev_date;
          //       $melt_array->whereBetween('TIME_M',array($prev_date.' 00:00:00',$next_date.' 23:59:59'));
          //     }
          //     elseif($f_from != "" && $f_to != "")
          //     {

          //       if($f_from < $f_to)
          //       {
          //         $next_date =  date('Y-m-d', strtotime($to.'+1 day'));
          //         $prev_date =  date('Y-m-d', strtotime($from.'-1 day'));
          //         //echo $prev_date;
          //         $melt_array->whereBetween('TIME_M',array($prev_date.' 00:00:00',$next_date.' 23:59:59'));
          //         $spectro_datas->whereBetween('test_ts',array($f_from.' 00.00',$f_to.' 23.59'));

          //       }
          //       else
          //       {
          //         echo "<script>alert(' From Date To Date કરતાં ઓછી હોવી જોઈએ');
          //               window.location.replace('/Spectro/list');
          //         </script>";

          //       }
          //     }
          //   }

          //     $spectro_datas = $spectro_datas->get();
          //     $melt_array=$melt_array->get();
          // //  print_r($melt_array);
          //       return view('spectro.list',compact('sub_type','spectro_datas','from','to','melt_array','access_pages'));

          // }

          if ($main == 'Display') 
          {
            $to = $request->to;
            $from = $request->from;
        
            // Convert dates to 'Y-m-d' format
            $f_to = $to != "" ? date('Y-m-d', strtotime(str_replace('/', '-', $to))) : "";
            $f_from = $from != "" ? date('Y-m-d', strtotime(str_replace('/', '-', $from))) : "";
        
            $spectro_datas = DB::table('spectro_report');
            $melt_array = DB::table('melting');
        
            if ($f_from || $f_to) 
            {
                if ($f_from == "") 
                {
                    // Only 'To' date is provided
                    $spectro_datas->whereDate('created_at', '=', $f_to);
                    $melt_array->whereDate('TIME_M', '=', $f_to);
                } 
                elseif ($f_to == "")
                {
                    // Only 'From' date is provided
                    $spectro_datas->whereDate('created_at', '=', $f_from);
                    $melt_array->whereDate('TIME_M', '=', $f_from);
                } 
                elseif ($f_from != "" && $f_to != "") 
                {
                    // Both 'From' and 'To' dates are provided
                    if ($f_from <= $f_to) 
                    {
                        $spectro_datas->whereBetween('created_at', [$f_from, $f_to]);
                        $melt_array->whereBetween('TIME_M', [$f_from, $f_to]);
                    } 
                    else
                    {
                        echo "<script>alert('From Date should be earlier than To Date'); window.location.replace('/Spectro/list');</script>";
                        return;
                    }
                }
            }
        
            $spectro_datas = $spectro_datas->get();
            $melt_array = $melt_array->get();
        
            return view('spectro.list', compact('sub_type', 'spectro_datas', 'from', 'to', 'melt_array', 'access_pages'));
          }
        

        }//end else

     } //end spectro_record function
     //====================================================================================================================
     public function get_sample_no(request $request)
     {

      $batch_no = $request->q;

      // Array of letters for sample numbering
      $letter_array = range('A', 'Z');
  
      // Fetch the latest spectro report entry for the given batch number
      $max_testing_data = DB::table('spectro_report')
                              ->where('batch_no', $batch_no)
                              ->orderBy('Spectro_id', 'desc')
                              ->first(); // Using first() to get a single record instead of get() with take(1)
  
      // Initialize the next sample variable
      $next_sample = '';
      $next_sample_index = 0;
  
      // If there is existing testing data, determine the next sample letter
      if ($max_testing_data) {
          $max_sample_letter = $max_testing_data->sample_no;
          $current_index = array_search($max_sample_letter, $letter_array);
          
          // Ensure we do not exceed the array bounds
          if ($current_index !== false && $current_index < count($letter_array) - 1) {
              $next_sample_index = $current_index + 1;
              $next_sample = $letter_array[$next_sample_index];
          } else {
              // Handle the case where the current letter is the last in the array
              $next_sample_index = 0; // reset to the first letter
              $next_sample = $letter_array[$next_sample_index];
          }
      } else {
          // If no existing data, start with the first letter
          $next_sample_index = 0;
          $next_sample = $letter_array[$next_sample_index];
      }
  
      // Create the array of letters up to the next sample letter
      $output_array = array_slice($letter_array, 0, $next_sample_index + 1);
  
      // Set the content type to JSON
      //header('Content-Type: application/json');
  
      // Echo the JSON-encoded array
      echo json_encode($output_array);

     }


     //=====================================================================================================================
     public function get_composition_data(request $request)
     {
        $composition = $request->q;

        if($composition !='')
          {
            $composition_master_data = DB::table('compositions')      
            ->where('compo_name', $composition)
            ->get(); 

            echo '<br><br><table border="1" cellpadding="7"   style="width:50%" align="center" cellspacing="0" cellpadding="3">';

            echo '<tr>';           
            echo '<td style="border-right:1px solid black;border-bottom:1px solid black;width:10%">Composition</td>';                
            echo '</tr>';
    
            echo '<tr>';        
            echo '<td style="border-right:1px solid black;border-bottom:1px solid black;width:10%">'.$composition.'</td>';         
            echo '</tr>';
    
            echo '</table><br>';

            echo '<p style="font-weight:bold">Composition Data</p><table border="1" cellpadding="3" class="table table-bordered table-condensed" style="text-align:center" >';

            echo '<tr>';               
            echo '<th colspan="2">Zn</th>'; 
            echo '<th colspan="2">Pb</th>'; 
            echo '<th colspan="2">Sn</th>';      
            echo '<th colspan="2">P</th>';  
            echo '<th colspan="2">Fe</th>'; 
            echo '<th colspan="2">Ni</th>';  
            echo '<th colspan="2">Bi</th>';                 
            echo '<th colspan="2">Al</th>';   
            echo '<th colspan="2">S</th>'; 
            echo '<th colspan="2">Cu</th>';   
            echo '<th colspan="2">Ars</th>';         
            echo '<th colspan="2">Mn</th>';                                            
            echo '</tr>';

            echo '<tr>';      

            echo '<td>'.$composition_master_data[0]->znmin.'</td>'; 
            echo '<td>'.$composition_master_data[0]->znmax.'</td>';   
            echo '<td>'.$composition_master_data[0]->pbmin.'</td>';      
            echo '<td>'.$composition_master_data[0]->pbmax.'</td>';  
            echo '<td>'.$composition_master_data[0]->snmin.'</td>';      
            echo '<td>'.$composition_master_data[0]->snmax.'</td>';    
            echo '<td>'.$composition_master_data[0]->pmin.'</td>';      
            echo '<td>'.$composition_master_data[0]->pmax.'</td>';      
            echo '<td>'.$composition_master_data[0]->femin.'</td>';      
            echo '<td>'.$composition_master_data[0]->femax.'</td>';    
            echo '<td>'.$composition_master_data[0]->nimin.'</td>';      
            echo '<td>'.$composition_master_data[0]->nimax.'</td>';    
            echo '<td>'.$composition_master_data[0]->bimin.'</td>';      
            echo '<td>'.$composition_master_data[0]->bimax.'</td>';  
           
            echo '<td>'.$composition_master_data[0]->almin.'</td>';      
            echo '<td>'.$composition_master_data[0]->almax.'</td>';
            echo '<td>'.$composition_master_data[0]->smin.'</td>';      
            echo '<td>'.$composition_master_data[0]->smax.'</td>';
            echo '<td>'.$composition_master_data[0]->cumin.'</td>';      
            echo '<td>'.$composition_master_data[0]->cumax.'</td>';
            echo '<td>'.$composition_master_data[0]->Arsmin.'</td>';      
            echo '<td>'.$composition_master_data[0]->Arsmax.'</td>';
            echo '<td>'.$composition_master_data[0]->mnmin.'</td>';      
            echo '<td>'.$composition_master_data[0]->mnmax.'</td>';
                                                        
            echo '</tr>';
            echo '</table>';

        

          }

     }
     //=========================================================================================
     //28-06-2023 :  anjali Omkar : SMI-190 : Fetch composition on selection of batch no 
     public function get_composition(request $request)
     {
      $batch_no = $request->q;

      if($batch_no !='')
        {
            $selected_batch_marking_data = DB::table('melting_batch_wt')  
                           ->where( 'batch_no', $batch_no)
                           ->get();
          $composition_master_data = DB::table('compositions')      
          ->where('compo_name', $selected_batch_marking_data[0]->compo)
          ->get(); 
      
      
          
          

           //Display coil data first
           echo '<br><br><table border="1" cellpadding="7"   style="width:50%" align="center" cellspacing="0" cellpadding="3">';

           echo '<tr>';
           echo '<td style="border-right:1px solid black;border-bottom:1px solid black;width:10%">Batch No</td>';
           echo '<td style="border-right:1px solid black;border-bottom:1px solid black;width:10%">Composition</td>';                
           echo '</tr>';
   
           echo '<tr>';
           echo '<td style="border-right:1px solid black;border-bottom:1px solid black;width:10%">'.$batch_no.'</td>';
           echo '<td style="border-right:1px solid black;border-bottom:1px solid black;width:10%">'.$selected_batch_marking_data[0]->compo.'</td>';         
           echo '</tr>';
   
           echo '</table><br>';

           echo '<p style="font-weight:bold">Composition Data</p><table border="1" cellpadding="3" class="table table-bordered table-condensed" style="text-align:center" >';

                echo '<tr>';               
                echo '<th colspan="2">Zn</th>'; 
                echo '<th colspan="2">Pb</th>'; 
                echo '<th colspan="2">Sn</th>';      
                echo '<th colspan="2">P</th>';  
                echo '<th colspan="2">Fe</th>'; 
                echo '<th colspan="2">Ni</th>';  
                echo '<th colspan="2">Bi</th>';                 
                echo '<th colspan="2">Al</th>';   
                echo '<th colspan="2">S</th>'; 
                echo '<th colspan="2">Cu</th>';   
                echo '<th colspan="2">Ars</th>';         
                echo '<th colspan="2">Mn</th>';                                            
                echo '</tr>';

                echo '<tr>';      

                echo '<td>'.$composition_master_data[0]->znmin.'</td>'; 
                echo '<td>'.$composition_master_data[0]->znmax.'</td>';   
                echo '<td>'.$composition_master_data[0]->pbmin.'</td>';      
                echo '<td>'.$composition_master_data[0]->pbmax.'</td>';  
                echo '<td>'.$composition_master_data[0]->snmin.'</td>';      
                echo '<td>'.$composition_master_data[0]->snmax.'</td>';    
                echo '<td>'.$composition_master_data[0]->pmin.'</td>';      
                echo '<td>'.$composition_master_data[0]->pmax.'</td>';      
                echo '<td>'.$composition_master_data[0]->femin.'</td>';      
                echo '<td>'.$composition_master_data[0]->femax.'</td>';    
                echo '<td>'.$composition_master_data[0]->nimin.'</td>';      
                echo '<td>'.$composition_master_data[0]->nimax.'</td>';    
                echo '<td>'.$composition_master_data[0]->bimin.'</td>';      
                echo '<td>'.$composition_master_data[0]->bimax.'</td>';  
               
                echo '<td>'.$composition_master_data[0]->almin.'</td>';      
                echo '<td>'.$composition_master_data[0]->almax.'</td>';
                echo '<td>'.$composition_master_data[0]->smin.'</td>';      
                echo '<td>'.$composition_master_data[0]->smax.'</td>';
                echo '<td>'.$composition_master_data[0]->cumin.'</td>';      
                echo '<td>'.$composition_master_data[0]->cumax.'</td>';
                echo '<td>'.$composition_master_data[0]->Arsmin.'</td>';      
                echo '<td>'.$composition_master_data[0]->Arsmax.'</td>';
                echo '<td>'.$composition_master_data[0]->mnmin.'</td>';      
                echo '<td>'.$composition_master_data[0]->mnmax.'</td>';
                                                            
                echo '</tr>';
                echo '</table>';

                $spectro_testing_data = DB::table('spectro_report')
                ->where('batch_no', $batch_no)      
                ->orderby('spectro_id', 'desc')            
                ->get();

                if(count($spectro_testing_data) > 0)
                {
                  echo '<p style="font-weight:bold">Sample Data</p><div style="max-height:150px;overflow-y:scroll;overflow-x:scroll;padding:0px;margin:0px" class="table-responsive"><table cellpadding="3" class="table table-bordered table-condensed" style="border-bottom:1px solid #ccc;" >';

                  echo '<tr>';
                  echo '<th  style="width:5%;border-left:1px solid #ccc;">Batch No</th>'; 
                  echo '<th  style="width:5%;;">Sample No</th>'; 
                  echo '<th  style="width:5%">Zn</th>'; 
                  echo '<th  style="width:5%">Pb</th>';   
                  echo '<th  style="width:5%">Sn</th>';      
                  echo '<th  style="width:5%">P</th>';    
                  echo '<th  style="width:5%">Fe</th>';     
                  echo '<th  style="width:5%">Ni</th>';          
                  echo '<th  style="width:5%">Bi</th>'; 
              
                  echo '<th  style="width:5%">Al</th>';   
                  echo '<th  style="width:5%">S</th>'; 
                  echo '<th  style="width:5%">Cu</th>'; 
                  echo '<th  style="width:5%">Ars</th>'; 
                  echo '<th  style="width:5%">Mn</th>'; 
                  echo '<th  style="width:7%">created_at</th>'; 
                  echo '<th  style="width:5%">status</th>';  
                  echo '<th  style="width:5%;border-right:1px solid #ccc;"></th>';                                           
                  echo '</tr>';

                  foreach($spectro_testing_data as $skey => $svalue)
                    {
                      echo '<tr>';
                      echo '<td  style="width:5%;border-left:1px solid #ccc;">'.$batch_no.'</td>'; 
                      echo '<td  style="width:5%;;">'.$spectro_testing_data[$skey]->sample_no.'</td>'; 
                      echo '<td  style="width:5%">'.$spectro_testing_data[$skey]->zn.'</td>'; 
                      echo '<td  style="width:5%">'.$spectro_testing_data[$skey]->pb.'</td>';   
                      echo '<td  style="width:5%">'.$spectro_testing_data[$skey]->sn.'</td>';      
                      echo '<td  style="width:5%">'.$spectro_testing_data[$skey]->p.'</td>';    
                      echo '<td  style="width:5%">'.$spectro_testing_data[$skey]->fe.'</td>';     
                      echo '<td  style="width:5%">'.$spectro_testing_data[$skey]->ni.'</td>';          
                      echo '<td  style="width:5%">'.$spectro_testing_data[$skey]->bi.'</td>'; 
                      
                      echo '<td  style="width:5%">'.$spectro_testing_data[$skey]->al.'</td>';   
                      echo '<td  style="width:5%">'.$spectro_testing_data[$skey]->s.'</td>'; 
                      echo '<td  style="width:5%">'.$spectro_testing_data[$skey]->cu.'</td>'; 
                      echo '<td  style="width:5%">'.$spectro_testing_data[$skey]->ars.'</td>'; 
                      echo '<td  style="width:5%">'.$spectro_testing_data[$skey]->mn.'</td>'; 
                      echo '<td  style="width:7%">'.$spectro_testing_data[$skey]->created_at.'</td>'; 
                      echo '<td  style="width:5%">'.$spectro_testing_data[$skey]->status.'</td>';  
                      echo '<td  style="width:5%;border-right:1px solid #ccc;">';
                      if($spectro_testing_data[$skey]->status == 'OK')
                                        {
                                            ?>
                                            <input type="checkbox" class="checkrecord" name="tc_chk[]"  class="check" value="<?php echo $spectro_testing_data[$skey]->Spectro_id;?>"  <?php if($spectro_testing_data[$skey]->link_to_tc == 1)  { ?>checked<?php } ?>  onclick='check_onlyOne_tbchk(this);';  >
                                            <?php
                                                     // if($coil_spectro_testing_data[0]->link_to_tc == 1) { checked<?php } 
                                        }
                      echo '</td>';                                           
                      echo '</tr>';
                    }

                    echo '</table></div>';

                    echo '<div style="clear:both;margin-top:0px;padding:0px"><input type="submit" name="submit" id="link_to_tc" value="Link To TC" class="btn btn-primary" onclick="return validate_checkbox();"><br><br>';
                }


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
                          ->take(20)
                          ->get();

                          $composition = DB::table('compositions')
                          ->orderBy('id','asc')
                          ->get();                   

      //print_r($Crucible_id);
        if($request->isMethod('get'))
        {
        return view('spectro.index',compact('composition' ,'batch_nos_data','PDFContent','pending_mso' ,'sub_type','composition','Crucible_id','batch_id','access_pages'));
        }
        else
        {
          $posted_data = 1;

          if($request->submit == 'Upload')
          {
            
            //dd($request->all());
            $batch_type   = $request->batch_type;  
            $entry_type   = $request->entry_type;

           
            if($batch_type == 'new_batch')
            {
                 $compo = $request->compo;
                 $po_no = $request->po_no;

                 // insert new batch with status completted in melting_batch_wt table and get its 
                 $crucible_no = 1; //commented by Anjali Omkar : 19/08/2022 : SMI -160 : remove crucible number
                 $melting_status = "completed";

                 $melting_batch = DB::table('melting_batch_wt')
                 ->orderBy('melting_ba_wid','desc')
                 ->first();
                  
                  if($melting_batch == '')                 
                  {
                    $batch = 1;
                  }
                  else
                  {
                    $batch = $melting_batch->batch_no + 1;
                    $row_id = $melting_batch->melting_ba_wid;
                  }

                  $c1 = $c2 = $c3 = $c4 = $z1 = $z2 = $z3 = $z4 = -1;
                  $totalmela = -1;
                  $new_copper_percentage = -1;
                  $posted_copper_poid = $po_no;
                  $posted_zinc_poid = $po_no;


                 DB::insert('insert into melting_batch_wt (crucible_no, batch_no,
                                                                compo, total_kg, Cu_we1,
                                                                Cu_we2, Cu_we3, Cu_we4,
                                                                Zn_we1, Zn_we2, Zn_we3, Zn_we4,
                                                                status , Initial_melting_batch_wt , copper_percentage,copper_purchase_inv_id ,zinc_purchase_inv_id,note)
                                                            values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                                                            [$crucible_no,$batch,$compo,$totalmela,
                                                            $c1,$c2,$c3,$c4,
                                                            $z1,$z2,$z3,$z4,
                                                            $melting_status ,$totalmela , $new_copper_percentage , $posted_copper_poid , $posted_zinc_poid , 'for spectro entry']);

                $m_id = DB::getPdo()->lastInsertId(); 

                $batch_no_data = DB::table('melting_batch_wt')
                                  ->where('melting_ba_wid' , $m_id)
                                  ->get();

                $batch_no = $batch_no_data[0]->batch_no;     
                
                //03-08-2024: Anjali Omkar: smi-229:insert new stopped status casting batch to keep same melting batch no and casting id
                // code starts here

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

                      $crucible_no = '1';
                      $galai_no = $batch_no;
                      $start_time = 0;
                      $gas_read_start = 0;
                      $compo = $compo;
                      $machine_start = 0;
                      $machine_gas_start = 0;
                      $machine_stop = 0;
                      $machine_gas_stop = '0';

                      $rod1 = 1;
                      $dia1 = 1;
                      $new1 = 1;
                      $rod2 = 1;
                      $dia2 = 1;
                      $new2 = 1;
                      $rod3 = 1;
                      $dia3 = 1;
                      $new3 = 1;
                      $rod4 = 1;
                      $dia4 = 1;
                      $new4 = 1;
                      $rod5 = 1;
                      $dia5 = 1;
                      $new5 = 1;
                      $rod6 = 1;
                      $dia6 = 1;
                      $new6 = 1;
                      $rod7 = 1;
                      $dia7 = 1;
                      $new7 = 1;
                      $rod8 = 1;
                      $dia8 = 1;
                      $new8 = 1;

                      $pulley = '0';
                      $density = '0';
                      $status_casting = 'completed';
                      $ServoID = '-1';

                      $coiler_no1 = 1;
                      $coiler_no2 = 1;
                      $coiler_no3 = 1;
                      $coiler_no4 = 1;
                      $coiler_no5 = 1;
                      $coiler_no6 = 1;
                      $coiler_no7 = 1;
                      $coiler_no8 = 1;


                        DB::insert('insert into melting (Crucible_No,Batch_No,
                                                                               Melting_Start_time,Gas_reading_Melting_Start_time,
                                                                               Grade,M_C_Start_time,Gas_Reading_On_M_C_Start_time,
                                                                               M_C_Stop_time,Gas_Reading_On_M_C_STOP_time,
                                                                               die_Size_1,D_C_No_1,New_Die_added_1,die_Size_2,D_C_No_2,
                                                                               New_Die_added_2,die_Size_3,D_C_No_3,New_Die_added_3,die_Size_4,
                                                                               D_C_No_4,New_Die_added_4,die_Size_5,D_C_No_5,New_Die_added_5,
                                                                               die_Size_6,D_C_No_6,New_Die_added_6,die_Size_7,D_C_No_7,New_Die_added_7,
                                                                                 die_Size_8,D_C_No_8,New_Die_added_8,Pulley_dia,Density,status , servo_program , water_line_no_1 , water_line_no_2 , water_line_no_3 , water_line_no_4, water_line_no_5 , water_line_no_6, water_line_no_7 , water_line_no_8 , coiler_no1 ,coiler_no2 , coiler_no3 , coiler_no4 , coiler_no5 , coiler_no6 , coiler_no7 , coiler_no8, note)
                                                 values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                                                                           [$crucible_no,$galai_no,$start_time,$gas_read_start,
                                                                           $compo,$machine_start,$machine_gas_start,$machine_stop,
                                                                           $machine_gas_stop, $rod1,$dia1,$new1,
                                                                           $rod2,$dia2,$new2,$rod3,$dia3,$new3,
                                                                           $rod4,$dia4,$new4,$rod5,$dia5,$new5,
                                                                           $rod6,$dia6,$new6,$rod7,$dia7,$new7,
                                                                           $rod8,$dia8,$new8,$pulley,$density,$status_casting,$ServoID , $water_line_no_1 ,$water_line_no_2, $water_line_no_3 ,$water_line_no_4, $water_line_no_5 ,$water_line_no_6, $water_line_no_7 ,$water_line_no_8 , $coiler_no1 , $coiler_no2 , $coiler_no3 , $coiler_no4 , $coiler_no5 , $coiler_no6 , $coiler_no7 , $coiler_no8 , 'for spectro entery']);


                
                
                //code ends here

            } 
            else
            {
              $batch_no     = $request->batch_no;
            }  

           

            $posted_array = $request->all();

                  $filedata = $posted_array['file']; 
      
                  $name      = $filedata->getClientOriginalName();  
                  $extension = $filedata->getClientOriginalExtension();
                  
                  $public_path = public_path(); //public path
      
                  $xfiles = glob($public_path.'/Upload/upload_xls/'); // get all file names
                  foreach($xfiles as $xfile){ // iterate files
                  if(is_file($xfile)) {
                      unlink($xfile); // delete file
                  }
                  } // del old files
  
                  $filedata->move($public_path.'/Upload/upload_xls', $name);
      
                  $current_date = date('dmY_his');
      
                  $old_file_name = $public_path.'/Upload/upload_xls'.'/'.$name;                                       
                  
      
                  $new_file_name = $public_path.'/Upload/upload_xls/X_temp.'.$extension; // create temp fie
      
                  rename($old_file_name , $new_file_name) ;   
                  
                  $inputFileName = $new_file_name;
  
                  try
                    {
                      $inputFileType = PHPExcel_IOFactory::identify($inputFileName);
                      $objReader = PHPExcel_IOFactory::createReader($inputFileType);
                      $objReader->setReadDataOnly(true);
                      $objPHPExcel = $objReader->load($inputFileName);
                      $objWorksheet = $objPHPExcel->getActiveSheet();
                    }
                catch(Exception $e)
                    {
                      die('Error loading file "'.pathinfo($inputFileName,PATHINFO_BASENAME).'": '.$e->getMessage());
                    }
  
  
                  $allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null,true,true,true);
    
                  $arrayCount = count($allDataInSheet); // Here get total count of row in that Excel sheet


            if($entry_type == 'excel_smi')
            { // entry_type = excel_smi
              
              $elements_row_number = 0;

              $temp_table_elements_array = array("ZN" , "SN" , "PB" , "FE" , "NI" , "SI" , "MN" , "AL" ,  "Cr" , "Bi" , "AS" , "S" , "P" , "CU" );
    

              for($i=1;$i<=$arrayCount;$i++)
                      {
                        if(strtoupper($allDataInSheet[$i]["A"]) == 'ELEMENTS') 
                          // if(strtoupper($allDataInSheet[$i]["B"]) == 'SI')
                              {
                                  //echo $allDataInSheet[$i]["A"]; echo '<br>';
                                  $elements_row_number = $i;
                              }
                      }

                      $elements_row_number;

                      $data_row_number = $elements_row_number + 1; echo '<br>';

                      $MeanRowNumber = 0;

                      for ($row = 1; $row <= $arrayCount; $row++) {
                        foreach ($allDataInSheet[$row] as $col => $cellValue) {
                            if (strtoupper($cellValue) == 'MEAN') {
                                $MeanRowNumber = $row;
                                $MeanColumnNumber = $col;
                                break; // Exit both loops once 'Mean' is found
                            }
                        }
                    }         

                    //echo $data_row_number ; echo '<br>' ; echo $MeanRowNumber; echo '<br>';

                    if( $MeanRowNumber > 0 && $elements_row_number > 0)
                    {
                        $data_found = 1;
                        $lastElementRowNumber = 0;
                        
                        for ($row = $data_row_number ; $row <= $arrayCount; $row++) 
                          {
                            if (!empty($allDataInSheet[$row]["A"])) 
                              {
                                $lastElementRowNumber = $row;
                              }
                          }

                          $final_array = array(); 
                        for ($row = $data_row_number ; $row <= $lastElementRowNumber; $row++)   
                            {
                                $curr_element_name = $allDataInSheet[$row]["A"]; 
                                $curr_reported_val = $allDataInSheet[$row][$MeanColumnNumber];
                                $final_array[$curr_element_name] = $curr_reported_val;
                            } 


                            //sample no code start 

                            $letter_array = array('A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z');                   
  

                            $spectro_testing_data = DB::table('spectro_report')
                                                              ->where('batch_no', $batch_no)      
                                                              ->orderby('Spectro_id', 'desc')            
                                                              ->get();
                                  $max_testing_data =  DB::table('spectro_report')
                                                              ->where('batch_no', $batch_no)     
                                                              ->orderby('Spectro_id', 'desc')  
                                                              ->take(1)            
                                                              ->get();    
                                                              
                                                              $counter = 0;
                                                              $next_sample = '';
                                                                              // Select previous spectro testing data of  coil
                                  if(count($max_testing_data) > 0)
                                      {
                                        $max_sample_letter = $max_testing_data[0]->sample_no;
                                        for($i = 0 ; $i < count($letter_array) ; $i++)
                                            {
                                              if($max_sample_letter == $letter_array[$i])
                                                  {
                                                    $counter = $i;
                                                    break;
                                                  }
                          
                                            }
                                                                          
                                        $next_sample = $letter_array[$counter+1];   
                          
                                      }
                                  else{
                                      // if spectro testing is not done then take sample no A 
                                      
                                      
                                              $next_sample = $letter_array[0]; 
                                        
                                
                                      }       
  
                                      //echo $next_sample; exit;
                                    
                                      return view('spectro.index' , compact('entry_type' , 'composition' , 'batch_type','counter' ,'data_found','batch_no' ,'posted_data' ,'pending_mso' , 'PDFContent','sub_type','composition','Crucible_id','batch_id','access_pages' ,'batch_nos_data', 'final_array' , 'next_sample' , 'letter_array' , 'spectro_testing_data',  'max_testing_data'));  
  
  
                            

                            //sample no code end
                    
                    
                    }
                    else
                    {
                      $data_found = 0;
                      return view('spectro.index' , compact('entry_type' ,'composition' , 'batch_type','data_found', 'batch_no' ,'posted_data' ,'pending_mso' , 'batch_nos_data','PDFContent','sub_type','composition','Crucible_id','batch_id','access_pages'));  
                     
                    }
                    
                 // print_r($final_array);
                  
                       


                 //  exit;


            }  // entry_type = excel_smi ends here          
            else 
            { 
              
                  //unitech entry starts here                 
    
                  $elements_row_number = 0;
    
                  $temp_table_elements_array = array("C" , "NB" , "TI" , "V" , "W" , "T", "SN" , "PB" , "ZN" , "NI" , "FE" , "P" , "AL" , "MN" , "BI" , "SI" , "ARS" , "S" , "CU" );
    
                  for($i=1;$i<=$arrayCount;$i++)
                      {
                        if(in_array(strtoupper($allDataInSheet[$i]["B"]), $temp_table_elements_array))  
                          // if(strtoupper($allDataInSheet[$i]["B"]) == 'SI')
                              {
                                  $elements_row_number = $i;
                              }
                      }
             
  
                      $reported_row_number = 0;
        
                          for($i=1;$i<=$arrayCount;$i++)
                              {
                                if($allDataInSheet[$i]["A"] == 'Rep')
                                      {
                                          $reported_row_number = $i;
                                      }
                              }
  
                       
      
                      $data_found = 0;
                      if($elements_row_number <=0 || $reported_row_number <=0)    
                          {
                            return view('spectro.index' , compact('entry_type' , 'composition' , 'batch_type','data_found', 'batch_no' ,'posted_data' ,'pending_mso' , 'batch_nos_data','PDFContent','sub_type','composition','Crucible_id','batch_id','access_pages'));  
                          }   
                      else
                          { //main else starts here
                          
                                $data_found = 1;
                                $final_array = array();     
      
      
                                // Find the max column number in the 5th row with data
                                $rowNumber = 5;
                                $maxColumn = -1; $cellName = '';
      
                                if (isset($allDataInSheet[$rowNumber])) {
                                    $row = $allDataInSheet[$rowNumber];
                                    foreach ($row as $column => $value) {
                                        if (trim($value) !== '') {
                                          $maxColumn = \PHPExcel_Cell::columnIndexFromString($column) - 1; // Adjust for zero-based index
                                          $cellName = \PHPExcel_Cell::stringFromColumnIndex($maxColumn);
                                        }
                                    }
                                }
      
                              // echo $cellName; exit;
      
      
                              
      
                                $letter_Arr = array("B" ,"C" , "D" , "E", "F", "G", "H", "I" , "J" , "K" , "L", "M", "N", "O", "P", "Q", "R","S","T" ,"U" , "V" , "W", "X", "Y" , "Z", "AA" ,"AB" ,"AC" , "AD" , "AE", "AF", "AG", "AH", "AI" , "AJ" , "AK" , "AL", "AM", "AN", "AO", "AP", "AQ", "AR","AS","AT" ,"AU" , "AV" , "AW", "AX", "AY" , "AZ");
                                for($i=0 ; $i< count($letter_Arr) ; $i++)
                                {
                                    $curr_element_name = $allDataInSheet[$elements_row_number][$letter_Arr[$i]]; 
      
                                    if($allDataInSheet[$reported_row_number][$letter_Arr[$i]] !='')
                                    {
                                        $curr_reported_val = $allDataInSheet[$reported_row_number][$letter_Arr[$i]];
                                        $final_array[$curr_element_name] = $curr_reported_val;
                                    }
      
                                }
  
                            //exit;
                                  //aa
                                  //===========================file reading ends here========================================================================
                                  $letter_array = array('A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z');                   
  
                                  $spectro_testing_data = DB::table('spectro_report')
                                                              ->where('batch_no', $batch_no)      
                                                              ->orderby('Spectro_id', 'desc')            
                                                              ->get();
                                  $max_testing_data =  DB::table('spectro_report')
                                                              ->where('batch_no', $batch_no)     
                                                              ->orderby('Spectro_id', 'desc')  
                                                              ->take(1)            
                                                              ->get();    
                                                              
                                                              $counter = 0;
                                                              $next_sample = '';
                                                                              // Select previous spectro testing data of  coil
                                  if(count($max_testing_data) > 0)
                                      {
                                        $max_sample_letter = $max_testing_data[0]->sample_no;
                                        for($i = 0 ; $i < count($letter_array) ; $i++)
                                            {
                                              if($max_sample_letter == $letter_array[$i])
                                                  {
                                                    $counter = $i;
                                                    break;
                                                  }
                          
                                            }
                                                                          
                                        $next_sample = $letter_array[$counter+1];   
                          
                                      }
                                  else{
                                      // if spectro testing is not done then take sample no A 
                                      
                                      
                                              $next_sample = $letter_array[0]; 
                                        
                                
                                      }       
  
                                      //echo $next_sample; exit;
                                    
                                      return view('spectro.index' , compact('entry_type' ,'composition' , 'batch_type','counter' ,'data_found','batch_no' ,'posted_data' ,'pending_mso' , 'PDFContent','sub_type','composition','Crucible_id','batch_id','access_pages' ,'batch_nos_data', 'final_array' , 'next_sample' , 'letter_array' , 'spectro_testing_data',  'max_testing_data'));  
  
  
                        
  
                  }  //main else ends here      

            } //unitech entry stops here


           
            
            
          } // Upload button code ends here  

          
          //=========================================================================================================================
          if($request->submit == 'Link To TC')
            {
               // dd($request);
                foreach($request->tc_chk as $tkey => $tvalue)
                {

                    $set_val = 1;
                    $reset_val = 0;

                    $temp_spectro_data = DB::table('spectro_report')
                                        ->where('Spectro_id',  $tvalue) 
                                        ->get();

                  // echo $tvalue; echo '<br><br>';
                    $temp_batch_no     =  $temp_spectro_data[0]->batch_no; 
                    
                    
                    DB::table('spectro_report')
                    ->where('batch_no',  $temp_batch_no)                                     
                    ->update(['link_to_tc' => $reset_val ]);
                    
                    DB::table('spectro_report')
                    ->where('Spectro_id',  $tvalue) 
                    ->update(['link_to_tc' => $set_val ]);

                }         
                
                return \App::make('redirect')->back();  
            }

          //===========================================================================================================================  
          if($request->submit == 'Save Manual Entry')
          {
               // dd($request);

                $batch_type    = $request->batch_type;               
                $new_sample_no = $request->manual_entry_sampleno;
                $elements      = $request->elements;
                //starts here
                if($batch_type == 'new_batch')
                {
                     $compo = $request->compo;
                     $po_no = $request->po_no;
    
                     // insert new batch with status completted in melting_batch_wt table and get its 
                     $crucible_no = 1; //commented by Anjali Omkar : 19/08/2022 : SMI -160 : remove crucible number
                     $melting_status = "completed";
    
                     $melting_batch = DB::table('melting_batch_wt')
                     ->orderBy('melting_ba_wid','desc')
                     ->first();
                      
                      if($melting_batch == '')
                      // if(count($melting_batch) == 0)
                      {
                        $batch = 1;
                      }
                      else {
                        $batch = $melting_batch->batch_no + 1;
                        $row_id = $melting_batch->melting_ba_wid;
                      }
    
                      $c1 = $c2 = $c3 = $c4 = $z1 = $z2 = $z3 = $z4 = -1;
                      $totalmela = -1;
                      $new_copper_percentage = -1;
                      $posted_copper_poid = $po_no;
                      $posted_zinc_poid = $po_no;
    
    
                     DB::insert('insert into melting_batch_wt (crucible_no, batch_no,
                                                                    compo, total_kg, Cu_we1,
                                                                    Cu_we2, Cu_we3, Cu_we4,
                                                                    Zn_we1, Zn_we2, Zn_we3, Zn_we4,
                                                                    status , Initial_melting_batch_wt , copper_percentage,copper_purchase_inv_id ,zinc_purchase_inv_id)
                                                                values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                                                                [$crucible_no,$batch,$compo,$totalmela,
                                                                $c1,$c2,$c3,$c4,
                                                                $z1,$z2,$z3,$z4,
                                                                $melting_status ,$totalmela , $new_copper_percentage , $posted_copper_poid , $posted_zinc_poid]);
    
                    $m_id = DB::getPdo()->lastInsertId(); 
    
                    $batch_no_data = DB::table('melting_batch_wt')
                                      ->where('melting_ba_wid' , $m_id)
                                      ->get();
    
                    $batch_no = $batch_no_data[0]->batch_no;   
                    
                    ///========================= insert in casting table starts here =========================================                 
                    
                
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

                      $crucible_no = '1';
                      $galai_no = $batch_no;
                      $start_time = 0;
                      $gas_read_start = 0;
                      $compo = $compo;
                      $machine_start = 0;
                      $machine_gas_start = 0;
                      $machine_stop = 0;
                      $machine_gas_stop = '0';

                      $rod1 = 1;
                      $dia1 = 1;
                      $new1 = 1;
                      $rod2 = 1;
                      $dia2 = 1;
                      $new2 = 1;
                      $rod3 = 1;
                      $dia3 = 1;
                      $new3 = 1;
                      $rod4 = 1;
                      $dia4 = 1;
                      $new4 = 1;
                      $rod5 = 1;
                      $dia5 = 1;
                      $new5 = 1;
                      $rod6 = 1;
                      $dia6 = 1;
                      $new6 = 1;
                      $rod7 = 1;
                      $dia7 = 1;
                      $new7 = 1;
                      $rod8 = 1;
                      $dia8 = 1;
                      $new8 = 1;

                      $pulley = '0';
                      $density = '0';
                      $status_casting = 'completed';
                      $ServoID = '-1';

                      $coiler_no1 = 1;
                      $coiler_no2 = 1;
                      $coiler_no3 = 1;
                      $coiler_no4 = 1;
                      $coiler_no5 = 1;
                      $coiler_no6 = 1;
                      $coiler_no7 = 1;
                      $coiler_no8 = 1;


                        DB::insert('insert into melting (Crucible_No,Batch_No,
                                                                               Melting_Start_time,Gas_reading_Melting_Start_time,
                                                                               Grade,M_C_Start_time,Gas_Reading_On_M_C_Start_time,
                                                                               M_C_Stop_time,Gas_Reading_On_M_C_STOP_time,
                                                                               die_Size_1,D_C_No_1,New_Die_added_1,die_Size_2,D_C_No_2,
                                                                               New_Die_added_2,die_Size_3,D_C_No_3,New_Die_added_3,die_Size_4,
                                                                               D_C_No_4,New_Die_added_4,die_Size_5,D_C_No_5,New_Die_added_5,
                                                                               die_Size_6,D_C_No_6,New_Die_added_6,die_Size_7,D_C_No_7,New_Die_added_7,
                                                                                 die_Size_8,D_C_No_8,New_Die_added_8,Pulley_dia,Density,status , servo_program , water_line_no_1 , water_line_no_2 , water_line_no_3 , water_line_no_4, water_line_no_5 , water_line_no_6, water_line_no_7 , water_line_no_8 , coiler_no1 ,coiler_no2 , coiler_no3 , coiler_no4 , coiler_no5 , coiler_no6 , coiler_no7 , coiler_no8, note)
                                                 values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                                                                           [$crucible_no,$galai_no,$start_time,$gas_read_start,
                                                                           $compo,$machine_start,$machine_gas_start,$machine_stop,
                                                                           $machine_gas_stop, $rod1,$dia1,$new1,
                                                                           $rod2,$dia2,$new2,$rod3,$dia3,$new3,
                                                                           $rod4,$dia4,$new4,$rod5,$dia5,$new5,
                                                                           $rod6,$dia6,$new6,$rod7,$dia7,$new7,
                                                                           $rod8,$dia8,$new8,$pulley,$density,$status_casting,$ServoID , $water_line_no_1 ,$water_line_no_2, $water_line_no_3 ,$water_line_no_4, $water_line_no_5 ,$water_line_no_6, $water_line_no_7 ,$water_line_no_8 , $coiler_no1 , $coiler_no2 , $coiler_no3 , $coiler_no4 , $coiler_no5 , $coiler_no6 , $coiler_no7 , $coiler_no8 , 'for spectro entery']);



                    //==========================================insert in casting table ends here===============================
                } 
                else
                {
                  $batch_no     = $request->batch_no;
                }  

                //ends here

                $spectro_data = DB::table('spectro_report')      // check if record exists already
                ->where('batch_no' , $batch_no)
                ->where('sample_no', $new_sample_no)
                ->get();

                $batchno_data = DB::table('melting_batch_wt')      // check if record exists already
                ->where('batch_no' , $batch_no)                         
                ->get();

                $composition_master_data = DB::table('compositions')      
                                              ->where('compo_name', $batchno_data[0]->compo)
                                              ->get(); 

                //starts here2

                $sn_status = $pb_status = $zinc_status =   $ni_status   =  $fe_status =   $p_status = $al_status =  $mn_status =  $bi_status = $si_status = 1;
                                $Ars_status = $s_status = $cu_status =1;
                              
                                $statusval = 1;

                                foreach($elements as $key => $value)
                                {
                                
                                    $abs_test_val = abs((float)$value);   

                                    if($key == 'Sn')
                                    {    
                                        $snmin =  $composition_master_data[0]->snmin;
                                        $snmax =  $composition_master_data[0]->snmax;
                                        $sn_status = $this->calc_status($snmin , $snmax, $abs_test_val);
                                        $Sn_val = $abs_test_val ;  
                                    }

                                    if($key == 'Pb')
                                    {
                                        $pbmin =  $composition_master_data[0]->pbmin;
                                        $pbmax =  $composition_master_data[0]->pbmax; 
                                        $pb_status = $this->calc_status($pbmin , $pbmax, $abs_test_val);
                                        $Pb_val = $abs_test_val ;   
                                    }

                                    if($key == 'Zn')
                                    {
                                        $znmin   = $composition_master_data[0]->znmin; 
                                        $znmax   = $composition_master_data[0]->znmax ;
                                        $zinc_status = $this->calc_status($znmin , $znmax , $abs_test_val);   
                                        $Zn_val =  $abs_test_val ;                               
                                    }

                                    if($key == 'Ni')
                                    {
                                        $nimin =  $composition_master_data[0]->nimin;
                                        $nimax =  $composition_master_data[0]->nimax;
                                        $ni_status = $this->calc_status($nimin , $nimax, $abs_test_val);
                                        $Ni_val = $abs_test_val;
                                    }

                                    if($key == 'Fe')
                                    {
                                        $femin =  $composition_master_data[0]->femin;
                                        $femax =  $composition_master_data[0]->femax;
                                        $fe_status = $this->calc_status($femin , $femax, $abs_test_val);
                                        $Fe_val = $abs_test_val;
                                    }
                                   
                                    if($key == 'P')
                                    {
                                        $pmin =  $composition_master_data[0]->pmin;
                                        $pmax =  $composition_master_data[0]->pmax;
                                        $p_status = $this->calc_status($pmin , $pmax, $abs_test_val);
                                        $P_val = $abs_test_val ; 
                                    }

                                    if($key == 'Al')
                                    {
                                        $almin =  $composition_master_data[0]->almin;
                                        $almax =  $composition_master_data[0]->almax;
                                        $al_status = $this->calc_status($almin , $almax, $abs_test_val);
                                        $Al_val = $abs_test_val ; 
                                        
                                    }
                                    
                                    if($key == 'Mn')
                                    {
                                        $mnmin =  $composition_master_data[0]->mnmin;
                                        $mnmax =  $composition_master_data[0]->mnmax;
                                        $mn_status = $this->calc_status($mnmin , $mnmax, $abs_test_val);
                                        $Mn_val = $abs_test_val ; 
                                        
                                    }                                    
                                    
                                    if($key == 'Bi')
                                    {
                                        $bimin = $composition_master_data[0]->bimin;
                                        $bimax = $composition_master_data[0]->bimax;
                                        $bi_status = $this->calc_status($bimin , $bimax, $abs_test_val);      
                                        $Bi_val = $abs_test_val;                                      
                                    }
                                    
                                    if($key == 'Si')
                                    {
                                        $simin =  $composition_master_data[0]->simin;
                                        $simax = $composition_master_data[0]->simax;
                                        $si_status = $this->calc_status($simin , $simax, $abs_test_val);
                                        $Si_val = $abs_test_val;
                                    }  

                                    if($key == 'Ars' || $key == 'As')
                                    {
                                        $Arsmin =  $composition_master_data[0]->Arsmin;
                                        $Arsmax =  $composition_master_data[0]->Arsimax;
                                        $Ars_status = $this->calc_status($Arsmin , $Arsmax, $abs_test_val);
                                        $Ars_val = $abs_test_val;
                                    }  

                                    if($key == 'S')
                                        {
                                            $smin =  $composition_master_data[0]->smin;
                                            $smax =  $composition_master_data[0]->smax;
                                            $s_status = $this->calc_status($smin , $smax, $abs_test_val); 
                                            $S_val = $abs_test_val;
                                        }

                                    if($key == 'Cu')
                                        {
                                            $cumin = $composition_master_data[0]->cumin; //echo '<br>';
                                            $cumax =  $composition_master_data[0]->cumax; // echo '<br>';
                                            
                                            $cu_status = $this->calc_status($cumin , $cumax, $abs_test_val); 
                                            $Cu_val    = $abs_test_val;
                                        }       

                                }

                                $all_element_status =  $sn_status."|".$pb_status."|".$zinc_status."|".$ni_status."|".$fe_status."|".$p_status."|".$al_status."|".$mn_status."|".$bi_status."|".$si_status."|".$Ars_status."|".$s_status."|".$cu_status ;
                               
                                if($sn_status ==1 && $pb_status ==1 && $zinc_status ==1 &&   $ni_status ==1 &&  $fe_status ==1 &&  $p_status ==1 && $al_status ==1 &&  $mn_status == 1 &&  $bi_status ==1 &&  $si_status ==1 &&
                                $Ars_status ==1 && $s_status ==1 && $cu_status ==1 )
                                  {
                                    $status = 'OK';
                                  }
                                else
                                  {
                                    $status = 'NOT OK';
                                  }  

                                  if(count($spectro_data) <= 0)
                                  {
                                    DB::table('spectro_report')->insert([
                                      'batch_no' => $batch_no,
                                      'sample_no' =>$new_sample_no,   
                                       'compo' => $batchno_data[0]->compo,                                    
                                      'status' =>  $status ,
                                      'zn' => $Zn_val, 'pb' => $Pb_val , 'sn'=> $Sn_val , 'p' => $P_val,
                                      'mn'=> $Mn_val, 'fe' => $Fe_val , 'ni' => $Ni_val , 'si'=> $Si_val,
                                      'ars' => $Ars_val ,
                                      'bi'=> $Bi_val ,  'al' => $Al_val,
                                      's' => $S_val ,  'cu' => $Cu_val ,
                                      'all_element_status' => $all_element_status                                                       
                                    ]);
                                    
                                  }
                                  else
                                  {
                                    DB::table('spectro_report')
                                    ->where('batch_no', $batch_no)    
                                    ->where('sample_no' ,  $new_sample_no)      
                                    ->update([
                                                'status' =>  $status ,
                                                'zn' => $Zn_val, 'pb' => $Pb_val , 'sn'=> $Sn_val , 'p' => $P_val,
                                                'mn'=> $Mn_val, 'fe' => $Fe_val , 'ni' => $Ni_val , 'si'=> $Si_val,
                                                'ars' => $Ars_val ,
                                                'bi'=> $Bi_val ,  'al' => $Al_val,
                                                's' => $S_val ,  'cu' => $Cu_val ,
                                                'all_element_status' => $all_element_status  
                                         ]);

                                  } 
                
                


                //ends here2


                /*                 
                //  "batch_type" => "current_batch"
                // "post_status" => "-1"
                // "batch_no" => "113"
                // "po_no" => null
                // "compo" => null
                // "entry_type" => "manual"
                // "manual_entry_sampleno" => "B"
                // "elements" => array:13 [▼
                //   "SN" => "1"
                //   "PB" => "2"
                //   "ZN" => "3"
                //   "NI" => "4"
                //   "FE" => "5"
                //   "P" => "6"
                //   "AL" => "7"
                //   "MN" => "8"
                //   "BI" => "9"
                //   "SI" => "10"
                //   "AS" => "11"
                //   "S" => "12"
                //   "CU" => "13"
                // ]                

                 */


          }
          //==================================================================================================================
          if($request->submit == 'Save')
                         { //save starts here
                          //dd($request);
                          $batch_no      = $request->batch_no;
                          $new_sample_no = $request->new_sample_no;
                          $elements      = $request->elements;

                          $spectro_data = DB::table('spectro_report')      // check if record exists already
                          ->where('batch_no' , $batch_no)
                          ->where('sample_no', $new_sample_no)
                          ->get();

                          $batchno_data = DB::table('melting_batch_wt')      // check if record exists already
                          ->where('batch_no' , $batch_no)                         
                          ->get();

                          $composition_master_data = DB::table('compositions')      
                                                        ->where('compo_name', $batchno_data[0]->compo)
                                                        ->get(); 

                                                       
                              // foreach($elements as $key => $value)      
                              //   {
                              //     abs((float)$value).'_'.gettype($value); 
                              //   }                 
                                
                                $sn_status = $pb_status = $zinc_status =   $ni_status   =  $fe_status =   $p_status = $al_status =  $mn_status =  $bi_status = $si_status = 1;
                                $Ars_status = $s_status = $cu_status =1;
                              
                                $statusval = 1;

                                foreach($elements as $key => $value)
                                {
                                
                                    $abs_test_val = abs((float)$value);   

                                    if($key == 'Sn')
                                    {    
                                        $snmin =  $composition_master_data[0]->snmin;
                                        $snmax =  $composition_master_data[0]->snmax;
                                        $sn_status = $this->calc_status($snmin , $snmax, $abs_test_val);
                                        $Sn_val = $abs_test_val ;  
                                    }

                                    if($key == 'Pb')
                                    {
                                        $pbmin =  $composition_master_data[0]->pbmin;
                                        $pbmax =  $composition_master_data[0]->pbmax; 
                                        $pb_status = $this->calc_status($pbmin , $pbmax, $abs_test_val);
                                        $Pb_val = $abs_test_val ;   
                                    }

                                    if($key == 'Zn')
                                    {
                                        $znmin   = $composition_master_data[0]->znmin; 
                                        $znmax   = $composition_master_data[0]->znmax ;
                                        $zinc_status = $this->calc_status($znmin , $znmax , $abs_test_val);   
                                        $Zn_val =  $abs_test_val ;                               
                                    }

                                    if($key == 'Ni')
                                    {
                                        $nimin =  $composition_master_data[0]->nimin;
                                        $nimax =  $composition_master_data[0]->nimax;
                                        $ni_status = $this->calc_status($nimin , $nimax, $abs_test_val);
                                        $Ni_val = $abs_test_val;
                                    }

                                    if($key == 'Fe')
                                    {
                                        $femin =  $composition_master_data[0]->femin;
                                        $femax =  $composition_master_data[0]->femax;
                                        $fe_status = $this->calc_status($femin , $femax, $abs_test_val);
                                        $Fe_val = $abs_test_val;
                                    }
                                   
                                    if($key == 'P')
                                    {
                                        $pmin =  $composition_master_data[0]->pmin;
                                        $pmax =  $composition_master_data[0]->pmax;
                                        $p_status = $this->calc_status($pmin , $pmax, $abs_test_val);
                                        $P_val = $abs_test_val ; 
                                    }

                                    if($key == 'Al')
                                    {
                                        $almin =  $composition_master_data[0]->almin;
                                        $almax =  $composition_master_data[0]->almax;
                                        $al_status = $this->calc_status($almin , $almax, $abs_test_val);
                                        $Al_val = $abs_test_val ; 
                                        
                                    }
                                    
                                    if($key == 'Mn')
                                    {
                                        $mnmin =  $composition_master_data[0]->mnmin;
                                        $mnmax =  $composition_master_data[0]->mnmax;
                                        $mn_status = $this->calc_status($mnmin , $mnmax, $abs_test_val);
                                        $Mn_val = $abs_test_val ; 
                                        
                                    }                                    
                                    
                                    if($key == 'Bi')
                                    {
                                        $bimin = $composition_master_data[0]->bimin;
                                        $bimax = $composition_master_data[0]->bimax;
                                        $bi_status = $this->calc_status($bimin , $bimax, $abs_test_val);      
                                        $Bi_val = $abs_test_val;                                      
                                    }
                                    
                                    if($key == 'Si')
                                    {
                                        $simin =  $composition_master_data[0]->simin;
                                        $simax = $composition_master_data[0]->simax;
                                        $si_status = $this->calc_status($simin , $simax, $abs_test_val);
                                        $Si_val = $abs_test_val;
                                    }  

                                    if($key == 'Ars' || $key == 'As')
                                    {
                                        $Arsmin =  $composition_master_data[0]->Arsmin;
                                        $Arsmax =  $composition_master_data[0]->Arsimax;
                                        $Ars_status = $this->calc_status($Arsmin , $Arsmax, $abs_test_val);
                                        $Ars_val = $abs_test_val;
                                    }  

                                    if($key == 'S')
                                        {
                                            $smin =  $composition_master_data[0]->smin;
                                            $smax =  $composition_master_data[0]->smax;
                                            $s_status = $this->calc_status($smin , $smax, $abs_test_val); 
                                            $S_val = $abs_test_val;
                                        }

                                    if($key == 'Cu')
                                        {
                                            $cumin = $composition_master_data[0]->cumin; //echo '<br>';
                                            $cumax =  $composition_master_data[0]->cumax; // echo '<br>';
                                            
                                            $cu_status = $this->calc_status($cumin , $cumax, $abs_test_val); 
                                            $Cu_val    = $abs_test_val;
                                        }       

                                }

                                $all_element_status =  $sn_status."|".$pb_status."|".$zinc_status."|".$ni_status."|".$fe_status."|".$p_status."|".$al_status."|".$mn_status."|".$bi_status."|".$si_status."|".$Ars_status."|".$s_status."|".$cu_status ;
                               
                                if($sn_status ==1 && $pb_status ==1 && $zinc_status ==1 &&   $ni_status ==1 &&  $fe_status ==1 &&  $p_status ==1 && $al_status ==1 &&  $mn_status == 1 &&  $bi_status ==1 &&  $si_status ==1 &&
                                $Ars_status ==1 && $s_status ==1 && $cu_status ==1 )
                                  {
                                    $status = 'OK';
                                  }
                                else
                                  {
                                    $status = 'NOT OK';
                                  }  

                                  if(count($spectro_data) <= 0)
                                  {
                                    DB::table('spectro_report')->insert([
                                      'batch_no' => $batch_no,
                                      'sample_no' =>$new_sample_no,   
                                       'compo' => $batchno_data[0]->compo,                                    
                                      'status' =>  $status ,
                                      'zn' => $Zn_val, 'pb' => $Pb_val , 'sn'=> $Sn_val , 'p' => $P_val,
                                      'mn'=> $Mn_val, 'fe' => $Fe_val , 'ni' => $Ni_val , 'si'=> $Si_val,
                                      'ars' => $Ars_val ,
                                      'bi'=> $Bi_val ,  'al' => $Al_val,
                                      's' => $S_val ,  'cu' => $Cu_val ,
                                      'all_element_status' => $all_element_status                                                       
                                    ]);
                                    
                                  }
                                  else
                                  {
                                    DB::table('spectro_report')
                                    ->where('batch_no', $batch_no)    
                                    ->where('sample_no' ,  $new_sample_no)      
                                    ->update([
                                                'status' =>  $status ,
                                                'zn' => $Zn_val, 'pb' => $Pb_val , 'sn'=> $Sn_val , 'p' => $P_val,
                                                'mn'=> $Mn_val, 'fe' => $Fe_val , 'ni' => $Ni_val , 'si'=> $Si_val,
                                                'ars' => $Ars_val ,
                                                'bi'=> $Bi_val ,  'al' => $Al_val,
                                                's' => $S_val ,  'cu' => $Cu_val ,
                                                'all_element_status' => $all_element_status  
                                         ]);

                                  } 
                                
                                //$zinc_status."|".$pb_status."|".$sn_status."|".$p_status."|".$mn_status."|".$fe_status."|".$ni_status."|".$si_status."|".$mg_status."|".$cr_status."|".$Ars_status."|".$bi_status."|".$al_status."|". $s_status."|".."|".$b_status."|".$cu_status;

                            }//save ends here

                            if(isset($request->tc_chk))
                            {
                              
                                $tc_spectro_ids = '';
                                foreach($request->tc_chk as $tkey => $tvalue)
                                   {

                                    $set_val = 1;
                                    $reset_val = 0;

                                    $temp_spectro_data = DB::table('spectro_report')
                                                        ->where('Spectro_id',  $tvalue) 
                                                        ->get();

                                    $temp_batch_no     =  $temp_spectro_data[0]->batch_no;
                                    
                                    
                                    DB::table('spectro_report')
                                    ->where('batch_no',  $temp_batch_no)                                     
                                    ->update(['link_to_tc' => $reset_val ]);
                                   
                                    DB::table('spectro_report')
                                    ->where('Spectro_id',  $tvalue) 
                                    ->update(['link_to_tc' => link_to_tc ]);

                                   }                                                            

                            }    
                            
                            return \App::make('redirect')->back();  

       

        }//end else
     } //end spectro function

     public function calc_status($min_val , $max_val , $val_tocompare) 
    {
       
        $status = '';    
        
        $val_tocompare = abs((float)$val_tocompare);

        if(($min_val == '' && $max_val =='')  ||  ((float)$min_val <=0  &&  (float)$max_val <=0) )  // both not defined
            {
                $status = '-1'; //'UNDEFINED';  // if both are undefined then result is OK
               
            }
        else if((float)$min_val > 0  &&   ((float)$max_val <=0  ||  $max_val =='') ) // max not defined
            {
               if((float)$val_tocompare < (float)$min_val) 
               {
                $status = '0'; //'NOT OK';               
               }
               else
               {
                $status = '1';//'OK';                
               }
               
            }    
        else if( ((float)$min_val <=0  ||  $min_val=='' ) && (float)$max_val > 0) // min not defined
            {
                if((float)$val_tocompare > (float)$max_val) 
                {
                    $status = '0'; //'NOT OK'
                    //echo 'here5';
                }
                else
                {
                    $status = '1';//'OK';
                    //echo 'here6';
                }
            }    

        else if((float)$min_val > 0  && (float)$max_val > 0) //both are defined
            {
                if((float)$val_tocompare > (float)$min_val  &&   (float)$val_tocompare < (float)$max_val)  
                    {
                        $status = '1'; 
                    }
                    else
                    {
                        $status = '0';
                    }
            }    

          if($status == '-1')
          {
            $status = '1';
          }
         return $status; 

    }

} //end controller
