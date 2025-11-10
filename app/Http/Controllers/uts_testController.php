<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\uts_test;
use App\mst_rcd_uts;
use Illuminate\Support\Facades\Redirect;
use Auth;
// Using cURL directly to avoid external Composer dependencies
/*
        This controller is created for three pages like:
                    - for net weight
                    - for gross weight
                    - for uts testing entery
                    - and also for uts testing all records
                    -adding record of combination of party_name,size and composition if not exist

        the functionalities of this page are:
        -get net wight and gross weight
        -add uts test record work order wise
        -display all testing record date wise


      Developer :1) Jagruti Gohel
@copyright of Super Metal Indurstries

*/
class uts_testController extends Controller
{

    // net weight code start
    public function create(Request $request)//assign net weight bundle wise for work order
    {
      error_reporting(0);
      //ini_set('memory_limit','2048M');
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
      $work_orders = DB::table('work_orders')
                    ->where('WO_status', '!=', 'delete')
                      ->where('WO_status', '!=', 'dispatch')
                    ->Where('invoice_status', '!=', 'yes')
                    ->get();
        if ($request->isMethod('get'))
            return view('net_weights.form', compact('sub_type','work_orders','access_pages'));
        else {

                      $flag=1;
                      $flag1=1;
                      $d_id = $request->d_id;
                      $w_id = $request->w_id;
                      $bundle_no = $request->bundle_no;
                      $wt        = $request->wt;
                      $sensor_net_wt = $request->sensor_net_wt;
                      if($sensor_net_wt == '')
                       {
                        $sensor_net_wt = '-1';
                       }

                      if($w_id == 'no')
                      {
                        echo "<script>alert('Select Work Order Number');
                                      window.location.replace('/net_weight')</script>";
                      }
                      if($bundle_no!='' || $wt!='')
		                  {		   
                               $uts_tests = DB::table('bun_data')
                                             ->where('wo_id', '=', $w_id)
                                             ->get();
                               if(count($uts_tests) > 0  )
                               {

                               $flag=0;

                               }
                               if($wt != 0)
                               {
                                      if($flag == 0) // if no bundles are present for relevant wo record
                                      {
                                        foreach($uts_tests AS $nkey => $nvalue)
                                        {
                                          if($uts_tests[$nkey]->wo_id == $w_id && $uts_tests[$nkey]->bundle_no == $bundle_no && $uts_tests[$nkey]->inv_status != "yes")
                                          {
                                            DB::table('bun_data')
                                            ->where('wo_id', $w_id)
                                            ->where('id',$uts_tests[$nkey]->id)
                                            ->update([
                                                      'net_wt' => $wt,
                                                      'sensor_net_wt' => $sensor_net_wt
                                                    ]);
                                                  $flag1=0;
                                          }
                                          else if($uts_tests[$nkey]->wo_id == $w_id && $uts_tests[$nkey]->bundle_no == $bundle_no && $uts_tests[$nkey]->inv_status == "yes")
                                          {
                                            echo "<script>alert('Net WT cannot be changed since invoice has been made');</script>";
                                            $flag1=0;
                                          }

                                        }
                                        if($flag1==1)
                                        {
                                          DB::insert('insert into bun_data (wo_id,bundle_no,net_wt,inv_status, sensor_net_wt)
                                                                        values(?,?,?,?,?)',[$w_id,$bundle_no,$wt,'no', $sensor_net_wt]);
                                          //Anjali Omkar:27-09-2024:SMI-250-2 : Insert in weight_entry table

                                          DB::insert('insert into weight_entry 
                                          (
                                              weighing_scale_no, 
                                              parameter1, 
                                              parameter2, 
                                              parameter3, 
                                              sensor_weight, 
                                              manual_weight
                                          )
                                          values 
                                          (
                                              ?, ?, ?, ?, ?, ?
                                          )
                                          ', 
                                          [
                                          $d_id,
                                          'NW',
                                          $w_id, 
                                          $bundle_no,                                          
                                          $sensor_net_wt, 
                                          $wt
                                          ]);


                                          //Anjali Omkar : 27-05-2022 : SMI-140 :  status of work order should be updated in WO_process_status column .

                                           $Fetch_WO_bundles_QRY = DB::select(DB::raw("SELECT COUNT(`bundle_no`) as 'NoOfBundles' FROM `bun_data` WHERE `wo_id`=".$w_id." AND bundle_no > 0 "));
                                           $NoOfBundles          = $Fetch_WO_bundles_QRY[0]->NoOfBundles;

                                           if($NoOfBundles == 1)
                                              {
                                               $wo_size_data = DB::table('work_orders')
                                                                ->where('id', $w_id)
                                                                ->get();

                                                    DB::table('work_orders')
                                                    ->where('id', $w_id)
                                                    ->update([
                                                      'WO_process_status'=>'ready' ,  'WO_process_size'=> $wo_size_data[0]->Size
                                                    ]);
                                              }


                                        }
                                      }
                                      else // if bundles are present for relevant wo record
                                      {
                                        DB::insert('insert into bun_data (wo_id, bundle_no, net_wt, sensor_net_wt)
                                                                      values(?,?,?,?)',[$w_id, $bundle_no, $wt ,$sensor_net_wt]);
                                        
                                        //Anjali Omkar:27-09-2024:Insert weight in weight_entry table
                                        DB::insert('insert into weight_entry 
                                        (
                                            weighing_scale_no, 
                                            parameter1, 
                                            parameter2, 
                                            parameter3, 
                                            sensor_weight, 
                                            manual_weight
                                        )
                                        values 
                                        (
                                            ?, ?, ?, ?, ?, ?
                                        )
                                        ', 
                                        [
                                          $d_id,
                                          'NW',
                                          $w_id, 
                                          $bundle_no,                                          
                                          $sensor_net_wt, 
                                          $wt
                                      
                                        ]);

                                        DB::table('work_orders')
                                            ->where('id',$w_id)
                                            ->update([
                                                        'net_weight' => 'yes'
                                                    ]);

                                        //Anjali Omkar : 27-05-2022 : SMI-140 :  status of work order should be updated in WO_process_status column .

                                        $Fetch_WO_bundles_QRY = DB::select(DB::raw("SELECT COUNT(`bundle_no`) as 'NoOfBundles' FROM `bun_data` WHERE `wo_id`=".$w_id." AND bundle_no > 0 "));
                                        $NoOfBundles          = $Fetch_WO_bundles_QRY[0]->NoOfBundles;

                                        if($NoOfBundles == 1)
                                        {
                                          $wo_size_data = DB::table('work_orders')
                                                                ->where('id', $w_id)
                                                                ->get();

                                             DB::table('work_orders')
                                             ->where('id', $w_id)
                                             ->update([
                                               'WO_process_status'=>'ready' , 'WO_process_size'=> $wo_size_data[0]->Size
                                             ]);
                                        }





                                     }
                               }
                               else
                               {
                               foreach($uts_tests AS $nkey => $nvalue)
                               {
                                 if($uts_tests[$nkey]->wo_id == $w_id && $uts_tests[$nkey]->bundle_no == $bundle_no && $uts_tests[$nkey]->inv_status != "yes")
                                 {
                                   $temp = $uts_tests[$nkey]->id;
                                   DB::table('bun_data')
                                       ->where('id',$uts_tests[$nkey]->id)
                                       ->update([
                                                   'inv_status' => 'deleted',
                                                   'bundle_no' => '0'
                                               ]);
                                               $flag1=1;
                                 }
                                 else if($uts_tests[$nkey]->wo_id == $w_id && $uts_tests[$nkey]->bundle_no == $bundle_no && $uts_tests[$nkey]->inv_status == "yes")
                                 {
                                   echo "<script>alert('Net WT cannot be changed since invoice has been made');</script>";
                                   $flag1=0;
                                 }

                               }




                               $uts_tests=NULL;
                               if($flag1 != 0)
                               {
                                 $uts_tests = DB::table('bun_data')
                                               ->where('wo_id', '=', $w_id)
                                               ->where('bundle_no', '!=', 0)
                                               ->where('net_wt','!=',0)
                                               ->get();
                                               //  $net = $uts_tests;

                                 if(count($uts_tests) > 0)
                                 {
                                   $net = $uts_tests;
                                   $a = count($net);

                                   $i=1;
                                   foreach($net AS $n1key => $n1value)
                                   {
                                     if($net[$n1key]->bundle_no != 0 && $net[$n1key]->inv_status != "yes")
                                     {
                                       DB::table('bun_data')
                                           ->where('id',$net[$n1key]->uts_test_id)
                                           ->update([
                                                       'bundle_no' => $i
                                                   ]);
                                       $i++;

                                     }
                                   }
                                 }
                               }
                                //Anjali Omkar : 28-05-2022 : SMI-140 :if no bundles are present for relevant wo then change its status to draw
                                $Fetch_WO_bundles_QRY = DB::select(DB::raw("SELECT COUNT(`bundle_no`) as 'NoOfBundles' FROM `bun_data` WHERE `wo_id`=".$w_id." AND bundle_no > 0 "));
                                $NoOfBundles          = $Fetch_WO_bundles_QRY[0]->NoOfBundles;

                                if($NoOfBundles <= 0)
                                {
                                     //Anjali Omkar :25-05-2023 : Select max of drawid for relevant work order and update its die size

                                     $draw_data         = DB::table('draw')
                                                          ->where('wo_no', $w_id)
                                                          ->orderby('draw_id', 'DESC')
                                                          ->take(1)
                                                          ->get();

                                      DB::table('work_orders')
                                      ->where('id', $w_id)
                                      ->update([
                                        'WO_process_status'=>'draw' , 'WO_process_size'=> $draw_data[0]->Die_Size
                                      ]);
                                }



                               }
                               \Artisan::call('cache:clear');
                                   return redirect()->back()->with('status','Cache Cleared!');
                            

                    }//end if
                  }//end else
        }

    public function getbundlenumber(Request $request)
    {
      $q = intval($request->q);

      $uts_tests = DB::table('bun_data')
                        ->where('wo_id', '=', $q)
                        ->Where('inv_status', '!=', 'deleted')
                        ->orderBy('bundle_no','asc')
                        ->get();

        echo $temp = count($uts_tests) + 1 ;

    }

    public function netwt(Request $request)// display all net weights records at right side
    {
      $q = intval($request->q);
        if($q != "no")
        {
        	$flag=1;
        	$g=1;
        	$sum_qty=0;

          $uts_tests = DB::table('bun_data')
                        ->where('wo_id', '=', $q)
                        ->Where('inv_status', '!=', 'deleted')
                        ->orderBy('bundle_no','asc')
                        ->get();
//echo count($uts_tests);
        	if(count($uts_tests) > 0)
        	{
        		//$uts_tests[] = $row;
        		$flag=0;
        	}
        	//print_r($uts_tests);

        	if($flag == 0)
        	{
        		echo "<div class='table-responsive'><table border='1' style='height:40%; width: 40%; font-size:30;'>";
        		echo "<tr>";
        			echo "<td>Bundle_No</td>";
        			echo "<td>Net WT</td>";
        		echo "</tr>";

        			foreach($uts_tests AS $key => $value)
        			{
        				if($uts_tests[$key]->inv_status == "yes")
        				{
        					echo "<tr bgcolor='red'>";
        						echo "<td>".$uts_tests[$key]->bundle_no."</td>";
        						echo "<td>".$uts_tests[$key]->net_wt."</td>";
        						$sum_qty = $sum_qty + $uts_tests[$key]->net_wt;
        					echo "</tr>";
        				}
        				else
        				{
        					echo "<tr>";
        						echo "<td>".$uts_tests[$key]->bundle_no."</td>";
        						echo "<td>".$uts_tests[$key]->net_wt."</td>";
        						$sum_qty = $sum_qty + $uts_tests[$key]->net_wt;
        					echo "</tr>";
        				}
        			}
        		echo "<tr>";
        			echo "<td>Total</td>";
        			echo "<td>".$sum_qty."</td>";
        		echo "</tr>";
        		echo "</table></div>";
        	}
        	else
        	{
        		echo "data not found";
        	}
        }
}

public function getutsvalues(Request $request)//getting uts data from to uts machine
{
   
      exec("C:\Python312\python C:\Users\admin\PycharmProjects\Uts_automate\Uts_automate.py", $out, $status);
   

    $output = explode("|", $out[0]);
    $max_weight = (float)$output[0];
    $max_elongation = (float)$output[1];
    $break_weight = (float)$output[2];
    $break_elongation = (float)$output[3];

    // $max_weight; echo '<br>' ; echo $output[0][1] ; echo '<br>' ; echo $output[0][2]; echo '<br>' ; echo $break_elongation;
    //exit;
    //$max_weight = $output[0]/10;
    $max_weight = $max_weight/10;
    //$out[0]/10;
    if($max_weight == 6 || $max_weight == 7)
    {
      echo $max_weight;
    }
    else {
      if($max_elongation)
      {
        $max_elongation =   $max_elongation/100;
      }
      else {
        $max_elongation = 0;
      }
      //$out[1]/100;
      if($break_weight)
      {
        $break_weight = $break_weight/10;
      }
      else {
        $break_weight = 0;
      }

      if($break_elongation)
      {
        $break_elongation = $break_elongation/100;
      }
      else {
        $break_elongation = 0;
      }

      //$out[3]/100;
      $value = $max_weight."|".$max_elongation."|".$break_weight."|".$break_elongation;
      echo $value;
    }
  }
    // OCR the captured weight image and return the detected number
    public function ocrWeight(Request $request)
    {
        try {
            if (!$request->hasFile('wt_image')) {
                return response()->json(['error' => 'No image provided'], 400);
            }

            $file = $request->file('wt_image');
            if (!$file->isValid()) {
                return response()->json(['error' => 'Invalid upload'], 400);
            }

            $tmpDir = storage_path('app/tmp');
            if (!is_dir($tmpDir)) {
                @mkdir($tmpDir, 0775, true);
            }
            $ext = $file->getClientOriginalExtension() ?: 'jpg';
            $name = uniqid('wt_', true) . '.' . $ext;
            $tmpPath = $tmpDir . DIRECTORY_SEPARATOR . $name;
            $file->move($tmpDir, $name);

            $python = env('PYTHON_BIN', 'python'); // or python3 depending on system
            $script = base_path('scripts/ocr_weight.py');
            if (!file_exists($script)) {
                @unlink($tmpPath);
                return response()->json(['error' => 'OCR script not found', 'script' => $script], 500);
            }

            $cmd = escapeshellcmd($python) . ' ' . escapeshellarg($script) . ' --image ' . escapeshellarg($tmpPath);
            $tess = env('TESSERACT_CMD');
            if (!empty($tess)) {
                $cmd .= ' --tesseract ' . escapeshellarg($tess);
            }
            $tessdata = env('TESSDATA_PREFIX');
            if (!empty($tessdata)) {
                $cmd = 'TESSDATA_PREFIX=' . escapeshellarg($tessdata) . ' ' . $cmd;
            }
            $output = [];
            $code = 0;
            exec($cmd . ' 2>&1', $output, $code);
            @unlink($tmpPath);

            if ($code !== 0) {
                return response()->json(['error' => 'OCR failed', 'details' => implode("\n", $output)], 500);
            }

            $json = trim(implode("\n", $output));
            $data = json_decode($json, true);
            if (!is_array($data)) {
                // Fallback: try to parse any digits from raw output
                if (preg_match('/([0-9]+(?:\.[0-9]+)?)/', $json, $m)) {
                    $data = ['value' => $m[1]];
                } else {
                    return response()->json(['error' => 'Invalid OCR response', 'raw' => $json], 500);
                }
            }

            // Ensure we only return a numeric-looking value
            $val = isset($data['value']) ? (string)$data['value'] : '';
            if ($val === '' || !preg_match('/^[0-9]+(?:\.[0-9]+)?$/', $val)) {
                // Try to extract number if value has noise
                if (preg_match('/([0-9]+(?:\.[0-9]+)?)/', $val, $m2)) {
                    $val = $m2[1];
                } else {
                    return response()->json(['error' => 'No digits found'], 422);
                }
            }

            return response()->json(['value' => $val]);
        } catch (\Throwable $e) {
            return response()->json(['error' => 'Exception', 'message' => $e->getMessage()], 500);
        }
    }

    // Fast OCR: local 7-seg + Tesseract fallback; then OpenAI with 1s timeout
    public function ocrWeightFast(Request $request)
    {
        try {
            // Try local first (now does 7-seg + Tesseract fallback internally)
            $local = $this->ocrWeight($request);
            if (method_exists($local, 'getStatusCode')) {
                $code = $local->getStatusCode();
                $payload = json_decode($local->getContent(), true);
                if ($code === 200 && is_array($payload) && isset($payload['value']) && $payload['value'] !== '') {
                    if (method_exists($local, 'header')) { $local->header('X-OCR-Source', 'local'); }
                    return $local;
                }
            }

            if (!$request->hasFile('wt_image')) {
                return response()->json(['error' => 'No image provided'], 400);
            }
            $file = $request->file('wt_image');
            if (!$file->isValid()) {
                return response()->json(['error' => 'Invalid upload'], 400);
            }

            $bytes = @file_get_contents($file->getRealPath());
            if ($bytes === false) {
                return response()->json(['error' => 'Read failed'], 400);
            }
            $mime = $file->getMimeType() ?: 'image/jpeg';
            $dataUri = 'data:' . $mime . ';base64,' . base64_encode($bytes);

            $apiKey = env('OPENAI_API_KEY');
            if (!$apiKey) {
                return response()->json(['error' => 'OpenAI API key not set'], 500);
            }
            $model = env('OPENAI_MODEL', 'gpt-4o-mini');
            $base = rtrim(env('OPENAI_API_BASE', 'https://api.openai.com/v1/'), '/') . '/';

            $payload = [
                'model' => $model,
                'messages' => [[
                    'role' => 'user',
                    'content' => [
                        ['type' => 'text', 'text' => 'Extract the numeric weight shown on this digital scale display. Respond with only the number (digits and optional decimal), no units or words.'],
                        ['type' => 'image_url', 'image_url' => ['url' => $dataUri]],
                    ],
                ]],
                'max_tokens' => 10,
                'temperature' => 0,
            ];

            $url = $base . 'chat/completions';
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_POST => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER => [
                    'Authorization: Bearer ' . $apiKey,
                    'Content-Type: application/json',
                ],
                CURLOPT_POSTFIELDS => json_encode($payload),
                CURLOPT_TIMEOUT => 1,
                CURLOPT_CONNECTTIMEOUT => 1,
                // Some PHP builds support TIMEOUT_MS, set defensively
                // CURLOPT_TIMEOUT_MS => 900,
            ]);
            $raw = curl_exec($ch);
            $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $cerr = curl_error($ch);
            curl_close($ch);
            if ($raw === false || $http >= 400) {
                // Final fallback: return local result (even if empty)
                $resp = $local;
                if (method_exists($resp, 'header')) { $resp->header('X-OCR-Source', 'local'); }
                return $resp;
            }
            $body = json_decode($raw, true);
            $text = isset($body['choices'][0]['message']['content']) ? $body['choices'][0]['message']['content'] : '';
            $val = '';
            if ($text && preg_match('/([0-9]+(?:\.[0-9]+)?)/', $text, $m)) {
                $val = $m[1];
            }
            if ($val !== '') {
                return response()->json(['value' => $val, 'source' => 'openai'])
                                 ->header('X-OCR-Source', 'openai');
            }
            // Final fallback to local
            $resp = $local;
            if (method_exists($resp, 'header')) { $resp->header('X-OCR-Source', 'local'); }
            return $resp;
        } catch (\Throwable $e) {
            return response()->json(['error' => 'OpenAI OCR failed', 'message' => $e->getMessage()], 500);
        }
    }

    // Benchmark endpoint: returns timings for local and OpenAI paths
    public function ocrWeightBench(Request $request)
    {
        $meta = [
            'upload_bytes' => 0,
            'width' => null,
            'height' => null,
        ];

        if (!$request->hasFile('wt_image')) {
            return response()->json(['error' => 'No image provided', 'meta' => $meta], 400);
        }
        $file = $request->file('wt_image');
        if (!$file->isValid()) {
            return response()->json(['error' => 'Invalid upload', 'meta' => $meta], 400);
        }

        // Capture bytes once for potential OpenAI use
        $bytes = @file_get_contents($file->getRealPath());
        $meta['upload_bytes'] = $bytes !== false ? strlen($bytes) : 0;
        $size = @getimagesizefromstring($bytes ?: '');
        if (is_array($size)) { $meta['width'] = $size[0]; $meta['height'] = $size[1]; }

        $t0 = microtime(true);
        $localStart = microtime(true);
        $localResp = $this->ocrWeight($request);
        $localMs = (microtime(true) - $localStart) * 1000.0;
        $source = 'local';
        $value = '';
        $attemptedOpenAI = false;
        $openaiMs = 0.0;
        $openaiHttp = null;

        try {
            $payload = json_decode($localResp->getContent(), true);
            if (is_array($payload) && isset($payload['value']) && $payload['value'] !== '') {
                $value = (string)$payload['value'];
            }
        } catch (\Throwable $e) {
            // ignore
        }

        if ($value === '') {
            // Try OpenAI with 1s timeout
            $attemptedOpenAI = true;
            $apiKey = env('OPENAI_API_KEY');
            $model = env('OPENAI_MODEL', 'gpt-4o-mini');
            $base = rtrim(env('OPENAI_API_BASE', 'https://api.openai.com/v1/'), '/') . '/';
            if ($apiKey && $bytes !== false) {
                $mime = $file->getMimeType() ?: 'image/jpeg';
                $dataUri = 'data:' . $mime . ';base64,' . base64_encode($bytes);
                $payload = [
                    'model' => $model,
                    'messages' => [[
                        'role' => 'user',
                        'content' => [
                            ['type' => 'text', 'text' => 'Extract only the numeric value from this scale display (digits and optional decimal).'],
                            ['type' => 'image_url', 'image_url' => ['url' => $dataUri]],
                        ],
                    ]],
                    'max_tokens' => 10,
                    'temperature' => 0,
                ];
                $openaiStart = microtime(true);
                $ch = curl_init($base . 'chat/completions');
                curl_setopt_array($ch, [
                    CURLOPT_POST => true,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_HTTPHEADER => [
                        'Authorization: Bearer ' . $apiKey,
                        'Content-Type: application/json',
                    ],
                    CURLOPT_POSTFIELDS => json_encode($payload),
                    CURLOPT_TIMEOUT => 1,
                    CURLOPT_CONNECTTIMEOUT => 1,
                ]);
                $raw = curl_exec($ch);
                $openaiHttp = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);
                $openaiMs = (microtime(true) - $openaiStart) * 1000.0;
                if ($raw !== false && $openaiHttp < 400) {
                    $body = json_decode($raw, true);
                    $text = isset($body['choices'][0]['message']['content']) ? $body['choices'][0]['message']['content'] : '';
                    if ($text && preg_match('/([0-9]+(?:\.[0-9]+)?)/', $text, $m)) {
                        $value = $m[1];
                        $source = 'openai';
                    }
                }
            }
        }

        $totalMs = (microtime(true) - $t0) * 1000.0;
        $out = [
            'value' => $value,
            'source' => $source,
            'timings_ms' => [
                'local' => round($localMs),
                'openai' => $attemptedOpenAI ? round($openaiMs) : null,
                'total' => round($totalMs),
            ],
            'openai_http' => $openaiHttp,
            'meta' => $meta,
        ];
        return response()->json($out)->header('X-OCR-Source', $source);
    }


 public function pytnweight(Request $request)//getting weight data from to weighing machine for net weight and gross weight
        {
             $localMachineUrl = "http://www.smirp.dyndns.org:81/weight_modbus_read2.php";

	     $machine_no = 5; // Set the value for machine_no

	     $curl = curl_init();

		curl_setopt_array($curl, [
   	        CURLOPT_URL => $localMachineUrl,
   	        CURLOPT_RETURNTRANSFER => true,
    		CURLOPT_POST => true, // Set request method to POST
   	        CURLOPT_POSTFIELDS => http_build_query(['machine_no' => $machine_no]), // Set POST data
                ]);

		$response = curl_exec($curl);

		if ($response === false)
	       	{
   		  $error = curl_error($curl);
    		  echo "cURL Error: $error\n";
		}
	       	else
		{
			//print_r($response);exit;
			$i = 0;
			$out = $response;
   			 // Check if the response is not empty
		      if(!empty($response))
		      {
			  if (preg_match('/\["([\d.]+)"\]/', $response, $matches))
     				{
        				$i = $matches[1];
     				}
			  else
     				{
       					 $i = 0;
     				}     
       		 
        $value1 = $i ; //$j / 100;

        echo $value1;
    } 
}

curl_close($curl);
        }
// weight functionality code end

public function pytnweight_2(Request $request)//getting weight data from to weighing machine for net weight and gross weight
{
  
$localMachineUrl = "http://www.smirp.dyndns.org:81/weight_modbus_read2.php";

$machine_no = 2; // Set the value for machine_no

$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => $localMachineUrl,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true, // Set request method to POST
    CURLOPT_POSTFIELDS => http_build_query(['machine_no' => $machine_no]), // Set POST data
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
    $i = 0;
    if (preg_match('/\["([\d.]+)"\]/', $response, $matches))
     {
        $i = $matches[1];
     } else
     {
        $i = 0;
     }

    $j = $i * 100;
    $mod = $j % 5;

    if ($mod != 0) 
    {
        if ($mod == 1)
         {
            $j = $j - 1;
         } 
         elseif ($mod == 2) 
         {
            $j = $j - 2;
         } 
         elseif ($mod == 3)
         {
            $j = $j + 2;
         } 
         elseif ($mod == 4) 
         {
            $j = $j + 1;
         }
    }
    $value1 = $i;
    echo $value1;
}





}
// net weight functionality code end

public function casted_pytnweight_4(Request $request)//getting weight data from to weighing machine for net weight and gross weight
{

     exec("C:\Python312\python C:\Users\admin\PycharmProjects\modbus_read\modbus_read_4.py", $out, $status);

    $i = $out[0];
    //echo $i."<br>";

    $j = $i * 100;

    $mod = $j % 5;

    //echo $mod;
    if($mod != 0)
    {
      if($mod == 1)
      {
        $j = $j - 1;
        //echo $j;
      }
      elseif($mod == 2)
      {
        $j = $j -2;
        //echo $j;
      }
      elseif($mod == 3)
      {
        $j = $j +2;
        //echo $j;
      }
      elseif($mod == 4)
      {
        $j = $j +1;
        //echo $j;
      }

    }
    if ($j > 65000)
    {
      $j = 0 ;
    }

    $value1 = $j / 100;

   // $value1 = 64199;

    echo $value1;
}
// net weight functionality code end


// gross weight code start
        public function grosscreate(request $request)//assign gross weight bundle wise according to work order wise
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
          $n=1;
          $work_orders = DB::table('work_orders')
                        ->where('WO_status', '!=', 'delete')
                        ->Where('invoice_status', '!=', 'yes')
                        ->Where('net_weight', '=', 'yes')
                        ->get();
            if(count($work_orders) > 0 )
            {
              $n = 0;
            }
            if ($request->isMethod('get'))
                return view('gross_weights.form', compact('sub_type','work_orders','n','access_pages'));
        }

//========================================================================================================================
        
public function insert_weight_entry(request $request)
{
  //weight=" + weight + "&devid=" + deviceid + "&woid=" + woId + "&bunno=" + bundleNo + "&id=" + pid + "&netwt=" + netWt 
  $sensor_weight = $request->weight;
  $deviceid      = $request->devid;
  $woid          = $request->woid;
  $bundleNo      = $request->bunno;
  $table_id      = $request->pid;
  $net_wt        = $request->netWt;   
  
  //Anjali Omkar:27-09-2024:Insert weight in weight_entry table
  $result = DB::insert('insert into weight_entry 
  (
      weighing_scale_no, 
      parameter1, 
      parameter2, 
      parameter3, 
      sensor_weight, 
      manual_weight
  )
  values 
  (
      ?, ?, ?, ?, ?, ?
  )
  ', 
  [
    $deviceid,
    'GW',
    $woid, 
    $bundleNo,                                          
    $sensor_weight, 
    $sensor_weight

  ]);

  echo $result ? '1' : '0';


}        

public function grosswt(request $request)// display gross weight record after work order selection
        {
          //dd($request);
          $q = intval($request->q);
        //  print_r($q);
          $uts_tests = DB::table('bun_data')
                        ->where('wo_id', '=', $q)
                        ->Where('inv_status', '!=', 'deleted')
                        ->get();
            if($q != "no")
            {
            	$flag=1;
            	$g=1;
                            if(count($uts_tests) > 0 )
                            {
                              $flag = 0;
                            }

            	if($flag == 0)
            	{
                  return view('gross_weights.grosswt', compact('uts_tests','q'));
                  //echo "data found";
            	}
            	else
            	{
            		echo "data not found";
            	}
            }

            if(isset($request->submit))
            {
              //dd($request);
              $q = $request->id;
              $uts_tests = DB::table('bun_data')
                            ->where('wo_id', '=', $q)
                            ->Where('inv_status', '!=', 'deleted')
                            ->get();

              $wt = $request->wt;
          		$wo_id = $request->wo_id;
              $sensor_gwt = $request->sensor_gross_wt;


              $sg_wo = array_combine($wo_id,$sensor_gwt);
              $manual_gw_wo = array_combine($wo_id,$wt);


              foreach($sg_wo AS $key => $value)
          		{
          			if($value != "")
          			{
          				foreach($uts_tests AS $nkey => $nvalue)
          				{
                    //print_r($uts_tests[$nkey]->wo_id);
          					if($q[0] == $uts_tests[$nkey]->wo_id)
          					{

          						if($key == $uts_tests[$nkey]->bundle_no)
                        {
                          DB::table('bun_data')
                          ->where('bundle_no',$key)
                          ->where('wo_id',$q[0])
                          ->update([
                                  'sensor_gross_wt' => $value,
                                  'gross_weight' => $manual_gw_wo[$key]
                                  ]);
                                  error_reporting(0);
                          //==============================================================================================
                          DB::insert('insert into weight_entry 
                          (
                              weighing_scale_no, 
                              parameter1, 
                              parameter2, 
                              parameter3, 
                              sensor_weight, 
                              manual_weight
                          )
                          values 
                          (
                              ?, ?, ?, ?, ?, ?
                          )
                          ', 
                          [
                          2, 
                          'GW', 
                          $q[0], 
                          $k, 
                          $value,
                          $manual_gw_wo[$key]
                          ]);     
                          //==============================================================================================       
                        }
                    }
                  }
                }
              }


          		$wt_wo = array_combine($wo_id,$wt);
              $abc=0;

          		$alert="";
              foreach($wt_wo AS $key => $value)
          		{
          			if($value != "")
          			{
          				foreach($uts_tests AS $nkey => $nvalue)
          				{
                    //print_r($uts_tests[$nkey]->wo_id);
          					if($q[0] == $uts_tests[$nkey]->wo_id)
          					{

          						if($key == $uts_tests[$nkey]->bundle_no)
          						{
          							$abc = (float)$uts_tests[$nkey]->net_wt + (float)0.200;
                        //echo $abc.'<br>';
                        //echo $value.'<br>';
          						}
          					}
          				}
                  $netwtlimit = (float)$abc;
                  $temp_grosswt = (float)$value;

                  if($netwtlimit >= $temp_grosswt)
                  {

                      DB::table('bun_data')
                        ->where('bundle_no',$key)
                        ->where('wo_id',$q[0])
                        ->update([
                                'gross_weight' => $temp_grosswt
                                ]);
                      
                      //================================================================================
                  }
                  else
                  {
                    $alert.="Bundle No ".$key." net wet and gross weight has difference more than 200g ";

                  }
                }
              }
              if($alert != "")
              {
                session_start();
                $_SESSION['favcolor'] = $alert;
                return \App::make('redirect')->back();
              }
              else
              {
                DB::table('work_orders')
                    ->where('id',$q[0])
                    ->update([
                                'gross_weight' => 'yes'
                            ]);
              return \App::make('redirect')->back();
              }

            }
        }


        //gross weight functionality over

        //========================================================================
          public function wo_size(Request $request)
          {
            $q = intval($request->q);

            $wo_data = DB::table('work_orders')
                       ->where('id', $q)
                       ->get();
            echo $work_order_size = $wo_data[0]->Size;

          }


        //========================================================================

        //uts entery page functionality start

        public function utsentry(Request $request)// add data of uts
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
          $work_orders = DB::table('work_orders')
                        ->where('WO_status', '=', 'pending')
                        ->Where('net_weight', '=', 'yes')
                        ->get();

            if ($request->isMethod('get'))
                return view('uts.form', compact('sub_type','work_orders','access_pages'));
            else {
                      $flag=0;
                    	$flagb=1;
                    	$w_id=$request->w_id;
                      $bundle_no=$request->bundle_no;
                      $f_size=$request->f_size;
                      $m_load=$request->m_load;
                      $m_elog=$request->m_elog;
                      $b_load=$request->b_load;
                      $b_elog=$request->b_elog;
                      if($w_id == 'no' || $bundle_no > 300 || $m_load > 500 || $m_elog > 100 || $b_load > 500 || $b_elog > 100 || $f_size < 0.50 || $f_size > 13.00 || $f_size < 19.685 || $f_size > 512)
                      {

                        if($w_id == 'no')
                        {
                          echo "<script>alert('Select Work Order Number');
                                    </script>";
                        }

                        if($bundle_no > 300)
                        {
                          echo "<script>alert('બંડલ નંબર 300 થી ઓછી હોવી જોઈએ');
                                      </script>";
                        }
                        if($f_size < 0.5 || $f_size > 13)
                        {
                          if($f_size > 13)
                          {
                            if($f_size < 19 || $f_size > 512)
                            {
                              echo "<script>alert('size 19TH થી 512TH ની વચ્ચે હોવી જોઈએ');
                                        </script>";
                            }
                          }
                          else
                          {
                            echo "<script>alert('size 0.5mm થી 13mm ની વચ્ચે હોવી જોઈએ');
                                      </script>";
                          }

                        }
                        if($m_load > 5000)
                        {
                          echo "<script>alert('Maximum load 5000 કરતાં ઓછું હોવું જોઈએ');
                                      </script>";
                        }

                        if($m_elog > 100)
                        {
                          echo "<script>alert('Maximum Elogation 100 કરતાં ઓછું હોવું જોઈએ');
                                        </script>";
                        }

                        if($b_load > 5000)
                        {
                          echo "<script>alert('break load 5000 કરતાં ઓછું હોવું જોઈએ');
                                        </script>";
                        }

                        if($b_elog > 100)
                        {
                          echo "<script>alert('break Elogation 100 કરતાં ઓછું હોવું જોઈએ');
                                      </script>";
                        }
                        /*echo "<script>
                                      window.location.replace('/uts')</script>";*/
                      }

                        // fetch the data related to this work order id from bun_data
                        $uts_array = DB::table('bun_data')
                                    ->where('wo_id',$w_id )
                                    ->where('bundle_no',$bundle_no)
				    ->get();

		       // echo "wo".$w_id; echo '<br>';
		       // echo "bno".$bundle_no ; echo '<br>';
		       // print_r($uts_array);exit;
                        //if the data exists then set flagb to 0 and proceed with the updation else alert that the bundle number is wrong
                          if(count($uts_array) > 0)
  		                      {
                        			$b_wt = $uts_array[0]->net_wt;
                        			$flagb=0;
                            }

                      	if($flagb == 0) // if record exists
                      	{
                      		if($f_size > 15)
                      		{
                      			$f_size = round($f_size / 39.37,3);
                      		}

                      		//echo $f_size;
                      		//calculating the uts
                      		$uts = round($m_load / (3.142*$f_size*$f_size / 4),2);
                          //echo $uts;

                          //select from master record table (mst_rcd_uts)
                          $master = DB::table('mst_rcd_uts')
                                      ->get();
      		                foreach ($work_orders as $key => $value)
                      		{
                      			$comment = "";
                      			$status = 0;
                      			if($work_orders[$key]->id == $w_id)
                      			{
                              	//below code is used when we r not auto insert the new data
                      				if($work_orders[$key]->hmr_no == 0)
                      				{
                      					//echo "hello";

                      					$name=$work_orders[$key]->party_name;
                      					$compo=$work_orders[$key]->Composition;
                      					$size=$work_orders[$key]->Size;
                      					$semi_final=$work_orders[$key]->semi_final;
                      					$so_id=$work_orders[$key]->so_id;
                      					$min_uts = 0;
                      					$max_uts = 0;
                      					$min_elog = 0;
                      					$max_elog = 0;

                      					echo "<script>alert('Current Uts = ".$uts." \\nCurrent Elogation = ".$m_elog."');</script>";
                                $mst_rcd_uts_auto_id=DB::table('INFORMATION_SCHEMA.TABLES')
                                                        ->where('TABLE_SCHEMA','lara_database')
                                                        ->where('TABLE_NAME','mst_rcd_uts')
                                                        ->select('AUTO_INCREMENT')
                                                        ->get();
                                // print_r($mst_rcd_uts_auto_id[0]->AUTO_INCREMENT);
                                //update hmr no in work order
                                DB::table('work_orders')
                                ->where('so_id',$so_id)
                                ->update([
                                          'hmr_no' =>$mst_rcd_uts_auto_id[0]->AUTO_INCREMENT
                                ]);
                                //update hmr no in sales order
                                DB::table('sales_orders')
                                ->where('id',$so_id)
                                ->update([
                                          'hmr_no' =>$mst_rcd_uts_auto_id[0]->AUTO_INCREMENT
                                ]);

                                //insert into mst_rcd_uts  table

                                DB::insert('insert into mst_rcd_uts(party_name,composition,size,semi_final,min_uts,max_uts,min_elog,max_elog)
                                                              values(?,?,?,?,?,?,?,?)',[$name,$compo,$size,$semi_final,$uts,$uts,$m_elog,$m_elog]);

                                $comment.="New data";
                                $status = 1;
                      					//echo "hello in false.<br>";*/
                                DB::table('bun_data')
                                    ->where('wo_id',$w_id)
                                    ->where('bundle_no',$bundle_no)
                                    ->where('net_wt',$b_wt)
                                    ->update([
                                                'f_size' => $f_size,
                                                'max_load' => $m_load,
                                                'max_elog' => $m_elog,
                                                'break_load' => $b_load,
                                                'break_elog' => $b_elog,
                                                'uts' => $uts,
                                                'note' => $comment,
                                                'status' => $status

                                            ]);
                              }

                      					$hmr = $work_orders[$key]->hmr_no;
                              //  echo $hmr;
                      					foreach($master AS $mkey => $mvalue)
                      					{
                                //   echo $master[$mkey]->id."<br>";

                      						if($master[$mkey]->id == $hmr)
                      						{
                                    //echo "hello";
                      							$min_uts = $master[$mkey]->min_uts;
                      							$max_uts = $master[$mkey]->max_uts;
                      							$min_elog = $master[$mkey]->min_elog;
                      							$max_elog = $master[$mkey]->max_elog;


                      							//below varible is for storing the mailing comments
                      							$alert_msg="";
                      							$alert_msg1="";

                      							//echo $alert_msg;
                      							//echo $min_uts;
                      							$alert_msg.= "For this workorder: \\n";
                      							$alert_msg.= "UTS रेंज (".$min_uts." to ".$max_uts.")                      ";


                      							$alert_msg1.= "For this workorder: \\n";
                      							$alert_msg1.= "UTS रेंज (".$min_uts." to ".$max_uts.")\\n";
                      							$alert_msg1.= "Elogation रेंज (".$min_elog." to` ".$max_elog.")\\n\\n";
                      							//checking the obtained value is less or greater then desired
                      							if($uts < $min_uts)
                      							{
                      								$alert_msg.= "सही UTS से कम\\n";
                      								$n_utsmin = $uts;
                      								$comment.="(UTS Less)";
                      								$status = $status * 0;
                      							}
                      							else
                      							{
                      								$n_utsmin = $min_uts;
                      							}
                      							if($uts > $max_uts)
                      							{
                      								$alert_msg.= "सही UTS से ज्यादा\\n";
                      								$n_utsmax = $uts;
                      								$comment.="(UTS more)";
                      								$status = $status * 0;
                      							}
                      							else
                      							{
                      								$n_utsmax = $max_uts;
                      							}
                      							$alert_msg.= "Elogation रेंज (".$min_elog." to` ".$max_elog.")            ";
                      							if($m_elog < $min_elog)
                      							{
                      								$alert_msg.= "सही Elogation से कम\\n";
                      								$n_elogmin = $m_elog;
                      								$comment.="(Elog Less)";
                      								$status = $status * 0;
                      							}
                      							else
                      							{
                      								$n_elogmin = $min_elog;
                      							}
                      							if($m_elog > $max_elog)
                      							{
                      								$alert_msg.= "Elogation से ज्यादा\\n";
                      								$n_elogmax = $m_elog;
                      								$comment.="(Elog More)";
                      								$status = $status * 0;
                      							}
                      							else
                      							{
                      								$n_elogmax = $max_elog;
                      							}
                      							//end of checking
                      							$alert_msg.="\\nअभी का  UTS = ".$uts."\\n";
                      							$alert_msg.="अभी का  Elogation = ".$m_elog."\\n";

                      							$alert_msg1.="\\nअभी का  UTS = ".$uts."\\n";
                      							$alert_msg1.="अभी का  Elogation = ".$m_elog."\\n";
                      							//echo $n_utsmax.$n_utsmin.$n_elogmax.$n_elogmin;
                      							//echo "<script>alert('".$alert_msg."')</script>";
                      							if($n_elogmax == $max_elog && $n_elogmin == $min_elog && $n_utsmax == $max_uts && $n_utsmin == $min_uts)
                      							{
  	                                  echo "<script>alert('".$alert_msg1."')</script>";
                                      //echo "<script>alert('update2');
                                              //    </script>";
                                      DB::table('bun_data')
                                          ->where('wo_id',$w_id)
                                          ->where('bundle_no',$bundle_no)
                                          ->where('net_wt',$b_wt)
                                          ->update([
                                                      'f_size' => $f_size,
                                                      'max_load' => $m_load,
                                                      'max_elog' => $m_elog,
                                                      'break_load' => $b_load,
                                                      'break_elog' => $b_elog,
                                                      'uts' => $uts,
                                                      'note' => $comment,
                                                      'status' => $status

                                                  ]);
                      							}
                      							else
                      							{
                      								//if not same then alert
                      								// the below condition is paused as we are doing directly entry of master record or updation of master record manually
                      								echo "<script>
                      								 var txt;
                      									if (alert('".$alert_msg."') == true)
                                        {";


                                          DB::table('bun_data')
                                              ->where('wo_id',$w_id)
                                              ->where('bundle_no',$bundle_no)
                                              ->where('net_wt',$b_wt)
                                              ->update([
                                                          'f_size'=> $f_size,
                                                          'max_load' => $m_load,
                                                          'max_elog'=> $m_elog,
                                                          'break_load'=> $b_load,
                                                          'break_elog'=> $b_elog,
                                                          'uts'=> $uts,
                                                          'note'=> (string)$comment,
                                                          'status'=> $status
                                                      ]);

                              echo"  location='/uts'
                              ;}


                      									else {";
                                          DB::table('bun_data')
                                              ->where('wo_id',$w_id)
                                              ->where('bundle_no',$bundle_no)
                                              ->where('net_wt',$b_wt)
                                              ->update([
                                                          'f_size'=> $f_size,
                                                          'max_load' => $m_load,
                                                          'max_elog'=> $m_elog,
                                                          'break_load'=> $b_load,
                                                          'break_elog'=> $b_elog,
                                                          'uts'=> $uts,
                                                          'note'=> (string)$comment,
                                                          'status'=> $status
                                                      ]);
                      						  echo"  location='/uts';
                                  }";
                      							echo "</script>";
                      							}
                      						}
                      					}

                      		}
                      	}
                      }
                      	else
                      	{
                      		//if bundle net wt is not done
                      		echo "<script>alert('Bundle No. is not right')</script>";
                      	}
                        echo "<script>
                                      window.location.replace('/uts')</script>";

                    	//error_reporting(0);


                            //return \App::make('redirect')->back()->with('flash_success', 'Thank you,!');
}



}
//uts detail fetch
      public function utsdetail(Request $request)// display uts record work order wise
      {
        error_reporting(0);
        $q = intval($request->q);
          if($q != "no")
          {
          	$flag=1;
          	$g=1;
          	$sum_qty=0;

            $uts_tests = DB::table('bun_data')
                          ->where('wo_id', '=', $q)
                          ->Where('inv_status', '!=', 'deleted')
                          ->get();
                         //print_r($uts_tests);
          $work_orders = DB::table('work_orders')
                      ->where('id', '=' , $q)
                      ->get();
                      //print_r($work_orders);

                          if($work_orders[0]->hmr_no == 0)
                          	{
                          		$min_uts = 0;
                          		$max_uts = 0;
                          		$min_elog = 0;
                          		$max_elog = 0;
                          	}
                          	else
                          	{
                              $mst_rcd_uts = DB::table('mst_rcd_uts')
                                            ->where('id', '=', $work_orders[0]->hmr_no)
                                            ->get();
                              //print_r($mst_rcd_uts);
                          		if(count($mst_rcd_uts) > 0 )
                          		{
                                        $min_uts = $mst_rcd_uts[0]->min_uts;
                                        $max_uts = $mst_rcd_uts[0]->max_uts;
                                        $min_elog = $mst_rcd_uts[0]->min_elog;
                                        $max_elog = $mst_rcd_uts[0]->max_elog;

                          		}
                              else
                              {
                                // code...
                                $min_uts = 0;
                            		$max_uts = 0;
                            		$min_elog = 0;
                            		$max_elog = 0;
                              }

                          	}

//table print
                          	echo "<div class='table-responsive' style='overflow:auto;'><table class='table-bordered table-condensed' cellpadding='0' style='border:1px solid #000;height:40%;width:40%;font-size:14px;padding:0px'>";
                          	echo "<tr>";
                          		echo "<th style='border:1px solid #000;'></th>";
                          		echo "<th style='border:1px solid #000;'>Min</th>";
                          		echo "<th style='border:1px solid #000;'>Max</th>";
                          		echo "</tr>";
                          		echo "<tr>";

                          		echo "<td style='border:1px solid #000;'>UTS</td>";
                          		echo "<td style='border:1px solid #000;'>".$min_uts."</td>";
                          		echo "<td style='border:1px solid #000;'>".$max_uts."</td>";
                          		echo "</tr>";
                          		echo "<tr>";
                          		echo "<td style='border:1px solid #000;'>Elog.</td>";
                          		echo "<td style='border:1px solid #000;'>".$min_elog."</td>";
                          		echo "<td style='border:1px solid #000;'>".$max_elog."</td>";

                          	echo "</tr>";
                          	echo "</table>";
                          	echo "<br>";
                          	echo "<table class='table-bordered table-condensed' cellpadding='0' style=border:1px solid #000;'height:40%; width: 70%; font-size:14px;' >
                          	<tr>

                          	<th style='border:1px solid #000;'>Bundle</th>
                          	<th style='border:1px solid #000;'>QTY</th>
                          	<th style='border:1px solid #000;'>Elog</th>
                          	<th style='border:1px solid #000;'>UTS</th>


                          	</tr>";
                          	$sum_qty = 0;
                          if(count($uts_tests) > 0)
                          	{

                              for ($i=0; $i < count($uts_tests); $i++)
                              {
                                	echo "<tr>";
                                echo "<td style='border:1px solid #000;'>" . $uts_tests[$i]->bundle_no . "</td>";
                                echo "<td style='border:1px solid #000;'>" . $uts_tests[$i]->net_wt . "</td>";
                                echo "<td style='border:1px solid #000;'>" . $uts_tests[$i]->max_elog . "</td>";
                                echo "<td style='border:1px solid #000;'>" . $uts_tests[$i]->uts . "</td>";



                          		$sum_qty = $sum_qty + $uts_tests[$i]->net_wt;
                              	echo "</tr>";
                              }

                          	}
                          	echo "<tr>";

                          		echo "<td style='border:1px solid #000;'>Total</td>";
                          		echo "<td style='border:1px solid #000;'>$sum_qty</td>";
                          		echo "<td style='border:1px solid #000;'></td>";
                          		echo "<td style='border:1px solid #000;'></td>";
                      		    echo "</tr>";
                          	  echo "</table>
                              </div>";

          }
  }//end uts detail

  public function utsmaster(request $request)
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
    $sundry=DB::table('sundry_debtors')
            ->orderBy('party_name','ASC')
            ->pluck('party_name');
    $compo=DB::table('compositions')
          ->pluck('compo_name');
    $sizelist = DB::table('size_lists')
              ->get();

              $name=''; $size =''; $sizedisplay ='';$compo_name ='';  $mst_rcd_uts ='';
            //  dd($request);
            if($request->isMethod('get'))
            {
               //return view('uts.master',compact('sub_type','sizelist','sundry','compo','access_pages'));
            return view('uts.master',compact('sub_type','sundry','compo','name','sizelist','size','sizedisplay','mst_rcd_uts','compo_name','access_pages'));

            }

            else
            {
              if($request->isMethod('post'))

              {
                $n=1;
                $name = $request->p_name;
                $compo_name = $request->compo;
                $sizedisplay = $request->size;
                $size =  $request->size;
                $mst_rcd_uts=DB::table('mst_rcd_uts');
                if($name!="")
                {
                  $mst_rcd_uts->where('party_name',$name);
                }
                if($compo_name!="")
                {
                  $mst_rcd_uts->where('composition',$compo_name);
                }
                if($size!="")
                {
                  $mst_rcd_uts->where('size',$size);
                }
                $mst_rcd_uts = $mst_rcd_uts->get();
                return view('uts.master',compact('sub_type','sundry','compo','name','sizelist','size','sizedisplay','mst_rcd_uts','compo_name','access_pages'));

              }

            }//end else

  }

   //Anjali Omkar : 23-05-2022 : SMI-139 : Add delete row/record to UTS Master record
  public function delete($id)//delete the record from master record(not in used)
  {
      mst_rcd_uts::destroy($id);
      return redirect('/MasterRecord');
  }


  //update master record
  public function mrupdate(Request $request,$id) // for updating the record
    {
       //Anjali Omkar:16/12/2021:Added code for restricting duplicate combination of party, composition, size
       $exi_data = DB::table('mst_rcd_uts')
      ->select('party_name', 'composition' , 'size')
      ->where('id','!=',$id)
      ->get();

      $compo=DB::table('compositions')
             ->get();
      $p_name=DB::table('sundry_debtors')
              ->orderBy('party_name')
              ->get();
      $mr_p_name=DB::table('mst_rcd_uts')
                ->where('id',$id)
                ->pluck('party_name');
      $mr_p_name=$mr_p_name[0];
      $sizelist = DB::table('size_lists')
                  ->get();
        if ($request->isMethod('get'))
//print_r($mr_p_name[0]);
           return view('uts.master_form',compact('compo','sizelist','p_name','mr_p_name' ,'exi_data'),['mst_rcd_uts' => mst_rcd_uts::find($id)]);
        else
        {
          /*
          Update records
          */
            //Anjali Omkar:16/12/2021:Added code for restricting duplicate combination of party, composition, size
            $chequduplicateqry = DB::table('mst_rcd_uts')
            ->where('party_name',$request->party_name)
            ->where('composition', $request->composition)
            ->where('size', $request->size)
            ->where('id','!=',$id)
            ->get();
            // dd($request);
            //if(count($chequduplicateqry) <= 0)
            {
                $mst_rcd_uts = mst_rcd_uts::find($id);
                $mst_rcd_uts->party_name = $request->party_name;
                $mst_rcd_uts->composition = $request->composition;
                $mst_rcd_uts->size = $request->size;
                $mst_rcd_uts->semi_final = $request->semi_final;
                $mst_rcd_uts->min_uts = $request->min_uts;
                $mst_rcd_uts->max_uts = $request->max_uts;
                $mst_rcd_uts->min_elog = $request->min_elog;
		$mst_rcd_uts->max_elog = $request->max_elog;
		$mst_rcd_uts->product = $request->product;
		$mst_rcd_uts->semifinal_min_uts = $request->semifinal_min_uts;
                $mst_rcd_uts->semifinal_max_uts = $request->semifinal_max_uts;
                $mst_rcd_uts->semifinal_min_elog = $request->semifinal_min_elog;
		$mst_rcd_uts->annealing_profile = $request->annealing_profile;
	        $mst_rcd_uts->semi_size_percentage = $request->semi_size_percentage;	
		$mst_rcd_uts->save();
                return response()->json([
                    'fail' => false,
                    'redirect_url' => url('MasterRecord')
                ]);
            }


        }//end else
    }//end update master record

//====================================================================================================================
public function master_index(Request $request)
{



}
//=====================================================================================================================


    //add new record in master records
    public function mrcreate(Request $request)//add new reocrd
    {
      //dd($request);
       //Anjali Omkar:16/12/2021:Added code for restricting duplicate combination of party, composition, size
      $exi_data = '';
      $exi_data = DB::table('mst_rcd_uts')
            ->select('party_name', 'composition' , 'size')
            ->get();

      $compo=DB::table('compositions')
             ->get();
      $p_name=DB::table('sundry_debtors')
                  ->orderBy('party_name')
              ->get();
      $sizelist = DB::table('size_lists')
                  ->get();
        if ($request->isMethod('get'))
            return view('uts.master_form',compact('compo','sizelist','p_name','exi_data'));
        else
          {
             //Anjali Omkar:16/12/2021:Added code for restricting duplicate combination of party, composition, size
            $chequduplicateqry = DB::table('mst_rcd_uts')
                                  ->where('party_name',$request->party_name)
                                  ->where('composition', $request->composition)
                                  ->where('size', $request->size)
                                  ->get();
            if(count($chequduplicateqry) <= 0)
            {
                    $mst_rcd_uts = new mst_rcd_uts();
                    $mst_rcd_uts->party_name = $request->party_name;
                    $mst_rcd_uts->composition = $request->composition;
                    $mst_rcd_uts->size = $request->size;
                    $mst_rcd_uts->semi_final = $request->semi_final;
                    $mst_rcd_uts->min_uts = $request->min_uts;
                    $mst_rcd_uts->max_uts = $request->max_uts;
                    $mst_rcd_uts->min_elog = $request->min_elog;
		    $mst_rcd_uts->max_elog = $request->max_elog;
		    $mst_rcd_uts->product = $request->product;
		    $mst_rcd_uts->semifinal_min_uts = $request->semifinal_min_uts;
		    $mst_rcd_uts->semifinal_max_uts = $request->semifinal_max_uts;
		    $mst_rcd_uts->semifinal_min_elog = $request->semifinal_min_elog;
		    $mst_rcd_uts->annealing_profile = $request->annealing_profile;
                    $mst_rcd_uts->semi_size_percentage = $request->semi_size_percentage;
		    $mst_rcd_uts->save();
                    return response()->json([
                        'fail' => false,
                        'redirect_url' => url('MasterRecord')
                    ]);
            }

        }
    }//end mr create function
    //wo_wise uts testing record function
    public function wo_uts_rcd(Request $request)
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
      $work_orders = DB::table('work_orders')
        ->leftjoin('sales_orders', 'work_orders.so_id', '=', 'sales_orders.id')
        ->select('work_orders.*', 'sales_orders.booking')
        ->where('work_orders.WO_status',['pending'])
        ->get();
        if($request->isMethod('get'))
        {
          return view('uts.wo_uts_test_rcd', compact('sub_type','work_orders','access_pages'));
        }//end if
        else
        {
          $main=$request->submit;

          // code...
          if($main=='Submit')
          {
            $wo_list = $request->chklisttest;
            if($wo_list == "")
            {
              echo "<script>alert('..Select any Work order..')
                            window.location.replace('/uts/Testing');
                  </script>";
            }
            $work_orders = DB::table('work_orders')
                        ->where('WO_status','pending')
                        ->get();
            $bun_data = DB::table('bun_data')
                      ->where('inv_status','!=','deleted')
                      ->get();

             return view('uts.uts_test_rcd', compact('sub_type','bun_data','work_orders','wo_list','access_pages'));
          } //end submit

          if($main=='Back')
          {
            return Redirect::to('/uts/Testing');
          }

        }//end  else

    }//end uts record function

    //Anjali Omkar : 5/5/2022 :SMI-134 - display coil number of selected casting number
    public function getcoilnumber(Request $request)
    {
      $q = intval($request->q);

      $melting_batch_no = $q;

      $fetch_casting_data = DB::table('melting')
      ->where('Batch_No', $melting_batch_no)
      ->get();

      $melting_id =   $fetch_casting_data[0]->id;  

      $casted_weight_data = DB::table('casted_weight')
                    ->where('Melting_no', $melting_id)
                    ->get();


      echo $latest_coil_no = count($casted_weight_data) + 1;


    }

    // 22042021 Priyanshu : creating following function for Casted material weighing through weighing scale
    public function casted_create(Request $request)
    {
      error_reporting(0);
      //ini_set('memory_limit','2048M');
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
    
        //05/04/2022 Anjali Omkar: SMI-134 : fetch data from melting table instead of melting_batch_wt

      $melting_batch_last = DB::table('melting_batch_wt')                   
                      ->orderBy('batch_no','dsc')
                      ->LIMIT(5)
                      ->get(); 


      $casted_weight_data = DB::table('casted_weight')
                    ->where('Melting_no', '=', $melting_batch_last[0]->id )
                    ->get();


      $latest_coil_no = count($casted_weight_data);

      $dc_data_list = DB::table('die_cooler')
                    ->where('status', '=', 'ok')
                    ->get();
        if ($request->isMethod('get'))
            return view('casted_weight.form', compact('sub_type','dc_data_list','access_pages','casted_weight_data','melting_batch_last','latest_coil_no'));
        else {
                      //dd($request);
                      $flag  = 1;
                      $flag1 = 1;

                      $fetch_casting_data = DB::table('melting')
                                        ->where('Batch_No', $request->melting_id)
                                        ->get();
                      $melting_id =   $fetch_casting_data[0]->id;                 

                    //  $melting_id = $request->melting_id;
                    //  $dc_id      = $request->dc_id;
                      $coil_id    = $request->coil_id;
                      $wt         = $request->wt;

                      $deviceid   = $request->deviceid; //05/04/2022 Anjali Omkar: SMI-134 : post value of Weighing Scale No

                      $coiler_no = $request->coiler_no;

                      $sensor_wt = $request->sensor_wt;


                     // $casted_wt_latest = '';
                      if($melting_id == 'no')
                      {
                        echo "<script>alert('Select Melting batch Number');
                                      window.location.replace('/casted_weight')</script>";
                      }
                      if($wt!='')
                      {
                               
                                    //05/04/2022 Anjali Omkar: SMI-134 : if combination of Casting No & coil_no exists then update record else insert new.
                                   $casted_wt_latest = DB::table('casted_weight')
                                   ->where('melting_no', $melting_id)
                                   ->where('coil_no', $coil_id)
                                   ->get();

                                   $flag = 1;

                                   if(count($casted_wt_latest) > 0  )
                                    {
                                        $current_casted_wt_id = $casted_wt_latest[0]->casted_wt_id;

                                        $old_coil_wt  = $casted_wt_latest[0]->coil_wt;

                                        //Anjali Omkar : 10-05-2022 : SMI-136 : Update db.melting for existing coil weight for relevant melting(casting) record
                                        $sql_melting  = DB::table('melting')
                                                        ->where('id', $melting_id)
                                                        ->get();

                                        $temp_Total_Kg_Casted =  $sql_melting[0]->Total_Kg_Casted;

                                        $Total_Kg_Casted = $temp_Total_Kg_Casted - $old_coil_wt + $wt ;


                                              DB::table('melting')
                                              ->where('id', $melting_id)
                                              ->update([
                                                    'Total_Kg_Casted_Manual'=> $Total_Kg_Casted
                                                    ]);


                                    $flag=0;
                                    }

                                    if($flag == 0) // if record exists flag
                                    {
                                      $current_casted_wt_id = $casted_wt_latest[0]->casted_wt_id;
                                      DB::table('casted_weight')
                                      ->where('melting_no', $melting_id)
                                      ->where('coil_no',$casted_wt_latest[0]->coil_no)
                                      ->update([
                                               'coil_wt' => $wt ,  'sensor_wt' => $sensor_wt , 'deviceid' => $deviceid , 'coiler_number' => $coiler_no
                                              ]);
                                    }
                                    else
                                    {
                                      DB::insert('insert into casted_weight (melting_no,coiler_number,coil_no, deviceid , coil_wt , sensor_wt)
                                                               values(?,?,?,?,?,?)',[$melting_id,$coiler_no,$coil_id, $deviceid , $wt , $sensor_wt]);

                                                               $last_inserted_data = DB::table('casted_weight')                                                                                
                                                               ->orderby('casted_wt_id', 'desc')
                                                               ->take(1)
                                                               ->get();


                                      $current_casted_wt_id = $last_inserted_data[0]->casted_wt_id; 

                                      DB::insert('insert into weight_entry 
                                                               (
                                                                   weighing_scale_no, 
                                                                   parameter1, 
                                                                   parameter2, 
                                                                   parameter3, 
                                                                   sensor_weight, 
                                                                   manual_weight,
                                                                   table_name , 
                                                                   table_id
                                                               )
                                                               values 
                                                               (
                                                                   ?, ?, ?, ?, ?, ?, ? , ?
                                                               )
                                                               ', 
                                                               [
                                                               $deviceid, 
                                                               'CW',
                                                               $melting_id,                                                                 
                                                               $coil_id, 
                                                               $sensor_wt, 
                                                               $wt,
                                                               'casted_weight',
                                                               $current_casted_wt_id
                                                               ]);                         
                                     
                                                             
                                                               //Anjali Omkar : 10-05-2022 : SMI-136 : Update db.melting for new coil weight for relevant melting(casting) record
                                      $sql_melting  = DB::table('melting')
                                                      ->where('id', $melting_id)
                                                      ->get();

                                               $temp_Total_Kg_Casted =  $sql_melting[0]->Total_Kg_Casted;

                                               $Total_Kg_Casted = $temp_Total_Kg_Casted  + $wt ;


                                               /* DB::table('melting')
                                               ->where('id', $melting_id)
                                               ->update([
                                                     'Total_Kg_Casted'=> $Total_Kg_Casted
                                                     ]);    */


                                               DB::table('melting')
                                               ->where('id', $melting_id)
                                               ->update([
                                                        'Total_Kg_Casted_Manual'=> $Total_Kg_Casted
                                                        ]);

                                    }


                                    
                                        $dataArray[] = 
                                        ['casting_id' => $melting_id ,
                                          'coil_id' => $coil_id ,
                                          'weight' => $wt,
                                          'deviceid' => $deviceid ,
                                          'coiler_no' => $coiler_no,
                                          'casted_wt_id' => $current_casted_wt_id
                                      ];

                                      $dataJson = json_encode([
                                        'received_data' => $dataArray,
                                        'status' => 'success',
                                        'message' => 'Data sent successfully'
                                     ]);

                                      // Use cURL to send data
                                      $ch = curl_init('http://www.smirp.dyndns.org:81/insert_casted_weight.php');
                                      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                                      curl_setopt($ch, CURLOPT_POST, true);
                                      curl_setopt($ch, CURLOPT_POSTFIELDS, [
                                          'data' => $dataJson
                                      ]);
                    
                                     $response = curl_exec($ch);
                    
                                              // if(curl_errno($ch)) 
                                              // {
                                              //     echo 'cURL error: ' . curl_error($ch);
                                              // } 
                                              // else
                                              // {
                                              //     echo 'Response from server: ' . $response;
                                              // }

                                    //return view('casted_weight.form', compact('casted_wt_latest' , 'sub_type','dc_data_list','access_pages','casted_weight_data','melting_batch_last','latest_coil_no'));

                                    return \App::make('redirect')->back();


                       }//end if

                    }//end else
                  }//end else

        // 22042021 Priyanshu : creating following function for Casted material weighing through weighing scale
        public function casted_netwt(Request $request)
        {
          $q = intval($request->q);
            if($q != "no")
            {
              $flag=1;
              $g=1;
              $sum_qty=0;

              $fetch_casting_data = DB::table('melting')
                ->where('Batch_No', $q)
                ->get();

                $melting_id =   $fetch_casting_data[0]->id; 

              $casted_weight_list = DB::table('casted_weight')
                            ->where('Melting_no', '=', $melting_id)
                            ->where('coil_wt', '!=' , 0)
                            ->orderBy('casted_wt_id','asc')
                            ->get();

              if(count($casted_weight_list) > 0)
              {
                $flag=0;
              }
              //print_r($uts_tests);

              if($flag == 0)
              {
                echo "<div ><table class='table-condensed table-bordered table-responsive' style='height:40%; width: 40%; font-size:30;'>";
                echo "<tr>";
                  echo "<td>Coil_No</td>";
                  echo "<td>Net WT</td>";
                echo "</tr>";

                  foreach($casted_weight_list AS $key => $value)
                  {
                        echo "<tr>";
                        echo "<td>".$casted_weight_list[$key]->coil_no."</td>";
                        echo "<td>".$casted_weight_list[$key]->coil_wt."</td>";
                        $sum_qty = $sum_qty + $casted_weight_list[$key]->coil_wt;
                      echo "</tr>";
                    }
                echo "<tr>";
                  echo "<td>Total</td>";
                  echo "<td>".$sum_qty."</td>";
                echo "</tr>";
                echo "</table></div>";
              }
              else
              {
                echo "data not found";
              }
            }
        }


}//end controller
