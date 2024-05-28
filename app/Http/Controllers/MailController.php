<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;
use Mail;
use iio\libmergepdf\Merger;
use App\Http\Controllers\invoiceController;
use PDF;
use Dompdf\Dompdf;
use Response;
use Auth;
/*
        This controller is created for Mailing Pages
        the functionality of this page are:
        -sending pre dispatch mail
        -sending post dispatch mail
        -sending quotation in mail
        -sending proforma in mail
        -showing old quotation and proforma



      Developer :1) Jagruti Gohel


@copyright of Super Metal Indurstries

*/
class MailController extends Controller
{
  //array combined function
  public function array_combine_($keys, $values)//function for combining two array
  {
    $result = array();
    foreach ($keys as $i => $k)
    {
      $result[$k][] = $values[$i];
    }
    array_walk($result, create_function('&$v', '$v = (count($v) == 1)? array_pop($v): $v;'));
    return $result;
  }//function close
  //sending pre mail
    public function PreMail(Request $request)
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
       error_reporting(0);
          $work_order=DB::table('work_orders')
                      ->where('WO_status','pending')
                      ->where('pre_status','!=','yes')
                      ->get();
             if ($request->isMethod('get'))
             return view('DispatchMail.PreMail',compact('work_order','access_pages','sub_type'));
         else
          {

            //on submit code
                $hide_id =$request->hide;//order id
                $text_id =$request->textid;//text box value
                $out = array_combine($hide_id,$text_id);
                //	print_r($out);

                if($request->chklistpre != "")
                {
                  $post1 = $request->chklistpre;
                  //print_r($post1);

                }
                else
                {
                  echo "<script>alert('No checkbox is checked!')
                     location='/Mail/PreMail';</script>";
                }
                //print_r($post1);

                foreach($post1 AS $key => $value)
                {
                  foreach ($work_order as $key1 => $value1)
                  {
                    if($value == $work_order[$key1]->id)
                    {
                      //$size[] = $work_order[$key1]['Size'];
                      //$qty[] = $work_order[$key1]['wo_dispatched'];
                      //$compo[] = $work_order[$key1]['Composition'];

                      //storing so id, name and wo id
                      $so[] = $work_order[$key1]->so_id;
                      $f_name[] = $work_order[$key1]->party_name;
                      $wo_id[] = $work_order[$key1]->id;
                      $i = 0;
                      foreach($out AS $okey => $ovalue)
                      {
                        //if the value in the text box is  null, then weight = weight of work order
                        if($ovalue != "")
                        {
                          if($okey == $work_order[$key1]->id)
                          {
                            //echo "on";
                            $f_qty[] = $ovalue;
                            $i=1;
                          }
                        }
                      }
                      if($i == 0)
                      {
                        $f_qty[] = $work_order[$key1]->Quantity;
                      }
                    }
                  }
                }
                //print_r($wo_id);
                //echo "<br>";
                //print_r($f_qty);
                $woqty = array_combine($wo_id,$f_qty);
                //print_r($woqty);
                $uni_so = array_unique($so);
                //print_r($uni_so);
                //print_r($f_name);
                $combine = array_combine($wo_id,$f_name);
                //print_r($combine);
                //echo "<br>";
                $uni_fname = array_keys(array_flip($f_name));
                //print_r($uni_fname);
                $sundry = DB::table('sundry_debtors')
                          ->get();
                $admin_email = array();
                $admin_phn = array();
                  //making array of email, mobile no and name of the party
                for($n_key=0;$n_key<count($uni_fname);$n_key++)
                {
                 // $admin_email[$n_key]="crmteam.smi@gmail.com";
                 $admin_email[$n_key]="info@supermetalind.com";
                  $admin_phn[$n_key]="918866902281";
                  $admin[$n_key]="";
                  foreach($sundry AS $s_key => $s_value)
                  {
                    if($uni_fname[$n_key] == $sundry[$s_key]->party_name)
                    {
                      $admin_email[$n_key] = $sundry[$s_key]->email_id;
                      $admin_phn[$n_key] = $sundry[$s_key]->Mobile;
                      $admin[$n_key] = $sundry[$s_key]->party_name;
                    }
                  }
                }
                //var_dump($admin_email);
                //merge data of single party into a single mail
                foreach($uni_so AS $ukey => $uvalue)
                {
                  $sum = 0;
                  $sum1 = 0;
                  foreach($combine AS $com_key => $com_value)
                  {
                    foreach ($work_order as $ckey => $cvalue)
                    {
                      if($com_key == $work_order[$ckey]->id)
                      {
                        if($uvalue == $work_order[$ckey]->so_id)
                        {
                          //$sum = $sum + $work_order[$ckey]['Quantity'];
                          //unique size compo and name
                          $size = $work_order[$ckey]->Size;
                          $compo = $work_order[$ckey]->Composition;
                          $name = $work_order[$ckey]->party_name;
                          $i=0;
                          foreach($out AS $okey => $ovalue)
                          {
                            if($ovalue != "")
                            {
                              if($okey == $work_order[$ckey]->id)
                              {
                                //echo "on";
                                $sum = $sum + $ovalue;
                                $i=1;
                              }
                            }

                            $sum1= $sum;

                          }
                          if($i == 0)
                          {
                            //echo "hello";
                            $sum2 = $work_order[$ckey]->Quantity;
                            $sum = $sum + $sum2;
                            //echo $sum."<br>";
                          }
                          $sum1= $sum;
                        }

                      }
                    }
                  }
                  $fsum[] = $sum1;
                  $fsize[] = $size;
                  $fcompo[] = $compo;
                  $fname[] = $name;

                }
                  //print_r($fsum);
                $con_size = $this->array_combine_($fname,$fsize);
                //	print_r($fcompo);
                  //print_r($fname);

                //$con_size = array_combine($fname,$fsize);
                $con_compo = $this->array_combine_($fname,$fcompo);
                $con_sum = $this->array_combine_($fname,$fsum);

                //print_r($con_size);
                //print_r($con_compo);
                //print_r($con_sum);

                //$namef  = array_unique($fname);
                //print_r($namef);
                $i=0;

                //formating data for mail for setting "&" between two different size,compo,qty
                foreach($con_size AS $c_key => $c_value)
                {
                  $nsize = "";
                  $len = count($c_value);
                  $space = 1;
                  if(is_array($c_value))
                  {
                    foreach($c_value as $subarray => $subvalue)
                    {
                      $nsize.= $subvalue;
                      if($space < $len)
                      {
                        $nsize.= " & ";
                        $space++;
                      }
                    }
                    $final_size[] = $nsize;
                  }
                  else
                  {
                    //echo "out array";
                    $final_size[] = $c_value;
                  }
                }
                //print_r($final_size);
                $i=0;
                foreach($con_compo AS $cc_key => $cc_value)
                {
                  $ncompo = "";
                  $len = count($cc_value);
                  $space = 1;
                  if(is_array($cc_value))
                  {
                    foreach($cc_value as $subarray => $subvalue)
                    {
                      $ncompo.= $subvalue;
                      if($space < $len)
                      {
                        $ncompo.= " & ";
                        $space++;
                      }
                    }
                    $final_compo[] = $ncompo;
                  }
                  else
                  {
                    //echo "out array";
                    $final_compo[] = $cc_value;
                  }
                }

                $i=0;
                foreach($con_sum AS $ccc_key => $ccc_value)
                {
                  $nqty = "";
                  $len = count($ccc_value);
                  $space = 1;
                  if(is_array($ccc_value))
                  {
                    foreach($ccc_value as $subarray => $subvalue)
                    {
                      $nqty.= $subvalue;
                      if($space < $len)
                      {
                        $nqty.= " & ";
                        $space++;
                      }
                    }
                    $final_qty[] = $nqty;
                  }
                  else
                  {
                    //echo "out array";
                    $final_qty[] = $ccc_value;
                  }
                }
                //start of coding mail and sms
                $counts = count($final_qty);
                for($j=0;$j<$counts;$j++)
                {
                  $size1 = explode("/", $final_size[$j]);
                  //$size2 = $size1[0];
                  if($final_size[$j] > 13)
                      {

                        $size =  $size1[0] / 39.37 ;
                        $sizem = $size + 0.03;
                        $final_s = round($size,2)."/".round($sizem,2);
                      }
                      else
                      {
                        $final_s = $final_size[$j];
                      }

                  $comment="Dear Sir/Madam,

                Your ".$final_qty[$j]." Kgs of Grade ".$final_compo[$j]." of size ".$final_s."MM is expected to be dispatched on ".date("d/m/y").".

                Please contact us in case you need any further information.

                CRM Team
                Super Metal Industries
                B-114/115 Akshar Industrial Park,
                Vasna Charcharvadi, Sarkhej-Bavla Rd,
                Opp. Zydus Cadila, Ahmedabad, Gujarat 382213
                Web :- www.supermetalind.com
                Mob:- +91 99794 47790

                (Note:This reminder mail is being sent automatically.)";
                  //echo $comment.$admin_email[$j]."<br><br><br>";

                  $subject = "Pre Dispatch Details";
                  //$headers = "From: crmteam.smi@gmail.com" . "\r\n"; 
                  $headers = "From: info@supermetalind.com" . "\r\n";
                  //mailinf functifon
                  mail($admin_email[$j], $subject, $comment, $headers);
                  //msging part- M/s.: ".$admin[$j]."
                  $message = urlencode("Greetings!
                  M/s.:
                  Pre-Dispatch Detail
                  GRADE:".$final_compo[$j]."
                  Size:".$final_s."MM
                  Qty:".$final_qty[$j]."
                  Expected Date:".date("d/m/y")."
                  Super Metal Ind");
                  //echo $message."<br><br>";

                  //nagashree 16042021: sending sms after DLT_TE_ID

                  $bking = $request->destination;
                  $senderId = "SuMeIn";
                  $flow_id = "60747ff2d6fc050d40083a35";
                  $postData = array(
                    "sender" => $senderId,
                    "flow_id" => $flow_id,
                    "mobiles" => $admin[$j],
                    "grade" => $final_compo[$j],
                    "size" => $final_s,
                    "qty" => $final_qty[$j],
                    "date" => date("d/m/y")
                );

                $postDataJson = json_encode($postData);

                $curl = curl_init();
                curl_setopt_array($curl, array(
                  CURLOPT_URL => "https://api.msg91.com/api/v5/flow/",
                  CURLOPT_RETURNTRANSFER => true,
                  CURLOPT_ENCODING => "",
                  CURLOPT_MAXREDIRS => 10,
                  CURLOPT_TIMEOUT => 30,
                  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                  CURLOPT_CUSTOMREQUEST => "POST",
                  CURLOPT_POSTFIELDS => $postDataJson,
                  CURLOPT_HTTPHEADER => array(
                	"authkey: 146145A1YlBoqWCeb58d4a322",
                	"content-type: application/JSON"
                  ),
                ));

                	$response = curl_exec($curl);
                	$err = curl_error($curl);

                	curl_close($curl);

                //insert pre_dispatch
                  DB::insert('insert into pre_dispatch (party_name,Composition,Size, Quantity,email_id,mobile)
                                                values(?,?,?,?,?,?)',[$uni_fname[$j],$final_compo[$j],$final_size[$j],$final_qty[$j],$admin_email[$j],$admin_phn[$j]]);
                }
                //end of mailing and sms
                //update WO set status equal to yes
                for($pre=0;$pre<count($wo_id);$pre++)
                {
                  DB::table('work_orders')
                      ->where('id',$wo_id[$pre])
                      ->update([
                                'pre_status'=>'Yes'
                      ]);
                }
                echo "<script>
                   location='/Mail/PreMail';</script>";
          }//end else
     }//end pre mail function

     //post dispatch mail function
     public function PostMail(Request $request)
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
          $flag=0;
        $post_data = DB::table('invoice_det')
            ->where('post_status','!=','yes')
            ->where('status','!=','delete')
            ->get();
            if(count($post_data) > 0)
            {
               $flag=1;
            }

            if ($request->isMethod('get'))
            return view('DispatchMail.PostMail',compact('post_data','flag','access_pages','sub_type'));
        else
         {
           //on submit code
            $sundry = DB::table('sundry_debtors')
                        ->get();
            $flag = 0;
						$hide_id =$request->hide;//order id
						$text_id =$request->textid;//text box value

						$out = array_combine($hide_id,$text_id);

						foreach($out AS $key1 => $value1)
						{
							if($value1 != "")
							{
                $flag = 1;
								foreach($post_data AS $ckey => $cvalue)
								{
									if($post_data[$ckey]->inv_no == $key1)
									{
										//echo "hi";
                    //print_r($key1);
										$admin_email = "";
										$admin_phn = "";
										$admin = "";

                    $sundry = DB::table('sundry_debtors')
                              ->where('party_name',$post_data[$ckey]->party_name)
                              ->get();
                    if($sundry[0]->email_id == '')
                    {
                      //$admin_email = 'crmteam.smi@gmail.com'; 
                      $admin_email = 'info@supermetalind.com';
                    }
                    else {
                      $admin_email=$sundry[0]->email_id;
                      $admin = $sundry[0]->party_name;
                    }
                    if($sundry[0]->Mobile == '')
                    {
                      $admin_phn = '918866902281';
                    }
                    else {
                      $admin_phn = $sundry[0]->Mobile;
                    }
										if($admin_email == "" || $admin_email == "no" ||!filter_var($admin_email, FILTER_VALIDATE_EMAIL))
										{
											//$admin_email="crmteam.smi@gmail.com";
                      $admin_email = 'info@supermetalind.com';
										}
										if (!filter_var($admin_email, FILTER_VALIDATE_EMAIL))
										{
											$emailErr = "Invalid email format";
											echo "<script>alert('".$emailErr."')</script>";
										}
										if($admin_phn == "")
										{
											$admin_phn = "918866902281";
										}
								$size1 = explode("/", $post_data[$ckey]->size);
								//$size2 = $size1[0];
								if($post_data[$ckey]->size > 13)
										{

											$size =  $size1[0] / 39.37 ;
											$sizem = $size + 0.03;
											$final_s = round($size,2)."/".round($sizem,2);
										}
										else
										{
											$final_s = $post_data[$ckey]->size;
										}
										$comment = "Dear Madam/Sir,<br>

                    Your ".$post_data[$ckey]->quantity." Kgs of Grade ".$post_data[$ckey]->compo." of Size ".$final_s." having total Bundles ".$post_data[$ckey]->total_bundle." with following details has been dispatched on  ".$post_data[$ckey]->date.".
                    <br>
                    1)Invoice No. = "."SMI/".$key1."/21-22"."<br>
                    2)LR No. = ".$value1."<br>
                    3)TC No. = ".$key1."<br>

                    Transport = ".$post_data[$ckey]->transport.".<br>
                    Please contact us in case you need any further information.<br>

                    Best regards<br>
                    SMI CRM Team<br>
                    Super Metal Industries<br>
                    B-114/115 Akshar Industrial Park,<br>
                    Vasna Charcharvadi, Sarkhej-Bavla Rd,<br>
                    opp. Zydus Cadila, Ahmedabad, Gujarat 382213<br>
                    Mob:- +91 99794 47790
                    Web :- www.supermetalind.com<br><br>

                    <font color=\"blue\">"."
                    <b>"."
                    <br>Please note down the following changes related to our Bank Account and GSTIN no.
                    <br>Bank Name : HDFC Bank Ltd
                    <br>Account Number : 50200046841206
                    <br>Account Type : CC
                    <br>IFSC Code : HDFC0000958

                    <br>GSTIN : - 24ADZFS2704B1Z4
                    </font>"."
                    </b>"."

                    Note:- This reminder mail is being sent automatically.";

										$subject = "Post Dispatch Details";
									//	$headers = "From: crmteam.smi@gmail.com" . "\r\n";
                  //  $file = 'C:\xampp\htdocs\laraSMI_APP\public\Upload\invoice'.$key1.'.pdf';
                  $headers = "From: info@supermetalind.com" . "\r\n";
                    $data=array(
                      'to_email'=>$admin_email,
                      'messages'=>$comment,
                      'subject'=>$subject/*,
                      'a_file'=>$file*/
                    );

                  $mobileNo=$admin_phn;

                  $comp = $post_data[$ckey]->compo;
                  $qty = $post_data[$ckey]->quantity;
                  $size = $final_s;
                  $bdl = $post_data[$ckey]->total_bundle;
                  $trans = $post_data[$ckey]->transport;
                  $inv = $key1;
                  $lr = $value1;
                  $date = $post_data[$ckey]->date;

                  $senderId = "SuMeIn";
                  $flow_id = "60749454e708a65212309914";
                  $postData = array(
                    "sender" => $senderId,
                    "flow_id" => $flow_id,
                    "mobiles" => $mobileNo,
                    "comp" => $comp,
                    "qty" => $qty,
                    "size" => $size,
                    "bdl" => $bdl,
                    "trans" => $trans,
                    "inv" => $inv,
                    "lr" => $lr,
                    "date" => $date
                  );

                      $postDataJson = json_encode($postData);
                      $curl = curl_init();
                      curl_setopt_array($curl, array(
                      CURLOPT_URL => "https://api.msg91.com/api/v5/flow/",
                      CURLOPT_RETURNTRANSFER => true,
                      CURLOPT_ENCODING => "",
                      CURLOPT_MAXREDIRS => 10,
                      CURLOPT_TIMEOUT => 30,
                      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                      CURLOPT_CUSTOMREQUEST => "POST",
                      CURLOPT_POSTFIELDS => $postDataJson,
                      CURLOPT_HTTPHEADER => array(
                      "authkey: 146145A1YlBoqWCeb58d4a322",
                      "content-type: application/JSON"
                      ),
                      ));

                      $response = curl_exec($curl);
                      $err = curl_error($curl);

                      curl_close($curl);

                      try {
                        Mail::send('DispatchMail.post_mail_body',$data,function($message) use ($data)
                        {
                          //var_dump($message);
                          $message->to($data['to_email']);
                          $message->subject($data['subject']);
                         // $message->from('crmteam.smi@gmail.com'); 
                         $message->from('info@supermetalind.com');
                          //$message->attach($data['a_file']);
                        });
                      } catch (\Exception $e) {
                        echo"<script>alert('SMTP error')</script>";
                      }

										//echo"done<br>";
                      DB::table('invoice_det')
                        ->where('inv_no',$key1)
                        ->update([
                                  'post_status' => 'yes',
                                  'lr' =>$value1
                        ]);
									}
								}
							}//end textbox value not null condition
						}
            if($flag == 0)
            {
              echo "<script>  alert('...Enter a LR Value...')
                 location='/Mail/PostMail';</script>";
            }
            else {
              return \App::make('redirect')->back();
            }
         }

     }//end post dispatch mail

     //Quotation Generate
     public function Quotation(Request $request)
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
       $sundry=DB::table('sundry_debtors')
              ->orderby('party_name','asc')
              ->get();
        $q_no=DB::table('quote')
                ->orderby('id','desc')
                ->take(1)
                ->pluck('id');
        $q_no = $q_no[0]+1;
        $compo = DB::table('compositions')
                ->get();
        $size_list = DB::table('size_lists')
                      ->orderBy('id','asc')
                      ->get();
        if ($request->isMethod('get'))
        return view('DispatchMail.Quotation',compact('size_list','sundry','compo','access_pages','sub_type'));
    else
     {
            //Anjali Omkar : 26-05-2020 : SMI-140 : Add financial year to pdf name .
            $CurrentYrRef = date('Y');
            $NextYrRef    = date('Y' , strtotime('+1  year'));
            $MonthNo      = date('n');
            $PrevYrRef    = date('Y' , strtotime('-1  year'));

            if($MonthNo >= 4)
              {
                 $YrRef = substr($CurrentYrRef,2,2).'_'.substr($NextYrRef,2,2);
              }
            else
              {
                $YrRef = substr($PrevYrRef,2,2).'_'.substr($CurrentYrRef,2,2);
              }

             $main = $request->submit;
             //error_reporting(0);
             //on view click action fire
              $p_name = $request->company;
              $compo_name = $request->compo;
            /* $test = "modelcode1";
              $test1 = "size1";
              $test2 = "qty1";
              $test3 = "rate1";*/
              $ncompo[]= "";
              $nsize[]= "";
              $t_qty[]= "";
              $t_rate[]= "";
              $sun_data = DB::table('sundry_debtors')
                        ->where('party_name',$p_name)
                        ->get();

              $address = $sun_data[0]->Address;
              $gstp = $sun_data[0]->GST;
              //print_r(substr($gstp,0,2));
              $city = $sun_data[0]->city;
              $state = $sun_data[0]->state;
              $pin = $sun_data[0]->pincode;
              $email = $sun_data[0]->email_id;
                        $codeg = substr($gstp,0,2);
              if($main=="view")
            	{
            		$i=1;
            		while(1)
            		{
            			$test="modelcode";
            			$test.= $i;
            			$ncompo[] = $request->$test;

            			$test1="size";
            			$test1.= $i;
            			$nsize[] = $request->$test1;

            			$test2="qty";
            			$test2.= $i;
            			$t_qty[] = $request->$test2;

            			$test3="rate";
            			$test3.= $i;
            			$t_rate[] = $request->$test3;
            			if($ncompo[$i] == "")
            				break;
            			$i++;
            		}

            		$flag = count($ncompo) - 1;
            		$dcompo="";
            		$dsize="";
            		$dqty="";
			$drate="";
			$final = 0;
			$f_total =0 ;
            		for($i=1;$i<$flag;$i++)
            		{
            			$dcompo.=$ncompo[$i];
            			$dsize.=$nsize[$i];
            			$dqty.=$t_qty[$i];
            			$drate.=$t_rate[$i];
            			$sub = ($t_qty[$i] * $t_rate[$i]);
            			$final = $final + $sub;
            			$f_total = $f_total + $final;
            			if($i+1<$flag)
            			{
            				$dcompo.=" & ";
            				$dsize.=" & ";
            				$dqty.=" & ";
            				$drate.=" & ";
            			}

            			if($nsize[$i] > 12)
            			{
            				$nsize[$i].= " TH";
            			}

            			else
            			{
            				$nsize[$i].= " MM";
            			}
            		}
            		if($codeg == '24')
            		{
                  	$pers = round(($final * 9) / 100);
      	            $perc = round(($final * 9) / 100);
                    $peri = 0;
            				$total=$final+$pers+$perc+$peri;
            		}
            		else
            		{
            		 $pers = 0;
            		$perc = 0 ;
            		$peri = round(($final * 18) / 100);
            	    $total=$final+$pers+$perc+$peri;
            		}
                DB::insert('insert into quote (party_name,Composition,Size,rate,quantity,subtotal,SGST,CGST,IGST,total)
                                              values(?,?,?,?,?,?,?,?,?,?)',[$p_name,$dcompo,$dsize,$drate,$dqty,$final,$pers,$perc,$peri,$total]);
                //pdf generate for quotation
                $quote_data=DB::table('quote')
                            ->where('id',$q_no)
                            ->get();
                $timestamp = $quote_data[0]->time;
                $Size1 = explode(" & ", $dsize);
            		$Composition1 = explode(" & ", $dcompo);
            		$Rate1 = explode(" & ", $drate);
            		$quantity1 = explode(" & ", $dqty);
            		$date = date('d-m-Y',strtotime($timestamp));
                //print_r(date('d-m-Y',strtotime($timestamp)));
                $flag=count($Composition1);
                for($i=0;$i<$flag;$i++)
                {
                  $i_total[$i] = $quantity1[$i] * $Rate1[$i];
                  $i_total[$i] = round($i_total[$i],2);
                  if($Size1[$i] > 12)
                  {
                    $Size1[$i].= " TH";
                  }
                  else
                  {
                    $Size1[$i].= " MM";
                  }
                  if (strpos($Composition1[$i], 'CuZn') !== false) // code changed by anjali omkar:26/02/2022: [JIRA] (SMI-105) starts here
                  {
                   // $pro[$i] = "Brass Wire";
                   // $pro_code[$i]= "740821";
                        if (strpos($Size1[$i], 'X' ) !== false)
                        {
                          //$Composition1 = 'Brass strip';
                          $pro[$i]         = 'Brass strip';
                          $pro_code[$i]     = "740921";
                        }
                       if (strpos($Size1[$i], 'X') == false && strpos($Composition1, 'CuZn') !== false)
                        {
                          //$Composition1 = 'Brass wire';
                          $pro[$i]         = "Brass Wire";
                          $pro_code[$i]    = "740821";
                        }
                  }
                  elseif (strpos($Composition1[$i], 'CuSn') !== false)
                  {
                    //$pro[$i] = "Tin Bronze Wire";
                    //$pro_code[$i]= "740829";
                      if (strpos($Size1[$i], 'X' ) !== false && strpos($Composition1, 'CuSn') !== false)
                      {
                        //$Composition1 = 'Tin Bronze strip';
                        $pro[$i]          = 'Tin Bronze strip';
                        $pro_code     = "740929";
                      }
                      if (strpos($Size1[$i], 'X') == false && strpos($Composition1, 'CuSn') !== false)
                      {
                        //$Composition1 = 'Tin Bronze wire';
                        $pro[$i]         = "Tin Bronze Wire";
                        $pro_code[$i]    = "740829";
                      }
                  }
                  elseif (strpos($Composition1[$i], 'Cu') !== false)
                  {
                    //$pro[$i] = "Copper Wire";
                    //$pro_code[$i]= "740819";
                    if (strpos($Size1[$i], 'X' ) !== false && strpos($Composition1, 'Cu') !== false)
                    {
                      //$Composition1 = 'Copper strip';
                      $pro[$i]          = 'Copper strip';
                      $pro_code[$i]    = "740919";
                    }
                    if (strpos($Size1[$i], 'X') == false && strpos($Composition1, 'Cu') !== false)
                    {
                      //$Composition1 = 'Copper wire';
                      $pro[$i]          = "Copper Wire";
                      $pro_code[$i]    = "740819";
                    }
                  }
                  elseif (strpos($Composition1[$i], 'CuSi1') !== false)
                  {
                    //$pro[$i] = "Silicon Bronze Wire";
                    //$pro_code[$i]= "740829";
                      if (strpos($Size1[$i], 'X' ) !== false && strpos($Composition1, 'CuSi1') !== false)
                      {
                        //$Composition1 = 'Silicon Bronze strip';
                        $pro[$i]         = 'Silicon Bronze strip';
                        $pro_code[$i]    = "740929";
                      }
                      if (strpos($Size1[$i], 'X') == false && strpos($Composition1, 'CuSi1') !== false)
                      {
                        //$Composition1 = 'Silicon Bronze wire';
                        $pro[$i]         = "Silicon Bronze Wire";
                        $pro_code[$i]   = "740829";
                      } // code changed by anjali omkar:26/02/2022: [JIRA] (SMI-105) ends here
                  }
                  else // else added by Anjali omkar
                  {
                    if (strpos($Size1[$i], 'X' ) !== false)
                      {
                        $pro[$i]  = $Composition1[$i]. ' strip';
                        $pro_code[$i]    = '11';
                      }
                    else
                      {
                        $pro[$i]  = $Composition1[$i]. ' wire';
                        $pro_code[$i]    = '11';
                      }

                  }
                }

                $date1=date_create($date);
                date_add($date1,date_interval_create_from_date_string("1 days"));
                //$temppath = \Config::get('globals.public_path');

                $publicpath=public_path();  
	              $src = $publicpath.'/images/super-metal-industries-logo.png';
                
                $quotation = "
            			<table width='100%' style='font-size: 10pt; solid black;border-collapse:collapse;'>

            				<tr>
            					<td width='3%' rowspan='2'><img src='".$src."'></td>
            					<td valign='top' style='border:1px solid black;' bgcolor='gray'><center>Company Name</center></td>
            					<td></td>
            					<td valign='top' style='border:1px solid black;' bgcolor='gray'><center>Quote:SMI/".$q_no."/".$YrRef."</center></td>
            				</tr>
            				<tr>

            					<td valign='top' style='border:1px solid black;'><center><b>".$p_name."</b></center></td>
            					<td></td>
            					<td valign='top' style='border:1px solid black;'>Issued Date : ".$date."<br>Valid till&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: ".date_format($date1,"d-m-Y")."</td>
            				</tr>
            			</table>
            			<table width='100%' style='font-size: 11pt; solid black;border-collapse:collapse;'>
            				<tr>
            					<td width='40%'>Super Metal Industries</td>
            				</tr>
            				<tr>
            					<td>B-114/115, Akshar Industrial Park, Vasna Charcharvadi, Sarkhej-Bavla Rd </td>
            				</tr>
            				<tr>
            					<td>Ahmedabad,Gujarat</td>
            				</tr>
            				<tr>
            					<td>India-382213<br>Phone1 :(+91)9979447790 <br>Phone2 : (+91)8866902281<br></td>
            				</tr>
            			</table>
            			<table width='100%' style='font-size: 10pt; border:1 solid black;border-collapse:collapse;'>
            				<tr><td style='border:1px solid black;' bgcolor='gray'><center><b>Billing Address</b></center></td><td style='border:1px solid black;' bgcolor='gray'><center><b>Shipping Address</b></center></td></tr>
            				<tr>
            					<td style='border:1px solid black;'>".$p_name."<br>".$address."<br>".$city."<br>".$state."<br>India<br>GSTIN/PAN : ".$gstp." (Do Not Consider.It Is Dummy)</td>
            					<td style='border:1px solid black;'>".$p_name."<br>".$address."<br>".$city."<br>".$state."<br>India<br>GSTIN/PAN : ".$gstp." (Do Not Consider.It Is Dummy)</td>
            				</tr>
            			</table>

            			<table width='100%' style='font-size: 10pt; border:1 solid black;border-collapse:collapse;'>
            				<tr>
            					<td style='border:1px solid black;'><center><b>Item Code</b></center></td>
            					<td style='border:1px solid black;'><center><b>Item Name</b></center></td>
            					<td style='border:1px solid black;'><center><b>Quantity (in Kg)</b></center></td>
            					<td style='border:1px solid black;'><center><b>Rate/Kg (INR)</b></center></td>
            					<td width='20%' style='border:1px solid black;'><center><b>Total(INR)</b></center></td>
            				</tr>";
            				for($i=0;$i<count($pro_code);$i++)
            				{

            					$quotation.="<tr>
            						<td rowspan='3' valign='top' style='border:1px solid black;'><center>".$pro_code[$i]."</center></td>
            						<td valign='top' style='border:1px solid black;'><center>".$pro[$i]."</center></td>
            						<td rowspan='3' valign='top' style='border:1px solid black;' align='right'>".$quantity1[$i]."</td>
            						<td  rowspan='3' valign='top' style='border:1px solid black;' align='right'>".$Rate1[$i]."</td>
            						<td rowspan='3' valign='top' width='20%' style='border:1px solid black;' align='right'>".$i_total[$i]."</td>
            					</tr>
            					<tr>
            						<td style='border:1px solid black;'><center>".$Composition1[$i]."</center></td>
            					</tr>
            					<tr>
            						<td style='border:1px solid black;'><center>".$Size1[$i]."</center></td>
            					</tr>";
            				}
            				$quotation.="</table><table width='100%' style='font-size: 13pt; border:1 solid black;border-collapse:collapse;'><tr>
            						<td colspan='4' style='border:1px solid black;' align='right'><b>Subtotal</b></td>
            						<td width='20%' style='border:1px solid black;' align='right'>".$final."</td>
            					</tr>";
                      if($sun_data[0]->country == 'India')
                      {
                        $total_tax = $peri+$pers+$perc;
                        $quotation.="<tr>
                        <td colspan='4' style='border:1px solid black;' align='right'>Tax info (in INR)</td>
                        <td width='20%' style='border:1px solid black;' align='right'>";
                        $quotation.="GST: 18% = $total_tax";
                        $quotation.="</td>
                                				</tr>
                                				";
                    }

                    	$quotation.="<tr>
              					<td colspan='4' style='border:1px solid black;' align='right'>Total Amount to be paid (in INR)</td>";
                        if($sun_data[0]->country == 'India' || $sun_data[0]->country == 'India')
                        {
              					     $quotation.="<td width='20%' style='border:1px solid black;' align='right'>".$total."</td>";
                        }
                        else
                        {
                            $quotation.="<td width='20%' style='border:1px solid black;' align='right'>".$final."</td>";
                        }
                      $quotation.="</tr>
              			</table>
              			<table>
              				<tr><td>&nbsp;</td></tr>
              			</table>
              			<table width='100%' style='font-size: 13pt; border:1 solid black;border-collapse:collapse;'>
              				<tr><td style='border:1px solid black;' bgcolor='gray'><b>Terms and Condition</b></td></tr>
              				<tr><td style='border:1px solid black;'>Terms of Delivery :- Ex-works<br>Terms of Payment :- Against Proforma Invoice<br><br>Commercial Terms:<br>";
                      if($sun_data[0]->country == 'India')
                      {
                      $quotation.="  For delivery within Gujarat state, SGST 9%, CGST 9%<br>
                        For delivery outside Gujarat state, IGST 18%.<br>";
                      }
              $quotation.="Freight charges 100% to your account<br>
              We trust that the above offer is in line with your requirement. Please feel free to contact us, should you require further clarification or help. Assuring you our prompt service and we look forward to a longstanding and mutually beneficial relationship with Super Metal Industries.<br>
              Feel free to mail us on info@supermetalind.com or www.supermetalind.com</td></tr>
              </table>
              <table width='100%' style='font-size: 13pt; solid black;border-collapse:collapse;'>
              <tr><td><br>_______________________________________________________________________________________________<br><center><i>www.supermetalind.com</i></center></td></tr>
              </table>";
              $m = new Merger();//new class of merger for merging multiple pdf
              $view = view('DispatchMail.quote')->with(compact('quotation'));//data pass to view for invoice and tc
              $html .= $view->render();
              $pdf = PDF::loadHTML($html);
              $sheet = $pdf->setPaper('c','A4','','','5','5');
              $m->addRaw($pdf->stream());
              ob_start();
              ob_clean();

              $public_path = public_path();





              $filepath    = $public_path.'/Upload/Quote/Quote_'.$YrRef.'_'.$q_no.'.pdf';

		

		//echo $filepath; exit;

              // file_put_contents('C:\xampp\htdocs\laraSMI_APP\public\Upload\Quote\Quote_'.$q_no.'.pdf', $m->merge());
              file_put_contents($filepath, $m->merge());

              //getting file
              // $content = file_get_contents('C:\xampp\htdocs\laraSMI_APP\public\Upload\Quote\Quote_'.$q_no.'.pdf');
              $content = file_get_contents($filepath);

              //open pdf
              return Response::make($content, 200, array('content-type'=>'application/pdf'));
              //return \App::make('redirect')->back();




         }//end view
      elseif ($main=='send')
       {
        // code..
        $subject = "Quotation";
        $comment = "Dear Sir/Madam,

      <br>Please Find Attached the Quotation.

      <br>Let me know if you need any further information.

      <br>Best Regards
      <br>Pinky
      <br>CRM Team";
        $public_path = public_path();
        $file    = $public_path.'/Upload/proforma/proforma_'.$YrRef.'_'.($p_no-1).'.pdf';
        //Anjali Omkar : 26-05-2020 : SMI-140 : Add financial year to pdf name
        //Anjali Omkar : 26-05-2020 : SMI-142 : Add relative path to quotation code
        $file    = $public_path.'/Upload/Quote/Quote_'.$YrRef.'_'.($q_no - 1) .'.pdf';
       // $file = 'C:\xampp\htdocs\laraSMI_APP\public\Upload\Quote\Quote_'.$YrRef.'_'.($q_no - 1) .'.pdf';
        $data=array(
          'to_email'=>$email,
          'messages'=>$comment,
          'subject'=>$subject,
          'a_file'=>$file
        );
        Mail::send('DispatchMail.quote_body',$data,function($message) use ($data)
        {
          //var_dump($message);
          $message->to($data['to_email']);
          $message->subject($data['subject']);
         //$message->from('crmteam.smi@gmail.com'); 
          $message->from('info@supermetalind.com');
          $message->attach($data['a_file']);
        });
        return \App::make('redirect')->back();
      }//end send
     }//end else
  }//end quotation

  //===============================================================================================================================================================================
  //06-06-2023 : Anjali Omkar : SMI-189 : Get details of selected sales order
  public function get_sodata(Request $request)
  {
    $soid = intval($request->q);
    $sales_order_txt = "SELECT sales_orders.id AS SOID ,  sales_orders.composition , sales_orders.size ,  sales_orders.rate , coalesce(SUM(`net_wt`),0) AS quantity
                        FROM  sales_orders
                        LEFT JOIN work_orders ON work_orders.so_id = sales_orders.id
                        LEFT JOIN `bun_data` ON work_orders.id = bun_data.wo_id
                        WHERE sales_orders.id = '".$soid."'
                        GROUP BY SOID
                        ORDER BY SOID";

     $so_data = DB::select(DB::raw($sales_order_txt));

     if(count($so_data) <= 0)
      {
        $sales_order_txt = "SELECT sales_orders.id AS SOID ,  sales_orders.composition , sales_orders.size ,  sales_orders.rate , 0 AS quantity FROM `sales_orders`
                            WHERE sales_orders.id = '".$soid."'
                            GROUP BY SOID
                            ORDER BY SOID";
         $so_data = DB::select(DB::raw($sales_order_txt));
      }

    if(count($so_data) > 0)
      {
       echo json_encode($so_data) ;
      }
      else
      {
        echo '0';
      }
  }

  //=================================================================================================================================

  //06-06-2023 : Anjali Omkar : SMI-189 : Get sales orders of selected party
  public function get_party_salesorders(Request $request)
  {
    $party_name = $request->pname;
    $sales_order_txt = "SELECT sales_orders.id AS SOID ,  sales_orders.composition , sales_orders.size ,  sales_orders.rate ,
                        coalesce(SUM(`net_wt`),0) AS quantity
                        FROM `sales_orders`
                        LEFT JOIN work_orders ON work_orders.so_id = sales_orders.id
                        LEFT JOIN bun_data ON work_orders.id =  bun_data.wo_id
                        WHERE sales_orders.SO_status = 'pending'  AND sales_orders.name = '".$party_name."'
                        GROUP BY SOID
                        ORDER BY SOID";

     $so_data = DB::select(DB::raw($sales_order_txt));

    if(count($so_data) <=0)
     {
       $sales_order_txt = "SELECT sales_orders.id AS SOID ,  sales_orders.composition , sales_orders.size ,  sales_orders.rate , '0' AS quantity FROM `sales_orders`
                           WHERE sales_orders.SO_status = 'pending'  AND  sales_orders.name = '".$party_name."'
                           GROUP BY SOID
                           ORDER BY SOID";
                             $so_data = DB::select(DB::raw($sales_order_txt));

     }


    if(count($so_data) > 0)
      {
       echo json_encode($so_data) ;
      }
      else
      {
        echo '0';
      }

  }


  //=====================================================================================================
  //proforma generating function
  public function proforma(Request $request)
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

      // $sundry=DB::table('sundry_debtors')
      //        ->orderby('party_name','asc')
      //        ->get();

      $sundry=DB::table('sales_orders')
            ->where('SO_status', 'pending')
            ->groupby('name')
            ->orderby('name','asc')
            ->get();

       $p_no = DB::table('proforma')
               ->orderby('id','desc')
               ->take(1)
               ->pluck('id');
       $p_no = $p_no[0]+1;  //proforma number


       $compo = DB::table('compositions')
               ->get();
       $size_list = DB::table('size_lists')
                     ->orderBy('id','asc')
                     ->get();

       $sales_order_txt = "SELECT sales_orders.id AS SOID , `wo_id` , SUM(`net_wt`)  FROM `bun_data`
                           LEFT JOIN work_orders ON work_orders.id = bun_data.wo_id
                           LEFT JOIN sales_orders ON work_orders.so_id = sales_orders.id
                           WHERE  work_orders.inv_no <=0
                           GROUP BY SOID
                           ORDER BY SOID";

       $sales_orders     =  DB::select(DB::raw($sales_order_txt));

       if ($request->isMethod('get'))
       return view('DispatchMail.Proforma',compact('sales_orders','size_list','sub_type','sundry','compo','access_pages','sub_type'));
       else
       {
        //dd($request);
        $CurrentYrRef = date('Y');
        $NextYrRef    = date('Y' , strtotime('+1  year'));
        $MonthNo      = date('n');
        $PrevYrRef    = date('Y' , strtotime('-1  year'));

        if($MonthNo >= 4)
          {
             $YrRef = substr($CurrentYrRef,2,2).'_'.substr($NextYrRef,2,2);
          }
        else
          {
            $YrRef = substr($PrevYrRef,2,2).'_'.substr($CurrentYrRef,2,2);
          }


            $main = $request->submit;
            $p_name = $request->company;

            //Anjali Omkar : 08-06-2023 : Posted value of added freight amount

            $paid =  $request->fri_paid;//
            if($paid == '') { $paid = 0;}
            $test = "modelcode";
            $test1 = "size";

            $test3 = "rate";
            $test4 = "so_cmb";

            $ncompo[]= $request->$test;
            $nsize[]= $request->$test1;
            $t_qty[]= $request->$test2;
            $t_rate[]= $request->$test3;
            $t_soid[] = $request->$test4;

            //08-06-2023
            if($request->so_cmb1 !='')
            {
              $paid_type_data = DB::table('sales_orders')
                              ->where('id', $request->so_cmb1)
                              ->get();
              $paid_type = $paid_type_data[0]->paid;
            }
            else
            {
              $paid_type = '';
            }


            $sun_data = DB::table('sundry_debtors')
                      ->where('party_name',$p_name)
                      ->get();
            $address = $sun_data[0]->Address;
            $gstp = $sun_data[0]->GST;
            //print_r(substr($gstp,0,2));
            $city = $sun_data[0]->city;
            $state = $sun_data[0]->state;
            $pin = $sun_data[0]->pincode;
            $email = $sun_data[0]->email_id;
            $codeg = substr($gstp,0,2);
            //$paid = 500;


            if($main=="view")
              {
                $p_no = DB::table('proforma')
               ->orderby('id','desc')
               ->take(1)
               ->pluck('id');
                $p_no = $p_no[0]+1;  //proforma number

                error_reporting(0);
                $i=1;
                while(1)
                {

                  $test="modelcode";
                  $test.= $i;
                  $ncompo[] = $request->$test;

                  $test1="size";
                  $test1.= $i;
                  $nsize[] = $request->$test1;

                  $test2="qty";
                  $test2.= $i;
                  $t_qty[] = $request->$test2;

                  $test3="rate";
                  $test3.= $i;
                  $t_rate[] = $request->$test3;

                  //Added by Anjali Omkar : submit sales order id in proforma table
                  $test4="so_cmb";
                  $test4.= $i;
                  $t_soid[] = $request->$test4;

                  if($ncompo[$i] == "")
                    break;
                  $i++;
                }

                $flag = count($ncompo) - 1;
                $dcompo="";
                $dsize="";
                $dqty="";
                $drate="";
                $dsoid = '';
                for($i=1;$i<$flag;$i++)
                {
                  $dsoid.=$t_soid[$i];
                  $dcompo.=$ncompo[$i];
                  $dsize.=$nsize[$i];
                  $dqty.=$t_qty[$i];
                  $drate.=$t_rate[$i];
                  $sub = ($t_qty[$i] * $t_rate[$i]);
                  $final = $final + $sub;

                   //Anjali Omkar : SMI-189:code for paid type 'Paid_Inclusive'. dont add freight charges to final total amount : code starts here
                   if($paid > 0 &&  $paid_type != 'Paid_Inclusive')
                   {
                     $final = $final + $paid;
                   }
                   else
                   {
                     $final = $final ;
                   }
                  $f_total = $f_total + $final;


                  if($i+1 < $flag)
                  {
                    $dsoid.=" & ";
                    $dcompo.=" & ";
                    $dsize.=" & ";
                    $dqty.=" & ";
                    $drate.=" & ";
                  }

                  if($nsize[$i] > 12)
                  {
                    $nsize[$i].= " TH";
                  }

                  else
                  {
                    $nsize[$i].= " MM";
                  }

                }


                if($codeg == '24')
                {
                    $pers = round(($final * 9) / 100);
                    $perc = round(($final * 9) / 100);
                    $peri = 0;
                    $total=$final+$pers+$perc+$peri;

                }
                else
                {
                 $pers = 0;
                $perc = 0 ;
                $peri = round(($final * 18) / 100);
                  $total=$final+$pers+$perc+$peri;
                }


                //pdf generate for proforma
                /* $proforma_data = DB::table('proforma')
                            ->where('id',$p_no)
                            ->get();
                $timestamp = $proforma_data[0]->time; */

                $timestamp =  date("Y-m-d h:i:s");
                $Size1 = explode(" & ", $dsize);
                $Composition1 = explode(" & ", $dcompo);
                $Rate1 = explode(" & ", $drate);
                $quantity1 = explode(" & ", $dqty);
                $date = date('d-m-Y', strtotime($timestamp));
                $profo_inv = "<table width='100%' align='center'><tr><td><center><b><br><br>Proforma Invoice</b></center></td></tr></table>";

                $profo_inv .= "
                <table  width='100%' style='font-size: 9pt; border:1px solid black;border-collapse:collapse;'>
                <tr>
                <td valign='top' width='50%' rowspan='3' style='border:1px solid black;'><b>Super Metal Industries</b><br>
                B-114/115, Akshar Industrial Park,<br>
                Vasna Charcharvadi, Sarkhej-Bavla Rd,<br>
                opp. Zydus Cadila, Ahmedabad, Gujarat - 382213<br>
                Phone1 :(+91)9979447790 <br>Phone2 : (+91)8866902281<br>
                GSTIN/UIN: 24ADZFS2704B1Z4<br>
                E-Mail: info@supermetalind.com</td>";

                $profo_inv.= "<td  valign='top' style='border:1px solid black;'>Proforma No.<br><b>".$p_no."</b></td>";
                $profo_inv.="<td height='10' valign='top' style='border:1px solid black;'>Dated<br><b>".$date."</b></td>
                </tr>
                <tr>
                <td  width='25%' style='border:1px solid black;'>Delivery Note<br>&nbsp;</td>
                <td valign='top' style='border:1px solid black;'>Terms of Payment<br>&nbsp;</td>
                </tr>
                <tr>
                <td valign='top' style='border:1px solid black;'>Supplier's Ref<br><b>".$p_no."</b></td>";
                $profo_inv.= "<td valign='top' style='border:1px solid black;'>Other Reference(s)<br>&nbsp;</td>";
                $profo_inv.=	"
                </tr>
                <tr>
                <td width='52%' rowspan='3' style='border:1px solid black;' valign='top'><font style='font-size: 7pt;'>Consignee</font><br>
                <b>{$sun_data[0]->party_name }</b><br>
                {$sun_data[0]->Address}<br>
                {$sun_data[0]->city},{$sun_data[0]->state} - {$sun_data[0]->pincode}, India<br>
                State Name :{$sun_data[0]->state}, Code : ".substr($gst_no,0,2)."<br>GSTIN/UIN/PAN: {$sun_data[0]->GST}
                </td>";
                if($sun_data[0]->country !='India')
                {
                  $profo_inv.="<td valign='top' style='border:1px solid black;'><b>Loading point</b><br>Vasna Charcharvadi,Ahmedabad,Gujarat,India</td>
                              <td valign='top' style='border:1px solid black;'><b>Place of Supply</b><br>$request->place</td>
                              </tr>
                              <tr>
                              <td valign='top' style='border:1px solid black;'><b>Other References</b><br>LCS=$request->lcs</td>
                              <td valign='top' style='border:1px solid black;'><b>Country Origin</b><br>India</td>
                              </tr>";
                }
                else
                {
                  $profo_inv.=	"<td valign='top' style='border:1px solid black;'>Buyer's Order No.<br>&nbsp;</td>";
                  $profo_inv.="<td valign='top' style='border:1px solid black;'>Dated<br>&nbsp;</td>";
                  $profo_inv.="</tr>
                  <tr>
                  <td valign='top' style='border:1px solid black;'>Dispatch Document No.<br>&nbsp;</td>
                  <td valign='top' style='border:1px solid black;'>Delivery Note Date.<br>&nbsp;</td>
                  </tr>";
                }
                $profo_inv.="<tr>
                <td valign='top' style='border:1px solid black;font-size=5;'>Dispatched Through<br><b><font style='font-size: 7pt;'>".$transport."</font></b></td>
                <td valign='top' style='border:1px solid black;'>Booking<br><b>".$booking."</b></td>
                </tr>
                <tr>
                <td width='52%' rowspan='3' style='border:1px solid black;' valign='top'><font style='font-size: 7pt;'>Buyer(If other than consiignee)</font><br>
                <b>{$sun_data[0]->party_name }</b><br>
                {$sun_data[0]->Address}<br>
                {$sun_data[0]->city},{$sun_data[0]->state} - {$sun_data[0]->pincode}, India<br>
                State Name :{$sun_data[0]->state}, Code : ".substr($gst_no,0,2)."<br>GSTIN/UIN/PAN: {$sun_data[0]->GST}
                </td>";
                $profo_inv.="<td valign='top' style='border:1px solid black;'>Bill of Lading/LR-RR No.<br><b></b></td>";
                $profo_inv.="<td valign='top' style='border:1px solid black;'>Motor Vehicle No.<br><b>".$veh_no."</b></td>
                </tr>
                <tr>";
                if($sun_data[0]->country =='India')
                {
                $profo_inv.="<td valign='top' rowspan='2' colspan='2' >Terms Of Delivery<br><b></b></td>";
                }
                else
                {
                $profo_inv.="<td valign='top' rowspan='2' colspan='2' >Terms of Delivery:<b>100% Advance Payment Against Proforma Invoice<br>Expected Delivery Date:".date('d-m-Y',strtotime($proforma_data[0]->ddate))."</b></td>";
                }
                $profo_inv.="</tr>
                <tr>
                </tr>
                </table>";
                $profo_inv.= "
              <table width='100%' style='font-size: 9pt; border:1px solid black;border-collapse:collapse;'>
              <tr>
              <td  valign='top' style='border:1px solid black;'><center>SI<br>No</center></td>
              <td  valign='top' style='border:1px solid black;'><center>No. & Kind<br>of Pkgs.</center></td>
              <td  valign='top' style='border:1px solid black;'><center>Description of Goods</center></td>
              <td valign='top' style='border:1px solid black;'><center>HSN/<br>SAC</center></td>
              <td  valign='top' style='border:1px solid black;'><center>Quantity</center></td>
              <td valign='top' style='border:1px solid black;'><center>Rate</center></td>
              <td  valign='top' style='border:1px solid black;'><center>per</center></td>
              <td valign='top' style='border:1px solid black;'><center>Amount</center></td>
              </tr>
              </table>
              <table width='100%' style='font-size: 9pt; border:1px solid black;border-collapse:collapse;'>";
              $tt=0;
              $profo_inv.= "<tr >";
              $t1 = "<td width='27' height='200px' style='border:1px ridge black;' valign='top'><center>";
              $t2 = "<td width='81' style='border:1px ridge white;' valign='top'><center>";
              $t3 = "<td width='147' style='border:1px solid black;' valign='top'><b>";
              $t4 = "<td  width='51' style='border:1px solid black;' valign='top'>";
              $t5 = "<td width='76' style='border:1px solid black;' valign='top'><b>";
              $t6 = "<td width='41' style='border:1px solid black;' valign='top' align='right'>";
              $t7 = "<td width='29.5' style='border:1px solid black;' valign='top' align='center'>";
              $t8 = "<td style='border:1px solid black;' align='right' valign='top'><b>";
              $final = 0;
              $t_qty = 0;
              $f_total = 0;
              for($i=0; $i<count($Composition1);$i++)
              {
                //$m++;
                if(strpos($Composition1[$i], 'CuZn') !== false) // code changed by anjali omkar:26/02/2022: [JIRA] (SMI-105) starts here
                {
                  //$pro = "Brass Wire";
                  //$pro_code= "740821";
                  if (strpos($Size1[$i], 'X' ) !== false && strpos($Composition1[$i], 'CuZn') !== false)
                    {
                      $Composition1[$i] = 'Brass strip';
                      $pro[$i]          = 'Brass strip';
                      $pro_code     = "740921";
                    }
                  if (strpos($Size1[$i], 'X') == false && strpos($Composition1[$i], 'CuZn') !== false)
                    {
                      $Composition1[$i] = 'Brass wire';
                      $pro[$i]          = "Brass Wire";
                      $pro_code     = "740821";
                    }
                }
                elseif(strpos($Composition1[$i], 'CuSn') !== false)
                {
                  //$pro = "Tin Bronze Wire";
                  //$pro_code= "740829";
                  if(strpos($Size1[$i], 'X') !== false && strpos($Composition1, 'CuSn') !== false)
                  {
                    $Composition1[$i] = 'Tin Bronze strip';
                    $pro[$i] = 'Tin Bronze strip';
                    $pro_code= "740829";
                  }
                  if(strpos($Size1[$i], 'X') == false && strpos($Composition1, 'CuSn') !== false)
                  {
                    $Composition1[$i] = 'Tin Bronze wire';
                    $pro[$i]= "Tin Bronze Wire";
                    $pro_code= "740829";
                  }

                }

                elseif(strpos($Composition1[$i], 'CuSi1') !== false)
                {
                  //$pro = "Silicon Bronze Wire";
                  //$pro_code= "740829";
                  if(strpos($Size1[$i], 'X') !== false && strpos($Composition1[$i], 'CuSi1') !== false)
                  {
                    $Composition1[$i] = 'Silicon Bronze strip';
                    $pro[$i] = 'Silicon Bronze strip';
                    $pro_code= "740829";
                  }
                  if(strpos($Size1[$i], 'X') == false && strpos($Composition1[$i], 'CuSi1') !== false)
                  {
                    $Composition1[$i] = 'Silicon Bronze wire';
                    $pro[$i] = "Silicon Bronze Wire";
                    $pro_code= "740829";
                  }
                }
                elseif(strpos($Composition1[$i], 'Cu') !== false)
                {
                  //$pro = "Copper Wire";
                  //$pro_code= "740819";
                  if(strpos($Size1[$i], 'X') !== false && strpos($Composition1[$i], 'Cu') !== false)
                  {
                    $Composition1[$i] = 'Copper strip';
                    $pro[$i] = 'Copper strip';
                    $pro_code= "740819";
                  }
                  if(strpos($Size1[$i], 'X') == false && strpos($Composition1[$i], 'Cu') !== false)
                  {
                    $Composition1[$i] = 'Copper wire';
                    $pro[$i] = "Copper Wire";
                    $pro_code= "740819";
                  } // code changed by anjali omkar:26/02/2022: [JIRA] (SMI-105) ends here
                }
                else // added by Anjali Omkar
                {
                  if(strpos($Size1[$i], 'X') !== false)
                     {
                      $Composition1[$i] = $Composition1[$i]." strip";
                      $pro[$i] = $Composition1[$i];
                      $pro_code= "22"; //temp dummy val
                     }
                     if(strpos($Size1[$i], 'X') == false)
                     {
                      $Composition1[$i] = $Composition1[$i]." Wire";
                      $pro[$i] = $Composition1[$i];
                      $pro_code= "22"; //temp dummy vals
                     }
                }
                if($Size1[$i] > 12)
                  {
                    $Size1[$i].= " TH";
                  }

                  else
                  {
                    $Size1[$i].= " MM";
                  }

                  $final_procode.=$pro_code[$i].',';

                  $j = $i+1;
                  $t1.= $j."<br><br>";
                  $t2.= "-<br><br>";
                  $t3.= $pro[$i]." </b><br>&nbsp;&nbsp;&nbsp;".$Composition1[$i]." ".$Size1[$i]."<br><b>";
                  $t4.= $pro_code."<br><br>";
                  $t5.= $quantity1[$i]." Kgs<br><br>";
                  $t6.= $Rate1[$i].".00<br><br>";
                  $t7.= "Kgs<br><br>";
                  $sub = round($quantity1[$i] * $Rate1[$i]);
                  $t8.= $sub.".00<br><br>";
                  $tt++;
                  $final = $final + $sub;

                  //Anjali Omkar : SMI-189:code for paid type 'Paid_Inclusive'. dont add freight charges to final total amount : code starts here
                  if($paid > 0 &&  $paid_type != 'Paid_Inclusive')
                  {
                    $final = $final + $paid;
                  }
                  else
                  {
                    $final = $final ;
                  }

                  $f_total = $f_total + $final;
                  $t_qty = $t_qty + $quantity1[$i];
                  $f_total = $f_total + $final;


              }
              if($tt > 1)
              {
                $t1.= "</center>";
                $t2.= "</center>";
                $t3.= "";
                $t4.= "";
                $t5.= "</b>";
                $t6.= "";
                $t7.= "";
                $t8.= "</b>";
              }
              else
              {
                $t1.= "</center>";
                $t2.= "</center>";
                $t3.= "";
                $t4.= "";
                $t5.= "</b>";
                $t6.= "";
                $t7.= "";
                $t8.= "</b><br>";
              }
              $final_d1 = (new invoiceController)->moneyFormatIndia($final);
              if($tt > 1)
              {
                //$profo_inv.= "<tr>";
                $t1.= "<br>&nbsp;";
                $t2.= "<br>&nbsp;";
                $t3.= "<br>&nbsp;";
                $t4.= "<br>&nbsp;";
                $t5.= "<br>&nbsp;";
                $t6.= "<br>&nbsp;";
                $t7.= "<br>&nbsp;";
                $t8.= "_______________<br><font align='right'>".$final_d1.".00<br>";
                //$profo_inv.= "</tr>";
              }
              else
              {
                //$profo_inv.= "<tr>";
                $t1.= "";
                $t2.= "";
                $t3.= "";
                $t4.= "";
                $t5.= "";
                $t6.= "";
                $t7.= "";
                $t8.= "";
                //$profo_inv.= "</tr>";
              }
              unset($gst);
              unset($gname);

              if($paid > 0)
                {
                  if($paid_type != 'Paid_Inclusive')
                     {
                       $t1.= "";
                       $t2.= "";
                       $t3.= "<br><b><i>S Freight Outward aa</i></b>";
                       $t4.= "";
                       $t5.= "";
                       $t6.= "";
                       $t7.= "";
                       $t8.= "<b>".$paid.".00<b><br>";
                    }
                }

              //$code=24;
              if($codeg == '24')
              {
                $rate_g = "9%";
                $tax1 = (9 * $final) / 100;
                $tax1= round($tax1);
                $rate_T = $tax1 + $tax1;
                $f_total = $final + $rate_T;
                $tax1 = (new invoiceController)->moneyFormatIndia($tax1);
                $rate_T = (new invoiceController)->moneyFormatIndia($rate_T);
                $gst = array($tax1,$tax1);
                $gname = array("SGST","CGST");
                $tax = array("Central Tax","State Tax");

              }
              else
              {
                $rate_g = "18%";
                $tax1 = (18 * $final) / 100;
                $tax1= round($tax1);
                $rate_T = $tax1;
                $f_total = $final + $rate_T;
                $tax1 = (new invoiceController)->moneyFormatIndia($tax1);
                $rate_T = (new invoiceController)->moneyFormatIndia($rate_T);
                $gst = array($tax1);
                $gname = array("IGST");
                $tax = array("Integrated Tax");

              }
              $space_t = "";
              for($i=0; $i<75;$i++)
              {
                $space_t.= "&nbsp;";
              }
              $i=0;
              $t3.="<br>";
              if($sun_data[0]->country =='India')
              {
                    for($t=0;$t<count($gst);$t++)
                    {
                    //$test_inv.= "<tr>";
                    $t1.= "<br>";
                    $t2.= "<br>";
                    $t3.= "<b><i>".$gname[$t]."</i></b><br>";
                    $t4.= "<br>";
                    $t5.= "<br>";
                    $t6.= "<br>";
                    $t7.= "<br>";
                    $t8.= "<b>".$gst[$t].".00</b><br>";
                   }
              //$test_inv.= "</tr>";
              }

              //$profo_inv.= "<tr>";
              $t1.= "<br>";
              $t2.= "<br>";
              $t3.= "<br>";
              $t4.= "<br>";
              $t5.= "<br>";
              $t6.= "<br>";
              $t7.= "<br>";
              $t8.= "<br>";
              $t1.= "</td>";
              $t2.= "</td>";
              $t3.= "</td>";
              $t4.= "</td>";
              $t5.= "</td>";
              $t6.= "</td>";
              $t7.= "</td>";
              $t8.= "</td>";
              $profo_inv.= $t1;
              $profo_inv.= $t2;
              $profo_inv.= $t3;
              $profo_inv.= $t4;
              $profo_inv.= $t5;
              $profo_inv.= $t6;
              $profo_inv.= $t7;
              $profo_inv.= $t8;
              $profo_inv.= "</tr>";
              //$profo_inv.= "</tr>";
              $profo_inv.= "</table>";
              $profo_inv.= "<table width='100%' style='font-size: 9pt; border:1px solid black;border-collapse:collapse;' width='100%'>";
              $profo_inv.="<tr>";
              $profo_inv.= "<td style='border:1px solid black;' width='5.5%'></td>";
              $profo_inv.= "<td style='border:1px solid black;' width='15%'></td>";
              $profo_inv.= "<td style='border:1px solid black;' width='28%' align='right' valign='top'>Total</td>";
              $profo_inv.= "<td style='border:1px solid black;' width='9.5%' ></td>";
              $profo_inv.= "<td style='border:1px solid black;' width='14.5%'><center><b>".$t_qty."Kgs</b></center></td>";
              $profo_inv.= "<td style='border:1px solid black;' width='8%'></td>";
              $profo_inv.= "<td style='border:1px solid black;' width='6%'></td>";
              if($sun_data[0]->country != 'India')
              {
                  $profo_inv.= "<td style='border:1px solid black;' align='right'><b>Rs ".$final.".00</b></td>";
              }
              else
              {
                $profo_inv.= "<td style='border:1px solid black;' align='right'><b>Rs ".$f_total.".00</b></td>";

              }
              $profo_inv.="</tr>";
              $profo_inv.="<tr>";
              $profo_inv.= "<td colspan='8' size=8>Amount Chargeable (in Words)".$space_t."".$space_t."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;E & O.E</td>";
              $profo_inv.="</tr>";
              if($sun_data[0]->country != 'India')
              {
                $f_total1 = $final;
              }
              else
              {
                $f_total1 = $f_total;
              }
              //$a="2,123";
              $b = str_replace( ',', '', $f_total1 );

              if( is_numeric( $b ) ) {
              $f_total1 = $b;
              }
              //echo $a;
              $word_total = (new invoiceController)->word_nu($f_total1);
              $profo_inv.="<tr>";
              $profo_inv.= "<td colspan='8'><b>INR ".$word_total." Only</b></td>";
              $profo_inv.="</tr>";
              $profo_inv.= "</table>";
              //tax section
              $profo_inv.= "<table style='font-size: 8pt; border:1px solid black;border-collapse:collapse;' width='100%'>";
              $profo_inv.="<tr>";
              $profo_inv.= "<td width='241.5' style='border:1px solid black;' rowspan='2' align='center' valign='top'> HSN/SAC</td>";
              $profo_inv.= "<td width='75' style='border:1px solid black;' align='center' valign='top' rowspan='2'>Taxable<br>Value</td>";
              foreach($tax AS $t1key => $t1value)
              {
                  $profo_inv.= "<td style='border:1px solid black;' align='center' valign='top' colspan='2'>".$t1value."</td>";
              }
              $profo_inv.= "<td style='border:1px solid black;' align='center' valign='top' rowspan='2'>Total<br>Tax Amount</td>";
              $profo_inv.="</tr>";
              $profo_inv.="<tr>";
              foreach($tax AS $t1key => $t1value)
              {
              $profo_inv.= "<td style='border:1px solid black;' align='center' valign='top'>Rate</td>";
              $profo_inv.= "<td style='border:1px solid black;' align='center' valign='top'>Amount</td>";
              }
              $profo_inv.="</tr>";
              $profo_inv.="<tr>";
              $profo_inv.= "<td style='border:1px solid black;' align='right' valign='top'>".$final_procode."</td>";
              $profo_inv.= "<td style='border:1px solid black;' align='right'>".$final_d1.".00</td>";
              foreach($gst AS $t1key => $t1value)
              {
                if($sun_data[0]->country =='India')
                {
                  $profo_inv.= "<td style='border:1px solid black;' align='right'>".$rate_g."</td>";
                  $profo_inv.= "<td style='border:1px solid black;' align='right'>".$t1value.".00</td>";
                }
                else
                {
                  $profo_inv.= "<td style='border:1px solid black;' align='right'>0%</td>";
                  $profo_inv.= "<td style='border:1px solid black;' align='right'>00</td>";
                }
              }
              if($sun_data[0]->country =='India')
              {
                $profo_inv.= "<td style='border:1px solid black;' align='right'>".$rate_T.".00</td>";
              }
              else
              {
                $profo_inv.= "<td style='border:1px solid black;' align='right'>00</td>";
              }
              $profo_inv.="</tr>";
              $profo_inv.="<tr>";
              $profo_inv.= "<td style='border:1px solid black;' valign='top' align='right'><b>Total</b></td>";
              $profo_inv.= "<td style='border:1px solid black;' align='right'><b>".$final_d1.".00</b></td>";

              foreach($gst AS $t1key => $t1value)
              {

              $profo_inv.= "<td style='border:1px solid black;' align='right'></td>";
                  if($sun_data[0]->country =='India')
                  {
                   $profo_inv.= "<td style='border:1px solid black;' align='right'><b>".$t1value.".00</b></td>";
                  }
                  else
                  {
                    $profo_inv.= "<td style='border:1px solid black;' align='right'><b>00</b></td>";
                  }
              }
              if($sun_data[0]->country =='India')
              {
                $profo_inv.= "<td style='border:1px solid black;' align='right'><b>".$rate_T.".00</b></td>";
              }
              else
              {
                $profo_inv.= "<td style='border:1px solid black;' align='right'><b>00</b></td>";
              }
              $profo_inv.="</tr>";
              $profo_inv.= "</table>";

              $t_space = $space_t;
              $t_space.= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
              $f_space="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";


              $f_space1="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
              $tax_word = $rate_T;
              //$a="2,123";
              $b = str_replace( ',', '', $tax_word );

              if( is_numeric( $b ) ) {
              $tax_word = $b;
              }
              //echo $a;
              $word_tax = (new invoiceController)->word_nu($tax_word);
              $profo_inv.= "<table  style='font-size: 8pt; border:1px solid black;border-collapse:collapse;' width='100%'>";
              $profo_inv.= "<tr>";
              if($sun_data[0]->country =='India')
              {
                $profo_inv.= "<td colspan='2'>Tax Amount (in words) : <b>INR ".$word_tax." Only</b>&nbsp;</td>";
              }
              else
              {
                $profo_inv.= "<td colspan='2'>Tax Amount (in words) : <b>INR ZERO Only</b>&nbsp;</td>";
              }
              $profo_inv.= "</tr>";
              $profo_inv.= "<tr>";
              $profo_inv.= "<td colspan='2'>".$t_space."Company's Bank Details</td>";
              $profo_inv.= "</tr>";
              $profo_inv.= "<tr>";
              $profo_inv.= "<td colspan='2'>".$t_space."Bank Name".$f_space.": &nbsp;&nbsp;<b>HDFC BANK LTD</b></td>";
              $profo_inv.= "</tr>";
              $profo_inv.= "<tr>";
              $profo_inv.= "<td colspan='2'>".$t_space."A/c No.".$f_space."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;&nbsp;<b>50200043607180</b></td>";
              $profo_inv.= "</tr>";
              $profo_inv.= "<tr>";
              $profo_inv.= "<td colspan='2'>Company's PAN ".$f_space."&nbsp;&nbsp;&nbsp;&nbsp;:<b>&nbsp;&nbsp;ADZFS2704B</b>".$f_space."".$f_space."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Branch & IFS Code&nbsp;&nbsp;:&nbsp;&nbsp;<b>NARODA & HDFC0000958</b></td>";
              $profo_inv.= "</tr>";
              $profo_inv.= "<tr>";
              $profo_inv.= "<td><u>Declaration</u><br>We declare that this invoice shows the actual price of the goods<br>described and that all particulars are true and correct.</td>";
              $profo_inv.= "<td style='border:1px solid black;' width='325' align='right'><b>for Super Metal Industries</b><br>Authorised Signatory</td>";
              $profo_inv.= "</tr>";
              $profo_inv.= "</table>";
              $profo_inv.= "<table style='font-size: 7pt;' width='100%'>";
              $profo_inv.= "<tr>";
              $profo_inv.= "<td align='center'>SUBJECT TO AHMEDABAD JURISDICTION<br><br>This is Computer Generated Invoice</td>";
              $profo_inv.= "</tr>";
              $profo_inv.= "</table>";
              $m = new Merger();//new class of merger for merging multiple pdf
              $view = view('DispatchMail.profo')->with(compact('profo_inv'));//data pass to view for invoice and tc
              $html .= $view->render();
              $pdf = PDF::loadHTML($html);
              $sheet = $pdf->setPaper('c','A4','','','19.5','14');
              $m->addRaw($pdf->stream());

              ob_start();
              ob_clean();
              $public_path = public_path();
              $filepath    = $public_path.'/Upload/proforma/proforma_'.$YrRef.'_'.$p_no.'.pdf';

              file_put_contents($filepath , $m->merge());

              //open pdf
              $content = file_get_contents($filepath);

              return Response::make($content, 200, array('content-type'=>'application/pdf'));

              }



              //Send code starts here
            //===============================================================================================================================
            if($main == 'send')
            {
              error_reporting(0);

              if($request->so_cmb1 !='')
                  {
                    $paid_type_data = DB::table('sales_orders')
                                    ->where('id', $request->so_cmb1)
                                    ->get();
                    $paid_type = $paid_type_data[0]->paid;
                  }
                  else
                  {
                    $paid_type = '';
                  }


                  $i=1;
                  while(1)
                  {

                    $test="modelcode";
                    $test.= $i;
                    $ncompo[] = $request->$test;

                    $test1="size";
                    $test1.= $i;
                    $nsize[] = $request->$test1;

                    $test2="qty";
                    $test2.= $i;
                    $t_qty[] = $request->$test2;

                    $test3="rate";
                    $test3.= $i;
                    $t_rate[] = $request->$test3;

                    //Added by Anjali Omkar : submit sales order id in proforma table
                    $test4="so_cmb";
                    $test4.= $i;
                    $t_soid[] = $request->$test4;

                    if($ncompo[$i] == "")
                      break;
                    $i++;
                  }

                  $flag = count($ncompo) - 1;
                  $dcompo="";
                  $dsize="";
                  $dqty="";
                  $drate="";
                  $dsoid = '';
                  for($i=1;$i<$flag;$i++)
                  {
                    $dsoid.=$t_soid[$i];
                    $dcompo.=$ncompo[$i];
                    $dsize.=$nsize[$i];
                    $dqty.=$t_qty[$i];
                    $drate.=$t_rate[$i];
                    $sub = ($t_qty[$i] * $t_rate[$i]);
                    $final = $final + $sub;


                     //Anjali Omkar : SMI-189:code for paid type 'Paid_Inclusive'. dont add freight charges to final total amount : code starts here
                     if($paid > 0 &&  $paid_type != 'Paid_Inclusive')
                     {
                       $final = $final + $paid;
                     }
                     else
                     {
                       $final = $final ;
                     }
                    $f_total = $f_total + $final;




                    if($i+1 < $flag)
                    {
                      $dsoid.=" & ";
                      $dcompo.=" & ";
                      $dsize.=" & ";
                      $dqty.=" & ";
                      $drate.=" & ";
                    }

                    if($nsize[$i] > 12)
                    {
                      $nsize[$i].= " TH";
                    }

                    else
                    {
                      $nsize[$i].= " MM";
                    }
                  }


                  if($codeg == '24')
                  {
                      $pers = round(($final * 9) / 100);
                      $perc = round(($final * 9) / 100);
                      $peri = 0;
                      $total=$final+$pers+$perc+$peri;

                  }
                  else
                  {
                   $pers = 0;
                  $perc = 0 ;
                  $peri = round(($final * 18) / 100);
                    $total=$final+$pers+$perc+$peri;
                  }

                  //echo $dsoid; exit;
                  DB::insert('insert into proforma (salesorder_id,party_name,Composition,Size,Rate,quantity,subtotal,SGST,CGST,IGST,total,ddate,freight)
                                                values(?,?,?,?,?,?,?,?,?,?,?,?,?)',[$dsoid, $p_name,$dcompo,$dsize,$drate,$dqty,$final,$pers,$perc,$peri,$total,$request->ddate , $paid]);

                  //08-06-2023 : Anjali Omkar : proforma no will be last insert id from now
                  $p_no = DB::getPdo()->lastInsertId();
                  //pdf generate for proforma
                  $proforma_data=DB::table('proforma')
                              ->where('id',$p_no)
                              ->get();
                  $timestamp = $proforma_data[0]->time;
                  $Size1 = explode(" & ", $dsize);
              		$Composition1 = explode(" & ", $dcompo);
              		$Rate1 = explode(" & ", $drate);
              		$quantity1 = explode(" & ", $dqty);
              		$date = date('d-m-Y',strtotime($timestamp));
                  $profo_inv = "<table width='100%'
		align='center'><tr><td><center><b><br><br>Proforma Invoice</b></center></td></tr></table>";

                  $profo_inv .= "
                  <table  width='100%' style='font-size: 9pt; border:1px solid black;border-collapse:collapse;'>
                  <tr>
                  <td valign='top' width='50%' rowspan='3' style='border:1px solid black;'><b>Super Metal Industries</b><br>
                  B-114/115, Akshar Industrial Park,<br>
                  Vasna Charcharvadi, Sarkhej-Bavla Rd,<br>
                  opp. Zydus Cadila, Ahmedabad, Gujarat - 382213<br>
                  Phone1 :(+91)9979447790 <br>Phone2 : (+91)8866902281<br>
                  GSTIN/UIN: 24ADZFS2704B1Z4<br>
                  E-Mail: info@supermetalind.com</td>";

                  $profo_inv.= "<td  valign='top' style='border:1px solid black;'>Proforma No.<br><b>".$p_no."</b></td>";
                  $profo_inv.="<td height='10' valign='top' style='border:1px solid black;'>Dated<br><b>".$date."</b></td>
                  </tr>
                  <tr>
                  <td  width='25%' style='border:1px solid black;'>Delivery Note<br>&nbsp;</td>
                  <td valign='top' style='border:1px solid black;'>Terms of Payment<br>&nbsp;</td>
                  </tr>
                  <tr>
                  <td valign='top' style='border:1px solid black;'>Supplier's Ref<br><b>".$p_no."</b></td>";
                  $profo_inv.= "<td valign='top' style='border:1px solid black;'>Other Reference(s)<br>&nbsp;</td>";
                  $profo_inv.=	"
                  </tr>
                  <tr>
                  <td width='52%' rowspan='3' style='border:1px solid black;' valign='top'><font style='font-size: 7pt;'>Consignee</font><br>
                  <b>{$sun_data[0]->party_name }</b><br>
                  {$sun_data[0]->Address}<br>
                  {$sun_data[0]->city},{$sun_data[0]->state} - {$sun_data[0]->pincode}, India<br>
                  State Name :{$sun_data[0]->state}, Code : ".substr($gst_no,0,2)."<br>GSTIN/UIN/PAN: {$sun_data[0]->GST}
                  </td>";
                  if($sun_data[0]->country !='India')
                  {
                    $profo_inv.="<td valign='top' style='border:1px solid black;'><b>Loading point</b><br>Vasna Charcharvadi,Ahmedabad,Gujarat,India</td>
                                <td valign='top' style='border:1px solid black;'><b>Place of Supply</b><br>$request->place</td>
                                </tr>
                                <tr>
                                <td valign='top' style='border:1px solid black;'><b>Other References</b><br>LCS=$request->lcs</td>
                                <td valign='top' style='border:1px solid black;'><b>Country Origin</b><br>India</td>
                                </tr>";
                  }
                  else
                  {
                    $profo_inv.=	"<td valign='top' style='border:1px solid black;'>Buyer's Order No.<br>&nbsp;</td>";
                    $profo_inv.="<td valign='top' style='border:1px solid black;'>Dated<br>&nbsp;</td>";
                    $profo_inv.="</tr>
                    <tr>
                    <td valign='top' style='border:1px solid black;'>Dispatch Document No.<br>&nbsp;</td>
                    <td valign='top' style='border:1px solid black;'>Delivery Note Date.<br>&nbsp;</td>
                    </tr>";
                  }
                  $profo_inv.="<tr>
                  <td valign='top' style='border:1px solid black;font-size=5;'>Dispatched Through<br><b><font style='font-size: 7pt;'>".$transport."</font></b></td>
                  <td valign='top' style='border:1px solid black;'>Booking<br><b>".$booking."</b></td>
                  </tr>
                  <tr>
                  <td width='52%' rowspan='3' style='border:1px solid black;' valign='top'><font style='font-size: 7pt;'>Buyer(If other than consiignee)</font><br>
                  <b>{$sun_data[0]->party_name }</b><br>
                  {$sun_data[0]->Address}<br>
                  {$sun_data[0]->city},{$sun_data[0]->state} - {$sun_data[0]->pincode}, India<br>
                  State Name :{$sun_data[0]->state}, Code : ".substr($gst_no,0,2)."<br>GSTIN/UIN/PAN: {$sun_data[0]->GST}
                  </td>";
                  $profo_inv.="<td valign='top' style='border:1px solid black;'>Bill of Lading/LR-RR No.<br><b></b></td>";
                  $profo_inv.="<td valign='top' style='border:1px solid black;'>Motor Vehicle No.<br><b>".$veh_no."</b></td>
                  </tr>
                  <tr>";
                  if($sun_data[0]->country =='India')
                  {
                  $profo_inv.="<td valign='top' rowspan='2' colspan='2' >Terms Of Delivery<br><b></b></td>";
                  }
                  else
                  {
                  $profo_inv.="<td valign='top' rowspan='2' colspan='2' >Terms of Delivery:<b>100% Advance Payment Against Proforma Invoice<br>Expected Delivery Date:".date('d-m-Y',strtotime($proforma_data[0]->ddate))."</b></td>";
                  }
                  $profo_inv.="</tr>
                  <tr>
                  </tr>
                  </table>";
                  $profo_inv.= "
                <table width='100%' style='font-size: 9pt; border:1px solid black;border-collapse:collapse;'>
                <tr>
              	<td  valign='top' style='border:1px solid black;'><center>SI<br>No</center></td>
              	<td  valign='top' style='border:1px solid black;'><center>No. & Kind<br>of Pkgs.</center></td>
              	<td  valign='top' style='border:1px solid black;'><center>Description of Goods</center></td>
              	<td valign='top' style='border:1px solid black;'><center>HSN/<br>SAC</center></td>
              	<td  valign='top' style='border:1px solid black;'><center>Quantity</center></td>
              	<td valign='top' style='border:1px solid black;'><center>Rate</center></td>
              	<td  valign='top' style='border:1px solid black;'><center>per</center></td>
              	<td valign='top' style='border:1px solid black;'><center>Amount</center></td>
              	</tr>
              	</table>
                <table width='100%' style='font-size: 9pt; border:1px solid black;border-collapse:collapse;'>";
                $tt=0;
              	$profo_inv.= "<tr >";
                $t1 = "<td width='27' height='200px' style='border:1px ridge black;' valign='top'><center>";
                $t2 = "<td width='81' style='border:1px ridge white;' valign='top'><center>";
                $t3 = "<td width='147' style='border:1px solid black;' valign='top'><b>";
                $t4 = "<td  width='51' style='border:1px solid black;' valign='top'>";
                $t5 = "<td width='76' style='border:1px solid black;' valign='top'><b>";
                $t6 = "<td width='41' style='border:1px solid black;' valign='top' align='right'>";
                $t7 = "<td width='29.5' style='border:1px solid black;' valign='top' align='center'>";
                $t8 = "<td style='border:1px solid black;' align='right' valign='top'><b>";
                $final = 0;
              	$t_qty = 0;
              	$f_total = 0;
              	for($i=0; $i<count($Composition1);$i++)
              	{
              		//$m++;
              		if(strpos($Composition1[$i], 'CuZn') !== false) // code changed by anjali omkar:26/02/2022: [JIRA] (SMI-105) starts here
              		{
              			//$pro = "Brass Wire";
              			//$pro_code= "740821";
                    if (strpos($Size1[$i], 'X' ) !== false && strpos($Composition1[$i], 'CuZn') !== false)
                      {
                        $Composition1[$i] = 'Brass strip';
                        $pro[$i]          = 'Brass strip';
                        $pro_code     = "740921";
                      }
                    if (strpos($Size1[$i], 'X') == false && strpos($Composition1[$i], 'CuZn') !== false)
                      {
                        $Composition1[$i] = 'Brass wire';
                        $pro[$i]          = "Brass Wire";
                        $pro_code     = "740821";
                      }
              		}
              		elseif(strpos($Composition1[$i], 'CuSn') !== false)
              		{
              			//$pro = "Tin Bronze Wire";
              			//$pro_code= "740829";
                    if(strpos($Size1[$i], 'X') !== false && strpos($Composition1, 'CuSn') !== false)
                    {
                      $Composition1[$i] = 'Tin Bronze strip';
                      $pro[$i] = 'Tin Bronze strip';
                      $pro_code= "740829";
                    }
                    if(strpos($Size1[$i], 'X') == false && strpos($Composition1, 'CuSn') !== false)
                    {
                      $Composition1[$i] = 'Tin Bronze wire';
                      $pro[$i]= "Tin Bronze Wire";
                      $pro_code= "740829";
                    }

              		}

                  elseif(strpos($Composition1[$i], 'CuSi1') !== false)
              		{
              			//$pro = "Silicon Bronze Wire";
              			//$pro_code= "740829";
                    if(strpos($Size1[$i], 'X') !== false && strpos($Composition1[$i], 'CuSi1') !== false)
                    {
                      $Composition1[$i] = 'Silicon Bronze strip';
                      $pro[$i] = 'Silicon Bronze strip';
                      $pro_code= "740829";
                    }
                    if(strpos($Size1[$i], 'X') == false && strpos($Composition1[$i], 'CuSi1') !== false)
                    {
                      $Composition1[$i] = 'Silicon Bronze wire';
                      $pro[$i] = "Silicon Bronze Wire";
                      $pro_code= "740829";
                    }
              		}
                  elseif(strpos($Composition1[$i], 'Cu') !== false)
              		{
              			//$pro = "Copper Wire";
              			//$pro_code= "740819";
                    if(strpos($Size1[$i], 'X') !== false && strpos($Composition1[$i], 'Cu') !== false)
                    {
                      $Composition1[$i] = 'Copper strip';
                      $pro[$i] = 'Copper strip';
                      $pro_code= "740819";
                    }
                    if(strpos($Size1[$i], 'X') == false && strpos($Composition1[$i], 'Cu') !== false)
                    {
                      $Composition1[$i] = 'Copper wire';
                      $pro[$i] = "Copper Wire";
                      $pro_code= "740819";
                    } // code changed by anjali omkar:26/02/2022: [JIRA] (SMI-105) ends here
              		}
                  else // added by Anjali Omkar
                  {
                    if(strpos($Size1[$i], 'X') !== false)
                       {
                        $Composition1[$i] = $Composition1[$i]." strip";
                        $pro[$i] = $Composition1[$i];
                        $pro_code= "22"; //temp dummy val
                       }
                       if(strpos($Size1[$i], 'X') == false)
                       {
                        $Composition1[$i] = $Composition1[$i]." Wire";
                        $pro[$i] = $Composition1[$i];
                        $pro_code= "22"; //temp dummy vals
                       }
                  }
              		if($Size1[$i] > 12)
              			{
              				$Size1[$i].= " TH";
              			}

              			else
              			{
              				$Size1[$i].= " MM";
              			}

                    $final_procode.=$pro_code[$i].',';

                    $j = $i+1;
                		$t1.= $j."<br><br>";
                		$t2.= "-<br><br>";
                		$t3.= $pro[$i]." </b><br>&nbsp;&nbsp;&nbsp;".$Composition1[$i]." ".$Size1[$i]."<br><b>";
                		$t4.= $pro_code."<br><br>";
                		$t5.= $quantity1[$i]." Kgs<br><br>";
                		$t6.= $Rate1[$i].".00<br><br>";
                		$t7.= "Kgs<br><br>";
                		$sub = round($quantity1[$i] * $Rate1[$i]);
                		$t8.= $sub.".00<br><br>";
                		$tt++;
                		$final = $final + $sub;

                    //Anjali Omkar : SMI-189:code for paid type 'Paid_Inclusive'. dont add freight charges to final total amount : code starts here
                    if($paid > 0 &&  $paid_type != 'Paid_Inclusive')
                    {
                      $final = $final + $paid;
                    }
                    else
                    {
                      $final = $final ;
                    }

                    $f_total = $f_total + $final;
                		$t_qty = $t_qty + $quantity1[$i];
                		$f_total = $f_total + $final;


              	}
              	if($tt > 1)
              	{
              		$t1.= "</center>";
              		$t2.= "</center>";
              		$t3.= "";
              		$t4.= "";
              		$t5.= "</b>";
              		$t6.= "";
              		$t7.= "";
              		$t8.= "</b>";
              	}
              	else
              	{
              		$t1.= "</center>";
              		$t2.= "</center>";
              		$t3.= "";
              		$t4.= "";
              		$t5.= "</b>";
              		$t6.= "";
              		$t7.= "";
              		$t8.= "</b><br>";
              	}
              	$final_d1 = (new invoiceController)->moneyFormatIndia($final);
              	if($tt > 1)
              	{
              		//$profo_inv.= "<tr>";
              		$t1.= "<br>&nbsp;";
              		$t2.= "<br>&nbsp;";
              		$t3.= "<br>&nbsp;";
              		$t4.= "<br>&nbsp;";
              		$t5.= "<br>&nbsp;";
              		$t6.= "<br>&nbsp;";
              		$t7.= "<br>&nbsp;";
              		$t8.= "_______________<br><font align='right'>".$final_d1.".00<br>";
              		//$profo_inv.= "</tr>";
              	}
              	else
              	{
              		//$profo_inv.= "<tr>";
              		$t1.= "";
              		$t2.= "";
              		$t3.= "";
              		$t4.= "";
              		$t5.= "";
              		$t6.= "";
              		$t7.= "";
              		$t8.= "";
              		//$profo_inv.= "</tr>";
              	}
              	unset($gst);
              	unset($gname);

                if($paid > 0)
                  {
                    if($paid_type != 'Paid_Inclusive')
                       {
                         $t1.= "";
                         $t2.= "";
                         $t3.= "<br><b><i>S Freight Outward aa</i></b>";
                         $t4.= "";
                         $t5.= "";
                         $t6.= "";
                         $t7.= "";
                         $t8.= "<b>".$paid.".00<b><br>";
                      }
                  }

              	//$code=24;
              	if($codeg == '24')
              	{
              		$rate_g = "9%";
              		$tax1 = (9 * $final) / 100;
              		$tax1= round($tax1);
              		$rate_T = $tax1 + $tax1;
              		$f_total = $final + $rate_T;
              		$tax1 = (new invoiceController)->moneyFormatIndia($tax1);
              		$rate_T = (new invoiceController)->moneyFormatIndia($rate_T);
              		$gst = array($tax1,$tax1);
              		$gname = array("SGST","CGST");
              		$tax = array("Central Tax","State Tax");

              	}
              	else
              	{
              		$rate_g = "18%";
              		$tax1 = (18 * $final) / 100;
              		$tax1= round($tax1);
              		$rate_T = $tax1;
              		$f_total = $final + $rate_T;
              		$tax1 = (new invoiceController)->moneyFormatIndia($tax1);
              		$rate_T = (new invoiceController)->moneyFormatIndia($rate_T);
              		$gst = array($tax1);
              		$gname = array("IGST");
              		$tax = array("Integrated Tax");

              	}
              	$space_t = "";
              	for($i=0; $i<75;$i++)
              	{
              		$space_t.= "&nbsp;";
              	}
              	$i=0;
              	$t3.="<br>";
                if($sun_data[0]->country =='India')
                {
                      for($t=0;$t<count($gst);$t++)
                      {
                      //$test_inv.= "<tr>";
                      $t1.= "<br>";
                      $t2.= "<br>";
                      $t3.= "<b><i>".$gname[$t]."</i></b><br>";
                      $t4.= "<br>";
                      $t5.= "<br>";
                      $t6.= "<br>";
                      $t7.= "<br>";
                      $t8.= "<b>".$gst[$t].".00</b><br>";
                     }
                //$test_inv.= "</tr>";
                }

              	//$profo_inv.= "<tr>";
              	$t1.= "<br>";
              	$t2.= "<br>";
              	$t3.= "<br>";
              	$t4.= "<br>";
              	$t5.= "<br>";
              	$t6.= "<br>";
              	$t7.= "<br>";
              	$t8.= "<br>";
              	$t1.= "</td>";
              	$t2.= "</td>";
              	$t3.= "</td>";
              	$t4.= "</td>";
              	$t5.= "</td>";
              	$t6.= "</td>";
              	$t7.= "</td>";
              	$t8.= "</td>";
              	$profo_inv.= $t1;
              	$profo_inv.= $t2;
              	$profo_inv.= $t3;
              	$profo_inv.= $t4;
              	$profo_inv.= $t5;
              	$profo_inv.= $t6;
              	$profo_inv.= $t7;
              	$profo_inv.= $t8;
              	$profo_inv.= "</tr>";
              	//$profo_inv.= "</tr>";
              	$profo_inv.= "</table>";
                $profo_inv.= "<table width='100%' style='font-size: 9pt; border:1px solid black;border-collapse:collapse;' width='100%'>";
                $profo_inv.="<tr>";
                $profo_inv.= "<td style='border:1px solid black;' width='5.5%'></td>";
                $profo_inv.= "<td style='border:1px solid black;' width='15%'></td>";
                $profo_inv.= "<td style='border:1px solid black;' width='28%' align='right' valign='top'>Total</td>";
                $profo_inv.= "<td style='border:1px solid black;' width='9.5%' ></td>";
                $profo_inv.= "<td style='border:1px solid black;' width='14.5%'><center><b>".$t_qty."Kgs</b></center></td>";
                $profo_inv.= "<td style='border:1px solid black;' width='8%'></td>";
                $profo_inv.= "<td style='border:1px solid black;' width='6%'></td>";
                if($sun_data[0]->country != 'India')
                {
                    $profo_inv.= "<td style='border:1px solid black;' align='right'><b>Rs ".$final.".00</b></td>";
                }
                else
                {
                  $profo_inv.= "<td style='border:1px solid black;' align='right'><b>Rs ".$f_total.".00</b></td>";

                }
                $profo_inv.="</tr>";
                $profo_inv.="<tr>";
                $profo_inv.= "<td colspan='8' size=8>Amount Chargeable (in Words)".$space_t."".$space_t."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;E & O.E</td>";
                $profo_inv.="</tr>";
                if($sun_data[0]->country != 'India')
                {
                  $f_total1 = $final;
                }
                else
                {
                  $f_total1 = $f_total;
                }
                //$a="2,123";
                $b = str_replace( ',', '', $f_total1 );

                if( is_numeric( $b ) ) {
                $f_total1 = $b;
                }
                //echo $a;
                $word_total = (new invoiceController)->word_nu($f_total1);
                $profo_inv.="<tr>";
                $profo_inv.= "<td colspan='8'><b>INR ".$word_total." Only</b></td>";
                $profo_inv.="</tr>";
                $profo_inv.= "</table>";
                //tax section
                $profo_inv.= "<table style='font-size: 8pt; border:1px solid black;border-collapse:collapse;' width='100%'>";
                $profo_inv.="<tr>";
                $profo_inv.= "<td width='241.5' style='border:1px solid black;' rowspan='2' align='center' valign='top'> HSN/SAC</td>";
                $profo_inv.= "<td width='75' style='border:1px solid black;' align='center' valign='top' rowspan='2'>Taxable<br>Value</td>";
                foreach($tax AS $t1key => $t1value)
                {
                    $profo_inv.= "<td style='border:1px solid black;' align='center' valign='top' colspan='2'>".$t1value."</td>";
                }
                $profo_inv.= "<td style='border:1px solid black;' align='center' valign='top' rowspan='2'>Total<br>Tax Amount</td>";
                $profo_inv.="</tr>";
                $profo_inv.="<tr>";
                foreach($tax AS $t1key => $t1value)
                {
                $profo_inv.= "<td style='border:1px solid black;' align='center' valign='top'>Rate</td>";
                $profo_inv.= "<td style='border:1px solid black;' align='center' valign='top'>Amount</td>";
                }
                $profo_inv.="</tr>";
                $profo_inv.="<tr>";
                $profo_inv.= "<td style='border:1px solid black;' align='right' valign='top'>".$final_procode."</td>";
                $profo_inv.= "<td style='border:1px solid black;' align='right'>".$final_d1.".00</td>";
                foreach($gst AS $t1key => $t1value)
                {
                  if($sun_data[0]->country =='India')
                  {
                    $profo_inv.= "<td style='border:1px solid black;' align='right'>".$rate_g."</td>";
                    $profo_inv.= "<td style='border:1px solid black;' align='right'>".$t1value.".00</td>";
                  }
                  else
                  {
                    $profo_inv.= "<td style='border:1px solid black;' align='right'>0%</td>";
                    $profo_inv.= "<td style='border:1px solid black;' align='right'>00</td>";
                  }
                }
                if($sun_data[0]->country =='India')
                {
                  $profo_inv.= "<td style='border:1px solid black;' align='right'>".$rate_T.".00</td>";
                }
                else
                {
                  $profo_inv.= "<td style='border:1px solid black;' align='right'>00</td>";
                }
                $profo_inv.="</tr>";
                $profo_inv.="<tr>";
                $profo_inv.= "<td style='border:1px solid black;' valign='top' align='right'><b>Total</b></td>";
                $profo_inv.= "<td style='border:1px solid black;' align='right'><b>".$final_d1.".00</b></td>";

                foreach($gst AS $t1key => $t1value)
                {

                $profo_inv.= "<td style='border:1px solid black;' align='right'></td>";
                    if($sun_data[0]->country =='India')
                    {
                     $profo_inv.= "<td style='border:1px solid black;' align='right'><b>".$t1value.".00</b></td>";
                    }
                    else
                    {
                      $profo_inv.= "<td style='border:1px solid black;' align='right'><b>00</b></td>";
                    }
                }
                if($sun_data[0]->country =='India')
                {
                  $profo_inv.= "<td style='border:1px solid black;' align='right'><b>".$rate_T.".00</b></td>";
                }
                else
                {
                  $profo_inv.= "<td style='border:1px solid black;' align='right'><b>00</b></td>";
                }
                $profo_inv.="</tr>";
                $profo_inv.= "</table>";

                $t_space = $space_t;
                $t_space.= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
                $f_space="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";


                $f_space1="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
                $tax_word = $rate_T;
                //$a="2,123";
                $b = str_replace( ',', '', $tax_word );

                if( is_numeric( $b ) ) {
                $tax_word = $b;
                }
                //echo $a;
                $word_tax = (new invoiceController)->word_nu($tax_word);
                $profo_inv.= "<table  style='font-size: 8pt; border:1px solid black;border-collapse:collapse;' width='100%'>";
                $profo_inv.= "<tr>";
                if($sun_data[0]->country =='India')
                {
                  $profo_inv.= "<td colspan='2'>Tax Amount (in words) : <b>INR ".$word_tax." Only</b>&nbsp;</td>";
                }
                else
                {
                  $profo_inv.= "<td colspan='2'>Tax Amount (in words) : <b>INR ZERO Only</b>&nbsp;</td>";
                }
                $profo_inv.= "</tr>";
                $profo_inv.= "<tr>";
                $profo_inv.= "<td colspan='2'>".$t_space."Company's Bank Details</td>";
                $profo_inv.= "</tr>";
                $profo_inv.= "<tr>";
                $profo_inv.= "<td colspan='2'>".$t_space."Bank Name".$f_space.": &nbsp;&nbsp;<b>HDFC BANK LTD</b></td>";
                $profo_inv.= "</tr>";
                $profo_inv.= "<tr>";
                $profo_inv.= "<td colspan='2'>".$t_space."A/c No.".$f_space."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;&nbsp;<b>50200043607180</b></td>";
                $profo_inv.= "</tr>";
                $profo_inv.= "<tr>";
                $profo_inv.= "<td colspan='2'>Company's PAN ".$f_space."&nbsp;&nbsp;&nbsp;&nbsp;:<b>&nbsp;&nbsp;ADZFS2704B</b>".$f_space."".$f_space."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Branch & IFS Code&nbsp;&nbsp;:&nbsp;&nbsp;<b>NARODA & HDFC0000958</b></td>";
                $profo_inv.= "</tr>";
                $profo_inv.= "<tr>";
                $profo_inv.= "<td><u>Declaration</u><br>We declare that this invoice shows the actual price of the goods<br>described and that all particulars are true and correct.</td>";
                $profo_inv.= "<td style='border:1px solid black;' width='325' align='right'><b>for Super Metal Industries</b><br>Authorised Signatory</td>";
                $profo_inv.= "</tr>";
                $profo_inv.= "</table>";
                $profo_inv.= "<table style='font-size: 7pt;' width='100%'>";
                $profo_inv.= "<tr>";
                $profo_inv.= "<td align='center'>SUBJECT TO AHMEDABAD JURISDICTION<br><br>This is Computer Generated Invoice</td>";
                $profo_inv.= "</tr>";
                $profo_inv.= "</table>";
                $m = new Merger();//new class of merger for merging multiple pdf
                $view = view('DispatchMail.profo')->with(compact('profo_inv'));//data pass to view for invoice and tc
                $html .= $view->render();
                $pdf = PDF::loadHTML($html);
                $sheet = $pdf->setPaper('c','A4','','','19.5','14');
                $m->addRaw($pdf->stream());
                //print_r($profo_inv);
                ob_start();
                ob_clean();
                $public_path = public_path();
                $filepath    = $public_path.'/Upload/proforma/proforma_'.$YrRef.'_'.$p_no.'.pdf';

               // $filepath    = $public_path.'\Upload\proforma\proforma_'.$p_no.'.pdf';

                file_put_contents($filepath , $m->merge());

               // file_put_contents('C:\xampp\htdocs\laraSMI_APP\public\Upload\proforma\proforma_'.$p_no.'.pdf', $m->merge());
                //getting file
               // $content = file_get_contents('C:\xampp\htdocs\laraSMI_APP\public\Upload\proforma\proforma_'.$p_no.'.pdf');
                //open pdf
                $content = file_get_contents($filepath);

                //Commented by Anjali Omkar:06-06-2023 : opening pdf is not required
                //return Response::make($content, 200, array('content-type'=>'application/pdf'));

            //Anjali Omkar:06-06-2023: Only Send button is used now View button functionality is merged in it.
            /* }//end view
            elseif ($main == 'send')
            { */


              // code...
                $subject = "Proforma Invoice";
                $comment = "Dear Sir/Madam,

              <br>Please Find Attached the Proforma Invoice.

              <br>Let me know if you need any further information.
              <font color=\"blue\">"."
              <b>"."
              <br>Please note down the following changes related to our Bank Account and GSTIN no.
              <br>Bank Name : HDFC Bank Ltd
              <br>Account Number : 50200046841206
              <br>Account Type : CC
              <br>IFSC Code : HDFC0000958
              <br>GSTIN : - 24ADZFS2704B1Z4
              </font>"."
              </b>"."
              <br>Best Regards
              <br>Pinky
              <br>CRM Team";
              $public_path = public_path();

             //Commented by Anjali Omkar:08-06-2023:p_no-1 will not be taken as only one button is there
             // $file    = $public_path.'\Upload\proforma\proforma_'.$YrRef.'_'.($p_no-1).'.pdf';

             $file    = $public_path.'/Upload/proforma/proforma_'.$YrRef.'_'.($p_no).'.pdf';

               // $file = 'C:\xampp\htdocs\laraSMI_APP\public\Upload\proforma\proforma_'.($p_no - 1) .'.pdf';
                $data=array(
                  'to_email'=>$email,
                  'messages'=>$comment,
                  'subject'=>$subject,
                  'a_file'=>$file
                );
                Mail::send('DispatchMail.profo_body',$data,function($message) use ($data)
                {
                  //var_dump($message);
                  $message->to($data['to_email']);
                  $message->subject($data['subject']);
                 //$message->from('crmteam.smi@gmail.com'); 
                  $message->from('info@supermetalind.com');
                  $message->attach($data['a_file']);
                });
                return \App::make('redirect')->back();

            }//end send
       }//end else
  }//end proforma
  //quotation list function
  public function quote_list(Request $request)
  {
    $quote_datas = '';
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
    $sundry_data=DB::table('sundry_debtors')
                ->orderby('party_name','asc')
                ->get();
                $from=$request->from;
                $to=$request->to;
                $pname=$request->p_name;
    if ($request->isMethod('get'))
    {

      return view('DispatchMail.quote_list',compact('sub_type','sundry_data','quote_datas','from','to','pname','access_pages'));
}//end if
    else
    {
      if($request->submit == 'Clear Selection')
      {
        echo "<script>window.location.replace('/Quotation/list')</script>";
      }

          $quote_datas = DB::table('quote'); // returns a query builder
          if ($from!= "" && $to!="")
           {
             if($from > $to)
             {
               echo "<script>alert('From Date To Date કરતાં ઓછી હોવી જોઈએ')
                              window.location.replace('/Quotation/list')
                    </script>";
             }
              $quote_datas->whereBetween('time',array($from.' 00:00:00',$to.' 23:59:59'));
           }
           else
            {
             // code...
                   if ($from!="")
                   {
                     $quote_datas->where('time', 'like', $from.'%');
                   }
                   if ($to!="")
                   {
                     $quote_datas->where('time', 'like', $to.'%');
                   }
            }
          if ($pname!="")
          {
              $quote_datas->where('party_name',$pname);
          }
          if($from=="" && $to=="" && $pname=="")
          {
              $date=date('Y-m-d');
              $quote_datas->where('time', 'like',$date.'%');
          }
            $quote_datas = $quote_datas->get();
    //print_r($from,$to);
            return view('DispatchMail.quote_list',compact('sundry_data','quote_datas','from','to','pname','access_pages'));
    }//end else
  }//end quote list function

  //proforma list function
  public function proforma_list(Request $request)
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
    $sundry_data=DB::table('sundry_debtors')
                ->orderby('party_name','asc')
                ->get();
                $from=$request->from;
                $to=$request->to;
                $pname=$request->p_name;
                $p_no=$request->id;
    if ($request->isMethod('get'))
    {
      return view('DispatchMail.proforma_list',compact('sub_type','sundry_data','access_pages'));
}//end if
    else
    {
      if($request->submit == 'Clear Selection')
      {
        echo "<script>window.location.replace('/Proforma/list')</script>";
      }
      $proforma_datas = DB::table('proforma'); // returns a query builder
          if ($from!= "" && $to!="")
           {
             if($from > $to)
             {
               echo "<script>alert('From Date To Date કરતાં ઓછી હોવી જોઈએ')
                              window.location.replace('/Proforma/list');
                              </script>";
             }

              $proforma_datas->whereBetween('time',array($from.' 00:00:00',$to.' 23:59:59'));
           }
           else
            {
             // code...

                   if ($from!="")
                   {
                       $proforma_datas->where('time', 'like', $from.'%');
                   }
                   if ($to!="")
                   {
                     $proforma_datas->where('time', 'like', $to.'%');
                   }
            }
          if ($pname!="")
          {
              $proforma_datas->where('party_name',$pname);
          }
          if($from=="" && $to=="" && $pname=="")
          {
              $date=date('Y-m-d');
              $proforma_datas->where('time', 'like',$date.'%');
          }
            $proforma_datas = $proforma_datas->get();

  //  print_r($from.'%');
            return view('DispatchMail.proforma_list',compact('sub_type','sundry_data','proforma_datas','from','to','pname','access_pages'));

    }//end else
  }//end proforma list function
  //generate pdf for Quotation
  public function quote_pdf(Request $request,$id)
  {

      //open pdf

      $public_path = public_path();
      $CurrentYrRef = date('Y');
      $NextYrRef    = date('Y' , strtotime('+1  year'));
      $MonthNo      = date('n');
      $PrevYrRef    = date('Y' , strtotime('-1  year'));

      if($MonthNo >= 4)
        {
           $YrRef = substr($CurrentYrRef,2,2).'_'.substr($NextYrRef,2,2);
        }
      else
        {
          $YrRef = substr($PrevYrRef,2,2).'_'.substr($CurrentYrRef,2,2);
        }

        $filename    = $public_path.'/Upload/Quote/Quote_'.$YrRef.'_'.$id.'.pdf';

     // $filename    = $public_path.'\Upload\Quote\Quote_'.$id.'.pdf';
      if(file_exists($filename))
      {
        $content     = file_get_contents($filename);
      }
      else
        {
          $filename    = $public_path.'/Upload/Quote/Quote_'.$id.'.pdf';
          $content     = file_get_contents($filename);
        }


      //$content = file_get_contents('C:\xampp\htdocs\laraSMI_APP\public\Upload\Quote\Quote_'.$id.'.pdf');
      return Response::make($content, 200, array('content-type'=>'application/pdf'));
  }//end quote_pdf


  //generate pdf for Quotation
  public function proforma_pdf(Request $request,$id)
  {
        $CurrentYrRef = date('Y');
        $NextYrRef    = date('Y' , strtotime('+1  year'));
        $MonthNo      = date('n');
        $PrevYrRef    = date('Y' , strtotime('-1  year'));

        if($MonthNo >= 4)
          {
             $YrRef = substr($CurrentYrRef,2,2).'_'.substr($NextYrRef,2,2);
          }
        else
          {
            $YrRef = substr($PrevYrRef,2,2).'_'.substr($CurrentYrRef,2,2);
          }

    $public_path = public_path();
    $filename        = $public_path.'/Upload/proforma/proforma_'.$YrRef.'_'.$id.'.pdf';
   // $filename    = $public_path.'\Upload\proforma\proforma_'.$id.'.pdf';

     if(file_exists($filename))
      {
        $content     = file_get_contents($filename);
      }
      else
        {

         $filename    = $public_path.'/Upload/proforma/proforma_'.$id.'.pdf';
         $content     = file_get_contents($filename);
       }


    //  $content = file_get_contents('C:\xampp\htdocs\laraSMI_APP\public\Upload\proforma\proforma_'.$id.'.pdf');
      //open pdf
      return Response::make($content, 200, array('content-type'=>'application/pdf'));
  }//end proforma_pdf


  //pre dispatch mail list
  public function pre_list(Request $request)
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
    $sundry_data=DB::table('sundry_debtors')
                ->orderby('party_name','asc')
                ->get();
                $from=$request->from;
                $to=$request->to;
                $pname=$request->p_name;
    if ($request->isMethod('get'))
    {
      return view('DispatchMail.pre_list',compact('sub_type','sundry_data','access_pages'));
    }//end if
    else
    {
      $main=$request->submit;
      //echo $main;
      if($request->submit == 'Clear Selection')
      {
        echo "<script>window.location.replace('/Mail/PreList')</script>";
      }
      if($main =='Display')
      {

          $pre_data = DB::table('work_orders')
                            ->where('pre_status','yes'); // returns a query builder
          if ($from!= "" && $to!="")
           {
             if($from > $to)
             {
               echo "<script>alert('To Date થી From Date ઓછી હોવી જોઈએ');
                     window.location.replace('/Mail/PreList');
               </script>";
             }
              $pre_data->whereBetween('created_at',array($from.' 00:00:00',$to.' 23:59:59'));
           }
           else
            {
             // code...
                   if ($from!="")
                   {
                     $pre_data->where('created_at', 'like', $from.'%');
                   }
                   if ($to!="")
                   {
                     $pre_data->where('created_at', 'like', $to.'%');
                   }
            }
          if ($pname!="")
          {
              $pre_data->where('party_name',$pname);
          }
          if($from=="" && $to=="" && $pname=="")
          {
              $date=date('Y-m-d');
              $pre_data->where('created_at', 'like',$date.'%');
          }
            $pre_data = $pre_data->get();

  //  print_r($from.'%');
            return view('DispatchMail.pre_list',compact('sundry_data','pre_data','from','to','pname','access_pages','sub_type'));
      }//end display
    }//end else
  }//pre dispatch end
  //post dispatch mail list
  public function post_list(Request $request)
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
    $sundry_data=DB::table('sundry_debtors')
                ->orderby('party_name','asc')
                ->get();
                $from=$request->from;
                $to=$request->to;
                $pname=$request->p_name;

    if ($request->isMethod('get'))
    {

      return view('DispatchMail.post_list',compact('sub_type','sundry_data','access_pages'));
}//end if
    else
    {
      $main=$request->submit;
      //echo $main;
      if($request->submit == 'Clear Selection')
      {
        echo "<script>window.location.replace('/Mail/PostList')</script>";
      }
      if($main =='Display')
      {

          $post_datas = DB::table('invoice_det')
                            ->where('post_status','yes'); // returns a query builder
          if ($from!= "" && $to!="")
           {
             if($from > $to)
             {
               echo "<script>alert('To Date થી From Date ઓછી હોવી જોઈએ');
                     window.location.replace('/Mail/PostList');
               </script>";
             }
              $post_datas->whereBetween('Date',array($from,$to));
           }
           else
            {
             // code...

                   if ($from!="")
                   {
                     $post_datas->where('Date', 'like', $from);
                   }
                   if ($to!="")
                   {
                     $post_datas->where('Date', 'like', $to);
                   }
            }
          if ($pname!="")
          {
              $post_datas->where('party_name',$pname);
          }
          if($from=="" && $to=="" && $pname=="")
          {
              $date=date('Y-m-d');
              $post_datas->where('Date', 'like',$date);
          }
            $post_datas = $post_datas->get();

  //  print_r($from.'%');
            return view('DispatchMail.post_list',compact('sub_type','sundry_data','post_datas','from','to','pname','access_pages'));

      }//end display

    }//end else
  }//post dispatch end

}//end controller
