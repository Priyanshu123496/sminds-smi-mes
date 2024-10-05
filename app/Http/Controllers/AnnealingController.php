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
/*
        This controller is created for Annealing entry and showing record
        the functionality of this page are:

        - entry record of Annealing of material
        -datewise showing Annealing record
        -annealing Profile Detail

      Developer :1) Jagruti Gohel

@copyright of Super Metal Indurstries*/

class AnnealingController extends Controller
{
  
  //==========================================================================================================
  public function annealing_profileset_master(Request $request) 
  {
      
   
      

      if ($request->isMethod('get'))
         {
            $annealing_profiles_data        = DB::table('annealing_profile');
            $annealing_profiles_data        = $annealing_profiles_data->orderBy('profile_id','asc');
            $search_annealing_profiles_data = DB::table('annealing_profile')->get();
          
            $annealing_profiles_data        = $annealing_profiles_data->paginate(8);
         }
      else
         {
            //dd($request);

            $annealing_profiles_data        = DB::table('annealing_profile');
            $search_annealing_profiles_data = DB::table('annealing_profile')->get();
            if($request->profile_id !='')
            {
              $annealing_profiles_data->where('profile_id', $request->profile_id);
            }
          
            $annealing_profiles_data        = $annealing_profiles_data->paginate(8);
         
         }   
      return view('annealing_profileset.ajax', compact('annealing_profiles_data','search_annealing_profiles_data'));
  }

   //==========================================================================================================
   public function annealing_profileset_master_create(Request $request)
   {
        if ($request->isMethod('get'))
        {
          return view('annealing_profileset.form');
        }             
        else 
        {                    
              // $annealing_type = $request->annealing_type;
              // $profile        = $request->profile_cmb;

              // DB::table('annealing_type_m')->insert([
              //   'annealing_type' => $annealing_type,                      
              //   'p_value' =>$profile
              // ]);

              // return \App::make('redirect')->back();
              //dd($request);
              $sv1 = $request->e_sv1;
              $sv2 = $request->e_sv2;
              $sv3 = $request->e_sv3;
              $sv4 = $request->e_sv4;
              $sv5 = $request->e_sv5;
              $sv6 = $request->e_sv6;
              $sv7 = $request->e_sv7;
              $sv8 = $request->e_sv8;

              $out1 = $request->e_out1;
              $out2 = $request->e_out2;
              $out3 = $request->e_out3;
              $out4 = $request->e_out4;
              $out5 = $request->e_out5;
              $out6 = $request->e_out6;
              $out7 = $request->e_out7;
              $out8 = $request->e_out8;

              $soak2 = $request->st2;
              $soak4 = $request->st4;
              $soak6 = $request->st6;
              $soak8 = $request->st8;

              $ramp1 = $request->rt1;
              $ramp3 = $request->rt3;
              $ramp5 = $request->rt5;
              $ramp7 = $request->rt7;
  		
       
              DB::insert('insert into annealing_profile (Sv1,Ramp1,Out1,Sv2,Soak2,Out2,
                                                          Sv3,Ramp3,Out3,Sv4,Soak4,Out4,Sv5,Ramp5,Out5,
                                                          Sv6,Soak6,Out6,Sv7,Ramp7,Out7,Sv8, Soak8, Out8)
                                                          values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                                                          [$sv1,$ramp1,$out1,$sv2,$soak2,$out2,$sv3,$ramp3,$out3,
                                                          $sv4,$soak4,$out4,$sv5,$ramp5,$out5,$sv6,$soak6,$out6,$sv7,$ramp7,
                                                          $out7,$sv8,$soak8,$out8]);

              $last_inserted_anpid =  DB::getPdo()->lastInsertId();
              DB::table('annealing_profile')->where('profile_id' , $last_inserted_anpid)->update(['p_value'=> $last_inserted_anpid]);

  		        $data = [
                'profile_id' => $last_inserted_anpid,
                'Sv1' => $sv1,
                'Ramp1' => $ramp1,
                'Out1' => $out1,
                'Sv2' => $sv2,
                'Soak2' => $soak2,
                'Out2' => $out2,
                'Sv3' => $sv3,
                'Ramp3' => $ramp3,
                'Out3' => $out3,
                'Sv4' => $sv4,
                'Soak4' => $soak4,
                'Out4' => $out4,
                'Sv5' => $sv5,
                'Ramp5' => $ramp5,
                'Out5' => $out5,
                'Sv6' => $sv6,
                'Soak6' => $soak6,
                'Out6' => $out6,
                'Sv7' => $sv7,
                'Ramp7' => $ramp7,
                'Out7' => $out7,
                'Sv8' => $sv8,
                'Soak8' => $soak8,
                'Out8' => $out8
            ];           


            $localScriptUrl = 'http://www.smirp.dyndns.org:81/new_annealing_profile.php';
			  // Construct the command

            // Initialize cURL session
            $curl = curl_init();

            // Set cURL options
            curl_setopt_array($curl, [
              CURLOPT_URL => $localScriptUrl,
                CURLOPT_RETURNTRANSFER => true, // Return the response as a string
              CURLOPT_POST => true, // Use POST method
                CURLOPT_POSTFIELDS => http_build_query($data), // Set POST data             
            ]);

            $response = curl_exec($curl); 

              if ($response === false) {
                echo 'Curl error: ' . curl_error($curl);
              
                exit;
            } else {
                echo 'Response from server: ' . $response; 
            }
            curl_close($curl);

            return \App::make('redirect')->back();
              
        }
     
   }

   //==========================================================================================================
   public function annealing_profileset_master_update(Request $request,$id)
   {
   
    $selectedprofiledata = DB::table('annealing_profile')
                          ->where('profile_id', $id)
                          ->get();

      if($request->isMethod('get'))
        {
          return view('annealing_profileset.update' , compact('selectedprofiledata' , 'id'));
        }             
      else 
        {     

          $sv1 = $request->e_sv1;
          $sv2 = $request->e_sv2;
          $sv3 = $request->e_sv3;
          $sv4 = $request->e_sv4;
          $sv5 = $request->e_sv5;
          $sv6 = $request->e_sv6;
          $sv7 = $request->e_sv7;
          $sv8 = $request->e_sv8;
          $out1 = $request->e_out1;
          $out2 = $request->e_out2;
          $out3 = $request->e_out3;
          $out4 = $request->e_out4;
          $out5 = $request->e_out5;
          $out6 = $request->e_out6;
          $out7 = $request->e_out7;
          $out8 = $request->e_out8;
          $soak2 = $request->st2;
          $soak4 = $request->st4;
          $soak6 = $request->st6;
          $soak8 = $request->st8;
          $ramp1 = $request->rt1;
          $ramp3 = $request->rt3;
          $ramp5 = $request->rt5;
          $ramp7 = $request->rt7;

          
         
          DB::table('annealing_profile')
          ->where('profile_id', $id)
          ->update([
                  'Sv1'=>$sv1,'Ramp1'=>$ramp1,'Out1'=>$out1,
                  'Sv2'=>$sv2,'Soak2'=>$soak2,'Out2'=>$out2,
                  'Sv3'=>$sv3,'Ramp3'=>$ramp3,'Out3'=>$out3,
                  'Sv4'=>$sv4,'Soak4'=>$soak4,'Out4'=>$out4,
                  'Sv5'=>$sv5,'Ramp5'=>$ramp5,'Out5'=>$out5,
                  'Sv6'=>$sv6,'Soak6'=>$soak6,'Out6'=>$out6,
                  'Sv7'=>$sv7,'Ramp7'=>$ramp7,'Out7'=>$out7,
                  'Sv8'=>$sv8,'Soak8'=>$soak8,'Out8'=>$out8
                  ]);

                  $data = [
                    'profile_id' => $id,            
                    'Sv1' => $sv1,
                    'Ramp1' => $ramp1,
                    'Out1' => $out1,
                    'Sv2' => $sv2,
                    'Soak2' => $soak2,
                    'Out2' => $out2,
                    'Sv3' => $sv3,
                    'Ramp3' => $ramp3,
                    'Out3' => $out3,
                    'Sv4' => $sv4,
                    'Soak4' => $soak4,
                    'Out4' => $out4,
                    'Sv5' => $sv5,
                    'Ramp5' => $ramp5,
                    'Out5' => $out5,
                    'Sv6' => $sv6,
                    'Soak6' => $soak6,
                    'Out6' => $out6,
                    'Sv7' => $sv7,
                    'Ramp7' => $ramp7,
                    'Out7' => $out7,
                    'Sv8' => $sv8,
                    'Soak8' => $soak8,
                    'Out8' => $out8
                ];     
                
                $localScriptUrl = 'http://www.smirp.dyndns.org:81/edit_annealing_profile.php';
                // Construct the command
        
                    // Initialize cURL session
                    $curl = curl_init();
        
                    // Set cURL options
                    curl_setopt_array($curl, [
                      CURLOPT_URL => $localScriptUrl,
                        CURLOPT_RETURNTRANSFER => true, // Return the response as a string
                      CURLOPT_POST => true, // Use POST method
                        CURLOPT_POSTFIELDS => http_build_query($data), // Set POST data             
                    ]);
        
                    $response = curl_exec($curl); 
                    print_r($response);exit;
        
                      if ($response === false) {
                        echo 'Curl error: ' . curl_error($curl);
                      
                        exit;
                    } else {
                        echo 'Response from server: ' . $response; 
                    }
                    curl_close($curl);
                  

          return \App::make('redirect')->back();

        }
   }

   //==========================================================================================================
   public function annealing_profileset_master_delete($id)
   {
    DB::table('annealing_profile')->where('profile_id','=',$id)->delete();

    $localScriptUrl = "http://www.smirp.dyndns.org:81/delete_annealing_profileset_master.php?id=" . urlencode($id);

                      // Initialize cURL
                      $curl = curl_init();

                      // Set cURL options
                      curl_setopt_array($curl, [
                          CURLOPT_URL => $localScriptUrl,
                          CURLOPT_RETURNTRANSFER => true, // Return the response as a string
                          CURLOPT_FOLLOWLOCATION => true, // Follow any redirects
                      ]);

                      // Execute the cURL request
                      $response = curl_exec($curl);

                      // Check for cURL errors
                      if ($response === false) {
                          // cURL error occurred
                          $error = curl_error($curl);
                          echo "cURL Error: $error\n";
                      } else {
                          // Request was successful, output the response
                          echo "Response from local machine:\n";
                          echo $response;
                      }
   }
  //==========================================================================================================
  public function get_profile_data(request $request)
  {
    $annealing_master_id = intval($request->q);
    $annealing_type = DB::table('annealing_type_m')   
                      ->where('id',  $annealing_master_id)               
                      ->get(); 

    $annealing_profile_data = DB::table('annealing_profile')
                     ->where('p_value',  $annealing_type[0]->p_value )
                      ->get();                  

   
    echo "<div  class='table-responsive' style='width:100%;overflow:auto;border:1px solid #ddd'>";
    echo "<table class='table-bordered table-condensed' style='width:100%;line-height:7px;border:1px solid #ddd' cellpadding='0' cellspacing='0' style='text-align:right;overflow:auto;padding:0px;margin:0px'>";
    ?>
    <thead>
    <tr>
        <th>profile_id</th>
        <th>p_value</th>

        <th>Sv1</th>
        <th>Ramp1</th>
        <th>Out1</th>

        <th>Sv2</th>
        <th>Soak2</th>
        <th>Out2</th>

        <th>Sv3</th>
        <th>Ramp3</th>
        <th>Out3</th>

        <th>Sv4</th>
        <th>Soak4</th>
        <th>Out4</th>

        <th>Sv5</th>
        <th>Ramp5</th>
        <th>Out5</th>

        <th>Sv6</th>
        <th>Soak6</th>
        <th>Out6</th>

        <th>Sv7</th>
        <th>Ramp7</th>
        <th>Out7</th>

        <th>Sv8</th>
        <th>Soak8</th>
        <th>Out8</th>
  </tr>
  </thead>
  <tbody>
  <?php foreach($annealing_profile_data AS $key => $value)   {  ?>
                     
                     <tr>
                     
                      <td><?php echo $annealing_profile_data[$key]->profile_id ;  ?></td>
                      <td><?php echo $annealing_profile_data[$key]->p_value;  ?></td>

                      <td><?php echo $annealing_profile_data[$key]->Sv1 ;  ?></td>
                      <td><?php echo $annealing_profile_data[$key]->Ramp1 ;  ?></td>
                      <td><?php echo $annealing_profile_data[$key]->Out1 ;  ?></td>

                      <td><?php echo $annealing_profile_data[$key]->Sv2 ;  ?></td>
                      <td><?php echo $annealing_profile_data[$key]->Soak2 ;  ?></td>
                      <td><?php echo $annealing_profile_data[$key]->Out2 ;  ?></td>

                      <td><?php echo $annealing_profile_data[$key]->Sv3 ;  ?></td>
                      <td><?php echo $annealing_profile_data[$key]->Ramp3 ;  ?></td>
                      <td><?php echo $annealing_profile_data[$key]->Out3 ;  ?></td>

                      <td><?php echo $annealing_profile_data[$key]->Sv4 ;  ?></td>
                      <td><?php echo $annealing_profile_data[$key]->Soak4;  ?></td>
                      <td><?php echo $annealing_profile_data[$key]->Out4 ;  ?></td>

                      <td><?php echo $annealing_profile_data[$key]->Sv5 ;  ?></td>
                      <td><?php echo $annealing_profile_data[$key]->Ramp5 ;  ?></td>
                      <td><?php echo $annealing_profile_data[$key]->Out5 ;  ?></td>

                      <td><?php echo $annealing_profile_data[$key]->Sv6 ;  ?></td>
                      <td><?php echo $annealing_profile_data[$key]->Soak6 ;  ?></td>
                      <td><?php echo $annealing_profile_data[$key]->Out6 ;  ?></td>

                      <td><?php echo $annealing_profile_data[$key]->Sv7 ;  ?></td>
                      <td><?php echo $annealing_profile_data[$key]->Ramp7 ;  ?></td>
                      <td><?php echo $annealing_profile_data[$key]->Out7 ;  ?></td>

                      <td><?php echo $annealing_profile_data[$key]->Sv8 ;  ?></td>
                      <td><?php echo $annealing_profile_data[$key]->Soak8 ;  ?></td>
                      <td><?php echo $annealing_profile_data[$key]->Out8 ;  ?></td>
                  </tr> 
                  <?php } ?>
  </tbody>

   <?php

    echo '</table></div>';

  }
  //================================================================================
  public function profile_load(request $request)
  {
      $profiles = DB::table('annealing_profile')
      ->get();

      $annealing_type = DB::table('annealing_type_m')                  
              ->get();      
              
      $annealing_profile_load_data = DB::table('annealing_profile_load')
                                      ->leftjoin('annealing_type_m', 'annealing_profile_load.annealing_profile_master_id', '=', 'annealing_type_m.id')
                                      ->leftjoin('annealing', 'annealing_profile_load.annealing_id' , '=', 'annealing.an_id' )
                                      ->select(
                                        'annealing_profile_load.*',
                                        DB::raw("COALESCE(annealing_type_m.annealing_type, 'NA') AS annealing_type"),
                                        'annealing.profile_id'
                                      )
                                      ->orderby('annealing_profile_load.id' , 'desc')
                                      ->get();

      if ($request->isMethod('get'))
      {
        return view('Annealing.profile_load' , compact('profiles' , 'annealing_type' , 'annealing_profile_load_data'));
      } 
      else
      {

        //Fetch current annealing id
        $annealing_started_data = DB::table('annealing')
                                  ->where('status', 'started')
                                  ->orderby('an_id','DESC')
                                  ->take(1)
                                  ->get();
        
        if(count( $annealing_started_data) > 0)
        {
          $current_annealing_id = $annealing_started_data[0]->an_id;
        }
        else
        {
          $current_annealing_id = 0;
        }

        
       
        //submit current chosen profile
        $annealing_profile_master_id = $request->annealing_profile_master_cmb;

        DB::table('annealing_profile_load')->insert([
          'annealing_id' => $current_annealing_id,                      
          'annealing_profile_master_id' => $annealing_profile_master_id             // this is primary of master table annealing_type_m
        ]);

        
       //from master
        $annealing_type = DB::table('annealing_type_m')  
        ->where('id' , $annealing_profile_master_id)             
        ->get();

         $p_value =  $annealing_type[0]->p_value; 

        //get data from annealing profile
        $an_profile = DB::table('annealing_profile')
                                      ->where('p_value',$p_value)
                                      ->first();
               
                $s_profile = 9; //the value to write to default register
                $sv1   =$an_profile->Sv1;
                $ramp1 =$an_profile->Ramp1;
                $out1  =$an_profile->Out1;
                $sv2   =$an_profile->Sv2;
                $soak2 =$an_profile->Soak2;
                $out2  =$an_profile->Out2;
                $sv3   =$an_profile->Sv3;
                $ramp3 =$an_profile->Ramp3;
                $out3  =$an_profile->Out3;
                $sv4   =$an_profile->Sv4;
                $soak4 =$an_profile->Soak4;
                $out4  =$an_profile->Out4;
                $sv5   =$an_profile->Sv5;
                $ramp5 =$an_profile->Ramp5;
                $out5  =$an_profile->Out5;
                $sv6   =$an_profile->Sv6;
                $soak6 =$an_profile->Soak6;
                $out6  =$an_profile->Out6;
                $sv7   =$an_profile->Sv7;
                $ramp7 =$an_profile->Ramp7;
                $out7  =$an_profile->Out7;
                $sv8   =$an_profile->Sv7;
                $soak8 =$an_profile->Soak8;
                $out8  =$an_profile->Out8;


        //Call local python script through dyndns

        $localScriptUrl = 'http://www.smirp.dyndns.org:81/annealing_profile_write.php';
			  // Construct the command

			  $command = "C:\Python312\python C:\Users\admin\PycharmProjects\pymodbus_annealing_profile_write\annealing_profile_write.py $s_profile $sv1 $ramp1 $out1 $sv2 $soak2 $out2 $sv3 $ramp3 $out3 $sv4 $soak4 $out4 $sv5 $ramp5 $out5 $sv6 $soak6 $out6 $sv7 $ramp7 $out7 $sv8 $soak8 $out8";

        // Prepare POST data
        //$postData = ['command' => $command];

        $postData = [
          'command' => $command,
          'annealing_id' => $current_annealing_id,
          'annealing_profile_master_id' => $annealing_profile_master_id
       ];

            // Initialize cURL session
            $curl = curl_init();

            // Set cURL options
            curl_setopt_array($curl, [
              CURLOPT_URL => $localScriptUrl,
                CURLOPT_RETURNTRANSFER => true, // Return the response as a string
              CURLOPT_POST => true, // Use POST method
                CURLOPT_POSTFIELDS => http_build_query($postData), // Set POST data
              CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'], // Set content type
            ]);

            // Execute cURL request
            $response = curl_exec($curl);

            // Check for cURL errors
            if ($response === false)
                    {
                  // cURL error occurred
                $error = curl_error($curl);
                echo "cURL Error: $error\n";
              }
                  else {
                // Request was successful, output the response
                echo "Response from local machine:\n";
                echo $response;
                }

            // Close cURL session
           curl_close($curl);
         
       

         // if annealing is started then updated current loaded profile
         if($current_annealing_id > 0)
           {
            DB::table('annealing')           
            ->where('an_id', $current_annealing_id)
            ->update(['profile_id' => $p_value]);            
           }

         // return \App::make('redirect')->back();

         $msg = " तपाई प्रोफाइल लोड हो गया ";
        echo "<script type='text/javascript'>alert('$msg');</script>";


        $profiles = DB::table('annealing_profile')
        ->get();
  
        $annealing_type = DB::table('annealing_type_m')                  
                ->get();      
                
                $annealing_profile_load_data = DB::table('annealing_profile_load')
                ->leftjoin('annealing_type_m', 'annealing_profile_load.annealing_profile_master_id', '=', 'annealing_type_m.id')
                ->leftjoin('annealing', 'annealing_profile_load.annealing_id' , '=', 'annealing.an_id' )
                ->select(
                  'annealing_profile_load.*',
                  DB::raw("COALESCE(annealing_type_m.annealing_type, 'NA') AS annealing_type"),
                  'annealing.profile_id'
                )
                ->orderby('annealing_profile_load.id' , 'desc')
                ->get();

         return view('Annealing.profile_load' , compact('profiles' , 'annealing_type' , 'annealing_profile_load_data'));


      }  

  }

  //=================================================================================================================

  public function annealing_master(request $request)
  {
      

      //dd($request);
      $profiles = DB::table('annealing_profile')
      ->get();
           
      if ($request->isMethod('get'))
              {
               
                  $annealing_types        = DB::table('annealing_type_m');
                  $annealing_types        = $annealing_types->orderBy('id','asc');
                  $search_annealing_types = $annealing_types;
                  $annealing_types        = $annealing_types->paginate(8);
                return view('annealing_master.ajax', compact('profiles','annealing_types','search_annealing_types'));
              }
         else{
                  //dd($request);
                
                  // "submit" => "Display"
                  // "search_type" => "half_hard"
                  // "profile_id" => null
                  $annealing_types        = DB::table('annealing_type_m');
                  $search_annealing_types = $annealing_types;
                  if($request->search_type !='')
                  {
                    $annealing_types->where('annealing_type','like','%'.$request->search_type.'%');
                  }
                  if($request->profile_id !='')
                  {
                    $annealing_types->where('p_value','=',''.$request->profile_id.'');
                  }
                  $annealing_types        = $annealing_types->paginate(8);
                  return view('annealing_master.ajax', compact('profiles','annealing_types','search_annealing_types'));
             }       
  }

  //==========================================================================================================

  public function annealing_master_create(Request $request) //function for creating composition
      {       

        $profiles =  DB::table('annealing_profile')
        ->whereNotIn('p_value', function($query) {
            $query->select('p_value')
                  ->from('annealing_type_m');
        })
        ->get();

        $annealing_type = DB::table('annealing_type_m')                  
                          ->get();            
       
         
          if ($request->isMethod('get'))
              {
                return view('annealing_master.form' , compact('profiles' , 'annealing_type'));
              }             
          else 
              {                    
                    $annealing_type = $request->annealing_type;
                    $profile        = $request->profile_cmb;

                    DB::table('annealing_type_m')->insert([
                      'annealing_type' => $annealing_type,                      
                      'p_value' =>$profile
                    ]);

                   

                    //insert into local database 
                    
                    
                    $localScriptUrl = "http://www.smirp.dyndns.org:81/new_annealing_type_m.php?annealing_type=" . urlencode($annealing_type) . "&p_value=" . urlencode($profile);

                      // Initialize cURL
                      $curl = curl_init();

                      // Set cURL options
                      curl_setopt_array($curl, [
                          CURLOPT_URL => $localScriptUrl,
                          CURLOPT_RETURNTRANSFER => true, // Return the response as a string
                          CURLOPT_FOLLOWLOCATION => true, // Follow any redirects
                      ]);

                      // Execute the cURL request
                      $response = curl_exec($curl);

                      // Check for cURL errors
                      if ($response === false) {
                          // cURL error occurred
                          $error = curl_error($curl);
                          echo "cURL Error: $error\n";
                      } else {
                          // Request was successful, output the response
                          echo "Response from local machine:\n";
                          echo $response;
                      }
                    
                    // Close cURL session
                    curl_close($curl);
                    
                    return \App::make('redirect')->back();
              }
      } 
  //====================================================================================================================
  public function annealing_master_update(Request $request,$id) //function for creating composition
      {       
        
        $annealing_type = DB::table('annealing_type_m')
                          ->where('id', $id)
                          ->get();

        $current_rec_pval = $annealing_type[0]->p_value;                

        // $profiles = DB::table('annealing_profile')
        //                   ->get();       
        $profiles = DB::table('annealing_profile')
                    ->whereNotIn('p_value', function($query) {
                        $query->select('p_value')
                              ->from('annealing_type_m');
                    })
                    ->orWhere('p_value', $current_rec_pval)
                    ->get();           
         
          if ($request->isMethod('get'))
              {
                return view('annealing_master.update' , compact('profiles' , 'id' , 'annealing_type'));
              }             
          else 
              {                    
                    $annealing_type = $request->annealing_type;
                    $profile        = $request->profile_cmb;

                    DB::table('annealing_type_m')
                    ->where('id', $id)
                    ->update([
                      'annealing_type' => $annealing_type,                      
                      'p_value' =>$profile
                    ]);

                     //insert into local database 

                     $localScriptUrl = "http://www.smirp.dyndns.org:81/edit_annealing_type_m.php?annealing_type=" . urlencode($annealing_type) . "&p_value=" . urlencode($profile) . "&id=" . urlencode($id);
                    
                     // Initialize cURL
                     $curl = curl_init();

                     // Set cURL options
                     curl_setopt_array($curl, [
                         CURLOPT_URL => $localScriptUrl,
                         CURLOPT_RETURNTRANSFER => true, // Return the response as a string
                         CURLOPT_FOLLOWLOCATION => true, // Follow any redirects
                     ]);

                     // Execute the cURL request
                     $response = curl_exec($curl);

                     // Check for cURL errors
                     if ($response === false) {
                         // cURL error occurred
                         $error = curl_error($curl);
                         echo "cURL Error: $error\n";
                     } else {
                         // Request was successful, output the response
                         echo "Response from local machine:\n";
                         echo $response;
                     }
                   
                   // Close cURL session
                   curl_close($curl);



                    return \App::make('redirect')->back();
                    
              }
        }       
  //===================================================================================================================
  public function annealing_master_delete($id)
  {
    DB::table('annealing_type_m')->where('id','=',$id)->delete();

    $localScriptUrl = "http://www.smirp.dyndns.org:81/delete_annealing_master.php?id=" . urlencode($id);

                      // Initialize cURL
                      $curl = curl_init();

                      // Set cURL options
                      curl_setopt_array($curl, [
                          CURLOPT_URL => $localScriptUrl,
                          CURLOPT_RETURNTRANSFER => true, // Return the response as a string
                          CURLOPT_FOLLOWLOCATION => true, // Follow any redirects
                      ]);

                      // Execute the cURL request
                      $response = curl_exec($curl);

                      // Check for cURL errors
                      if ($response === false) {
                          // cURL error occurred
                          $error = curl_error($curl);
                          echo "cURL Error: $error\n";
                      } else {
                          // Request was successful, output the response
                          echo "Response from local machine:\n";
                          echo $response;
                      }
  }            
  //====================================================================================================================
 public function cannealing(request $request)
 {
   
    header("refresh: 60");
    $pending_mso = 0;
    $batch_last    = 0;
    $total_casted_wt = 0;
    $CASTING_STATUS_PREV = 0;
    $Total_Kg_Casted = 0;
    $prev_reset = 0 ;
    $MELTING_ID = 0;
    $MELTING_ID_last = 0;
    $Batch_No = 0 ;
    $Grade = 0 ;
    $flag = 0;
   // $tempid = 889;
   error_reporting(0);
    //------------------------------- annealing data started ---------------------------------------------------------
    $annealing_data = DB::table('annealing')
                             //->where('status','started')
                             ->orderBy('an_id' , 'DESC')
                             ->take(1)
                             ->get();
    if(count($annealing_data) > 0)
      {
        $flag=1;
      }

    //================================ annealing profile =======================================================
     
      $sql_melting   =  DB::table('melting_batch_wt')
      ->orderBy('melting_ba_wid' , 'DESC')
      ->take(1)
      ->get();

      if(count($sql_melting ))
      {
      $last_Total_Kg_Melted =  $sql_melting[0]->total_kg;
      $batch_last           =  $sql_melting[0]->batch_no;
      $last_compo           =  $sql_melting[0]->compo;
      }

      $sql_casted_wt =  DB::table('casted_weight')
      ->where('melting_no', $batch_last)
      ->get();


      if(count($sql_casted_wt))
      {
      $total_casted_wt = $sql_casted_wt[0]->coil_wt + $total_casted_wt;
      }

      $sql6 =  DB::table('alarm_set')
      ->orderBy('TIME_A' , 'DESC')
      ->take(1)
      ->get();

      $CASTING_STATUS    = $sql6[0]->CASTING_STATUS;
      $reset             = $sql6[0]->RESET_STATUS;
    //  $ANNEALING_PROFILE = $sql6[0]->ANNEALING_PROFILE;

     $new_annealing_profile_id = $annealing_data[0]->profile_id;


     $fetch_annealing_profile = DB::table('annealing_profile_map')
                                ->where('profile_id', $new_annealing_profile_id )
                                ->get();

     $ANNEALING_PROFILE  =  $fetch_annealing_profile[0]->hardness;



    $sql3 = DB::table('melting_temperature_data_5sec')
            ->orderBy('TIME_MTD' , 'DESC')
            ->take(1)
            ->get();



    //===============================annealing obit table======================================================
    $annealing_bit_data  =  DB::table('annealing_bit_data')
                            ->take(1)
                            ->get();

    //===============================graph code starts here=======================================================
     //Anjali Omkar:SMI-132: Fetch an_id column  from db.annealing table instead of An_no
    $AllAnnealingNosArray = DB::table('annealing')
                     ->select('An_no','an_id' , 'date' , 'Heat_on_Time' , 'Heat_off_Time' , 'status' )
                     ->where('an_id', '>' , '0' )
                     ->whereIn('an_id', function ($query) {
                      $query->select('ANNEALING_ID')->from('melting_temperature_data');
                       })
                     ->orderBy('date' , 'DESC')
                     ->orderBy('an_id' , 'DESC')
                     ->take(1)
                     ->get();
    $i = 0;
    $AnnealingPvarr = array();
    $numsarr =array();
    $Timearr = array();


    $tempAnNo  =   $AllAnnealingNosArray[0]->An_no;
    $tempan_id =   $AllAnnealingNosArray[0]->an_id;

    $AnnealingStatus = $AllAnnealingNosArray[0]->status;

    $MaxRecID        = DB::select(DB::raw("SELECT MAX(`id`) as 'MAXID' , MIN(id) AS 'MINID' FROM `melting_temperature_data` WHERE ANNEALING_ID =".$tempan_id.""));
    $fetched_maxid   = $MaxRecID[0]->MAXID;
    $fetched_minid   = $MaxRecID[0]->MINID;

    $FetchMINRecTime = DB::table('melting_temperature_data')
                       ->where('id', $fetched_minid)
                       ->get();

    $MinRecTime      =  $FetchMINRecTime[0]->TIME_MTD;

    $FetchMaxRecTime = DB::table('melting_temperature_data')
                       ->where('id', $fetched_maxid)
                       ->get();
    $MaxRecTimeARR   =  $splitarr = explode(" ", $FetchMaxRecTime[0]->TIME_MTD);

    $MaxRecTime      =  $MaxRecTimeARR[1];


        $datetime1       = new DateTime($MinRecTime);
        $datetime2       = new DateTime($FetchMaxRecTime[0]->TIME_MTD);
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

          $difference =  $timespan_txt ;



    /* if($AllAnnealingNosArray[0]->Heat_on_Time !='' &&  $AllAnnealingNosArray[0]->Heat_off_Time !='')
    {

        $coloncounter = substr_count($AllAnnealingNosArray[0]->Heat_on_Time, ":");

        if($coloncounter > 1)
        {
          $AllAnnealingNosArray[0]->Heat_on_Time = $AllAnnealingNosArray[0]->Heat_on_Time;
        }
        else
        {
          $AllAnnealingNosArray[0]->Heat_on_Time = $AllAnnealingNosArray[0]->Heat_on_Time.":00";
        }

        $datetime1       = new DateTime($AllAnnealingNosArray[0]->Heat_on_Time);
        $datetime2       = new DateTime($AllAnnealingNosArray[0]->Heat_off_Time);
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

          $difference =  $timespan_txt ;


    }
    else
    {
      $coloncounter = substr_count($AllAnnealingNosArray[0]->Heat_on_Time, ":");

      if($coloncounter > 1)
      {
        $AllAnnealingNosArray[0]->Heat_on_Time = $AllAnnealingNosArray[0]->Heat_on_Time;
      }
      else
      {
        $AllAnnealingNosArray[0]->Heat_on_Time = $AllAnnealingNosArray[0]->Heat_on_Time.":00";
      }

      $Heat_on_Time     = $AllAnnealingNosArray[0]->Heat_on_Time ; //strtotime($AllAnnealingNosArray[0]->Heat_on_Time);
      $Current_Rec_Time = $MaxRecTime; //strtotime($MaxRecTime);

        $datetime1       = new DateTime($Heat_on_Time);
        $datetime2       = new DateTime($Current_Rec_Time);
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

          $difference =  $timespan_txt ;




    } */

    $TimeStampQry =  DB::table('melting_temperature_data')
    ->select('TIME_MTD' )
    ->where('ANNEALING_ID' , $tempan_id)
    ->get();

    $AnnealingSVQry =  DB::table('melting_temperature_data')
    ->select('ANNEALING_SV' )
    ->where('ANNEALING_ID' , $tempan_id)
    ->get();


    $AnnealingPVQry =  DB::table('melting_temperature_data')
                        ->select('ANNEALING_PV' )
                        ->where('ANNEALING_ID' , $tempan_id)
                        ->get();

    $AnnealingPVQry2    = DB::table('melting_temperature_data')
                          ->where('ANNEALING_ID' , $tempan_id)
                          ->get();

    $tempcnt        = count($AnnealingPVQry2);
    $maxvaluelimit  = (int)$tempcnt;


    $tempannealingvalsarr = [];
    $temp_timeframearr    = [];

    foreach($AnnealingPVQry as $key => $value)
       {

         $tempannealingvalsarr[] =   $value->ANNEALING_PV;
       }

    foreach($TimeStampQry as $key => $value)
      {
        $splitarr = explode(" ", $value->TIME_MTD);
        $temp_timeframearr[] =  $splitarr[1];
      }

    $AnnealingPvarr[$tempAnNo] =  $tempannealingvalsarr;

    for($i= 0 ; $i <=  $maxvaluelimit ; $i++)
          {
            if($i != 0)
            {
              $xaxisvals[] = $i * 5;
            }
            else
            {
              $xaxisvals[] = $i;
            }
          }



    //===============================graph code ends here=================================

    return view('Annealing.cannealing' , compact('FetchMaxRecTime','fetch_annealing_profile','AnnealingStatus','temp_timeframearr','AnnealingSVQry','TimeStampQry','total_casted_wt','sql_melting','Grade','Batch_No','pending_mso' , 'sql_melting' , 'sql3' , 'sql6' , 'annealing_bit_data','annealing_data','flag' , 'AnnealingPvarr' , 'xaxisvals' , 'difference'));
 }

//function added by anjali omkar:17/3/2022:overall process meaningful messages : SMI-31
public function overallprocess(request $request)
{
     header("refresh: 60");
    if($request->isMethod('get'))
    {
      error_reporting(0);
      $batch_last    = 0;
      $total_casted_wt = 0;
      $CASTING_STATUS_PREV = 0;
      $Total_Kg_Casted = 0;
      $prev_reset = 0 ;
      $MELTING_ID = 0;
      $MELTING_ID_last = 0;
      $Batch_No = 0 ;
      $Grade = 0 ;
      date_default_timezone_set('Asia/Calcutta');

      $sql_melting   =  DB::table('melting_batch_wt')         // actual melting table data
                        ->orderBy('melting_ba_wid' , 'DESC')
                        ->take(1)
                        ->get();

      $sql_batchno  =   DB::table('melting')         // actual melting table data
                        ->orderBy('Batch_No' , 'DESC')
                        ->take(1)
                        ->get();
      $Batch_No =  $sql_batchno[0]->Batch_No ;
      $Grade    =  $sql_batchno[0]->id;

      if(count($sql_melting ))
         {
            $last_Total_Kg_Melted =  $sql_melting[0]->total_kg;
            $batch_last           =  $sql_melting[0]->batch_no;
            $last_compo           =  $sql_melting[0]->compo;

         }


      //Anjali Omkar : 10-5-2022 : SMI -135 : change formaula to calculate total casted weight

      /* $sql_casted_wt =  DB::table('casted_weight')
         ->where('melting_no', $batch_last)
         ->get();


      if(count($sql_casted_wt))
      {
      $total_casted_wt = $sql_casted_wt[0]->coil_wt + $total_casted_wt;
      } */


      $sql_casted_wt   = DB::table('melting')
                      ->select(DB::raw('SUM(Total_Kg_Casted) as Total_Kg_Casted'))
                      ->groupBy('Batch_No')
                      ->where('Batch_No' , $batch_last)
                      ->get();


                      if(count($sql_casted_wt) > 0)
                      {
                        $total_casted_wt =  $sql_casted_wt[0]->Total_Kg_Casted;
                      }
                      else
                      {
                        $total_casted_wt = 0;
                      }


      $sql6 =  DB::table('alarm_set')
      ->orderBy('TIME_A' , 'DESC')
      ->take(1)
      ->get();

      $CASTING_STATUS    = $sql6[0]->CASTING_STATUS;
			$reset             = $sql6[0]->RESET_STATUS;
			$ANNEALING_PROFILE = $sql6[0]->ANNEALING_PROFILE;


        $sum=0;

     // if($CASTING_STATUS != $CASTING_STATUS_PREV)
	   // {//1
       // if($CASTING_STATUS_PREV == 0 && $CASTING_STATUS == 1)

       if($CASTING_STATUS == 1)
        { //2
              $sql2 = DB::table('coiler_data')
                    ->orderBy('TIME__C' , 'DESC')
                    ->take(1)
                    ->get();

              $rem_WEIGHT =  $sql2[0]->TOTAL_WEIGHT;

              if($prev_reset == 0)
                {
                    $sum = $Total_Kg_Casted + $rem_WEIGHT;

                    DB::table('melting')
                      ->where('id', $MELTING_ID)
                      ->update([
                              'Total_Kg_Casted'=> $sum
                              ]);
                }
                elseif($prev_reset == 1 )
                {

                  $sum = $last_Total_Kg_Casted + $rem_WEIGHT;

                  DB::table('melting')
                  ->where('id', $MELTING_ID_last)
                  ->update([
                          'Total_Kg_Casted'=> $sum
                          ]);

                }

        } //2
        else if($CASTING_STATUS == 0)
		    { //2
                  $sql2 = DB::table('coiler_data')
                  ->orderBy('TIME__C' , 'DESC')
                  ->take(1)
                  ->get();

                  $rem_WEIGHT = floatval($sql2[0]->TOTAL_WEIGHT);

                  $sum = $Total_Kg_Casted + $rem_WEIGHT;

                  DB::table('melting')
                  ->where('id', $MELTING_ID)
                  ->update([
                          'Total_Kg_Casted'=> $sum
                          ]);
        } //2

     // }//1

      $sql_casting_water_parameters =  DB::table('melting_water_data_5sec')
                                        ->orderBy('TIME_WD' , 'DESC')
                                        ->take(1)
                                        ->get();

      //=====================display alarm vals melting water data 5sec table code starts here ====
      $MeltwtrData5sec_alarmcode = DB::table('melting_water_data_5sec')
                                  ->orderBy('TIME_WD' , 'DESC')
                                  ->take(1)
                                  ->get();

      //====================display alarm vals melting water data 5sec table code ends here =======



      $sql_weight_of_casted_wire    =  DB::table('coiler_data_5sec')
                                      ->orderBy('TIME__C' , 'DESC')
                                      ->take(1)
                                      ->get();
      $sql_alarm =     DB::table('coiler_data')
                        ->orderBy('TIME__C' , 'DESC')
                        ->take(1)
                        ->get();

      $sql3 = DB::table('melting_temperature_data_5sec')
                                ->orderBy('TIME_MTD' , 'DESC')
                                ->take(1)
                                ->get();
      $annealing_bit_data  =  DB::table('annealing_bit_data')
                              ->take(1)
                              ->get();



      $fetched_al1_led = $annealing_bit_data[0]->al1_led;
      $fetched_al2_led = $annealing_bit_data[0]->al2_led;
      $fetched_uuu1    = $annealing_bit_data[0]->uuu1;
      $fetched_nnn1    = $annealing_bit_data[0]->nnn1;
      $annealing_bit_dataid = $annealing_bit_data[0]->id;

      $last_mail_sent_timestamp = $annealing_bit_data[0]->mail_sent_timestamp;

      if($fetched_al1_led == 1 || $fetched_al2_led == 1 || $fetched_uuu1 == 1  ||  $fetched_nnn1 == 1)
        {
          $comment = "Hello !

          <br>Following error(s) has/have occured . Please check the  error details:";
          if($fetched_al1_led == 1)
          {
          $comment.= "<br>Alarm 1 lamp : ".$fetched_al1_led." - : Alarm 1 is ON / active";
          }

          if($fetched_al2_led == 1)
          {
          $comment.= "<br>Alarm 2 lamp : ".$fetched_al1_led." Alarm 2 is ON / active";
          }

          if($fetched_uuu1 == 1)
          {
          $comment.= "<br>uuu1 : ".$fetched_uuu1."  PV exceeds Upper Set Point Limit";
          }

          if($fetched_nnn1 == 1)
          {
          $comment.= "<br>nnn1 ".$fetched_nnn1."  PV under Lower Set Point Limit";
          }

          $subject = "Annealing Error Message(s)";
        
          //$headers = "From: crmteam.smi@gmail.com" . "\r\n";
          $headers = "From: info@supermetalind.com" . "\r\n";

          $data=array(
            'to_email'=>'sfapps.smi@gmail.com',
            //'to_email'=>'officialanjaliomkar2016@gmail.com',
            'messages'=>$comment,
            'subject'=>$subject

          );



          //every 15 minutes send a mail

          date_default_timezone_set('Asia/Calcutta');


          $timedifference = 0;  $from_time = ''; $to_time = '';

          if($last_mail_sent_timestamp != '')
           {
            $from_time      = strtotime($last_mail_sent_timestamp);
            $to_time        = strtotime(now());
            $timedifference = round(abs($to_time - $from_time) / 60 , 2); // time in minutes
           }
          // $temp = now();
          // echo '<script>alert('.$temp.')</script>';
         //  echo '<script>alert('.$from_time.')</script>';
          // echo '<script>alert('.$timedifference.')</script>';

          try
          {
              if($last_mail_sent_timestamp == '' || $timedifference > 15)
                {
                      Mail::Send('DispatchMail.post_mail_body', $data ,function($message) use ($data)
                          {
                            $message->to($data['to_email']);
                            $message->subject($data['subject']);
                            $message->from('devteam.sminds@gmail.com');
                          });

                    $currenttime =  now();
                    $updateMailSentTimestampQry = //date("Y-m-d,h:m:s")
                    DB::table('annealing_bit_data')
                    ->where('id',$annealing_bit_dataid)
                    ->update([
                                'mail_sent_timestamp'=>$currenttime
                            ]);
                }


          } catch (\Exception $e)
          {
               echo "<script>alert(".$e.")</script>" ;//"<script>alert('SMTP error')</script>";
          }
        }


      $pending_mso = 0;

      return view('Annealing.overall_process', compact('sql6','last_compo','last_Total_Kg_Melted','annealing_bit_data','pending_mso' , 'last_Total_Kg_Melted' , 'batch_last' , 'last_compo' , 'Grade' ,'Batch_No' , 'CASTING_STATUS' , 'reset' , 'ANNEALING_PROFILE' ,'batch_last' , 'total_casted_wt' , 'CASTING_STATUS_PREV' , 'Total_Kg_Casted' , 'prev_reset' , 'MELTING_ID' , 'MELTING_ID_last' ,'sql_casting_water_parameters' ,'sql_weight_of_casted_wire','sql_alarm' ,'sql3' , 'MeltwtrData5sec_alarmcode'));
    }
    else
    {

    }
}

//========================================================================================================
public function melting_data_process(request $request)
{
     error_reporting(0);
     header("refresh: 60");
    if($request->isMethod('get'))
    {
      $batch_last    = 0;
      $total_casted_wt = 0;
      $CASTING_STATUS_PREV = 0;
      $Total_Kg_Casted = 0;
      $prev_reset = 0 ;
      $MELTING_ID = 0;
      $MELTING_ID_last = 0;
      $Batch_No = 0 ;
      $Grade = 0 ;
      $CASTING_STATUS = 0;
      date_default_timezone_set('Asia/Calcutta');

      $sql_melting   =  DB::table('melting_batch_wt')         // actual melting table data
                        ->orderBy('melting_ba_wid' , 'DESC')
                        ->take(1)
                        ->get();

      $sql_batchno   =   DB::table('melting')
                        ->orderBy('id' , 'DESC')
                        ->take(1)
                        ->get();

      $Batch_No =  $sql_batchno[0]->id ;
      $textstatus = $sql_batchno[0]->status;

      if($textstatus == 'started' || $textstatus == 'Started')
      {
         $CASTING_STATUS    =1;
      }

      $manual_casted_weight =  DB::table('casted_weight')
                              ->select(DB::raw('SUM(coil_wt) as total_kg_casted_manual'))
                              ->groupBy('melting_no')
                              ->where('melting_no', $Batch_No)
                              ->get();


      if(count($sql_melting ))
         {
            $last_Total_Kg_Melted =  $sql_melting[0]->total_kg;
            $batch_last           =  $sql_melting[0]->batch_no;
            $last_compo           =  $sql_melting[0]->compo;
         }


      /* $sql_casted_wt   = DB::table('melting')
                      ->select(DB::raw('SUM(Total_Kg_Casted) as Total_Kg_Casted'))
                      ->groupBy('Batch_No')
                      ->where('Batch_No' , $batch_last)
                      ->get();


      $total_casted_wt =  $sql_casted_wt[0]->Total_Kg_Casted; */

      $sql_casted_wt   = DB::table('melting')
                      ->select(DB::raw('SUM(Total_Kg_Casted) as Total_Kg_Casted'))
                      ->groupBy('Batch_No')
                      ->where('Batch_No' , $batch_last)
                      ->get();


                      if(count($sql_casted_wt) > 0)
                      {
                        $total_casted_wt =  $sql_casted_wt[0]->Total_Kg_Casted;
                      }
                      else
                      {
                        $total_casted_wt = 0;
                      }


      $sql6 =  DB::table('alarm_set')
      ->orderBy('TIME_A' , 'DESC')
      ->take(1)
      ->get();

     // $CASTING_STATUS    = $sql6[0]->CASTING_STATUS;
			$reset             = $sql6[0]->RESET_STATUS;
			$ANNEALING_PROFILE = $sql6[0]->ANNEALING_PROFILE;


        $sum=0;


       if($CASTING_STATUS == 1)
        { //2
              $sql2 = DB::table('coiler_data')
                    ->orderBy('TIME__C' , 'DESC')
                    ->take(1)
                    ->get();

              $rem_WEIGHT =  $sql2[0]->TOTAL_WEIGHT;

              if($prev_reset == 0)
                {
                    $sum = $Total_Kg_Casted + $rem_WEIGHT;

                    DB::table('melting')
                      ->where('id', $MELTING_ID)
                      ->update([
                              'Total_Kg_Casted'=> $sum
                              ]);
                }
                elseif($prev_reset == 1 )
                {

                  $sum = $last_Total_Kg_Casted + $rem_WEIGHT;

                  DB::table('melting')
                  ->where('id', $MELTING_ID_last)
                  ->update([
                          'Total_Kg_Casted'=> $sum
                          ]);

                }

        } //2
        else if($CASTING_STATUS == 0)
		    { //2
                  $sql2 = DB::table('coiler_data')
                  ->orderBy('TIME__C' , 'DESC')
                  ->take(1)
                  ->get();

                  $rem_WEIGHT = floatval($sql2[0]->TOTAL_WEIGHT);

                  $sum = $Total_Kg_Casted + $rem_WEIGHT;

                  DB::table('melting')
                  ->where('id', $MELTING_ID)
                  ->update([
                          'Total_Kg_Casted'=> $sum
                          ]);
        } //2



      $sql_casting_water_parameters =  DB::table('melting_water_data_5sec')
                                        ->orderBy('TIME_WD' , 'DESC')
                                        ->take(1)
                                        ->get();

      //=====================display alarm vals melting water data 5sec table code starts here ====
      $MeltwtrData5sec_alarmcode = DB::table('melting_water_data_5sec')
                                  ->orderBy('TIME_WD' , 'DESC')
                                  ->take(1)
                                  ->get();

      //====================display alarm vals melting water data 5sec table code ends here =======



      $sql_weight_of_casted_wire    =  DB::table('coiler_data_5sec')
                                      ->orderBy('TIME__C' , 'DESC')
                                      ->take(1)
                                      ->get();
      $sql_alarm =     DB::table('coiler_data')
                        ->orderBy('TIME__C' , 'DESC')
                        ->take(1)
                        ->get();

      $sql3 = DB::table('melting_temperature_data_5sec')
                                ->orderBy('TIME_MTD' , 'DESC')
                                ->take(1)
                                ->get();
      $annealing_bit_data  =  DB::table('annealing_bit_data')
                              ->take(1)
                              ->get();




      $pending_mso = 0;

      return view('Annealing.melting_data_process', compact('sql_batchno' , 'manual_casted_weight','sql6','last_compo','last_Total_Kg_Melted','annealing_bit_data','pending_mso' , 'last_Total_Kg_Melted' , 'batch_last' , 'last_compo' , 'Grade' ,'Batch_No' , 'CASTING_STATUS' , 'reset' , 'ANNEALING_PROFILE' ,'batch_last' , 'total_casted_wt' , 'CASTING_STATUS_PREV' , 'Total_Kg_Casted' , 'prev_reset' , 'MELTING_ID' , 'MELTING_ID_last' ,'sql_casting_water_parameters' ,'sql_weight_of_casted_wire','sql_alarm' ,'sql3' , 'MeltwtrData5sec_alarmcode'));
    }
    else
    {

    }
}

//========================================================================================================



//function Added by anjali omkar:31/12/2021: annealing graph:SMI-37
public function tgraph(request $request)
{
  error_reporting(0);
  $flag=0;


  $melting_temperature_data = DB::table('melting_temperature_data')
  ->select('ANNEALING_PV', 'ANNEALING_SV')
  ->get();


  if($request->isMethod('get'))
      {
          return view('Annealing.Graph');
      }
  else{
          $main = $request->submit;
          $flag = 0;
          if($main == 'Display')
                 {

                  // Calculate x axis points
                     /* SELECT COUNT(id) FROM `melting_temperature_data`
                      WHERE date BETWEEN '2021-04-09' AND '2021-04-13'
                      GROUP BY date
                      ORDER BY COUNT(id) */


                      //=========================================================================

                     $NoofAnnealingIDs = count($AllAnnealingAnnoArr); // count no of annealing nos


                      $fromdate = $request->from;
                      $todate   = $request->to;

                     //Anjali Omkar:SMI-132: Fetch an_id column  from db.annealing table instead of An_no

                     // $temp = static::selectRaw('DATE(created_at) as date');

                     /*  $annealingdata = DB::table('annealing')
                     ->whereBetween('date', [$fromdate , $todate])
                     ->where('An_no', '>' , '0' )
                     ->whereIn('An_no', function ($query) {
                      $query->select('ANNEALING_ID')->from('melting_temperature_data');
                       })
                     ->orderBy('date' , 'DESC')
                     ->orderBy('An_no' , 'DESC')
                     ->get();

                     if(count($annealingdata) > 0)
                     {
                       $flag = 1;
                     }

                     $AllAnnealingNosArray = DB::table('annealing')
                     ->select('An_no' , 'date' , 'Heat_on_Time' , 'Heat_off_Time')
                     ->whereBetween('date', [$fromdate , $todate])
                     ->where('An_no', '>' , '0' )
                     ->whereIn('An_no', function ($query) {
                      $query->select('ANNEALING_ID')->from('melting_temperature_data');
                       })
                     ->orderBy('date' , 'DESC')
                     ->orderBy('An_no' , 'DESC')
                     ->take(10)
                     ->get(); */

                     if($fromdate !='' && $todate !='')
                     {
                     $annealingdata = DB::table('annealing')
                     ->whereBetween('date', [$fromdate , $todate])
                     ->where('an_id', '>' , '0' )
                     ->whereIn('an_id', function ($query) {
                      $query->select('ANNEALING_ID')->from('melting_temperature_data');
                       })
                     ->orderBy('date' , 'DESC')
                     ->orderBy('An_no' , 'DESC')
                     ->get();

                     if(count($annealingdata) > 0)
                     {
                       $flag = 1;
                     }

                     $AllAnnealingNosArray = DB::table('annealing')
                     ->select('An_no','an_id' , 'date' , 'Heat_on_Time' , 'Heat_off_Time')
                     ->whereBetween('date', [$fromdate , $todate])
                     ->where('an_id', '>' , '0' )
                     ->whereIn('an_id', function ($query) {
                      $query->select('ANNEALING_ID')->from('melting_temperature_data');
                       })
                     ->orderBy('date' , 'DESC')
                     ->orderBy('an_id' , 'DESC')
                     ->take(10)
                     ->get();
                      }

                      else if($fromdate !='' && $todate =='')
                      {
                          $annealingdata = DB::table('annealing')
                        ->where('date', $fromdate)
                        ->where('an_id', '>' , '0' )
                        ->whereIn('an_id', function ($query) {
                          $query->select('ANNEALING_ID')->from('melting_temperature_data');
                          })
                        ->orderBy('date' , 'DESC')
                        ->orderBy('An_no' , 'DESC')
                        ->get();

                        if(count($annealingdata) > 0)
                        {
                          $flag = 1;
                        }

                        $AllAnnealingNosArray = DB::table('annealing')
                        ->select('An_no','an_id' , 'date' , 'Heat_on_Time' , 'Heat_off_Time')
                        ->where('date', $fromdate)
                        ->where('an_id', '>' , '0' )
                        ->whereIn('an_id', function ($query) {
                          $query->select('ANNEALING_ID')->from('melting_temperature_data');
                          })
                        ->orderBy('date' , 'DESC')
                        ->orderBy('an_id' , 'DESC')
                        ->take(10)
                        ->get();


                      }

                      else if($fromdate =='' && $todate !='')
                      {
                        $annealingdata = DB::table('annealing')
                        ->where('date', $todate)
                        ->where('an_id', '>' , '0' )
                        ->whereIn('an_id', function ($query) {
                          $query->select('ANNEALING_ID')->from('melting_temperature_data');
                          })
                        ->orderBy('date' , 'DESC')
                        ->orderBy('An_no' , 'DESC')
                        ->get();

                        if(count($annealingdata) > 0)
                        {
                          $flag = 1;
                        }

                        $AllAnnealingNosArray = DB::table('annealing')
                        ->select('An_no','an_id' , 'date' , 'Heat_on_Time' , 'Heat_off_Time')
                        ->where('date', $todate)
                        ->where('an_id', '>' , '0' )
                        ->whereIn('an_id', function ($query) {
                          $query->select('ANNEALING_ID')->from('melting_temperature_data');
                          })
                        ->orderBy('date' , 'DESC')
                        ->orderBy('an_id' , 'DESC')
                        ->take(10)
                        ->get();
                      }

                     //=============================================================================
                     $i = 0;
                     $AnnealingPvarr = array();
                     $AnnealingSvarr = array();


                     $numsarr =array();

                     $Timearr = array();

                     foreach($AllAnnealingNosArray AS $key=>$value)
                       {
                        $DisplayAnNo =  $AllAnnealingNosArray[$key]->An_no;
                        $tempAnNo    =  $AllAnnealingNosArray[$key]->an_id; //$AllAnnealingNosArray[$key]->An_no;
                       // if($AllAnnealingNosArray[$key]->Heat_on_Time !='' &&  $AllAnnealingNosArray[$key]->Heat_off_Time !='')
                        {
                          $coloncounter = substr_count($AllAnnealingNosArray[0]->Heat_on_Time, ":");
                         if($coloncounter > 1)
                          {
                            $AllAnnealingNosArray[0]->Heat_on_Time = $AllAnnealingNosArray[0]->Heat_on_Time;
                          }
                          else
                          {
                            $AllAnnealingNosArray[0]->Heat_on_Time = $AllAnnealingNosArray[0]->Heat_on_Time.":00";
                          }

                        ///timespan calc code starts here
                        $MaxRecID        = DB::select(DB::raw("SELECT MAX(`id`) as 'MAXID' , MIN(id) AS 'MINID' FROM `melting_temperature_data` WHERE ANNEALING_ID =".$tempAnNo.""));
                        $fetched_maxid   = $MaxRecID[0]->MAXID;
                        $fetched_minid   = $MaxRecID[0]->MINID;

                        $FetchMINRecTime = DB::table('melting_temperature_data')
                                           ->where('id', $fetched_minid)
                                           ->get();

                        $MinRecTime      =  $FetchMINRecTime[0]->TIME_MTD;

                        $FetchMaxRecTime = DB::table('melting_temperature_data')
                                           ->where('id', $fetched_maxid)
                                           ->get();



                            $datetime1       = new DateTime($MinRecTime);
                            $datetime2       = new DateTime($FetchMaxRecTime[0]->TIME_MTD);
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

                              $difference =  $timespan_txt ;



                        ///t c c ends here

                        /* $datetime1       = new DateTime($AllAnnealingNosArray[$key]->Heat_on_Time);
                        $datetime2       = new DateTime($AllAnnealingNosArray[$key]->Heat_off_Time);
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

                          $difference = $timespan_txt; */
                        }
                        /*  else
                        {
                          $difference = 'NA';
                        }  */

                        $Timearr[$tempAnNo] = $difference;

                        $AnnealingPVQry =  DB::table('melting_temperature_data')
                                            ->select('ANNEALING_PV' )
                                            ->where('ANNEALING_ID' , $tempAnNo)
                                            ->get();
                       $AnnealingSVQry =  DB::table('melting_temperature_data')
                                            ->select('ANNEALING_SV' )
                                            ->where('ANNEALING_ID' , $tempAnNo)
                                            ->get();
                       $TIME_MTDQry =  DB::table('melting_temperature_data')
                                            ->select('TIME_MTD' )
                                            ->where('ANNEALING_ID' , $tempAnNo)
                                            ->get();

                        $AnnealingPVQry2    = DB::table('melting_temperature_data')
                                              ->where('ANNEALING_ID' , $tempAnNo)
                                              ->get();

                        $tempcnt        = count($AnnealingPVQry2);
                        $tempcnt        = (int)$tempcnt;
                        //array_push($numsarr ,$tempcnt);
                        $numsarr[$tempAnNo] = $tempcnt;


                        $tempannealingvalsarr = [];

                        $tempannealing_svvalsarr = [];

                        foreach($AnnealingPVQry as $key => $value)
                           {
                             $tempannealingvalsarr[] =   $value->ANNEALING_PV;
                           }
                           foreach($AnnealingSVQry as $key => $value)
                           {
                             $tempannealing_svvalsarr[] =   $value->ANNEALING_SV;
                           }

                        $AnnealingPvarr[$DisplayAnNo] =  $tempannealingvalsarr;
                        $AnnealingSvarr[$DisplayAnNo] = $tempannealing_svvalsarr;

                             $i++;
                       }

                   //=============================================================================================

                    $maxvaluelimit = max($numsarr);

                    for($i= 0 ; $i <=  $maxvaluelimit ; $i++)
                         {
                          // $xaxisvals[] = $i;
                          if($i != 0)
                            {
                              $xaxisvals[] = $i * 5;
                            }
                            else
                            {
                              $xaxisvals[] = $i;
                            }
                         }



                     //============================================================================================



                      return view('Annealing.Graph', compact('Heat_on_Time' , 'Heat_off_Time' , 'Timearr','tempcnt' ,'numsarr','AllAnnealingNosArray', 'AnnealingPvarr' , 'xaxisvals','annealingdata' , 'AnnealingPvarr' ,   'flag' , 'AnnealingSvarr'));





                      //dd($request);
                       /* working code commented for one day
                       $fromdate = $request->from;
                       $todate   = $request->to;

                       $annealingdata = DB::table('annealing')
                      ->select('Time' , 'An_no', 'Heat_on_Time' , 'Heat_off_Time')
                      ->whereBetween('date', [$fromdate , $todate])
                      ->get();

                      $timedata =  $annealingdata;

                      foreach ($timedata  as $key => $value)
                      {
                        $timedataarr[]= substr($timedata[$key]->Time, 0, 16);
                      }

                       $meltingtemperaturdata = DB::table('melting_temperature_data')
                       ->select('TIME_MTD', 'ANNEALING_PV')
                       ->get();


                       $mdata = $meltingtemperaturdata;

                       foreach ($mdata as $key => $value)
                        {
                          $tmptimedata           = $mdata[$key]->TIME_MTD;
                          $mdata[$key]->TIME_MTD = substr($mdata[$key]->TIME_MTD, 0, 10);


                          if($mdata[$key]->TIME_MTD == $fromdate || $mdata[$key]->TIME_MTD == $todate)
                            {

                              $mdataarr[]       = $mdata[$key]->TIME_MTD;
                              $AnnealingPvarr[] = (int)$mdata[$key]->ANNEALING_PV;

                              $datetime = explode(" ",$tmptimedata);
                              $date = $datetime[0];
                              $time = $datetime[1];

                              $time  = substr($time, 0, 5);

                              $time  =  str_replace(":", ".", $time);//echo '<br>';
                              $time  = floatval($time);

                              $xaxistimearr[] = $time ;
                            }
                        }
                       // $timestamp = "2012-04-02 02:57:54"
                       // $datetime = explode(" ",$timestamp);
                       // $date = $datetime[0];
                       // $time = $datetime[1];

                       if(count($annealingdata) > 0)
                         {
                           $flag = 1;
                         }

                        return view('Annealing.Graph', compact('annealingdata' , 'timedataarr' , 'mdataarr' , 'AnnealingPvarr' , 'xaxistimearr','flag'));*/
                  }


      }

}

//==========================================================================================

/*Added by anjali omkar:29/12/2021 :annealing mapping:Jira task SMI-29 */
public function NMappingdata(request $request)
{
  error_reporting(0);
  $flag=0;

  $compositions = DB::table('compositions')
                  ->select('compo_name', 'id')
                  ->get();

  $profileIDs   = DB::table('annealing_profile')
                  ->select('profile_id')
                  ->get();

  echo "<div  class='table-responsive' style='overflow:auto;' id='mytablediv'>";

  echo "<input type='hidden' id='hmappingid' name='hmappingid' value='0'>";

  echo "<table class='table-bordered table-condensed' style='border:1px solid #ddd;' id='mytable'>";
  echo "<thead>";
  echo "<tr>";

  echo "<th style='width:20%'>Composition</th>";
  echo "<th style='width:20%'>Min_size</th>";
  echo "<th style='width:20%'>Max_size</th>";
  echo "<th style='width:20%'>Hardness</th>";
  echo "<th style='width:20%'>Profile ID</th>";
  echo "</tr>";
  echo "</thead>";
  echo "<tbody>";

  echo "<tr>";

  echo "<td>";
  echo "<select name='compocmb' id='compocmb' class='form-control'>";
  echo "<option value=''>Select</option>";
  foreach($compositions AS $key => $value)
  {
  echo "<option value='".$compositions[$key]->compo_name."'>".$compositions[$key]->compo_name."</option>";
  }

  echo "</select>";
  echo "</td>";

  echo "<td><input type='number' class='form-control input-sm' name='min_sizetxt' id='min_sizetxt' /></td>";

  echo "<td><input type='number' class='form-control input-sm' name='max_sizetxt' id='max_sizetxt'/></td>";

  echo "<td>";
  echo "<select name='scmb' id='scmb' class='form-control'>";
  echo "<option value=''>Select</option>";
  echo "<option value='R'>R</option>";
  echo "<option value='S'>S</option>";
  echo "<option value='D'>D</option>";

  echo "</select>";
  echo "</td>";

  echo "<td>";
  echo "<select name='profilecmb' id='profilecmb' class='form-control'>";
  echo "<option value=''>Select</option>";

  foreach($profileIDs AS $key => $value)
  {
  echo "<option value='".$profileIDs[$key]->profile_id."'>".$profileIDs[$key]->profile_id."</option>";
  }

  echo "</select>";
  echo "</td>";

 echo "</tr>";
 echo "</tbody>";
 echo "</table>";
 echo "<br><br>";
 echo "<center>";
 echo "<input type='submit' name='submit' id='submit' value='Save' class='btn btn-success' onclick='return consolidate();'>";
 echo "</center>";
 echo "</div>";


}

//=====================================================================================================
/*Added by anjali omkar:29/12/2021 :annealing mapping:Jira task SMI-29 */
public function EMappingdata(request $request)
{
  error_reporting(0);
  $flag=0;
  $q = intval($request->q);

  $mappingdata = DB::table('annealing_profile_map')
                  ->where('id',$q)
                  ->get();

  $compositions = DB::table('compositions')
                  ->select('compo_name', 'id')
                  ->get();

  $profileIDs   = DB::table('annealing_profile')
                  ->select('profile_id')
                  ->get();

  echo "<div  class='table-responsive' style='overflow:auto;' id='mytablediv'>";

  echo "<input type='hidden' id='hmappingid' name='hmappingid' value='".$q."'>";

  echo "<table class='table-bordered table-condensed' style='border:1px solid #ddd;' id='mytable'>";
  echo "<thead>";
  echo "<tr>";

  echo "<th style='width:20%'>Composition</th>";
  echo "<th style='width:20%'>Min_size</th>";
  echo "<th style='width:20%'>Max_size</th>";
  echo "<th style='width:20%'>Hardness</th>";
  echo "<th style='width:20%'>Profile ID</th>";
  echo "</tr>";
  echo "</thead>";
  echo "<tbody>";

  echo "<tr>";

  echo "<td>";
  echo "<select name='compocmb' id='compocmb' class='form-control'>";
  echo "<option value=''>Select</option>"; //$mappingdata
  foreach($compositions AS $key => $value)
  {
    if($mappingdata[0]->composition == $compositions[$key]->compo_name)
      {
      echo "<option value='".$compositions[$key]->compo_name."' selected='selected'>".$compositions[$key]->compo_name."</option>";
      }
    else
      {
        echo "<option value='".$compositions[$key]->compo_name."' >".$compositions[$key]->compo_name."</option>";
      }
  }

  echo "</select>";
  echo "</td>";

  echo "<td><input type='number' class='form-control input-sm' name='min_sizetxt' id='min_sizetxt' value='".$mappingdata[0]->min_size."'/></td>";

  echo "<td><input type='number' class='form-control input-sm' name='max_sizetxt' id='max_sizetxt' value='".$mappingdata[0]->max_size."'/></td>";

  echo "<td>";
  echo "<select name='scmb' id='scmb' class='form-control'>";
  echo "<option value=''>Select</option>";
  if($mappingdata[0]->hardness == 'R')
  {
  echo "<option value='R' selected='selected'>R</option>";
  }
  if($mappingdata[0]->hardness == 'S')
  {
  echo "<option value='S' selected='selected'>S</option>";
  }
  if($mappingdata[0]->hardness == 'D')
  {
  echo "<option value='D' selected='selected'>D</option>";
  }

  echo "</select>";
  echo "</td>";

  echo "<td>";
  echo "<select name='profilecmb' id='profilecmb' class='form-control'>";
  echo "<option value=''>Select</option>";

  foreach($profileIDs AS $key => $value)
  {
    if($mappingdata[0]->profile_id == $profileIDs[$key]->profile_id)
    {
      echo "<option value='".$profileIDs[$key]->profile_id."' selected='selected'>".$profileIDs[$key]->profile_id."</option>";
    }
    else
    {
      echo "<option value='".$profileIDs[$key]->profile_id."'>".$profileIDs[$key]->profile_id."</option>";
    }
  }

  echo "</select>";
  echo "</td>";

 echo "</tr>";
 echo "</tbody>";
 echo "</table>";
 echo "<br><br>";
 echo "<center>";
 echo "<input type='submit' name='submit' id='submit' value='Save' class='btn btn-success' onclick='return consolidate();'>";
 echo "</center>";
 echo "</div>";


}


//========================================================================================================

 //Added by Anjali Omkar:27/12/2021:Jira task SMIERP/SMI-29
 public function annealingmapping(request $request) //annealing_profile
 {
  error_reporting(0);
  $flag=0;

  $mappingIDs = DB::table('annealing_profile_map')
                ->pluck('id');

  $annealing_mapping_data = DB::table('annealing_profile_map')
                            ->get();

  if($request->isMethod('get'))
    {
      return view('Annealing.mapping', compact('annealing_mapping_data' , 'mappingIDs'));
    }
  else
    {
     // dd($request); //$request->e_sv1;
      $submit_value = $request->submit;
      $hmappingid   = $request->hmappingid;
      if($submit_value == "Save")
        {
              $composition = $request->compocmb;
              $min_size    = $request->min_sizetxt;
              $max_size    = $request->max_sizetxt;
              $hardness    = $request->scmb;
              $profileid   = $request->profilecmb;

              if($hmappingid !='' && $hmappingid > 0)
              {

                DB::table('annealing_profile_map')
                ->where('id', $id)
                ->update([
                        'composition'=>$composition,'min_size'=>$min_size, 'max_size'=>$max_size,
                        'hardness'=> $hardness , 'profile_id' =>$profileid
                        ]);
                        return \App::make('redirect')->back();

              }
              else
              {
                DB::table('annealing_profile_map')->insert([
                  'composition' => $composition,
                  'min_size' => $min_size ,
                  'max_size' => $max_size,
                  'hardness' => $hardness ,
                  'profile_id' =>$profileid
                ]);

                //============================================================================================================

                                // Data to send to remote PHP script
                $data = [
                  'composition' => $composition,
                  'min_size' => $min_size,
                  'max_size' => $max_size,
                  'hardness' => $hardness,
                  'profile_id' => $profileid
                ];

                // URL of the remote PHP script
                $remoteScriptUrl = 'http://www.smirp.dyndns.org:81/new_annealing_profile_map.php';

                // Initialize cURL session
                $curl = curl_init();

                // Set cURL options
                curl_setopt_array($curl, [
                  CURLOPT_URL => $remoteScriptUrl,
                  CURLOPT_RETURNTRANSFER => true, // Return the response as a string
                  CURLOPT_POST => true, // Use POST method
                  CURLOPT_POSTFIELDS => http_build_query($data), // Set POST data
                  CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'], // Set content type
                ]);

                // Execute the request
                $response = curl_exec($curl);

                // Check for errors
                if ($response === false) {
                  echo 'Curl error: ' . curl_error($curl);
                } else {
                  echo 'Response from server: ' . $response;
                }
                 
                // Close cURL session
                curl_close($curl);


                //=============================================================================================================
                return \App::make('redirect')->back();
              }
        }
    }


 }

//========================================================================================================
   //Added by Anjali Omkar:18/12/2021:Jira task SMIERP/SMI-29
  public function annprofileset(request $request) //annealing_profile
  {
          error_reporting(0);
          $flag=0;

          $profileIDs = DB::table('annealing_profile')
                        ->pluck('profile_id');

          $annealing_profile_data = DB::table('annealing_profile')
                                    ->get();
          if($request->isMethod('get'))
            {
            return view('Annealing.ProfileSet', compact('annealing_profile_data' , 'profileIDs'));
            }
          else
            {
              //dd($request);

              $q = intval($request->s_profile);

              $sv1 = $request->e_sv1;
              $sv2 = $request->e_sv2;
              $sv3 = $request->e_sv3;
              $sv4 = $request->e_sv4;
              $sv5 = $request->e_sv5;
              $sv6 = $request->e_sv6;
              $sv7 = $request->e_sv7;
              $sv8 = $request->e_sv8;
              $out1 = $request->e_out1;
              $out2 = $request->e_out2;
              $out3 = $request->e_out3;
              $out4 = $request->e_out4;
              $out5 = $request->e_out5;
              $out6 = $request->e_out6;
              $out7 = $request->e_out7;
              $out8 = $request->e_out8;
              $soak2 = $request->st2;
              $soak4 = $request->st4;
              $soak6 = $request->st6;
              $soak8 = $request->st8;
              $ramp1 = $request->rt1;
              $ramp3 = $request->rt3;
              $ramp5 = $request->rt5;
              $ramp7 = $request->rt7;

              DB::table('annealing_profile')
              ->where('profile_id', $q)
              ->update([
                      'Sv1'=>$sv1,'Ramp1'=>$ramp1,'Out1'=>$out1,
                      'Sv2'=>$sv2,'Soak2'=>$soak2,'Out2'=>$out2,
                      'Sv3'=>$sv3,'Ramp3'=>$ramp3,'Out3'=>$out3,
                      'Sv4'=>$sv4,'Soak4'=>$soak4,'Out4'=>$out4,
                      'Sv5'=>$sv5,'Ramp5'=>$ramp5,'Out5'=>$out5,
                      'Sv6'=>$sv6,'Soak6'=>$soak6,'Out6'=>$out6,
                      'Sv7'=>$sv7,'Ramp7'=>$ramp7,'Out7'=>$out7,
                      'Sv8'=>$sv8,'Soak8'=>$soak8,'Out8'=>$out8
                      ]);

                    //  return view('Annealing.ProfileSet', compact('annealing_profile_data' , 'profileIDs'));

                    echo "<script>window.location.replace('/Annealing/Profileset');</script>";
            }



  }
  //================================================================================================
   //Added by Anjali Omkar:18/12/2021:Jira task SMIERP/SMI-29
  public function Pdata(request $request)
  {
    error_reporting(0);
    $q = intval($request->q);
    $aflag = 0;


    $selectedprofiledata = DB::table('annealing_profile')
                          ->where('profile_id',$q)
                          ->get();
    if(count($selectedprofiledata) > 0)
    {
      $aflag = 1;
    }
    if($aflag == 1)
    {
      $sv1   = $selectedprofiledata[0]->Sv1;
      $ramp1 = $selectedprofiledata[0]->Ramp1;
      $out1  = $selectedprofiledata[0]->Out1;

      $sv2   = $selectedprofiledata[0]->Sv2;
      $soak2 = $selectedprofiledata[0]->Soak2;
      $out2  = $selectedprofiledata[0]->Out2;

      $sv3   = $selectedprofiledata[0]->Sv3;
      $ramp3 = $selectedprofiledata[0]->Ramp3;
      $out3 =  $selectedprofiledata[0]->Out3;

      $sv4  =  $selectedprofiledata[0]->Sv4;
      $soak4 = $selectedprofiledata[0]->Soak4;
      $out4 = $selectedprofiledata[0]->Out4;

      $sv5   =  $selectedprofiledata[0]->Sv5;
      $ramp5 =  $selectedprofiledata[0]->Ramp5;
      $out5  =  $selectedprofiledata[0]->Out5;

      $sv6   =  $selectedprofiledata[0]->Sv6;
      $soak6 =  $selectedprofiledata[0]->Soak6;
      $out6  =  $selectedprofiledata[0]->Out6;

      $sv7   = $selectedprofiledata[0]->Sv7;
      $ramp7 =  $selectedprofiledata[0]->Ramp7;
      $out7  =  $selectedprofiledata[0]->Out7;

      $sv8   = $selectedprofiledata[0]->Sv8;
      $soak8 =  $selectedprofiledata[0]->Soak8;
      $out8  =  $selectedprofiledata[0]->Out8;

      echo "<div  class='table-responsive' style='width:100%;overflow:auto;'>";
      echo "<table  id='anntable' cellpadding='5'>
			<tr>
				<td><center></center></td>
				<td><center>SV</center></td>
				<td><center>Ramp Time</center></td>
				<td><center>Soak Time</center></td>
				<td><center>Out<center></td>

			</tr>";



      echo "<tr>";
      echo "<td><center>1</center>&nbsp;</td>";
      echo "<td><center><input class='form-control input-sm' type='number' name='e_sv1' value='$sv1' ></center>&nbsp;</td>";
      echo "<td><center><input  class='form-control input-sm'type='number' name='rt1' value='$ramp1' ></center>&nbsp;</td>";
      echo "<td></td>";
      echo "<td><center><input class='form-control input-sm' type='number' name='e_out1' value='$out1' ></center>&nbsp;</td>";
    echo "</tr>";

    echo "<tr>";
      echo "<td><center>2</center>&nbsp;</td>";
      echo "<td><center><input class='form-control input-sm' type='number' name='e_sv2' value='$sv2' ></center>&nbsp;</td>";
      echo "<td></td>";
      echo "<td><center><input class='form-control input-sm' type='number' name='st2' value='$soak2' ></center>&nbsp;</td>";
      echo "<td><center><input class='form-control input-sm' type='number' name='e_out2' value='$out2' ></center>&nbsp;</td>";
    echo "</tr>";

    echo "<tr>";
      echo "<td><center>3</center></td>";
      echo "<td><center><input class='form-control input-sm'  type='number' name='e_sv3' value='$sv3' ></center>&nbsp;</td>";
      echo "<td><center><input class='form-control input-sm' type='number' name='rt3' value='$ramp3'></center>&nbsp;</td>";
      echo "<td></td>";
      echo "<td><center><input class='form-control input-sm' type='number' name='e_out3' value='$out3' ></center>&nbsp;</td>";
    echo "</tr>";

    echo "<tr>";
      echo "<td><center>4</center></td>";
      echo "<td><center><input class='form-control input-sm' type='number' name='e_sv4' value='$sv4' ></center>&nbsp;</td>";
      echo "<td></td>";
      echo "<td><center><input class='form-control input-sm' type='number' name='st4' value='$soak4' ></center>&nbsp;</td>";
      echo "<td><center><input class='form-control input-sm' type='number' name='e_out4' value='$out4' ></center>&nbsp;</td>";
    echo "</tr>";

    echo "<tr>";
      echo "<td><center>5</center></td>";
      echo "<td><center><input class='form-control input-sm' type='number' name='e_sv5' value='$sv5' ></center>&nbsp;</td>";
      echo "<td><center><input class='form-control input-sm' type='number' name='rt5' value='$ramp5' ></center>&nbsp;</td>";
      echo "<td></td>";
      echo "<td><center><input class='form-control input-sm' type='number' name='e_out5' value='$out5' ></center>&nbsp;</td>";
    echo "</tr>";

    echo "<tr>";
      echo "<td><center>6</center></td>";
      echo "<td><center><input class='form-control input-sm' type='number' name='e_sv6' value='$sv6' ></center>&nbsp;</td>";
      echo "<td></td>";
      echo "<td><center><input class='form-control input-sm' type='number' name='st6' value='$soak6' ></center>&nbsp;</td>";
      echo "<td><center><input class='form-control input-sm' type='number' name='e_out6' value='$out6'></center>&nbsp;</td>";
    echo "</tr>";

    echo "<tr>";
      echo "<td><center>7</center>&nbsp;</td>";
      echo "<td><center><input type='number' class='form-control input-sm' name='e_sv7' value='$sv7' ></center>&nbsp;</td>";
      echo "<td><center><input type='number' class='form-control input-sm' name='rt7' value='$ramp7'></center>&nbsp;</td>";
      echo "<td></td>";
      echo "<td><center><input type='number' class='form-control input-sm' name='e_out7' value='$out7' ></center>&nbsp;</td>";
    echo "</tr>";

    echo "<tr>";
      echo "<td><center>8</center></td>";
      echo "<td><center><input type='number' class='form-control input-sm' name='e_sv8' value='$sv8' ></center>&nbsp;</td>";
      echo "<td></td>";
      echo "<td><center><input type='number' class='form-control input-sm' name='st8' value='$soak8' ></center>&nbsp;</td>";
      echo "<td><center><input type='number' class='form-control input-sm' name='e_out8' value='$out8' ></center>&nbsp;</td>";
    echo "</tr>";


    echo "<tr><br>
    <td colspan='5'><center><br><input type='submit' name='submit' value='submit' class='btn btn-primary' style='font-size:14px;'  ></center></td>
    </tr>
    </table>";

    echo "</div>";


    }
    else
    {
           echo 'No data found!';
    }


  }
//==================================================================================================

    //annealing function start main display
    public function index (request $request)
    {

          //error_reporting(0);
          $flag=0;


          $annealing_data_created = DB::table('annealing')
                                    ->where('status', 'created')
                                    ->get();
            // ->where('status','!=','started')
            // ->where('status','!=','completed')
            
          $ann_id_max_row = DB::table('annealing')
                              ->orderBy('an_id','DESC')
                              ->first();
          $ann_id_max =  $ann_id_max_row->An_no + 1;
            //$ann_id_max = $ann_id_max_row->an_id + 1;
          // $annealing_data = DB::table('annealing') 
          //                     ->leftjoin('annealing_type_m', 'annealing.profile_id', '=', 'annealing_type_m.p_value')
          //                     ->select('annealing.*', 'annealing_type_m.annealing_type' )
          //                     ->orderBy('an_id','DESC')
          //                     ->take(5)
          //                     ->get();

          $annealing_data = DB::table('annealing')
          ->leftJoin('annealing_type_m', 'annealing.profile_id', '=', 'annealing_type_m.p_value')
          ->select(
              'annealing.*',
              DB::raw("COALESCE(annealing_type_m.annealing_type, 'NA') as annealing_type")
          )
          ->orderBy('an_id', 'DESC')
          ->take(5)
          ->get();

          $annnealing_wos_data = DB::select(DB::raw("SELECT combined_results.an_id, combined_results.status, combined_results.WO, combined_results.size, combined_results.WT, combined_results.final_size, combined_results.semi_final
                              FROM (
                                  SELECT  a.an_id, a.status, SUBSTR(a.M_O_No_1, 1, (POSITION('-' IN a.M_O_No_1)-1)) AS WO, a.Size_1 AS size, a.W_T_1 AS WT, wo.Size AS final_size, wo.semi_final
                                  FROM annealing a
                                  LEFT JOIN work_orders wo ON wo.id = SUBSTR(a.M_O_No_1, 1, (POSITION('-' IN a.M_O_No_1)-1))
                                  WHERE SUBSTR(a.M_O_No_1, 1, (POSITION('-' IN a.M_O_No_1)-1)) > 0 AND a.status != 'deleted'
                          
                                  UNION
                          
                                  SELECT a.an_id, a.status, SUBSTR(a.M_O_No_2, 1, (POSITION('-' IN a.M_O_No_2)-1)) AS WO, a.Size_2 AS size, a.W_T_2 AS WT, wo.Size AS final_size, wo.semi_final
                                  FROM annealing a
                                  LEFT JOIN work_orders wo ON wo.id = SUBSTR(a.M_O_No_2, 1, (POSITION('-' IN a.M_O_No_2)-1))
                                  WHERE SUBSTR(a.M_O_No_2, 1, (POSITION('-' IN a.M_O_No_2)-1)) > 0 AND a.status != 'deleted'
                          
                                  UNION
                          
                                  SELECT a.an_id, a.status, SUBSTR(a.M_O_No_3, 1, (POSITION('-' IN a.M_O_No_3)-1)) AS WO, a.Size_3 AS size, a.W_T_3 AS WT, wo.Size AS final_size, wo.semi_final
                                  FROM annealing a
                                  LEFT JOIN work_orders wo ON wo.id = SUBSTR(a.M_O_No_3, 1, (POSITION('-' IN a.M_O_No_3)-1))
                                  WHERE SUBSTR(a.M_O_No_3, 1, (POSITION('-' IN a.M_O_No_3)-1)) > 0 AND a.status != 'deleted'
                          
                                  UNION
                          
                                  SELECT a.an_id, a.status, SUBSTR(a.M_O_No_4, 1, (POSITION('-' IN a.M_O_No_4)-1)) AS WO, a.Size_4 AS size, a.W_T_4 AS WT, wo.Size AS final_size, wo.semi_final
                                  FROM annealing a
                                  LEFT JOIN work_orders wo ON wo.id = SUBSTR(a.M_O_No_4, 1, (POSITION('-' IN a.M_O_No_4)-1))
                                  WHERE SUBSTR(a.M_O_No_4, 1, (POSITION('-' IN a.M_O_No_4)-1)) > 0 AND a.status != 'deleted'
                          
                                  UNION
                          
                                  SELECT a.an_id, a.status, SUBSTR(a.M_O_No_5, 1, (POSITION('-' IN a.M_O_No_5)-1)) AS WO, a.Size_5 AS size, a.W_T_5 AS WT, wo.Size AS final_size, wo.semi_final
                                  FROM annealing a
                                  LEFT JOIN work_orders wo ON wo.id = SUBSTR(a.M_O_No_5, 1, (POSITION('-' IN a.M_O_No_5)-1))
                                  WHERE SUBSTR(a.M_O_No_5, 1, (POSITION('-' IN a.M_O_No_5)-1)) > 0 AND a.status != 'deleted'
                              ) AS combined_results
                              JOIN (
                                  SELECT DISTINCT an_id 
                                  FROM annealing
                                  WHERE status != 'deleted'
                                  ORDER BY an_id DESC
                                  LIMIT 5
                              ) AS last_five_an_ids ON combined_results.an_id = last_five_an_ids.an_id
                              ORDER BY combined_results.an_id DESC"));

                            //  print_r($annnealing_wos_data) ; echo '<br><br><br>';
                            //  foreach($annnealing_wos_data as $pk => $pval)
                            //    {
                            //     echo $pk; echo '<br>';
                            //     echo $annnealing_wos_data[$pk]->semi_final; echo '<br>';
                            //    }
                            //   exit;

          if(count($annealing_data) > 0)
          {
            $flag=1;
          }

            //print_r($annealing_data);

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
               return view('Annealing.index',compact('annnealing_wos_data','annealing_data','annealing_data_created','flag','access_pages','sub_type','ann_id_max'));
            }
          //on submit code
          else
          {
            //form Data
            //dd($request);
            error_reporting(0);

            if($request->submit == 'Save Reading')
              {
                  foreach($request->start_reading as $skey=>$svalue)
                    {
                      DB::table('annealing')
                      ->where('an_id' , $skey)
                      ->update(['start_reading'=>$svalue]);           
                                 
                    }

                    foreach($request->stop_reading as $pkey=>$pvalue)
                    {
                      DB::table('annealing')
                      ->where('an_id' , $pkey)
                      ->update(['stop_reading'=>$pvalue]);                      
                    }
                    
                    $data = [
                      'start_reading' => $request->start_reading,
                      'stop_reading' => $request->stop_reading
                    ];

                    //$dataJson = json_encode($data);

                    
                    $dataJson = json_encode([
                      'received_data' => $data,
                      'status' => 'success',
                      'message' => 'Data sent successfully'
                   ]);

                    // Use cURL to send data
                    $ch = curl_init('http://www.smirp.dyndns.org:81/update_annealing_reading.php');

                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, [
                        'data' => $dataJson
                    ]);

                    echo $response = curl_exec($ch); 

                    if(curl_errno($ch)) {
                        echo 'cURL error: ' . curl_error($ch);
                    } else {
                        echo 'Response from server: ' . $response;
                    }

                    curl_close($ch);

                    return \App::make('redirect')->back();

                    
              }

            //================================================================================================================  

            if($request->submit == 'submit')
              {
                 //dd($request);
                 $tapai_no = $request->tapai_no;
                 date_default_timezone_set('Asia/Kolkata');
                 $date = date("Y-m-d");
                 $start_time = date("h:i:s"); // Anjali Omkar : SMI-150 : Annealing entry start time and end time must be in same format.
                 
                 //posted work orders
                 $wo[1] = $request->wo1;
                 $wo[2] = $request->wo2;
                 $wo[3] = $request->wo3;
                 $wo[4] = $request->wo4;
                 $wo[5] = $request->wo5;
                 $size[1] = $request->size1;

                 //posted weight
                 if($size[1] >13){
                   $size_c[1] = round($size[1]/39.37,2);
                 }
                 else {
                   $size_c[1] =$size[1];
                 }
                 $size[2] = $request->size2;
                 if($size[2] >13){
                   $size_c[2] = round($size[2]/39.37,2);
                 }
                 else {
                   $size_c[2] =$size[2];
                 }
                 $size[3] = $request->size3;
                 if($size[3] >13){
                   $size_c[3] = round($size[3]/39.37,2);
                 }
                 else {
                   $size_c[3] =$size[3];
                 }
                 $size[4] = $request->size4;
                 if($size[4] >13){
                   $size_c[4] = round($size[4]/39.37,2);
                 }
                 else {
                   $size_c[4] =$size[4];
                 }
                 $size[5] = $request->size5;
                 if($size[5] >13){
                   $size_c[5] = round($size[5]/39.37,2);
                 }
                 else {
                   $size_c[5] =$size[5];
                 }

                 //posted weight
                 $wt[1] = $request->txt1;
                 $wt[2] = $request->txt2;
                 $wt[3] = $request->txt3;
                 $wt[4]= $request->txt4;
                 $wt[5] = $request->txt5;
                 $total = $request->total;
                 //print_r($An_no);

                 $total = $request->txt1 + $request->txt2 + $request->txt3 + $request->txt4 + $request->txt5; 

                
                 //alert mail qty <600 mail
                 if($total < 600)
                 {
                   //echo "quantity is less";
                   $final_mail = "Quantity is less then 600 in annealing no = $tapai_no";
                   $admin_email = "sfapps.smi@gmail.com";
                   $subject = "Melting reading alerts";
                  // $headers = "From: crmteam.smi@gmail.com" . "\r\n";
                   $headers = "From: info@supermetalind.com" . "\r\n";
                   mail($admin_email, $subject, $final_mail, $headers);
                 }
                 $db_status = "";
                 for($i = 1; $i<=5 ;$i++)
                 {
                   // $wo1 processing
                   if($wo[$i] != "")
                   {
                     $comp_arr = explode("--", $wo[$i]);
                     $wo_id[$i] = $comp_arr[0];
                     $comp[$i] = $comp_arr[1];

                     if($wo_id == 0)
                     {
                         $hardness[$i] = 'R';
                     }
                     else
                     {
                       $wo_row = DB::table('work_orders')
                                             ->where('id',$wo_id[$i])
                                             ->first();
                       $wo_size = $wo_row->Size;
                       if($wo_size >13){
                         $wo_size = round($wo_size/39.37,2);
                       }
                       $wo_semifinal =  $wo_row->semi_final;
                       if($wo_semifinal >13){
                         $wo_semifinal = round($wo_semifinal/39.37,2);
                       }
                       

                       if($size_c[$i] > $wo_semifinal)
                       {
                         $hardness[$i] = 'R'; //raw
                       }
                       else if($size_c[$i] == $wo_semifinal)
                       {
                         if($wo_size == $wo_semifinal)
                         {
                           $hardness[$i] = 'D'; //dead soft
                         }
                         else {
                           $hardness[$i] = 'S'; // quarter hard
                         }
                       }
                       else {
                       //error
                       $db_status = "mis-size";
                       $final_mail = "There is an annealing size mismatch in = $tapai_no";
                       $subject = "Annealing size error alert";
                       $admin_email = "sfapps.smi@gmail.com";
                      // $headers = "From: crmteam.smi@gmail.com" . "\r\n";
                       $headers = "From: info@supermetalind.com" . "\r\n";
                       mail($admin_email, $subject, $final_mail, $headers);
                       }
                     }
                     $p_value[$i] = DB::table('annealing_profile_map')
                                           ->where('composition',$comp[$i])
                                           ->where('min_size','<',$size_c[$i])
                                           ->where('max_size','>=',$size_c[$i])
                                           ->where('hardness',$hardness[$i])
                                           ->value('profile_id');
                     //temp value array will be used later when profile with min temperature will be selected
                     /*$temp_value[$i] = DB::table('annealing_profile')
                                           ->where('p_value',$p_value[$i])
                                           ->value('Sv1');*/
                 }
                 else {
                     $size[$i] = "";
                     $wt[$i] = "";
                     $p_value[$i] = "";
                     $temp_value[$i] = "";
                     $comp[$i] = "";
                     $hardness[$i] = "";
                 }
               }
               $count_comp_compare = 1;
               $count_hp_compare = 1;
               for($i=1;$i<=5;$i++)
               {
                 if($wo[$i] != "")
                 {
                   if(substr($comp[$i],0,4) == "CuZn")
                   {
                     $comp_compare[$count_comp_compare] = "CuZn";
                     $count_comp_compare++;
                   }
                   else {
                     $comp_compare[$count_comp_compare]  = "Other";
                     $count_comp_compare++;
                   }
                   if($hardness[$i] != 'R')
                   {
                     $hardness_compare[$count_hp_compare] = $hardness[$i];
                     $profile_compare[$count_hp_compare] = $p_value[$i];
                     $count_hp_compare++;
                   }
                 }
               }
               if(count(array_unique($comp_compare)) != 1)
               {
                 $db_status = "mis-comp";
                 $final_mail = "There is an annealing composition mismatch in = $tapai_no";
                 $subject = "Annealing mismatch alert";
                 $admin_email = "sfapps.smi@gmail.com";
                 //$headers = "From: crmteam.smi@gmail.com" . "\r\n";
                 $headers = "From: info@supermetalind.com" . "\r\n";
                 mail($admin_email, $subject, $final_mail, $headers);
                 //break;
               }
               if(!empty($hardness_compare) && count(array_unique($hardness_compare)) != 1)
               {
                 $db_status = "mis-hardness";
                 $final_mail = "There is an annealing hardness mismatch in = $tapai_no";
                 $admin_email = "sfapps.smi@gmail.com";
                 $subject = "Annealing mismatch alert";
                // $headers = "From: crmteam.smi@gmail.com" . "\r\n";
                $headers = "From: info@supermetalind.com" . "\r\n";
                 mail($admin_email, $subject, $final_mail, $headers);
                 //break;
               }
               if(!empty($profile_compare) && count(array_unique($profile_compare)) != 1)
               {
                 $db_status = "mis-profile";
                 $final_mail = "There is an annealing profile mismatch in = $tapai_no";
                 $admin_email = "sfapps.smi@gmail.com";
                 $subject = "Annealing mismatch alert";
                // $headers = "From: crmteam.smi@gmail.com" . "\r\n";
                $headers = "From: info@supermetalind.com" . "\r\n";
                 mail($admin_email, $subject, $final_mail, $headers);
                 //break;
               }



               $ann_row = DB::table('annealing')
                             ->where('An_no',$tapai_no)
                             ->where('status','!=','started')
                             ->first();
                 if(empty($profile_compare))
                 {
                   $final_profile_value = $p_value[1];
                 }
                 else {
                   $final_profile_value = $profile_compare[1];
                 }
                 //print_r($final_profile_value);

                 //print_r($db_status);exit;
                 if ( is_null($ann_row) )
                 {
                   if($db_status == "")
                   {
                   DB::insert('insert into annealing (An_no,date,
                                                      M_O_No_1, Size_1, W_T_1,M_O_No_2,Size_2,W_T_2,
                                                      M_O_No_3, Size_3, W_T_3,M_O_No_4,Size_4,W_T_4,
                                                      M_O_No_5, Size_5, W_T_5, Total,status,profile_id)
                              values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                                                    [$tapai_no,$date,$wo[1],$size[1],$wt[1],$wo[2],
                                                      $size[2],$wt[2],$wo[3],$size[3],$wt[3],$wo[4],$size[4],
                                                      $wt[4],$wo[5],$size[5],$wt[5],$total,'created',$final_profile_value]);
                   //Added by Anjali Omkar :13-05-2023 : SMI-182: Update work order annealing id cloumn
                  //100--CuZn37
                  $last_inserted_anid =  DB::getPdo()->lastInsertId();                                   
                   
                  //========Anjali Omkar:29-08-2024:smi-245:Insert in local db using dyndns============
                  $dataArray[] = [
                    'id' => $last_inserted_anid,
                    'An_no'  => $tapai_no,
                    'date' => $date,
                    'M_O_No_1' => $wo[1],
                    'Size_1' => $size[1],
                    'W_T_1' => $wt[1],
                    'M_O_No_2' => $wo[2],
                    'Size_2' => $size[2],
                    'W_T_2' => $wt[2],
                    'M_O_No_3' =>  $wo[3],
                    'Size_3' => $wt[3],
                    'W_T_3'=> $wt[3],
                    'M_O_No_4' =>  $wo[4],
                    'Size_4' => $wt[4],
                    'W_T_4'=> $wt[4],
                    'M_O_No_5' =>  $wo[5],
                    'Size_5' => $wt[5],
                    'W_T_5'=> $wt[5],
                    'Total' => $total , 
                    'status' => 'created' , 
                    'profile_id' => $final_profile_value                  
                  ];

                  //$dataJson = json_encode($dataArray);

                  $dataJson = json_encode([
                    'received_data' => $dataArray,
                    'status' => 'success',
                    'message' => 'Data sent successfully'
                 ]);

                  // Use cURL to send data
                  $ch = curl_init('http://www.smirp.dyndns.org:81/new_annealing.php');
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


                  //====================================================================================

                 

                  $WorkOrderNo1_arr = explode('--', $wo[1]);
                  $WorkOrderNo1     =  $WorkOrderNo1_arr[0]; 

                  $WorkOrderNo2_arr = explode('--', $wo[2]);
                  $WorkOrderNo2     =  $WorkOrderNo2_arr[0]; 

                  $WorkOrderNo3_arr = explode('--', $wo[3]);
                  $WorkOrderNo3     =  $WorkOrderNo3_arr[0]; 

                  $WorkOrderNo4_arr = explode('--', $wo[4]);
                  $WorkOrderNo4     =  $WorkOrderNo4_arr[0]; 

                  $WorkOrderNo5_arr = explode('--', $wo[5]);
                  $WorkOrderNo5     =  $WorkOrderNo5_arr[0]; 

                 
                  if($WorkOrderNo1 !='' && $WorkOrderNo1 > 0 )    
                    {
                      DB::table('work_orders')
                      ->where('id', $WorkOrderNo1)
                      ->update([
                            'annealing_id' =>  $last_inserted_anid
                           ]);
                    }
                 
                  if($WorkOrderNo2 !='' && $WorkOrderNo2 > 0 )   
                    {
                      DB::table('work_orders')
                      ->where('id',  $WorkOrderNo2)
                      ->update([
                            'annealing_id' =>  $last_inserted_anid
                           ]);
                    }
                 
                  if($WorkOrderNo3 !='' && $WorkOrderNo3 > 0 )  
                    {
                      DB::table('work_orders')
                      ->where('id',  $WorkOrderNo3)
                      ->update([
                                  'annealing_id' =>  $last_inserted_anid
                                 ]);   
                    }  
                  
                  if($WorkOrderNo4 !='' && $WorkOrderNo4 > 0 )   
                    {
                      DB::table('work_orders')
                      ->where('id',  $WorkOrderNo4)
                      ->update([
                                 'annealing_id' =>  $last_inserted_anid
                              ]); 

                    } 
                  
                  if($WorkOrderNo5 !='' && $WorkOrderNo5 > 0 )   
                    {            
                      DB::table('work_orders')
                                  ->where('id',  $WorkOrderNo5)
                                  ->update([
                                            'annealing_id' =>  $last_inserted_anid
                                          ]);              
                    }               
                                 

                  
                  }
                   else {
                    
                     //$db_status = 'deleted';
                     DB::insert('insert into annealing (An_no,date,
                                                        M_O_No_1, Size_1, W_T_1,M_O_No_2,Size_2,W_T_2,
                                                        M_O_No_3, Size_3, W_T_3,M_O_No_4,Size_4,W_T_4,
                                                        M_O_No_5, Size_5, W_T_5, Total,status,profile_id)
                                values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                                                      [$tapai_no,$date,$wo[1],$size[1],$wt[1],$wo[2],
                                                        $size[2],$wt[2],$wo[3],$size[3],$wt[3],$wo[4],$size[4],
                                                        $wt[4],$wo[5],$size[5],$wt[5],$total,$db_status,$final_profile_value]);
                    //================================================================
                    
                  $last_inserted_anid =  DB::getPdo()->lastInsertId();

                  $dataArray[] = [An_no,date,
                    'id' => $last_inserted_anid,
                    'An_no'  => $tapai_no,
                    'date' => $date,
                    'M_O_No_1' => $wo[1],
                    'Size_1' => $size[1],
                    'W_T_1' => $wt[1],
                    'M_O_No_2' => $wo[2],
                    'Size_2' => $size[2],
                    'W_T_2' => $wt[2],
                    'M_O_No_3' =>  $wo[3],
                    'Size_3' => $wt[3],
                    'W_T_3'=> $wt[3],
                    'M_O_No_4' =>  $wo[4],
                    'Size_4' => $wt[4],
                    'W_T_4'=> $wt[4],
                    'M_O_No_5' =>  $wo[5],
                    'Size_5' => $wt[5],
                    'W_T_5'=> $wt[5],
                    'Total' => $total , 
                    'status' => $db_status , 
                    'profile_id' => $final_profile_value                  
                  ];

                  $dataJson = json_encode([
                    'received_data' => $dataArray,
                    'status' => 'success',
                    'message' => 'Data sent successfully'
                ]);


                  // Use cURL to send data
                  $ch = curl_init('http://www.smirp.dyndns.org:81/new_annealing.php');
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
                  //========================================================================================
                   
                  //Added by Anjali Omkar :13-05-2023 : SMI-182: Update work order annealing id cloumn
                  //new code starts here 
                  


                  $WorkOrderNo1_arr = explode('--', $wo[1]);
                  $WorkOrderNo1     =  $WorkOrderNo1_arr[0]; 

                  $WorkOrderNo2_arr = explode('--', $wo[2]);
                  $WorkOrderNo2     =  $WorkOrderNo2_arr[0]; 

                  $WorkOrderNo3_arr = explode('--', $wo[3]);
                  $WorkOrderNo3     =  $WorkOrderNo3_arr[0]; 

                  $WorkOrderNo4_arr = explode('--', $wo[4]);
                  $WorkOrderNo4     =  $WorkOrderNo4_arr[0]; 

                  $WorkOrderNo5_arr = explode('--', $wo[5]);
                  $WorkOrderNo5     =  $WorkOrderNo5_arr[0]; 

                 
                 
                  if($WorkOrderNo1 !='' && $WorkOrderNo1 > 0 )    
                    {
                      DB::table('work_orders')
                      ->where('id', $WorkOrderNo1)
                      ->update([
                            'annealing_id' =>  $last_inserted_anid
                           ]);
                    }
                 
                  if($WorkOrderNo2 !='' && $WorkOrderNo2 > 0 )   
                    {
                      DB::table('work_orders')
                      ->where('id',  $WorkOrderNo2)
                      ->update([
                            'annealing_id' =>  $last_inserted_anid
                           ]);
                    }
                 
                  if($WorkOrderNo3 !='' && $WorkOrderNo3 > 0 )  
                    {
                      DB::table('work_orders')
                      ->where('id',  $WorkOrderNo3)
                      ->update([
                                  'annealing_id' =>  $last_inserted_anid
                                 ]);   
                    }  
                  
                  if($WorkOrderNo4 !='' && $WorkOrderNo4 > 0 )   
                    {
                      DB::table('work_orders')
                      ->where('id',  $WorkOrderNo4)
                      ->update([
                                 'annealing_id' =>  $last_inserted_anid
                              ]); 

                    } 
                  
                  if($WorkOrderNo5 !='' && $WorkOrderNo5 > 0 )   
                    {            
                      DB::table('work_orders')
                                  ->where('id',  $WorkOrderNo5)
                                  ->update([
                                            'annealing_id' =>  $last_inserted_anid
                                          ]);              
                    }               
                                 
                
                  


                  //new code ends here
                   
                
                  
                
                   }
                 }
                 else {
                   $a_id = $ann_row->an_id;
                   if($db_status == "")
                   {
                     DB::table('annealing')
                     ->where('An_no',$tapai_no)
                     ->where('an_id',$a_id)
                     ->update([
                               'An_no'=>$tapai_no,
                               'date'=>$date, 'M_O_No_1'=> $wo[1],
                                'Size_1'=>$size[1], 'W_T_1' => $wt[1] , 'M_O_No_2'=>$wo[2],
                                'Size_2'=>$size[2], 'W_T_2' => $wt[2], 'M_O_No_3' => $wo[3],
                                'Size_3'=> $size[3], 'W_T_3' => $wt[3], 'M_O_No_4' => $wo[4],
                                'Size_4' => $size[4], 'W_T_4' =>$wt[4], 'M_O_No_5' => $wo[5],
                                'Size_5' => $size[5], 'W_T_5' =>$wt[5],'Total'=> $total,
                                'status'=> "created",'profile_id'=> $final_profile_value
                     ]);

                  

                  $dataArray[] = [
                    'id' => $a_id,
                    'An_no'  => $tapai_no,
                    'date' => $date,
                    'M_O_No_1' => $wo[1],
                    'Size_1' => $size[1],
                    'W_T_1' => $wt[1],
                    'M_O_No_2' => $wo[2],
                    'Size_2' => $size[2],
                    'W_T_2' => $wt[2],
                    'M_O_No_3' =>  $wo[3],
                    'Size_3' => $wt[3],
                    'W_T_3'=> $wt[3],
                    'M_O_No_4' =>  $wo[4],
                    'Size_4' => $wt[4],
                    'W_T_4'=> $wt[4],
                    'M_O_No_5' =>  $wo[5],
                    'Size_5' => $wt[5],
                    'W_T_5'=> $wt[5],
                    'Total' => $total , 
                    'status' => 'created' , 
                    'profile_id' => $final_profile_value                  
                  ];

                  $dataJson = json_encode([
                      'received_data' => $dataArray,
                      'status' => 'success',
                      'message' => 'Data sent successfully'
                  ]);


                  // Use cURL to send data
                  $ch = curl_init('http://www.smirp.dyndns.org:81/update_annealing.php');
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






                  //=====================================================================================================

                      //Added by Anjali Omkar :13-05-2023 : SMI-182: Update work order annealing id cloumn
                  //new code starts here 

                  

                  $WorkOrderNo1_arr = explode('--', $wo[1]);
                  $WorkOrderNo1     =  $WorkOrderNo1_arr[0]; 

                  $WorkOrderNo2_arr = explode('--', $wo[2]);
                  $WorkOrderNo2     =  $WorkOrderNo2_arr[0]; 

                  $WorkOrderNo3_arr = explode('--', $wo[3]);
                  $WorkOrderNo3     =  $WorkOrderNo3_arr[0]; 

                  $WorkOrderNo4_arr = explode('--', $wo[4]);
                  $WorkOrderNo4     =  $WorkOrderNo4_arr[0]; 

                  $WorkOrderNo5_arr = explode('--', $wo[5]);
                  $WorkOrderNo5     =  $WorkOrderNo5_arr[0]; 

                 
                  if($WorkOrderNo1 !='' && $WorkOrderNo1 > 0 )    
                    {
                      DB::table('work_orders')
                      ->where('id', $WorkOrderNo1)
                      ->update([
                            'annealing_id' => $a_id
                           ]);
                    }
                 
                  if($WorkOrderNo2 !='' && $WorkOrderNo2 > 0 )   
                    {
                      DB::table('work_orders')
                      ->where('id',  $WorkOrderNo2)
                      ->update([
                            'annealing_id' =>  $a_id
                           ]);
                    }
                 
                  if($WorkOrderNo3 !='' && $WorkOrderNo3 > 0 )  
                    {
                      DB::table('work_orders')
                      ->where('id',  $WorkOrderNo3)
                      ->update([
                                  'annealing_id' => $a_id
                                 ]);   
                    }  
                  
                  if($WorkOrderNo4 !='' && $WorkOrderNo4 > 0 )   
                    {
                      DB::table('work_orders')
                      ->where('id',  $WorkOrderNo4)
                      ->update([
                                 'annealing_id' => $a_id
                              ]); 

                    } 
                  
                  if($WorkOrderNo5 !='' && $WorkOrderNo5 > 0 )   
                    {            
                      DB::table('work_orders')
                                  ->where('id',  $WorkOrderNo5)
                                  ->update([
                                            'annealing_id' =>  $a_id
                                          ]);              
                    }               
                  
                  //new code ends here
                   



                   }
                   else
                   {
                     DB::table('annealing')
                     ->where('An_no',$tapai_no)
                     ->where('an_id',$a_id)
                     ->update([
                               'An_no'=>$tapai_no,
                               'date'=>$date, 'M_O_No_1'=> $wo[1],
                                'Size_1'=>$size[1], 'W_T_1' => $wt[1] , 'M_O_No_2'=>$wo[2],
                                'Size_2'=>$size[2], 'W_T_2' => $wt[2], 'M_O_No_3' => $wo[3],
                                'Size_3'=> $size[3], 'W_T_3' => $wt[3], 'M_O_No_4' => $wo[4],
                                'Size_4' => $size[4], 'W_T_4' =>$wt[4], 'M_O_No_5' => $wo[5],
                                'Size_5' => $size[5], 'W_T_5' =>$wt[5],'Total'=> $total,
                                'status'=> $db_status,'profile_id'=> $final_profile_value
                     ]); 

                     $dataArray[] = [
                      'id' => $a_id,
                      'An_no'  => $tapai_no,
                      'date' => $date,
                      'M_O_No_1' => $wo[1],
                      'Size_1' => $size[1],
                      'W_T_1' => $wt[1],
                      'M_O_No_2' => $wo[2],
                      'Size_2' => $size[2],
                      'W_T_2' => $wt[2],
                      'M_O_No_3' =>  $wo[3],
                      'Size_3' => $wt[3],
                      'W_T_3'=> $wt[3],
                      'M_O_No_4' =>  $wo[4],
                      'Size_4' => $wt[4],
                      'W_T_4'=> $wt[4],
                      'M_O_No_5' =>  $wo[5],
                      'Size_5' => $wt[5],
                      'W_T_5'=> $wt[5],
                      'Total' => $total , 
                      'status' => 'created' , 
                      'profile_id' => $final_profile_value                  
                    ];
  
                    $dataJson = json_encode($dataArray);
                    // Use cURL to send data
                    $ch = curl_init('http://www.smirp.dyndns.org:81/update_annealing.php');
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
  

                  //Added by Anjali Omkar :13-05-2023 : SMI-182: Update work order annealing id cloumn
                  //new code starts here 

                  

                  $WorkOrderNo1_arr = explode('--', $wo[1]);
                  $WorkOrderNo1     =  $WorkOrderNo1_arr[0]; 

                  $WorkOrderNo2_arr = explode('--', $wo[2]);
                  $WorkOrderNo2     =  $WorkOrderNo2_arr[0]; 

                  $WorkOrderNo3_arr = explode('--', $wo[3]);
                  $WorkOrderNo3     =  $WorkOrderNo3_arr[0]; 

                  $WorkOrderNo4_arr = explode('--', $wo[4]);
                  $WorkOrderNo4     =  $WorkOrderNo4_arr[0]; 

                  $WorkOrderNo5_arr = explode('--', $wo[5]);
                  $WorkOrderNo5     =  $WorkOrderNo5_arr[0]; 

                 
                  if($WorkOrderNo1 !='' && $WorkOrderNo1 > 0 )    
                    {
                      DB::table('work_orders')
                      ->where('id', $WorkOrderNo1)
                      ->update([
                            'annealing_id' => $a_id
                           ]);
                    }
                 
                  if($WorkOrderNo2 !='' && $WorkOrderNo2 > 0 )   
                    {
                      DB::table('work_orders')
                      ->where('id',  $WorkOrderNo2)
                      ->update([
                            'annealing_id' =>  $a_id
                           ]);
                    }
                 
                  if($WorkOrderNo3 !='' && $WorkOrderNo3 > 0 )  
                    {
                      DB::table('work_orders')
                      ->where('id',  $WorkOrderNo3)
                      ->update([
                                  'annealing_id' => $a_id
                                 ]);   
                    }  
                  
                  if($WorkOrderNo4 !='' && $WorkOrderNo4 > 0 )   
                    {
                      DB::table('work_orders')
                      ->where('id',  $WorkOrderNo4)
                      ->update([
                                 'annealing_id' => $a_id
                              ]); 

                    } 
                  
                  if($WorkOrderNo5 !='' && $WorkOrderNo5 > 0 )   
                    {            
                      DB::table('work_orders')
                                  ->where('id',  $WorkOrderNo5)
                                  ->update([
                                            'annealing_id' =>  $a_id
                                          ]);              
                    }               
                  
                  //new code ends here                  



                   }
                 }
                return \App::make('redirect')->back();



            }
            else
            {//2
	            //dd($request);
              //Anjali Omkar :24-7-2024 :SMI-219 : edit , delete buttons submit code
              //============================================================================================

              foreach($request->edit AS $ekey => $evalue)
              {
                //2
                $tapai_no = $evalue;
                DB::table('annealing')->where('an_id','=',$tapai_no)->delete();
                //return \App::make('redirect')->back();
              }//2  

              

              //==============================================================================================

              foreach($request->delete AS $dkey => $dvalue)
              {
                //2
                $tapai_no = $dvalue;
                DB::table('annealing')->where('an_id','=',$tapai_no)->delete();
                //return \App::make('redirect')->back();


              }//2 

              //=================================================================================================

              //Anjali Omkar : 02-06-2022 : SMI-140 : submit code for start button from grid
              foreach($request->start AS $key => $value)
              {//1 $request->start starts here 

                
                $tapai_no = $value;
                date_default_timezone_set('Asia/Kolkata');
                $date = date("Y-m-d");

                //Anjali Omkar:SMI-132: Change Start time to 24 hour format

                $start_time =  date("H:i:s");  //date("h:i");
                $p_value = DB::table('annealing')
                                      ->where('an_id',$tapai_no)
                                      ->where('status','created')
                                      ->value('profile_id');
                //print_r($p_value);

                $an_profile = DB::table('annealing_profile')
                                      ->where('p_value',$p_value)
                                      ->first();

                $s_profile = 9; //the value to write to default register
                $sv1   =$an_profile->Sv1;
                $ramp1 =$an_profile->Ramp1;
                $out1  =$an_profile->Out1;
                $sv2   =$an_profile->Sv2;
                $soak2 =$an_profile->Soak2;
                $out2  =$an_profile->Out2;
                $sv3   =$an_profile->Sv3;
                $ramp3 =$an_profile->Ramp3;
                $out3  =$an_profile->Out3;
                $sv4   =$an_profile->Sv4;
                $soak4 =$an_profile->Soak4;
                $out4  =$an_profile->Out4;
                $sv5   =$an_profile->Sv5;
                $ramp5 =$an_profile->Ramp5;
                $out5  =$an_profile->Out5;
                $sv6   =$an_profile->Sv6;
                $soak6 =$an_profile->Soak6;
                $out6  =$an_profile->Out6;
                $sv7   =$an_profile->Sv7;
                $ramp7 =$an_profile->Ramp7;
                $out7  =$an_profile->Out7;
                $sv8   =$an_profile->Sv7;
                $soak8 =$an_profile->Soak8;
                $out8  =$an_profile->Out8;

                DB::table('annealing')
                  ->where('an_id',$tapai_no)
                  ->where('status','created')
                  ->update([
                            'date'=>$date,'Heat_on_Time'=>$start_time,'status'=>'started'
                  ]);

                //Anjali Omkar : 23-05-2022 : SMI-140 :  In annealing when one work order is started then update status to 'finished'  for rest of work orders
                $stop_time =  date("H:i:s");
                DB::table('annealing')
                ->where('an_id', '!=' , $tapai_no)
                ->where('status','started')
                ->update([
                  'status'=>'completed', 'Heat_off_Time'=>$stop_time,
                ]);

                //Anjali Omkar : 09-02-2023 : Update all annealing process alarms status to 'alarm_solved' when process is completted

                date_default_timezone_set('Asia/Kolkata');
                $solved_time = date("Y-m-d H:i:s");
                DB::table('allprocess_alarms_trs')
                   ->where('process_trs_id', '!=' , $tapai_no)
                   ->where('process_name', 'Annealing')
                   ->update(['alarm_status' => 'alarm_solved', 'alarm_solved_time' => $solved_time]);



                //Anjali Omkar : 23-05-2022 : SMI-140 :fetching all wos code starts here

                  $a_data=DB::table('annealing')
                      ->where('an_id',$tapai_no)
                      ->where('status','started')
                      ->get();

                  //$tapai_no = $a_data[0]->An_no;

                  $wo1 = $a_data[0]->M_O_No_1;
                  //print_r($wo1);
                  if($wo1 != "")
                  {
                    $wo1_arr = explode ("--", $wo1);
                    $wo1_final = $wo1_arr[0];
                    if($wo1_final > 0)
                    {
                      $fetched_size = $a_data[0]->Size_1;

                      DB::table('work_orders')
                      ->where('id', $wo1_final)
                      ->update([
                        'WO_process_status'=>'annealing' , 'annealing_id' => $tapai_no , 'WO_process_size'=>  $fetched_size
                      ]);
                    }
                  }

                  $wo2 = $a_data[0]->M_O_No_2;
                  if($wo2 != "")
                  {
                    $wo2_arr = explode ("--", $wo2);
                    $wo2_final = $wo2_arr[0];
                    if($wo2_final > 0)
                    {
                      $fetched_size = $a_data[0]->Size_2;

                      DB::table('work_orders')
                      ->where('id', $wo2_final)
                      ->update([
                        'WO_process_status'=>'annealing', 'annealing_id' => $tapai_no , 'WO_process_size'=>  $fetched_size
                      ]);
                    }
                  }

                  $wo3 = $a_data[0]->M_O_No_3;
                  if($wo3 != "")
                  {
                    $wo3_arr = explode ("--", $wo3);
                    $wo3_final = $wo3_arr[0];
                    if($wo3_final > 0)
                    {
                      $fetched_size = $a_data[0]->Size_3;

                      DB::table('work_orders')
                      ->where('id', $wo3_final)
                      ->update([
                        'WO_process_status'=>'annealing' , 'annealing_id' => $tapai_no , 'WO_process_size'=>  $fetched_size
                      ]);
                    }
                  }

                  $wo4 = $a_data[0]->M_O_No_4;
                  if($wo4 != "")
                  {
                    

                    $wo4_arr = explode ("--", $wo4);
                    $wo4_final = $wo4_arr[0];
                    if($wo4_final > 0)
                    {
                          $fetched_size = $a_data[0]->Size_4;

                          DB::table('work_orders')
                          ->where('id', $wo4_final)
                          ->update([
                            'WO_process_status'=>'annealing' , 'annealing_id' => $tapai_no , 'WO_process_size'=>  $fetched_size
                          ]);
                    }
                  }

                  $wo5 = $a_data[0]->M_O_No_5;
                  if($wo5 != "")
                  {
                    $wo5_arr = explode ("--", $wo5);
                    $wo5_final = $wo5_arr[0];
                    if($wo5_final > 0)
                    {
                          $fetched_size = $a_data[0]->Size_5;

                          DB::table('work_orders')
                          ->where('id', $wo5_final)
                          ->update([
                            'WO_process_status'=>'annealing' , 'annealing_id' => $tapai_no , 'WO_process_size'=>  $fetched_size
                          ]);
                    }
                  }


                  //06-08-2024:Anjali Omkar:SMI-230 : Add current annealing profile to annealing_profile_load table
                  //code starts here

                      $fetched_annealing_data = DB::table('annealing')
                      ->leftJoin('annealing_type_m', 'annealing.profile_id', '=', 'annealing_type_m.p_value')
                      ->select('annealing.*', 'annealing_type_m.id AS MasterID')
                      ->where('an_id',  $tapai_no)                  
                      ->get();
                    
                      $fetched_annealing_profile_master_id = $fetched_annealing_data[0]->MasterID;
                      if($fetched_annealing_profile_master_id =='' || $fetched_annealing_profile_master_id <= 0)
                        {
                          $fetched_annealing_profile_master_id = -1;
                        }

                      DB::table('annealing_profile_load')->insert([
                        'annealing_id' => $tapai_no,                      
                        'annealing_profile_master_id' => $fetched_annealing_profile_master_id  // this is primary of master table annealing_type_m
                      ]);


                  //code ends here


                    //return \App::make('redirect')->back(); 
                    //new dydns connection code starts here	  

                    
                    $annealing_started_data = DB::table('annealing')
                                  ->where('status', 'started')
                                  ->orderby('an_id','DESC')
                                  ->take(1)
                                  ->get();

                    if(count($annealing_started_data) > 0)
                        {
                           $current_annealing_id = $annealing_started_data[0]->an_id;
                           $annealing_profile_master_id = $annealing_started_data[0]->profile_id;
                        }
                    else
                        {
                           $current_annealing_id = 0;
                           $annealing_profile_master_id = 0;
                        }         

                    // Specify the URL of your local machine's script
                    $localScriptUrl = 'http://www.smirp.dyndns.org:81/annealing_profile_write.php';

                    // Construct the command

                    $command = "C:\Python312\python C:\Users\admin\PycharmProjects\pymodbus_annealing_profile_write\annealing_profile_write.py $s_profile $sv1 $ramp1 $out1 $sv2 $soak2 $out2 $sv3 $ramp3 $out3 $sv4 $soak4 $out4 $sv5 $ramp5 $out5 $sv6 $soak6 $out6 $sv7 $ramp7 $out7 $sv8 $soak8 $out8";

                              
                    // Prepare POST data
                    //$postData = ['command' => $command];
                    $postData = [
                      'command' => $command,
                      'annealing_id' => $current_annealing_id,
                      'annealing_profile_master_id' => $annealing_profile_master_id
                   ];

                    // Initialize cURL session
                    $curl = curl_init();

                    // Set cURL options
                    curl_setopt_array($curl, [
                      CURLOPT_URL => $localScriptUrl,
                        CURLOPT_RETURNTRANSFER => true, // Return the response as a string
                      CURLOPT_POST => true, // Use POST method
                        CURLOPT_POSTFIELDS => http_build_query($postData), // Set POST data
                      CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'], // Set content type
                    ]);

                    // Execute cURL request
                    $response = curl_exec($curl);

                    // Check for cURL errors
                    if ($response === false)
                            {
                          // cURL error occurred
                        $error = curl_error($curl);
                        echo "cURL Error: $error\n";
                      }
                          else {
                        // Request was successful, output the response
                        echo "Response from local machine:\n";
                        echo $response;
                        }

                    // Close cURL session
                    curl_close($curl);


		              //new code dyndns ends here

              }//1 $request->start starts here 

             

              //==================================================================================================

              //Anjali Omkar : 02-06-2022 : SMI-140 : submit code for stop button from grid
              date_default_timezone_set('Asia/Kolkata');
              $stop_time =  date("H:i:s");
              foreach($request->stop AS $key => $value)
              {//2
                     DB::table('annealing')
                     ->where('an_id',$value)
                     ->update([
                        'Heat_off_Time'=>$stop_time,'status'=>'completed'
                       ]);

                //Anjali Omkar : 09-02-2023 : Update all annealing process alarms status to 'alarm_solved' when process is completted

                date_default_timezone_set('Asia/Kolkata');
                $solved_time = date("Y-m-d H:i:s");
                DB::table('allprocess_alarms_trs')
                   ->where('process_trs_id', $value)
                   ->where('process_name', 'Annealing')
                   ->update(['alarm_status' => 'alarm_solved', 'alarm_solved_time' => $solved_time]);


                $qry_txt = "SELECT  TIMESTAMPDIFF(MINUTE, min(TIME_MTD), max(TIME_MTD)) AS TSPAN FROM melting_temperature_data WHERE ANNEALING_ID = ".$value;
                $timediff_data =  DB::select(DB::raw($qry_txt));
                $time_span     = $timediff_data[0]->TSPAN ;

                //20-03-2023 : Added by Anjali Omkar: Send mail if annealing is finished in less than 90 minutes 
                // if((float)$time_span < 90)
                //    {
                //          $subject = "Annealing time ";
                //          //$headers = "From: crmteam.smi@gmail.com" . "\r\n";
                //          $headers = "From: info@supermetalind.com" . "\r\n";
                //          $comment = "Annealing finished in less than 90 minutes";
                //          $email = "sfapps.smi@gmail.com";
                //          $data=array(
                //            'to_email'=>$email,
                //            'messages'=>$comment,
                //            'subject'=>$subject,
                //            'a_file'=>$file_name
                //          );
                //           try
                //          {
                //              Mail::send('DispatchMail.invoice_body',$data,function($message) use ($data)
                //              {

                //                $message->to($data['to_email']);
                //                $message->subject($data['subject']);
                //               // $message->from('crmteam.smi@gmail.com');

                //               $message->from('info@supermetalind.com');

                //              });
                //          }
                //          catch(Exception $e){
                //            // do nothing
                //          } 

                //    }



              }//2
              //======================================================================================================
              //echo 'tt'.$request->start[0]; exit;
              if($request->start[0] == '' || $request->start[0] <= 0)
                 {
                  $start = 0;
                }
              else
                {
                  $start = $request->start[0] ;
                }  

              if($request->stop[0] == '' || $request->stop[0] <= 0)
                {
                  $stop = 0;
               }
              else
               {
                $stop =$request->stop[0] ;
               }    

              if($request->delete[0] == '' || $request->delete[0] <= 0)
                {
                  $delete = 0;
               }
              else
               {
                $delete = $request->delete[0] ;
               }   

               //echo 'del_'.$delete; exit;



               $dataArray[]  = [
                'start' => $start,
                'delete' => $delete,
                'stop' => $stop
            ];

            $dataJson = json_encode([
              'received_data' => $dataArray,
              'status' => 'success',
              'message' => 'Data sent successfully'
           ]);
            
            // Encode the data array to JSON
           
            

               // print_r($dataJson); exit;

                // Use cURL to send data
                $ch = curl_init('http://www.smirp.dyndns.org:81/start_stop_delete_annealing.php');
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






              //=======================================================================================================



              return \App::make('redirect')->back();


            }//2


      } //end else*/
  } //ending annealing function



  public function start(request $request)
  {

        error_reporting(0);
        $flag=0;

        $annealing_data = DB::table('annealing')
                          ->orderBy('an_id','DESC')
                          ->take(3)
                          ->get();
        $annealing_data_created = DB::table('annealing')
                          ->orderBy('an_id','DESC')
                          ->where('status',"created")
                          ->get();
        if(count($annealing_data) > 0)
        {
          $flag=1;
        }
          //print_r($annealing_data);
          /*$ann_id_max = DB::table('annealing')
                            ->orderBy('an_id','DESC')
                            ->first()->value('An_no');*/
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
             return view('Annealing.anneal_start',compact('annealing_data','annealing_data_created','flag','access_pages','sub_type'));
          }
        //on submit code
        else
        {
          //form Data
          //dd($request);
          $tapai_no = $request->tapai_no;
          date_default_timezone_set('Asia/Kolkata');
          $date = date("Y-m-d");

          //Anjali Omkar:SMI-132: Change Start time to 24 hour format

          $start_time =  date("H:i:s");  //date("h:i"); Anjali Omkar : SMI-150 : Annealing entry start time and end time must be in same format.
          $p_value = DB::table('annealing')
                                ->where('An_no',$tapai_no)
                                ->where('status','created')
                                ->value('profile_id');
          //print_r($p_value);

          $an_profile = DB::table('annealing_profile')
                                ->where('p_value',$p_value)
                                ->first();

          $s_profile = 9; //the value to write to default register
          $sv1=$an_profile->Sv1;
          $ramp1=$an_profile->Ramp1;
          $out1=$an_profile->Out1;
          $sv2=$an_profile->Sv2;
          $soak2=$an_profile->Soak2;
          $out2=$an_profile->Out2;
          $sv3=$an_profile->Sv3;
          $ramp3 =$an_profile->Ramp3;
          $out3 =$an_profile->Out3;
          $sv4=$an_profile->Sv4;
          $soak4=$an_profile->Soak4;
          $out4=$an_profile->Out4;
          $sv5=$an_profile->Sv5;
          $ramp5=$an_profile->Ramp5;
          $out5=$an_profile->Out5;
          $sv6=$an_profile->Sv6;
          $soak6=$an_profile->Soak6;
          $out6=$an_profile->Out6;
          $sv7=$an_profile->Sv7;
          $ramp7=$an_profile->Ramp7;
          $out7=$an_profile->Out7;
          $sv8=$an_profile->Sv7;
          $soak8=$an_profile->Soak8;
          $out8=$an_profile->Out8;

          DB::table('annealing')
            ->where('An_no',$tapai_no)
            ->where('status','created')
            ->update([
                      'date'=>$date,'Heat_on_Time'=>$start_time,'status'=>'started'
            ]);

          //Anjali Omkar : 23-05-2022 : SMI-140 :  In annealing when one work order is started then update status to 'finished'  for rest of work orders
          DB::table('annealing')
          ->where('An_no', '!=' , $tapai_no)
          ->where('status','started')
          ->update([
            'status'=>'completed'
          ]);

           //Anjali Omkar : 09-02-2023 : Update all annealing process alarms status to 'alarm_solved' when process is completted

           date_default_timezone_set('Asia/Kolkata');
           $solved_time = date("Y-m-d H:i:s");
           DB::table('allprocess_alarms_trs')
              ->where('process_trs_id', '!=' , $tapai_no)
              ->where('process_name', 'Annealing')
              ->update(['alarm_status' => 'alarm_solved', 'alarm_solved_time' => $solved_time]);


          //Anjali Omkar : 23-05-2022 : SMI-140 :fetching all wos code starts here

            $a_data=DB::table('annealing')
                ->where('An_no',$tapai_no)
                ->where('status','started')
                ->get();

          	$tapai_no = $a_data[0]->An_no;

    				$wo1 = $a_data[0]->M_O_No_1;
            //print_r($wo1);
            if($wo1 != "")
            {
              $wo1_arr = explode ("--", $wo1);
              $wo1_final = $wo1_arr[0];
              if($wo1_final > 0)
              {
                $fetched_size = $a_data[0]->Size_1;

                DB::table('work_orders')
                ->where('id', $wo1_final)
                ->update([
                  'WO_process_status'=>'annealing' ,  'annealing_id' => $tapai_no ,  'WO_process_size'=>  $fetched_size
                ]);
              }
            }

    				$wo2 = $a_data[0]->M_O_No_2;
            if($wo2 != "")
            {
              $wo2_arr = explode ("--", $wo2);
              $wo2_final = $wo2_arr[0];
              if($wo2_final > 0)
              {
                $fetched_size = $a_data[0]->Size_2;
                DB::table('work_orders')
                ->where('id', $wo2_final)
                ->update([
                  'WO_process_status'=>'annealing'  , 'annealing_id' => $tapai_no , 'WO_process_size'=>  $fetched_size
                ]);
              }
            }

    				$wo3 = $a_data[0]->M_O_No_3;
            if($wo3 != "")
            {
              $wo3_arr = explode ("--", $wo3);
              $wo3_final = $wo3_arr[0];
              if($wo3_final > 0)
              {
                $fetched_size = $a_data[0]->Size_3;
                DB::table('work_orders')
                ->where('id', $wo3_final)
                ->update([
                  'WO_process_status'=>'annealing'  , 'annealing_id' => $tapai_no , 'WO_process_size'=>  $fetched_size
                ]);
              }
            }

    				$wo4 = $a_data[0]->M_O_No_4;
            if($wo4 != "")
            {
              $wo4_arr = explode ("--", $wo4);
              $wo4_final = $wo4_arr[0];
              if($wo4_final > 0)
              {
                    $fetched_size = $a_data[0]->Size_4;
                    DB::table('work_orders')
                    ->where('id', $wo4_final)
                    ->update([
                      'WO_process_status'=>'annealing'  , 'annealing_id' => $tapai_no , 'WO_process_size'=>  $fetched_size
                    ]);
              }
            }

    				$wo5 = $a_data[0]->M_O_No_5;
            if($wo5 != "")
            {
              $wo5_arr = explode ("--", $wo5);
              $wo5_final = $wo5_arr[0];
              if($wo5_final > 0)
              {
                    $fetched_size = $a_data[0]->Size_5;
                    DB::table('work_orders')
                    ->where('id', $wo5_final)
                    ->update([
                      'WO_process_status'=>'annealing' , 'annealing_id' => $tapai_no ,  'WO_process_size'=>  $fetched_size
                    ]);
              }
            }


          //Anjali Omkar : 23-05-2022 : SMI-140 :fetching all wos code ends here
            
                 //new dydns connection code starts here 
                  // Specify the URL of your local machine's script
                  $annealing_started_data = DB::table('annealing')
                  ->where('status', 'started')
                  ->orderby('an_id','DESC')
                  ->take(1)
                  ->get();

                if(count($annealing_started_data) > 0)
                    {
                      $current_annealing_id = $annealing_started_data[0]->an_id;
                      $annealing_profile_master_id = $annealing_started_data[0]->profile_id;
                    }
                else
                    {
                      $current_annealing_id = 0;
                      $annealing_profile_master_id = 0;
                    }         

                  $localScriptUrl = 'http://www.smirp.dyndns.org:81/annealing_profile_write.php';

                  // Construct the command

                  $command = "C:\Python312\python C:\Users\admin\PycharmProjects\pymodbus_annealing_profile_write\annealing_profile_write.py $s_profile $sv1 $ramp1 $out1 $sv2 $soak2 $out2 $sv3 $ramp3 $out3 $sv4 $soak4 $out4 $sv5 $ramp5 $out5 $sv6 $soak6 $out6 $sv7 $ramp7 $out7 $sv8 $soak8 $out8";

                  // Prepare POST data
                  //$postData = ['command' => $command];
                  $postData = [
                    'command' => $command,
                    'annealing_id' => $current_annealing_id,
                    'annealing_profile_master_id' => $annealing_profile_master_id
                  ];

                  // Initialize cURL session
                  $curl = curl_init();

                  // Set cURL options
                  curl_setopt_array($curl, [
                    CURLOPT_URL => $localScriptUrl,
                      CURLOPT_RETURNTRANSFER => true, // Return the response as a string
                    CURLOPT_POST => true, // Use POST method
                      CURLOPT_POSTFIELDS => http_build_query($postData), // Set POST data
                    CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'], // Set content type
                  ]);

                  // Execute cURL request
                  $response = curl_exec($curl);

                  // Check for cURL errors
                  if ($response === false)
                          {
                        // cURL error occurred
                      $error = curl_error($curl);
                      echo "cURL Error: $error\n";
                    }
                        else {
                      // Request was successful, output the response
                      echo "Response from local machine:\n";
                      echo $response;
                      }

                  // Close cURL session
                  curl_close($curl);
                  //new code dyndns ends here


     	//exec("C:\Python312\python C:\Users\admin\PycharmProjects\pymodbus_annealing_profile_write\annealing_profile_write.py $s_profile $sv1 $ramp1 $out1 $sv2 $soak2 $out2 $sv3 $ramp3 $out3 $sv4 $soak4 $out4 $sv5 $ramp5 $out5 $sv6 $soak6 $out6 $sv7 $ramp7 $out7 $sv8 $soak8 $out8");

           return \App::make('redirect')->back();

    } //end else*/
  } //ending annealing function

//dispay data format function
public function data(request $request)
{
  error_reporting(0);
      $q = intval($request->q);
      $aflag=0;

      $annealing_data = DB::table('annealing')
                        ->where('status','!=','started')
                        ->get();
      $work_orders = DB::table('work_orders')
                    ->where('WO_status', '!=', 'delete')
                    ->Where('invoice_status', '!=', 'yes')
                    ->get();

      $compositions = DB::table('compositions')
                                  ->get();
      foreach ($compositions as $key => $value)
      {
        $composition_list[] = "0"."--".$compositions[$key]->compo_name;
      }
      // Priyanshu 29-12-2019 : to add Raw Annealing in composition list
      foreach ($work_orders as $key => $value)
      {
        // code...
        $work_order_no[] = $work_orders[$key]->id;
        $work_order_comp[] = $work_orders[$key]->Composition;
        $work_order_id_comp[] = ($work_orders[$key]->id % 1000) . "--".$work_orders[$key]->Composition;
        $work_order_id_comp_true[] = ($work_orders[$key]->id) . "--".$work_orders[$key]->Composition;
      }
      if($annealing_data->isEmpty())
      {
        //$tapai_no = "";
    		$date = "";
    		$wo1 = "";
        $wo1_mod = "";
    		$size1 = "";
    		$wt1 = "";
    		$wo2 = "";
        $wo2_mod = "";
    		$size2 = "";
    		$wt2 = "";
    		$wo3 = "";
        $wo3_mod = "";
    		$size3 = "";
    		$wt3 = "";
    		$wo4 = "";
        $wo4_mod = "";
    		$size4 = "";
    		$wt4 = "";
    		$wo5 = "";
        $wo5_mod = "";
    		$size5 = "";
    		$wt5 = "";
    		$total = "";
    		$total_a = "";
      }
      else
      {
      //nagashree

      foreach ($annealing_data as $key => $value)
      {
        // code...
        $an_no[] = $annealing_data[$key]->An_no;
			  $an_id[] = $annealing_data[$key]->an_id;
      }
      $an_no = array_reverse($an_no);
      $an_id = array_reverse($an_id);

      error_reporting(0);

    	/*if($q == $an_no[0])
    	{
    		$z = $an_id[0];
    	}
    	if($q == $an_no[1])
    	{
    		$z = $an_id[1];
    	}
    	if($q == $an_no[2])
    	{
    		$z = $an_id[2];
    	}*/

            $a_data=DB::table('annealing')
                ->where('An_no',$q)
                ->where('status','created')
                ->get();
          	$tapai_no = $a_data[0]->An_no;
    				$date = $a_data[0]->date;
    				$wo1 = $a_data[0]->M_O_No_1;
            //print_r($wo1);
            if($wo1 != "")
            {
              $wo1_arr = explode ("--", $wo1);
              $wo1_mod = ($wo1_arr[0]%1000)."--".$wo1_arr[1];
            }
    				$size1 = $a_data[0]->Size_1;
    				$wt1 = $a_data[0]->W_T_1;
    				$wo2 = $a_data[0]->M_O_No_2;
            if($wo2 != "")
            {
              $wo2_arr = explode ("--", $wo2);
              $wo2_mod = ($wo2_arr[0]%1000)."--".$wo2_arr[1];
            }
    				$size2 = $a_data[0]->Size_2;
    				$wt2 = $a_data[0]->W_T_2;
    				$wo3 = $a_data[0]->M_O_No_3;
            if($wo3 != "")
            {
              $wo3_arr = explode ("--", $wo3);
              $wo3_mod = ($wo3_arr[0]%1000)."--".$wo3_arr[1];
            }
    				$size3 = $a_data[0]->Size_3;
    				$wt3 = $a_data[0]->W_T_3;
    				$wo4 = $a_data[0]->M_O_No_4;
            if($wo4 != "")
            {
              $wo4_arr = explode ("--", $wo4);
              $wo4_mod = ($wo4_arr[0]%1000)."--".$wo4_arr[1];
            }
    				$size4 = $a_data[0]->Size_4;
    				$wt4 = $a_data[0]->W_T_4;
    				$wo5 = $a_data[0]->M_O_No_5;
            if($wo5 != "")
            {
              $wo5_arr = explode ("--", $wo5);
              $wo5_mod = ($wo5_arr[0]%1000)."--".$wo5_arr[1];
            }
    				$size5 = $a_data[0]->Size_5;
    				$wt5 = $a_data[0]->W_T_5;
    				$total = $a_data[0]->Total;
    				$total_a = $a_data[0]->Total_AMP_consumed;


    }

      $year=date('Y');
?>
      <center>
      <table style="width:80%; font-size:20;">
        <tr>
          <td><p style="width:200px; font-size:25;"></p></td>
          <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;1</p></td>
          <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;2</p></td>
          <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;3</p></td>
          <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;4</p></td>
          <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;5</p></td>
        </tr>
        <tr>
          <td>वर्क आर्डर न.<br>(WO No.)</td>
<!--         commented by Priyanshu on 8/12/2019 for entering the data  <td>-->
          <td>
            <select name="wo1" style="width:110px; height:50px;" required>
                <option value="<?php echo $wo1;?>"><?php echo $wo1_mod;?></option>
                <?php

                    // Iterating through the work order array
                    for($i = 0; $i < count($composition_list);$i++){
                 ?>
                 <option value="<?php echo $composition_list[$i]; ?>"><?php echo $composition_list[$i]; ?></option>
                 <?php
                    }
                 ?>
               <?php

                   // Iterating through the work order array
                   for($i = 0; $i < count($work_order_no);$i++){
                ?>
                <option value="<?php echo $work_order_id_comp_true[$i]; ?>"><?php echo $work_order_id_comp[$i]; ?></option>
                <?php
                   }
                ?>
               </select>
             </td>
             <td>
             <select name="wo2" style="width:110px; height:50px;">
               <option value="<?php echo $wo2;?>"><?php echo $wo2_mod;?></option>

                 <?php

                     // Iterating through the work order array
                     for($i = 0; $i < count($composition_list);$i++){
                  ?>
                  <option value="<?php echo $composition_list[$i]; ?>"><?php echo $composition_list[$i]; ?></option>
                  <?php
                     }
                  ?>
                <?php

                    // Iterating through the work order array
                    for($i = 0; $i < count($work_order_no);$i++){
                 ?>
                 <option value="<?php echo $work_order_id_comp_true[$i]; ?>"><?php echo $work_order_id_comp[$i]; ?></option>
                 <?php
                    }
                 ?>
                </select>
              </td>
              <td>
              <select name="wo3" style="width:110px; height:50px;">
                <option value="<?php echo $wo3;?>"><?php echo $wo3_mod;?></option>
                  <?php

                      // Iterating through the work order array
                      for($i = 0; $i < count($composition_list);$i++){
                   ?>
                   <option value="<?php echo $composition_list[$i]; ?>"><?php echo $composition_list[$i]; ?></option>
                   <?php
                      }
                   ?>
                 <?php

                     // Iterating through the work order array
                     for($i = 0; $i < count($work_order_no);$i++){
                  ?>
                  <option value="<?php echo $work_order_id_comp_true[$i]; ?>"><?php echo $work_order_id_comp[$i]; ?></option>
                  <?php
                     }
                  ?>
                 </select>
               </td>
               <td>
               <select name="wo4" style="width:110px; height:50px;">
                 <option value="<?php echo $wo4;?>"><?php echo $wo4_mod;?></option>
                   <?php

                       // Iterating through the work order array
                       for($i = 0; $i < count($composition_list);$i++){
                    ?>
                    <option value="<?php echo $composition_list[$i]; ?>"><?php echo $composition_list[$i]; ?></option>
                    <?php
                       }
                    ?>
                  <?php

                      // Iterating through the work order array
                      for($i = 0; $i < count($work_order_no);$i++){
                   ?>
                   <option value="<?php echo $work_order_id_comp_true[$i]; ?>"><?php echo $work_order_id_comp[$i]; ?></option>
                   <?php
                      }
                   ?>
                  </select>
                </td>
                <td>
                <select name="wo5" style="width:110px; height:50px;">
                  <option value="<?php echo $wo5;?>"><?php echo $wo5_mod;?></option>
                    <?php

                        // Iterating through the work order array
                        for($i = 0; $i < count($composition_list);$i++){
                     ?>
                     <option value="<?php echo $composition_list[$i]; ?>"><?php echo $composition_list[$i]; ?></option>
                     <?php
                        }
                     ?>
                   <?php

                       // Iterating through the work order array
                       for($i = 0; $i < count($work_order_no);$i++){
                    ?>
                    <option value="<?php echo $work_order_id_comp_true[$i]; ?>"><?php echo $work_order_id_comp[$i]; ?></option>
                    <?php
                       }
                    ?>
                   </select>
                 </td>
               </tr>
          <!--
          <td><input type="number" name="wo1" autocomplete="off" value="php echo $wo1;?>"  style="width:110px; height:50px; font-size:24;"></td>
          <td><input type="number" name="wo2" autocomplete="off" value="?php echo $wo2;?>"  style="width:110px; height:50px; font-size:24;"></td>
          <td><input type="number" name="wo3" autocomplete="off" value="?php echo $wo3;?>"  style="width:110px; height:50px; font-size:24;"></td>
          <td><input type="number" name="wo4" autocomplete="off" value="?php echo $wo4;?>" style="width:110px; height:50px; font-size:24;"></td>
          <td><input type="number" name="wo5" autocomplete="off" value="?php echo $wo5;?>" style="width:110px; height:50px; font-size:24;"></td>
        </tr>
      -->
        <tr>
          <td>साइज<br>(Size)</td>
          <td><input type="number" name="size1" step="0.01" autocomplete="off" value="<?php echo $size1;?>"  style="width:110px; height:50px; font-size:24;" required></td>
          <td><input type="number" name="size2" step="0.01" autocomplete="off" value="<?php echo $size2;?>" style="width:110px; height:50px; font-size:24;"></td>
          <td><input type="number" name="size3" step="0.01" autocomplete="off" value="<?php echo $size3;?>" style="width:110px; height:50px; font-size:24;"></td>
          <td><input type="number" name="size4" step="0.01" autocomplete="off" value="<?php echo $size4;?>" style="width:110px; height:50px; font-size:24;"></td>
          <td><input type="number" name="size5" step="0.01" autocomplete="off" value="<?php echo $size5;?>" style="width:110px; height:50px; font-size:24;"></td>
        </tr>
        <tr>
          <td>वजन<br>(WT)</td>
          <td><input onkeyup="sum()" type="number" step="0.01" name="txt1" value="<?php echo $wt1;?>" id="txt1" autocomplete="off"  style="width:110px; height:50px; font-size:24;" required></td>
          <td><input onkeyup="sum()" type="number" step="0.01" name="txt2" value="<?php echo $wt2;?>" id="txt2" autocomplete="off"  style="width:110px; height:50px; font-size:24;"></td>
          <td><input onkeyup="sum()" type="number" step="0.01" name="txt3" value="<?php echo $wt3;?>" id="txt3" autocomplete="off"  style="width:110px; height:50px; font-size:24;"></td>
          <td><input onkeyup="sum()" type="number" step="0.01" name="txt4" value="<?php echo $wt4;?>" id="txt4" autocomplete="off"  style="width:110px; height:50px; font-size:24;"></td>
          <td>
            <input type="text" id="total"  name="total" style='visibility:hidden'   >
            <input onkeyup="sum()" type="number" step="0.01" name="txt5" value="<?php echo $wt5;?>" id="txt5" autocomplete="off"  style="width:110px; height:50px; font-size:24;">
          </td>
        </tr>
      </table>
      <br><br>
      <!-- <table style="width:60%; font-size:20;">
        <tr>
          <td>टोटल वजन<br>(Total WT)</td>
          <td><input type="number" id="total"  step="0.001" name="total" value="<?php //echo $total;?>" autocomplete="off"  style="width:110px; height:50px; font-size:24;" readonly></td>
          <td>टोटल एम्पेयर<br>(Total AMP)</td>
          <td><input type="number" step="0.001" id="total_a" value="<?php //echo $total_a;?>" name="total_a" autocomplete="off"  style="width:110px; height:50px; font-size:24;" readonly></td>
        </tr>
      </table> -->
      <br><br>
      <table>
        <tr>
          <td><center><input type="submit" name="submit" value="submit" style="font-size:24; height:50px; width:150px;"></center></td>
        </tr>
      </table>
      </center>
      <?php
} //end data function


//dispay data format function
public function data_start(request $request)
{
      $q = intval($request->q);
      /*$aflag=0;
      $annealing_data = DB::table('annealing')
                        ->where('status','created')
                        ->get();
      //nagashree
      $work_orders = DB::table('work_orders')
                    ->where('WO_status', '!=', 'delete')
                    ->Where('invoice_status', '!=', 'yes')
                    ->get();

      $compositions = DB::table('compositions')
                                  ->get();
      foreach ($compositions as $key => $value)
      {
  		  $composition_list[] = "0"."--".$compositions[$key]->compo_name;
      }
      foreach ($work_orders as $key => $value)
      {
        // code...
        $work_order_no[] = $work_orders[$key]->id;
  		  $work_order_comp[] = $work_orders[$key]->Composition;
        $work_order_id_comp[] = ($work_orders[$key]->id % 1000) . "--".$work_orders[$key]->Composition;
        $work_order_id_comp_true[] = ($work_orders[$key]->id) . "--".$work_orders[$key]->Composition;
      }
      foreach ($annealing_data as $key => $value)
      {
        // code...
        $an_no[] = $annealing_data[$key]->An_no;
			  $an_id[] = $annealing_data[$key]->an_id;
      }

      $an_no = array_reverse($an_no);
      $an_id = array_reverse($an_id);

      error_reporting(0);

    	if($q == $an_no[0])
    	{
    		$z = $an_id[0];
    	}
    	if($q == $an_no[1])
    	{
    		$z = $an_id[1];
    	}
    	if($q == $an_no[2])
    	{
    		$z = $an_id[2];
    	}

    	if($q == $an_no[0] || $q == $an_no[1] || $q == $an_no[2])
    	{
    		    $innerflag=0;
            $a_data=DB::table('annealing')
                ->where('An_no',$q)
                ->where('an_id',$z)
                ->get();
          	$tapai_no = $a_data[0]->An_no;
    				$date = $a_data[0]->date;
    				$start_time = $a_data[0]->Heat_on_Time;
    				$start_reading = $a_data[0]->AMP_reading_heat_on;
    				$stop_time = $a_data[0]->Heat_off_Time;
    				$stop_reading = $a_data[0]->AMP_reading_heat_off;
    				$wo1 = $a_data[0]->M_O_No_1;
            if($wo1 != "")
            {
              $wo1_arr = explode ("--", $wo1);
              $wo1 = ($wo1_arr[0]%1000)."--".$wo1_arr[1];
            }
    				$size1 = $a_data[0]->Size_1;
    				$wt1 = $a_data[0]->W_T_1;
    				$wo2 = $a_data[0]->M_O_No_2;
            if($wo2 != "")
            {
              $wo2_arr = explode ("--", $wo2);
              $wo2 = ($wo2_arr[0]%1000)."--".$wo2_arr[1];
            }
    				$size2 = $a_data[0]->Size_2;
    				$wt2 = $a_data[0]->W_T_2;
    				$wo3 = $a_data[0]->M_O_No_3;
            if($wo3 != "")
            {
              $wo3_arr = explode ("--", $wo3);
              $wo3 = ($wo3_arr[0]%1000)."--".$wo3_arr[1];
            }
    				$size3 = $a_data[0]->Size_3;
    				$wt3 = $a_data[0]->W_T_3;
    				$wo4 = $a_data[0]->M_O_No_4;
            if($wo4 != "")
            {
              $wo4_arr = explode ("--", $wo4);
              $wo4 = ($wo4_arr[0]%1000)."--".$wo4_arr[1];
            }
    				$size4 = $a_data[0]->Size_4;
    				$wt4 = $a_data[0]->W_T_4;
    				$wo5 = $a_data[0]->M_O_No_5;
            if($wo5 != "")
            {
              $wo5_arr = explode ("--", $wo5);
              $wo5 = ($wo5_arr[0]%1000)."--".$wo5_arr[1];
            }
    				$size5 = $a_data[0]->Size_5;
    				$wt5 = $a_data[0]->W_T_5;
    				$total = $a_data[0]->Total;
    				$total_a = $a_data[0]->Total_AMP_consumed;

            if(count($a_data) > 0)
            {
                $innerflag =1;
            }
    	}
    	if($innerflag != 1)
    	{
    		$tapai_no = "";
    		$date = "";
    		$start_time = "";
    		$start_reading = "";
    		$stop_time = "";
    		$stop_reading = "";
    		$wo1 = "";
    		$size1 = "";
    		$wt1 = "";
    		$wo2 = "";
    		$size2 = "";
    		$wt2 = "";
    		$wo3 = "";
    		$size3 = "";
    		$wt3 = "";
    		$wo4 = "";
    		$size4 = "";
    		$wt4 = "";
    		$wo5 = "";
    		$size5 = "";
    		$wt5 = "";
    		$total = "";
    		$total_a = "";
    	}
      $year=date('Y');*/
?>
      <center>
      <table>
        <tr>
          <td><center><br><input type="submit" name="submit" value="start" class='btn btn-success' style="font-size:24; height:50px; width:150px;"></center></td>
        </tr>
      </table>
      </center>
      <?php
} //end data function


//date wise  display annealing record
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
    if($request->isMethod('get'))
    {
      return view('Annealing.record',compact('access_pages','sub_type'));
    }
    else
    {
      //dd($request);
        //on submit  
                    if($request->submit == 'OK')
                      {
                        //code for ok button starts here
                        $to = $request->to;
                        $from = $request->from;
  
                        if($to != "")
                        {
                          $to1 = str_replace('/', '-', $to);
                          $f_to =  date('Y-m-d', strtotime($to1));
                        }
                        else
                        {
                          $f_to = "";
                        }
  
                        if($from != "")
                        {
                          $from1 = str_replace('/', '-', $from);
                          $f_from =  date('Y-m-d', strtotime($from1));
                        }
                        else
                        {
                          $f_from = "";
                        }
  
                        $flag=0;
                        $n=1;
                        //to date exists
                        if($f_from == "" && $f_to != "")
                            {
                                    $date = date("Y-m-d");
                                    // $record=DB::table('annealing')
                                    //       ->where('date',$f_to)
                                    //       ->get();
                                    $record = DB::table('annealing')
                                          ->leftJoin('annealing_type_m', 'annealing.profile_id', '=', 'annealing_type_m.p_value')
                                          ->select(
                                              'annealing.*',
                                              DB::raw("COALESCE(annealing_type_m.annealing_type, 'NA') as annealing_type")
                                          )
                                          ->where('date',$f_to)
                                          ->orderBy('an_id', 'DESC')                                         
                                          ->get();      




                                        $n=0;
                                      //print_r($record);
                            }
                            //form date exists
                            elseif($f_to == "" && $f_from != "")
                            {
                                      // $record=DB::table('annealing')
                                      // ->where('date',$f_from)
                                      // ->get();
                                      $record = DB::table('annealing')
                                      ->leftJoin('annealing_type_m', 'annealing.profile_id', '=', 'annealing_type_m.p_value')
                                      ->select(
                                          'annealing.*',
                                          DB::raw("COALESCE(annealing_type_m.annealing_type, 'NA') as annealing_type")
                                      )
                                      ->where('date',$f_from)
                                      ->orderBy('an_id', 'DESC')                                         
                                      ->get();    
                                $n=0;
  
                            }
                            //both date exists
                            elseif($f_from != "" && $f_to != "")
                            {
                                if($f_from < $f_to)
                                {
  
  
                                  // $record=DB::table('annealing')
                                  //        ->whereBetween('date', array("$f_from","$f_to"))
                                  //         ->get();

                                  $record = DB::table('annealing')
                                  ->leftJoin('annealing_type_m', 'annealing.profile_id', '=', 'annealing_type_m.p_value')
                                  ->select(
                                      'annealing.*',
                                      DB::raw("COALESCE(annealing_type_m.annealing_type, 'NA') as annealing_type")
                                  )
                                  ->whereBetween('date', array("$f_from","$f_to"))
                                  ->orderBy('an_id', 'DESC')                                         
                                  ->get();    

                                    $n=0;
                                }
                                else
                                {
                                  echo "<script>alert('To Date થી From Date ઓછી હોવી જોઈએ');
                                        window.location.replace('/Annealing/record');
                                  </script>";
                                }
  
                            } //endelseif
                            //both date not exists
                            elseif($f_from == "" && $f_to == "")
                            {
                                  $date = date("Y/m/d");
                                  // $record=DB::table('annealing')
                                  //        ->where('date',$date)
                                  //         ->get();
                                  $record = DB::table('annealing')
                                  ->leftJoin('annealing_type_m', 'annealing.profile_id', '=', 'annealing_type_m.p_value')
                                  ->select(
                                      'annealing.*',
                                      DB::raw("COALESCE(annealing_type_m.annealing_type, 'NA') as annealing_type")
                                  )
                                  ->where('date',$date)
                                  ->orderBy('an_id', 'DESC')                                         
                                  ->get();
                                    $n=0;
  
                            }
                          else
                          {
                             $flag=1;
                          }
                            $from = $request->from;
                            $to = $request->to;
                          return view('Annealing.record',compact('record','flag','n','from','to','access_pages','sub_type'));
                        //code for ok button stops here
                      }

                      //====================================================================================================

                      if($request->submit == 'Save Reading')
                      {
                        foreach($request->start_reading as $skey=>$svalue)
                        {
                          DB::table('annealing')
                          ->where('an_id' , $skey)
                          ->update(['start_reading'=>$svalue]);                      
                        }
    
                        foreach($request->stop_reading as $pkey=>$pvalue)
                        {
                          DB::table('annealing')
                          ->where('an_id' , $pkey)
                          ->update(['stop_reading'=>$pvalue]);                      
                        }

                        $data = [
                          'start_reading' => $request->start_reading,
                          'stop_reading' => $request->stop_reading
                        ];
    
                        //$dataJson = json_encode($data);

                        $dataJson = json_encode([
                          'received_data' => $data,
                          'status' => 'success',
                          'message' => 'Data sent successfully'
                       ]);
    
                        // Use cURL to send data
                        $ch = curl_init('http://www.smirp.dyndns.org:81/update_annealing_reading.php');
    
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        curl_setopt($ch, CURLOPT_POST, true);
                        curl_setopt($ch, CURLOPT_POSTFIELDS, [
                            'data' => $dataJson
                        ]);
    
                        echo $response = curl_exec($ch); exit;
    
                        if(curl_errno($ch)) 
                        {
                            echo 'cURL error: ' . curl_error($ch);
                        } 
                        else 
                        {
                            echo 'Response from server: ' . $response;
                        }
    
                        curl_close($ch);
                        return \App::make('redirect')->back();
                          
                      }      


                     
    }//end else
}//record function over

//annealing profile function start
public function profile_auto(request $request)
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
  if($request->isMethod('get'))
  {
    return view('Annealing.profile_auto',compact('access_pages','sub_type'));
  }//get method end
  else
  {
    //fetching form data
      $sv1 = $request->e_sv1;
  		$sv2 = $request->e_sv2;
  		$sv3 = $request->e_sv3;
  		$sv4 = $request->e_sv4;
  		$sv5 = $request->e_sv5;
  		$sv6 = $request->e_sv6;
  		$sv7 = $request->e_sv7;
  		$sv8 = $request->e_sv8;
  		$out1 = $request->e_out1;
  		$out2 = $request->e_out2;
  		$out3 = $request->e_out3;
  		$out4 = $request->e_out4;
  		$out5 = $request->e_out5;
  		$out6 = $request->e_out6;
  		$out7 = $request->e_out7;
  		$out8 = $request->e_out8;
  		$soak2 = $request->st2;
  		$soak4 = $request->st4;
  		$soak6 = $request->st6;
  		$soak8 = $request->st8;
  		$ramp1 = $request->rt1;
  		$ramp3 = $request->rt3;
  		$ramp5 = $request->rt5;
  		$ramp7 = $request->rt7;
  		$s_profile= $request->s_profile;
  		$flag= $request->flag;
  		if($flag == 0)
  		{
        //if data not exists then insert data into annealing table
  		  DB::insert('insert into annealing_profile (p_value,Sv1,Ramp1,Out1,Sv2,Soak2,Out2,
                                                   Sv3,Ramp3,Out3,Sv4,Soak4,Out4,Sv5,Ramp5,Out5,
                                                   Sv6,Soak6,Out6,Sv7,Ramp7,Out7,Sv8, Soak8, Out8)
                                                   values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                                                   [$s_profile,$sv1,$ramp1,$out1,$sv2,$soak2,$out2,$sv3,$ramp3,$out3,
                                                   $sv4,$soak4,$out4,$sv5,$ramp5,$out5,$sv6,$soak6,$out6,$sv7,$ramp7,
                                                   $out7,$sv8,$soak8,$out8]);

      	//exec("C:\Python312\python C:\Users\admin\PycharmProjects\pymodbus_annealing_profile_write\annealing_profile_write.py $s_profile $sv1 $ramp1 $out1 $sv2 $soak2 $out2 $sv3 $ramp3 $out3 $sv4 $soak4 $out4 $sv5 $ramp5 $out5 $sv6 $soak6 $out6 $sv7 $ramp7 $out7 $sv8 $soak8 $out8");


  		}
  		else
  		{
        //if data exists then update data into annealing table
        DB::table('annealing_profile')
          ->where('p_value',$s_profile)
          ->update([
                      'Sv1'=>$sv1,'Ramp1'=>$ramp1,'Out1'=>$out1,
                      'Sv2'=>$sv2,'Soak2'=>$soak2,'Out2'=>$out2,
                      'Sv3'=>$sv3,'Ramp3'=>$ramp3,'Out3'=>$out3,
                      'Sv4'=>$sv4,'Soak4'=>$soak4,'Out4'=>$out4,
                      'Sv5'=>$sv5,'Ramp5'=>$ramp5,'Out5'=>$out5,
                      'Sv6'=>$sv6,'Soak6'=>$soak6,'Out6'=>$out6,
                      'Sv7'=>$sv7,'Ramp7'=>$ramp7,'Out7'=>$out7,
                      'Sv8'=>$sv8,'Soak8'=>$soak8,'Out8'=>$out8
          ]);

  						//exec("C:\Python312\python C:\Users\admin\PycharmProjects\pymodbus_annealing_profile_write\annealing_profile_write.py $s_profile $sv1 $ramp1 $out1 $sv2 $soak2 $out2 $sv3 $ramp3 $out3 $sv4 $soak4 $out4 $sv5 $ramp5 $out5 $sv6 $soak6 $out6 $sv7 $ramp7 $out7 $sv8 $soak8 $out8");

  		}
       return \App::make('redirect')->back();
  }//post method over


}//end annealing profile function

//========================================================================


//annealing profile function start
public function profile_trial(request $request)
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
  if($request->isMethod('get'))
  {
    return view('Annealing.profile_trial',compact('access_pages','sub_type'));
  }//get method end
  else
  {
    //fetching form data
      $sv1 = $request->e_sv1;
  		$sv2 = $request->e_sv2;
  		$sv3 = $request->e_sv3;
  		$sv4 = $request->e_sv4;
  		$sv5 = $request->e_sv5;
  		$sv6 = $request->e_sv6;
  		$sv7 = $request->e_sv7;
  		$sv8 = $request->e_sv8;
  		$out1 = $request->e_out1;
  		$out2 = $request->e_out2;
  		$out3 = $request->e_out3;
  		$out4 = $request->e_out4;
  		$out5 = $request->e_out5;
  		$out6 = $request->e_out6;
  		$out7 = $request->e_out7;
  		$out8 = $request->e_out8;
  		$soak2 = $request->st2;
  		$soak4 = $request->st4;
  		$soak6 = $request->st6;
  		$soak8 = $request->st8;
  		$ramp1 = $request->rt1;
  		$ramp3 = $request->rt3;
  		$ramp5 = $request->rt5;
  		$ramp7 = $request->rt7;
  		$s_profile= $request->s_profile;
  		$flag= $request->flag;
  		if($flag == 0)
  		{
        //if data not exists then insert data into annealing table
  		  DB::insert('insert into annealing_profile_trial (p_value,Sv1,Ramp1,Out1,Sv2,Soak2,Out2,
                                                   Sv3,Ramp3,Out3,Sv4,Soak4,Out4,Sv5,Ramp5,Out5,
                                                   Sv6,Soak6,Out6,Sv7,Ramp7,Out7,Sv8, Soak8, Out8)
                                                   values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                                                   [$s_profile,$sv1,$ramp1,$out1,$sv2,$soak2,$out2,$sv3,$ramp3,$out3,
                                                   $sv4,$soak4,$out4,$sv5,$ramp5,$out5,$sv6,$soak6,$out6,$sv7,$ramp7,
                                                   $out7,$sv8,$soak8,$out8]);

      	exec("C:\Python312\python C:\Users\admin\PycharmProjects\pymodbus_annealing_profile_write\annealing_profile_write.py $s_profile $sv1 $ramp1 $out1 $sv2 $soak2 $out2 $sv3 $ramp3 $out3 $sv4 $soak4 $out4 $sv5 $ramp5 $out5 $sv6 $soak6 $out6 $sv7 $ramp7 $out7 $sv8 $soak8 $out8");


  		}
  		else
  		{
        //if data exists then update data into annealing table
        DB::table('annealing_profile_trial')
          ->where('p_value',$s_profile)
          ->update([
                      'Sv1'=>$sv1,'Ramp1'=>$ramp1,'Out1'=>$out1,
                      'Sv2'=>$sv2,'Soak2'=>$soak2,'Out2'=>$out2,
                      'Sv3'=>$sv3,'Ramp3'=>$ramp3,'Out3'=>$out3,
                      'Sv4'=>$sv4,'Soak4'=>$soak4,'Out4'=>$out4,
                      'Sv5'=>$sv5,'Ramp5'=>$ramp5,'Out5'=>$out5,
                      'Sv6'=>$sv6,'Soak6'=>$soak6,'Out6'=>$out6,
                      'Sv7'=>$sv7,'Ramp7'=>$ramp7,'Out7'=>$out7,
                      'Sv8'=>$sv8,'Soak8'=>$soak8,'Out8'=>$out8
          ]);

  						exec("C:\Python312\python C:\Users\admin\PycharmProjects\pymodbus_annealing_profile_write\annealing_profile_write.py $s_profile $sv1 $ramp1 $out1 $sv2 $soak2 $out2 $sv3 $ramp3 $out3 $sv4 $soak4 $out4 $sv5 $ramp5 $out5 $sv6 $soak6 $out6 $sv7 $ramp7 $out7 $sv8 $soak8 $out8");

  		}
       return \App::make('redirect')->back();
  }//post method over


}//end annealing profile function


//fetching profile data
public function profile_data(request $request)
{
      $q = $request->q;
      $flag = 0;
      $ann_profile=DB::table('annealing_profile')
                  ->where('p_value',$q)
                  ->get();

    if(count($ann_profile) > 0)
    {
      //fetching data
      $sv1 = $ann_profile[0]->Sv1;
      $sv2 = $ann_profile[0]->Sv2;
      $sv3 = $ann_profile[0]->Sv3;
      $sv4 = $ann_profile[0]->Sv4;
      $sv5 = $ann_profile[0]->Sv5;
      $sv6 = $ann_profile[0]->Sv6;
      $sv7 = $ann_profile[0]->Sv7;
      $sv8 = $ann_profile[0]->Sv8;
      $out1 = $ann_profile[0]->Out1;
      $out2 = $ann_profile[0]->Out2;
      $out3 = $ann_profile[0]->Out3;
      $out4 = $ann_profile[0]->Out4;
      $out5 = $ann_profile[0]->Out5;
      $out6 = $ann_profile[0]->Out6;
      $out7 = $ann_profile[0]->Out7;
      $out8 = $ann_profile[0]->Out8;
      $soak2 = $ann_profile[0]->Soak2;
      $soak4 = $ann_profile[0]->Soak4;
      $soak6 = $ann_profile[0]->Soak6;
      $soak8 = $ann_profile[0]->Soak8;
      $ramp1 = $ann_profile[0]->Ramp1;
      $ramp3 = $ann_profile[0]->Ramp3;
      $ramp5 = $ann_profile[0]->Ramp5;
      $ramp7 = $ann_profile[0]->Ramp7;
      $flag=1;
      }

      if($flag != 1)//if data not exists
      {
      $sv1 = 0;
      $sv2 = 0;
      $sv3 = 0;
      $sv4 = 0;
      $sv5 = 0;
      $sv6 = 0;
      $sv7 = 0;
      $sv8 = 0;
      $out1 = 0;
      $out2 = 0;
      $out3 = 0;
      $out4 = 0;
      $out5 = 0;
      $out6 = 0;
      $out7 = 0;
      $out8 = 0;
      $soak2 = 0;
      $soak4 = 0;
      $soak6 = 0;
      $soak8 = 0;
      $ramp1 = 0;
      $ramp3 = 0;
      $ramp5 = 0;
      $ramp7 = 0;
      }
      // display data format
      echo "<br>";
      echo "<input type='hidden' name='flag' value='$flag' style='width:110px; height:50px; font-size:24;'>";
      echo "<table style='width:50%;height:20%; font-size:20;'>
            <tr>
            <td><center></center></td>
            <td><center>SV</center></td>
            <td><center>Ramp Time</center></td>
            <td><center>Soak Time</center></td>
            <td><center>Out<center></td>
            </tr>";
       echo "<tr>";
       echo "<td><center>1</center></td>";
       echo "<td><center><input type='number' name='e_sv1' value='$sv1' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "<td><center><input type='number' name='rt1' value='$ramp1' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "<td></td>";
       echo "<td><center><input type='number' name='e_out1' value='$out1' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "</tr>";
       echo "<tr>";
       echo "<td><center>2</center></td>";
       echo "<td><center><input type='number' name='e_sv2' value='$sv2' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "<td></td>";
       echo "<td><center><input type='number' name='st2' value='$soak2' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "<td><center><input type='number' name='e_out2' value='$out2' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "</tr>";
       echo "<tr>";
       echo "<td><center>3</center></td>";
       echo "<td><center><input type='number' name='e_sv3' value='$sv3' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "<td><center><input type='number' name='rt3' value='$ramp3' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "<td></td>";
       echo "<td><center><input type='number' name='e_out3' value='$out3' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "</tr>";
       echo "<tr>";
       echo "<td><center>4</center></td>";
       echo "<td><center><input type='number' name='e_sv4' value='$sv4' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "<td></td>";
       echo "<td><center><input type='number' name='st4' value='$soak4' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "<td><center><input type='number' name='e_out4' value='$out4' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "</tr>";
       echo "<tr>";
       echo "<td><center>5</center></td>";
       echo "<td><center><input type='number' name='e_sv5' value='$sv5' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "<td><center><input type='number' name='rt5' value='$ramp5' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "<td></td>";
       echo "<td><center><input type='number' name='e_out5' value='$out5' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "</tr>";
       echo "<tr>";
       echo "<td><center>6</center></td>";
       echo "<td><center><input type='number' name='e_sv6' value='$sv6' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "<td></td>";
       echo "<td><center><input type='number' name='st6' value='$soak6' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "<td><center><input type='number' name='e_out6' value='$out6' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "</tr>";
       echo "<tr>";
       echo "<td><center>7</center></td>";
       echo "<td><center><input type='number' name='e_sv7' value='$sv7' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "<td><center><input type='number' name='rt7' value='$ramp7' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "<td></td>";
       echo "<td><center><input type='number' name='e_out7' value='$out7' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "</tr>";
       echo "<tr>";
       echo "<td><center>8</center></td>";
       echo "<td><center><input type='number' name='e_sv8' value='$sv8' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "<td></td>";
       echo "<td><center><input type='number' name='st8' value='$soak8' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "<td><center><input type='number' name='e_out8' value='$out8' style='width:110px; height:50px; font-size:24;'></center></td>";
       echo "</tr>";
       echo "<tr>
            <td colspan='5'><center><br><input type='submit' name='submit' value='submit' style='font-size:20; height:30px; width:100px;'></center></td>
            </tr>
            </table>";
      //end display data format
 }//end profile data function
 //===========================================================================================================================
 public function insert_weight_entry(request $request)
 {
  
   $sensor_weight = $request->weight;
   $deviceid      = $request->devid;
   $screen        = $request->screen;
   $pinv_id       = $request->tapai_no;
   $poid         = $request->woid;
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
 $pinv_id,                                             
 $poid, 
 $sensor_weight,
 '0',
 $table_name

]);

echo $result ? '1' : '0';

 }



 //===========================================================================================================================

}//end controller

?>

