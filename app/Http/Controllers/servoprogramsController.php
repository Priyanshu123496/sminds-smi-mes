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



class servoprogramsController extends Controller
{
  public function servo_running(request $request )
   {
	   $pending_mso = 0;

       if ($request->isMethod('get'))
        {

 		$localMachineUrl  = "http://www.smirp.dyndns.org:81/servo2_running_aws.php";
		
		 // Initialize cURL session
		$curl = curl_init();

 		curl_setopt_array($curl, [
    		CURLOPT_URL => $localMachineUrl,
    		CURLOPT_RETURNTRANSFER => true, // Return the response as a string

		]);

		$output = curl_exec($curl);

		//print_r($output); exit;

		if ($output === false)
         	{
                        // cURL error occurred
                        $error = curl_error($curl);
                	echo "cURL Error: $error\n";
                }
  		else
                {

         		return view('servo_programs.servo_running_aws',compact('pending_mso', 'output'));

       		}

       }
  
  }

  //================================================================================





  //Anjali omkar : 08-06-22 :SMI-144 : function servo load report 
  public function servo_load_report(request $request)
  {
    $pending_mso  = 0; 
    if($request->isMethod('get'))
      {
            $fromdate    = '';
            $todate      = '';
            $New_switch1 = '';
            $New_switch2 = '';

            $current_date = date('Y-m-d');

            $servo_qry =  DB::select(DB::raw("SELECT * FROM  servo_latest_running  WHERE date(`created_at`) = '".$current_date."' ORDER BY id DESC"));                                      

            return view('servo_programs.servo_load_report', compact('servo_qry' , 'pending_mso', 'fromdate' , 'todate' , 'New_switch1' , 'New_switch2'));
     
      }
    else
      {
        $fromdate    = $request->from;
        $todate      = $request->to;
        $New_switch1 = $request->newswitch1text;
        $New_switch2 = $request->newswitch2text;

        $qry_txt = "SELECT * FROM  servo_latest_running WHERE 1 ";
         
        if($fromdate != '' && $todate != '')
        {
        $qry_txt.=  " AND date(`created_at`) BETWEEN '".$fromdate."' AND '".$todate."' ";
        }

        if($New_switch1 != '')
        {
           

            $qry_txt.= " AND switch1 = ".$New_switch1;
           
        }

        if($New_switch2 != '')
        {
          

            $qry_txt.= "  AND switch2 = ".$New_switch2;
           
        }
       
          $qry_txt.= " ORDER BY id DESC";
      
          $servo_qry =  DB::select(DB::raw($qry_txt));
      

          return view('servo_programs.servo_load_report', compact('servo_qry' , 'pending_mso', 'fromdate' , 'todate' , 'New_switch1' , 'New_switch2'));
       // return \App::make('redirect')->back();
      }  
  }

  //=============================================================================================================

  public function servo_load(request $request) //Anjali omkar : 08-06-22 :SMI-143 : function servo load screen 
  {
    $pending_mso  = 0; 

    

    if ($request->isMethod('get'))
        {
         
         $servo_latest_running = DB::table('servo_latest_running')
                                ->orderBy('id' , 'DESC')
                                ->take(1)
                                ->get(); 
         return view('servo_programs.servo_load',compact('pending_mso', 'servo_latest_running'));
        }
    else{
          //dd($request);
          $rod_size        = $request->newsizecmb;
          $composition_val = $request->newcompositioncmb;

          $sw1_param       = $request->newswitch1text;
          $sw2_param       = $request->newswitch2text;

                    
          $posted_temp_combo = $request->newtempcmb;

          if($posted_temp_combo == 1)
          {
            $min_temp = 27;
            $max_temp = 37;
          }

          if($posted_temp_combo == 2)
          {
            $min_temp = 37;
            $max_temp = 47;
          }  
          
          
         
          $sw1 = $sw1_param;
         
          $sw2 = $sw2_param;
         
          $compo_substr= substr($composition_val,0,4);


          DB::table('servo_latest_loaded')
                        ->where('switch1',$sw1_param)
                        ->where('switch2',$sw2_param)
                        ->update([
                                   'composition' => $composition_val , 
                                   'size' => $rod_size , 'min_temp' =>$min_temp , 
                                   'max_temp'=> $max_temp
                                  ]);

          //Anjali omkar : 08-06-22 :SMI-144 :insert latest updated row in servo_latest_running table
          DB::insert('insert into servo_latest_running(switch1 , switch2 , composition , size , min_temp , max_temp)values(?,?,?,?,?,?)',       
          [$sw1_param , $sw2_param , $composition_val , $rod_size , $min_temp , $max_temp ]);


  
	 $localMachineUrl  = "http://www.smirp.dyndns.org:81/cc_servo2_write.php";

	  $data = DB::table('cc_servo2_programs')
   		  ->where('composition', $composition_val)
   		  ->where('rod_size', $rod_size)
   		  ->where('min_temperature', $min_temp)
   		  ->where('max_temperature', $max_temp)
        ->where('switch1', $sw1_param)
        ->where('switch2', $sw2_param)
   		  ->get()
		  ->toArray();



// Prepare the payload to send to the Python script
		$payload = [
   				 'data' =>  $data,
            'sw1' => $sw1,
   				 'sw2' => $sw2
   				
		];

	  // Convert the payload to JSON
	  $postData = json_encode($payload);

	  //print_r($postData);  echo '<br><br>';
	  $postData=base64_encode($postData);
	  //echo $postData;
                 
		//	print_r($postData); exit;
	  // Initialize cURL session
		$curl = curl_init();

		// Set cURL options
			curl_setopt_array($curl, [
   			 CURLOPT_URL => $localMachineUrl,
   			 CURLOPT_RETURNTRANSFER => true, // Return the response as a string
   			 CURLOPT_POST => true, // Use POST method
   			 CURLOPT_POSTFIELDS => http_build_query(['payload' => $postData]), // Set POST data
			]);


	  $response = curl_exec($curl); //print_r($response); exit;
	 //echo $response; exit;
	 // echo "<script type='text/javascript'>alert('$response');</script>";
			
		// echo "<script type='text/javascript'>alert('$response');</script>";
		if ($response == false)
	       	{
   		   // cURL error occurred
   			 $error = curl_errno($curl);
    			echo "cURL Error: $error\n";
		}
	        else
		{

			$ret = (int)$response;
		       //	echo "<script type='text/javascript'>alert('$ret');</script>";
			 if ($ret == 2000 || $ret == 3000)
			 {
				$msg = "मशीन 1 बंद है";
        			echo "<script type='text/javascript'>alert('$msg');</script>";

			 }
			 else
			 {
			 	 $msg = "सेट हो गया -1";
        			echo "<script type='text/javascript'>alert('$msg');</script>";
			 
			 
			 }

			     // Close cURL session
			    curl_close($curl);


		}	

    $servo_latest_running = DB::table('servo_latest_running')
                            ->orderBy('id' , 'DESC')
                            ->take(1)
                            ->get();                                   

    return view('servo_programs.servo_load',compact('pending_mso', 'servo_latest_running'));                        

        
        }      
  }

    public function servo_programs(request $request)
    {
       // error_reporting(0);  
      $pending_mso  = 0; 
      $compositions = DB::table('compositions')
                      ->get();
      if ($request->isMethod('get'))
          {
            
            $flag = -1;  
            $servo_qry = '';  
            $compo_name   = '';
            $rod_size     = '';
            $tempcomboval = '';   
            $programno = '';
            $btn_name = '';
            $posted_switch1  = '';
            $posted_switch2  = '';
            return view('servo_programs.servoprograms',compact('posted_switch1' , 'posted_switch2' ,'btn_name','programno','flag' ,'pending_mso','compositions', 'compo_name' , 'servo_qry' , 'rod_size' , 'tempcomboval' ));
          
          }   
      else
          {
            $main = $request->submit;

            //dd($request);

            if($main == 'Display')
              {
                    //dd($request);

                    $btn_name     = $main;
                    $compo_name   = $request->compo;
                    $rod_size     = $request->newsizecmb;
                    $tempcomboval = $request->newtempcmb;
                    $posted_switch1  = $request->switch1displaycmb;
                    $posted_switch2  = $request->switch2displaycmb;


                    if($tempcomboval == 1)
                    {
                        $temp1        = 27;
                        $temp2        = 37;
                    }
                   
                    if($tempcomboval == 2)
                    {
                        $temp1        = 37;
                        $temp2        = 47;
                    }
                  

                    $servo_qry = DB::table('cc_servo2_programs')
                           ->where('composition' , $compo_name)
                           ->where('rod_size', $rod_size)
                           ->where('min_temperature' , $temp1)
                           ->where('max_temperature' , $temp2)
                           ->where('switch1', $posted_switch1)
                           ->where('switch2', $posted_switch2)
                           ->get();


                    if(count($servo_qry) > 0)
                    {
                        $fetch_programno = DB::table('cc_servo2_programs')
                        ->where('composition' , $compo_name)
                        ->where('rod_size', $rod_size)
                        ->where('min_temperature' , $temp1)
                        ->where('max_temperature' , $temp2)
                        ->where('switch1', $posted_switch1)
                        ->where('switch2', $posted_switch2)
                        ->take(1)
                        ->get();
                        $programno = $fetch_programno[0]->program_no; 
                    }
                    else
                    {
                        $programno = '';
                    }
                                   

                    $flag = count($servo_qry);
                            

                    return view('servo_programs.servoprograms', compact('posted_switch1' , 'posted_switch2' ,'btn_name','programno' , 'flag','pending_mso','compositions' , 'servo_qry' , 'compo_name' , 'rod_size' , 'tempcomboval' ));        

              }
              //===============================================================================================
              if($main == 'Copy')
              {
                //dd($request);
                
                $row_count    = $request->post_row_count;
                $btn_name     = $main;
                $tempcomboval = $request->tempcmbto;
                $vswitch1     = $request->switch1combo ;
                $vswitch2     = $request->switch2combo ;

                if($tempcomboval == 1){$tempcomboval = '27-37';}
                if($tempcomboval == 2){$tempcomboval = '37-47';}

                  if($tempcomboval == '27-37')
                    {
                        $temp1        = 27;
                        $temp2        = 37;
                    }
                   
                    if($tempcomboval == '37-47')
                    {
                        $temp1        = 37;
                        $temp2        = 47;
                    }

              $new_rec_data =  DB::table('cc_servo2_programs')
                                ->where('composition', $request->compoto) 
                                ->where('rod_size', $request->sizecmbto) 
                                ->where('min_temperature', $temp1)
                                ->where('max_temperature', $temp2)
                                ->where('switch1', $vswitch1)
                                ->where('switch2', $vswitch2)
                                ->orderBy('id' , 'ASC')
                                ->get();

              
             

              //  print_r($new_rec_data); exit;
               //================================================================================
               //copy starts here
              

                if(count($new_rec_data) > 0)
                {
                 // echo 'in' ; exit;
                  $dataArray = [];
                for ($i = 1; $i < $row_count; $i++)
                {
                   //starts
                   $vcycle_time  =   $request->cycle_time[$i] ;
                   $vreq_length  =   $request->req_length[$i] ;
                   $vfwd_stk     =   $request->fwd_stk[$i] ;
         
                   $vfwd_stk_time  = $request->fwd_stk_time[$i] ;
                   $vfwd_dwel_time = $request->fwd_dwel_time[$i] ;
         
                   $vrev_stk_time  =  $request->rev_stk_time[$i] ;
                   $vrev_dwel_time =  $request->rev_dwel_time[$i] ;
                   $vrev_stk       =  $request->rev_stk[$i] ;
         
                   $vrev2_stk_time  =  $request->rev2_stk_time[$i] ;
                   $vrev2_dwel_time = $request->rev2_dwel_time[$i] ;
         
                   $vrev2_stk       = $request->rev2_stk[$i] ;
                   $vrd_cycle_time  = $request->rd_cycle_time[$i] ;
                   $vrd_req_length  = $request->rd_req_length[$i] ;
         
                   $vrd_fwd_stk          = $request->rd_fwd_stk[$i] ;
                   $vrd_fwd_stk_time     = $request->rd_fwd_stk_time[$i] ;
                   $vrd_fwd_dwel_time    = $request->rd_fwd_dwel_time[$i] ;
         
                   $vrd_rev_stk_time     = $request->rd_rev_stk_time[$i] ;
                   $vrd_rev_dwel_time    = $request->rd_rev_dwel_time[$i] ;
         
                   $vrd_rev_stk          =  $request->rd_rev_stk[$i] ;
         
                   $vrd_rev2_stk_time    = $request->rd_rev2_stk_time[$i] ;
                   $vrd_rev2_dwel_time   = $request->rd_rev2_dwel_time[$i] ;
         
                   $vrd_rev2_stk         = $request->rd_rev2_stk[$i] ;
         
                   $vramp_up_laststep    = $request->ramp_up_laststep[$i] ;
                   $vramp_down_laststep  = $request->ramp_down_laststep[$i] ;
         
                  // $vswitch1             = //$request->switch1[$i] ;
                  // $vswitch2             = //$request->switch2[$i] ;
                   
                   $j = $i-1;
                   $vservopid            = $new_rec_data[$j]->id;
                
                   $dataArray[] = [
                    'id'            => $new_rec_data[$j]->id,
                    'cycle_time' => $request->cycle_time[$i],
                    'req_length' => $request->req_length[$i],
                    'fwd_stk' => $request->fwd_stk[$i],
                    'fwd_stk_time' => $request->fwd_stk_time[$i],
                    'fwd_dwel_time' => $request->fwd_dwel_time[$i],
                    'rev_stk_time' => $request->rev_stk_time[$i],
                    'rev_dwel_time' => $request->rev_dwel_time[$i],
                    'rev_stk' => $request->rev_stk[$i],
                    'rev2_stk_time' => $request->rev2_stk_time[$i],
                    'rev2_dwel_time' => $request->rev2_dwel_time[$i],
                    'rev2_stk' => $request->rev2_stk[$i],
                    'rd_cycle_time' => $request->rd_cycle_time[$i],
                    'rd_req_length' => $request->rd_req_length[$i],
                    'rd_fwd_stk' => $request->rd_fwd_stk[$i],
                    'rd_fwd_stk_time' => $request->rd_fwd_stk_time[$i],
                    'rd_fwd_dwel_time' => $request->rd_fwd_dwel_time[$i],
                    'rd_rev_stk_time' => $request->rd_rev_stk_time[$i],
                    'rd_rev_dwel_time' => $request->rd_rev_dwel_time[$i],
                    'rd_rev_stk' => $request->rd_rev_stk[$i],
                    'rd_rev2_stk_time' => $request->rd_rev2_stk_time[$i],
                    'rd_rev2_dwel_time' => $request->rd_rev2_dwel_time[$i],
                    'rd_rev2_stk' => $request->rd_rev2_stk[$i],
                    'ramp_up_laststep' => $request->ramp_up_laststep[$i],
                    'ramp_down_laststep' => $request->ramp_down_laststep[$i]
                ];
                   

                   DB::table('cc_servo2_programs')
                         ->where('id',$vservopid) 
                         ->update([
                                    'cycle_time' => $vcycle_time ,
                                    'req_length' => $vreq_length ,
                                    'fwd_stk'   => $vfwd_stk ,
                 
                                    'fwd_stk_time' => $vfwd_stk_time ,
                                    'fwd_dwel_time' => $vfwd_dwel_time,
                 
                                     'rev_stk_time'  => $vrev_stk_time,
                                     'rev_dwel_time' => $vrev_dwel_time,
                                     'rev_stk' => $vrev_stk ,
                 
                                     'rev2_stk_time' => $vrev2_stk_time,
                                     'rev2_dwel_time' => $vrev2_dwel_time ,
                 
                                     'rev2_stk' =>   $vrev2_stk ,
                                     'rd_cycle_time' => $vrd_cycle_time,
                                     'rd_req_length' => $vrd_req_length ,
                 
                                      'rd_fwd_stk'  =>  $vrd_fwd_stk ,
                                      'rd_fwd_stk_time'  => $vrd_fwd_stk_time,
                                      'rd_fwd_dwel_time' =>  $vrd_fwd_dwel_time ,
                 
                                      'rd_rev_stk_time'  =>  $vrd_rev_stk_time ,
                                      'rd_rev_dwel_time' =>  $vrd_rev_dwel_time ,
                 
                                      'rd_rev_stk'  =>     $vrd_rev_stk ,
                 
                                      'rd_rev2_stk_time' => $vrd_rev2_stk_time,
                                      'rd_rev2_dwel_time' => $vrd_rev2_dwel_time ,
                                      'rd_rev2_stk' =>   $vrd_rev2_stk  ,
                 
                                      'ramp_up_laststep' => $vramp_up_laststep   ,
                                      'ramp_down_laststep' => $vramp_down_laststep ,
                 
                                      'switch1' => $new_rec_data[$j]->switch1 , //$vswitch1, 
                                      'switch2' => $new_rec_data[$j]->switch2  //$vswitch2 

                         ]);

                   //ends
                  }  
                  $dataJson = json_encode($dataArray);
                  // Use cURL to send data
                  $ch = curl_init('http://www.smirp.dyndns.org:81/update_cc_servo2_programs.php');
                  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                  curl_setopt($ch, CURLOPT_POST, true);
                  curl_setopt($ch, CURLOPT_POSTFIELDS, [
                      'data' => $dataJson
                  ]);

                 $response = curl_exec($ch); 

                          if(curl_errno($ch)) 
                          {
                              echo 'cURL error: ' . curl_error($ch);
                          } 
                          else
                          {
                              echo 'Response from server: ' . $response;
                          }


               }//if ends here
               else
               {
                //dd($request);
                $qry_txt = "SELECT MAX(program_no) AS MAXPRONO FROM cc_servo2_programs";                  

                $max_rec_data =  DB::select(DB::raw($qry_txt));  
                $MAXPRONO     =  $max_rec_data[0]->MAXPRONO; 
                $NewProNo     =  $MAXPRONO + 1 ;
                
                $New_compo    = $request->compoto;
                $New_rod_size = $request->sizecmbto;
                $New_min_temp = $temp1;
                $New_max_temp = $temp2;

                $vswitch1     = $request->switch1combo ;
                $vswitch2     = $request->switch2combo ;
                
                $dataArray = [];

                for ($i = 1; $i < $row_count; $i++)
                {
                   //starts
                   $New_cycle_no = $i;
                   $vcycle_time  =   $request->cycle_time[$i] ;
                   $vreq_length  =   $request->req_length[$i] ;
                   $vfwd_stk     =   $request->fwd_stk[$i] ;
         
                   $vfwd_stk_time  = $request->fwd_stk_time[$i] ;
                   $vfwd_dwel_time = $request->fwd_dwel_time[$i] ;
         
                   $vrev_stk_time  =  $request->rev_stk_time[$i] ;
                   $vrev_dwel_time =  $request->rev_dwel_time[$i] ;
                   $vrev_stk       =  $request->rev_stk[$i] ;
         
                   $vrev2_stk_time  =  $request->rev2_stk_time[$i] ;
                   $vrev2_dwel_time = $request->rev2_dwel_time[$i] ;
         
                   $vrev2_stk       = $request->rev2_stk[$i] ;
                   $vrd_cycle_time  = $request->rd_cycle_time[$i] ;
                   $vrd_req_length  = $request->rd_req_length[$i] ;
         
                   $vrd_fwd_stk          = $request->rd_fwd_stk[$i] ;
                   $vrd_fwd_stk_time     = $request->rd_fwd_stk_time[$i] ;
                   $vrd_fwd_dwel_time    = $request->rd_fwd_dwel_time[$i] ;
         
                   $vrd_rev_stk_time     = $request->rd_rev_stk_time[$i] ;
                   $vrd_rev_dwel_time    = $request->rd_rev_dwel_time[$i] ;
         
                   $vrd_rev_stk          =  $request->rd_rev_stk[$i] ;
         
                   $vrd_rev2_stk_time    = $request->rd_rev2_stk_time[$i] ;
                   $vrd_rev2_dwel_time   = $request->rd_rev2_dwel_time[$i] ;
         
                   $vrd_rev2_stk         = $request->rd_rev2_stk[$i] ;
         
                   $vramp_up_laststep    = $request->ramp_up_laststep[$i] ;
                   $vramp_down_laststep  = $request->ramp_down_laststep[$i] ;
         
                   $dataArray[] = [
                    'NewProNo'  => $NewProNo,
                    'New_compo' => $New_compo,
                    'New_rod_size' => $New_rod_size ,
                    'New_min_temp' => $New_min_temp ,
                    'New_max_temp' => $New_max_temp , 
                    'New_cycle_no' => $New_cycle_no ,
                    'switch1' => $vswitch1,
                    'switch2' => $vswitch2,
                    'cycle_time' => $request->cycle_time[$i],
                    'req_length' => $request->req_length[$i],
                    'fwd_stk' => $request->fwd_stk[$i],
                    'fwd_stk_time' => $request->fwd_stk_time[$i],
                    'fwd_dwel_time' => $request->fwd_dwel_time[$i],
                    'rev_stk_time' => $request->rev_stk_time[$i],
                    'rev_dwel_time' => $request->rev_dwel_time[$i],
                    'rev_stk' => $request->rev_stk[$i],
                    'rev2_stk_time' => $request->rev2_stk_time[$i],
                    'rev2_dwel_time' => $request->rev2_dwel_time[$i],
                    'rev2_stk' => $request->rev2_stk[$i],
                    'rd_cycle_time' => $request->rd_cycle_time[$i],
                    'rd_req_length' => $request->rd_req_length[$i],
                    'rd_fwd_stk' => $request->rd_fwd_stk[$i],
                    'rd_fwd_stk_time' => $request->rd_fwd_stk_time[$i],
                    'rd_fwd_dwel_time' => $request->rd_fwd_dwel_time[$i],
                    'rd_rev_stk_time' => $request->rd_rev_stk_time[$i],
                    'rd_rev_dwel_time' => $request->rd_rev_dwel_time[$i],
                    'rd_rev_stk' => $request->rd_rev_stk[$i],
                    'rd_rev2_stk_time' => $request->rd_rev2_stk_time[$i],
                    'rd_rev2_dwel_time' => $request->rd_rev2_dwel_time[$i],
                    'rd_rev2_stk' => $request->rd_rev2_stk[$i],
                    'ramp_up_laststep' => $request->ramp_up_laststep[$i],
                    'ramp_down_laststep' => $request->ramp_down_laststep[$i]
                ];
                   
                  

                   DB::insert('insert into cc_servo2_programs(program_no , composition , rod_size , min_temperature ,	max_temperature , cycle_no , cycle_time, 	req_length , 	fwd_stk , fwd_stk_time , fwd_dwel_time , rev_stk_time , rev_dwel_time , rev_stk , rev2_stk_time , rev2_dwel_time , rev2_stk , rd_cycle_time , 	rd_req_length ,rd_fwd_stk , rd_fwd_stk_time	 , 	rd_fwd_dwel_time , 	rd_rev_stk_time , 	rd_rev_dwel_time , rd_rev_stk , rd_rev2_stk_time , rd_rev2_dwel_time , rd_rev2_stk , ramp_up_laststep , ramp_down_laststep , switch1 , switch2
                    )
                    values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                  [$NewProNo , $New_compo , $New_rod_size , $New_min_temp , $New_max_temp , $New_cycle_no ,  $vcycle_time ,  $vreq_length , $vfwd_stk , $vfwd_stk_time ,
                  $vfwd_dwel_time ,$vrev_stk_time  ,$vrev_dwel_time , $vrev_stk , $vrev2_stk_time , $vrev2_dwel_time ,
                  $vrev2_stk , $vrd_cycle_time , $vrd_req_length , $vrd_fwd_stk , $vrd_fwd_stk_time , $vrd_fwd_dwel_time ,
                  $vrd_rev_stk_time  , $vrd_rev_dwel_time  , $vrd_rev_stk  , $vrd_rev2_stk_time  ,$vrd_rev2_dwel_time ,
                  $vrd_rev2_stk  , $vramp_up_laststep  , $vramp_down_laststep , $vswitch1 ,
                  $vswitch2 ]);  
                }

                //=============================================================================================
                $dataJson = json_encode($dataArray);
                // Use cURL to send data
                $ch = curl_init('http://www.smirp.dyndns.org:81/new_cc_servo2_programs.php');
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, [
                    'data' => $dataJson
                ]);

               echo $response = curl_exec($ch);

                        if(curl_errno($ch)) 
                        {
                            echo 'cURL error: ' . curl_error($ch);
                        } 
                        else
                        {
                            echo 'Response from server: ' . $response;
                        }


                //==============================================================================================
      
                  
               } 
                  
               
               //copy ends here

               return \App::make('redirect')->back();
              }

              //====================================================================================
              if($main == 'Update')
              {

                
                $row_count = $request->post_row_count;
                $btn_name  = $main;
              
                $dataArray = [];

                for ($i = 1; $i < $row_count; $i++)
                {
                    //starts
                    $vcycle_time  =   $request->cycle_time[$i] ;
                    $vreq_length  =   $request->req_length[$i] ;
                    $vfwd_stk     =   $request->fwd_stk[$i] ;
          
                    $vfwd_stk_time  = $request->fwd_stk_time[$i] ;
                    $vfwd_dwel_time = $request->fwd_dwel_time[$i] ;
          
                    $vrev_stk_time  =  $request->rev_stk_time[$i] ;
                    $vrev_dwel_time =  $request->rev_dwel_time[$i] ;
                    $vrev_stk       =  $request->rev_stk[$i] ;
          
                    $vrev2_stk_time  =  $request->rev2_stk_time[$i] ;
                    $vrev2_dwel_time = $request->rev2_dwel_time[$i] ;
          
                    $vrev2_stk       = $request->rev2_stk[$i] ;
                    $vrd_cycle_time  = $request->rd_cycle_time[$i] ;
                    $vrd_req_length  = $request->rd_req_length[$i] ;
          
                    $vrd_fwd_stk          = $request->rd_fwd_stk[$i] ;
                    $vrd_fwd_stk_time     = $request->rd_fwd_stk_time[$i] ;
                    $vrd_fwd_dwel_time    = $request->rd_fwd_dwel_time[$i] ;
          
                    $vrd_rev_stk_time     = $request->rd_rev_stk_time[$i] ;
                    $vrd_rev_dwel_time    = $request->rd_rev_dwel_time[$i] ;
          
                    $vrd_rev_stk          =  $request->rd_rev_stk[$i] ;
          
                    $vrd_rev2_stk_time    = $request->rd_rev2_stk_time[$i] ;
                    $vrd_rev2_dwel_time   = $request->rd_rev2_dwel_time[$i] ;
          
                    $vrd_rev2_stk         = $request->rd_rev2_stk[$i] ;
          
                    $vramp_up_laststep    = $request->ramp_up_laststep[$i] ;
                    $vramp_down_laststep  = $request->ramp_down_laststep[$i] ;
          
                   // $vswitch1             = $request->switch1[$i] ;
                   // $vswitch2             = $request->switch2[$i] ;

                    $vservopid            = $request->servopid[$i];


                    $dataArray[] = [
                      'id'            => $vservopid,
                      'cycle_time' => $request->cycle_time[$i],
                      'req_length' => $request->req_length[$i],
                      'fwd_stk' => $request->fwd_stk[$i],
                      'fwd_stk_time' => $request->fwd_stk_time[$i],
                      'fwd_dwel_time' => $request->fwd_dwel_time[$i],
                      'rev_stk_time' => $request->rev_stk_time[$i],
                      'rev_dwel_time' => $request->rev_dwel_time[$i],
                      'rev_stk' => $request->rev_stk[$i],
                      'rev2_stk_time' => $request->rev2_stk_time[$i],
                      'rev2_dwel_time' => $request->rev2_dwel_time[$i],
                      'rev2_stk' => $request->rev2_stk[$i],
                      'rd_cycle_time' => $request->rd_cycle_time[$i],
                      'rd_req_length' => $request->rd_req_length[$i],
                      'rd_fwd_stk' => $request->rd_fwd_stk[$i],
                      'rd_fwd_stk_time' => $request->rd_fwd_stk_time[$i],
                      'rd_fwd_dwel_time' => $request->rd_fwd_dwel_time[$i],
                      'rd_rev_stk_time' => $request->rd_rev_stk_time[$i],
                      'rd_rev_dwel_time' => $request->rd_rev_dwel_time[$i],
                      'rd_rev_stk' => $request->rd_rev_stk[$i],
                      'rd_rev2_stk_time' => $request->rd_rev2_stk_time[$i],
                      'rd_rev2_dwel_time' => $request->rd_rev2_dwel_time[$i],
                      'rd_rev2_stk' => $request->rd_rev2_stk[$i],
                      'ramp_up_laststep' => $request->ramp_up_laststep[$i],
                      'ramp_down_laststep' => $request->ramp_down_laststep[$i]
                  ];
                     

                    DB::table('cc_servo2_programs')
                          ->where('id',$vservopid) 
                          ->update([
                                     'cycle_time' => $vcycle_time ,
                                     'req_length' => $vreq_length ,
                                     'fwd_stk'   => $vfwd_stk ,
                  
                                     'fwd_stk_time' => $vfwd_stk_time ,
                                     'fwd_dwel_time' => $vfwd_dwel_time,
                  
                                      'rev_stk_time'  => $vrev_stk_time,
                                      'rev_dwel_time' => $vrev_dwel_time,
                                      'rev_stk' => $vrev_stk ,
                  
                                      'rev2_stk_time' => $vrev2_stk_time,
                                      'rev2_dwel_time' => $vrev2_dwel_time ,
                  
                                      'rev2_stk' =>   $vrev2_stk ,
                                      'rd_cycle_time' => $vrd_cycle_time,
                                      'rd_req_length' => $vrd_req_length ,
                  
                                       'rd_fwd_stk'  =>  $vrd_fwd_stk ,
                                       'rd_fwd_stk_time'  => $vrd_fwd_stk_time,
                                       'rd_fwd_dwel_time' =>  $vrd_fwd_dwel_time ,
                  
                                       'rd_rev_stk_time'  =>  $vrd_rev_stk_time ,
                                       'rd_rev_dwel_time' =>  $vrd_rev_dwel_time ,
                  
                                       'rd_rev_stk'  =>     $vrd_rev_stk ,
                  
                                       'rd_rev2_stk_time' => $vrd_rev2_stk_time,
                                       'rd_rev2_dwel_time' => $vrd_rev2_dwel_time ,
                                       'rd_rev2_stk' =>   $vrd_rev2_stk  ,
                  
                                       'ramp_up_laststep' => $vramp_up_laststep   ,
                                       'ramp_down_laststep' => $vramp_down_laststep 
                  
                                      //  'switch1' =>  $vswitch1, 
                                      //  'switch2' => $vswitch2 

                          ]);

                    //ends
                }   
                
                $dataJson = json_encode($dataArray);
                // Use cURL to send data
                $ch = curl_init('http://www.smirp.dyndns.org:81/update_cc_servo2_programs.php');
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, [
                    'data' => $dataJson
                ]);

               $response = curl_exec($ch); 

                        if(curl_errno($ch)) 
                        {
                            echo 'cURL error: ' . curl_error($ch);
                        } 
                        else
                        {
                            echo 'Response from server: ' . $response;
                        }

                return \App::make('redirect')->back();
              }

              //=============================================================================================================

              if($main = 'Save')
              {

                        
                        $btn_name     = $main;
                        $compo_name   = $request->compo;
                        $rod_size     = $request->newsizecmb;
                        $tempcomboval = $request->newtempcmb;
                        $New_switch1  = $request->switch1displaycmb;
                        $New_switch2  = $request->switch2displaycmb;

                        if($tempcomboval == '27-37')
                        {
                            $temp1        = 27;
                            $temp2        = 37;
                        }
                    
                        if($tempcomboval == '37-47')
                        {
                            $temp1        = 37;
                            $temp2        = 47;
                        }

                       

                        $programnoqry = DB::select(DB::raw("SELECT MAX(`program_no`) as 'MAXPRO' FROM `cc_servo2_programs` WHERE 1"));
                    
                        $newprono     = $programnoqry[0]->MAXPRO + 1;
                  

                      //starts
                      $dataArray = [];
                      $row_count = $request->post_row_count;

                      for ($i = 1; $i < $row_count; $i++)
                      {
                          //starts
                          $vcycle_no    =   $request->cycle_no[$i];
                          $vcycle_time  =   $request->cycle_time[$i] ;
                          $vreq_length  =   $request->req_length[$i] ;
                          $vfwd_stk     =   $request->fwd_stk[$i] ;
                
                          $vfwd_stk_time  = $request->fwd_stk_time[$i] ;
                          $vfwd_dwel_time = $request->fwd_dwel_time[$i] ;
                
                          $vrev_stk_time  =  $request->rev_stk_time[$i] ;
                          $vrev_dwel_time =  $request->rev_dwel_time[$i] ;
                          $vrev_stk       =  $request->rev_stk[$i] ;
                
                          $vrev2_stk_time  =  $request->rev2_stk_time[$i] ;
                          $vrev2_dwel_time = $request->rev2_dwel_time[$i] ;
                
                          $vrev2_stk       = $request->rev2_stk[$i] ;
                          $vrd_cycle_time  = $request->rd_cycle_time[$i] ;
                          $vrd_req_length  = $request->rd_req_length[$i] ;
                
                          $vrd_fwd_stk          = $request->rd_fwd_stk[$i] ;
                          $vrd_fwd_stk_time     = $request->rd_fwd_stk_time[$i] ;
                          $vrd_fwd_dwel_time    = $request->rd_fwd_dwel_time[$i] ;
                
                          $vrd_rev_stk_time     = $request->rd_rev_stk_time[$i] ;
                          $vrd_rev_dwel_time    = $request->rd_rev_dwel_time[$i] ;
                
                          $vrd_rev_stk          =  $request->rd_rev_stk[$i] ;
                
                          $vrd_rev2_stk_time    = $request->rd_rev2_stk_time[$i] ;
                          $vrd_rev2_dwel_time   = $request->rd_rev2_dwel_time[$i] ;
                
                          $vrd_rev2_stk         = $request->rd_rev2_stk[$i] ;
                
                          $vramp_up_laststep    = $request->ramp_up_laststep[$i] ;
                          $vramp_down_laststep  = $request->ramp_down_laststep[$i] ;
                
                        
      
                          $vservopid            = $request->servopid[$i];

                          $dataArray[] = [
                            'NewProNo'  => $newprono,
                            'New_compo' => $compo_name,
                            'New_rod_size' => $rod_size ,
                            'New_min_temp' => $temp1 ,
                            'New_max_temp' => $temp2 , 
                            'New_cycle_no' => $vcycle_no ,
                            'switch1' => $New_switch1,
                            'switch2' => $New_switch2,
                            'cycle_time' => $request->cycle_time[$i],
                            'req_length' => $request->req_length[$i],
                            'fwd_stk' => $request->fwd_stk[$i],
                            'fwd_stk_time' => $request->fwd_stk_time[$i],
                            'fwd_dwel_time' => $request->fwd_dwel_time[$i],
                            'rev_stk_time' => $request->rev_stk_time[$i],
                            'rev_dwel_time' => $request->rev_dwel_time[$i],
                            'rev_stk' => $request->rev_stk[$i],
                            'rev2_stk_time' => $request->rev2_stk_time[$i],
                            'rev2_dwel_time' => $request->rev2_dwel_time[$i],
                            'rev2_stk' => $request->rev2_stk[$i],
                            'rd_cycle_time' => $request->rd_cycle_time[$i],
                            'rd_req_length' => $request->rd_req_length[$i],
                            'rd_fwd_stk' => $request->rd_fwd_stk[$i],
                            'rd_fwd_stk_time' => $request->rd_fwd_stk_time[$i],
                            'rd_fwd_dwel_time' => $request->rd_fwd_dwel_time[$i],
                            'rd_rev_stk_time' => $request->rd_rev_stk_time[$i],
                            'rd_rev_dwel_time' => $request->rd_rev_dwel_time[$i],
                            'rd_rev_stk' => $request->rd_rev_stk[$i],
                            'rd_rev2_stk_time' => $request->rd_rev2_stk_time[$i],
                            'rd_rev2_dwel_time' => $request->rd_rev2_dwel_time[$i],
                            'rd_rev2_stk' => $request->rd_rev2_stk[$i],
                            'ramp_up_laststep' => $request->ramp_up_laststep[$i],
                            'ramp_down_laststep' => $request->ramp_down_laststep[$i]
                        ];

                          DB::insert('insert into cc_servo2_programs(program_no,composition,rod_size,
                        min_temperature,max_temperature,cycle_no,cycle_time, req_length , fwd_stk , fwd_stk_time ,
                        fwd_dwel_time , rev_stk_time , rev_dwel_time , rev_stk , rev2_stk_time , rev2_dwel_time , 
                        rev2_stk , rd_cycle_time , rd_req_length , rd_fwd_stk , rd_fwd_stk_time , rd_fwd_dwel_time , 
                        rd_rev_stk_time , rd_rev_dwel_time , rd_rev_stk , rd_rev2_stk_time , rd_rev2_dwel_time , rd_rev2_stk ,
                        ramp_up_laststep , ramp_down_laststep , switch1 , switch2  )
                        values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                      [$newprono,$compo_name,$rod_size,$temp1,$temp2,$vcycle_no,      
                         $vcycle_time , $vreq_length , $vfwd_stk ,$vfwd_stk_time , $vfwd_dwel_time,                        
                         $vrev_stk_time,  $vrev_dwel_time, $vrev_stk , $vrev2_stk_time,
                         $vrev2_dwel_time , $vrev2_stk ,  $vrd_cycle_time, $vrd_req_length , $vrd_fwd_stk ,
                         $vrd_fwd_stk_time,$vrd_fwd_dwel_time , $vrd_rev_stk_time , $vrd_rev_dwel_time ,
                         $vrd_rev_stk , $vrd_rev2_stk_time, $vrd_rev2_dwel_time , $vrd_rev2_stk  ,
                         $vramp_up_laststep  , $vramp_down_laststep ,$New_switch1,  $New_switch2 
      
                        ]);
      
                          //ends
                      }   
                      
                     //=============================================================================================
                      $dataJson = json_encode($dataArray);
                      // Use cURL to send data
                      $ch = curl_init('http://www.smirp.dyndns.org:81/new_cc_servo2_programs.php');
                      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                      curl_setopt($ch, CURLOPT_POST, true);
                      curl_setopt($ch, CURLOPT_POSTFIELDS, [
                          'data' => $dataJson
                      ]);

                     echo $response = curl_exec($ch);exit;

                              if(curl_errno($ch)) 
                              {
                                  echo 'cURL error: ' . curl_error($ch);
                              } 
                              else
                              {
                                  echo 'Response from server: ' . $response;
                              }
                    //==============================================================================================
      

                      return \App::make('redirect')->back();

                      //ends

              }

              //===========================================================================================================
              


 

          }                 

    }

}//end controller  
?>  